<?php

namespace App\Http\Controllers\Public;

use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Jobs\ExpireUnpaidReservations;
use App\Models\Event;
use App\Models\FloorZone;
use App\Models\Location;
use App\Models\LocationSettings;
use App\Models\PaymentIntent;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Models\Service;
use App\Models\StaffMember;
use App\Models\Tenant;
use App\Services\GuestAuthService;
use App\Services\Mail\MailDeliveryStatus;
use App\Services\Newsletter\NewsletterManager;
use App\Services\OnlineBookingWindow;
use App\Services\Payments\PaymentProviderManager;
use App\Services\RefundService;
use App\Services\ReservationAvailabilityService;
use App\Services\ReservationLifecycleService;
use App\Services\SalonAvailabilityService;
use App\Services\SeasonService;
use App\Services\TableAssignmentService;
use App\Services\TableHolds;
use App\Services\WaitlistService;
use App\Support\ContactFieldRules;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PublicBookingController extends Controller
{
    public function __construct(
        private readonly ReservationAvailabilityService $availability,
        private readonly SalonAvailabilityService $salonAvailability,
        private readonly ReservationLifecycleService $lifecycle,
        private readonly WaitlistService $waitlist,
        private readonly TableAssignmentService $tableAssignment,
        private readonly RefundService $refunds,
        private readonly GuestAuthService $guestAuth,
        private readonly SeasonService $seasons,
        private readonly TableHolds $holds,
        private readonly OnlineBookingWindow $bookingWindow,
        private readonly NewsletterManager $newsletters,
    ) {}

    /**
     * Muss der Gast diese Buchung per E-Mail bestätigen?
     *
     * Bewusst bei JEDER Online-Buchung, nicht nur beim ersten Mal. Die frühere
     * Fassung liess bereits bestätigte Adressen durch – gegen Buchungen auf
     * Vorrat war sie damit wirkungslos, denn genau die kommen von jemandem,
     * der schon einmal gebucht hat. Der Bestätigungslink hängt ohnehin an der
     * einzelnen Reservierung, nicht am Gast.
     */
    private function needsEmailConfirmation(Location $location, ?string $email): bool
    {
        return $email !== null
            && trim($email) !== ''
            && $location->effectiveSettings()->require_email_confirmation;
    }

    /**
     * Short entry point: /book/{tenant}
     *  - exactly one bookable location → show its booking page directly
     *    (so the shop name only appears once in the URL)
     *  - several locations → a chooser; picking one appends its slug
     */
    public function landing(string $tenantSlug)
    {
        $tenant = Tenant::where('slug', $tenantSlug)->where('status', 'active')->firstOrFail();

        $locations = Location::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->where('is_active', true)
            ->where('online_booking_enabled', true)
            ->orderBy('name')
            ->get();

        abort_if($locations->isEmpty(), 404);

        if ($locations->count() === 1) {
            return $this->renderBooking(
                $tenant,
                $locations->first(),
                route('booking.store.landing', $tenant->slug),
            );
        }

        return view('public.locations', [
            'tenant' => $tenant,
            'locations' => $locations,
        ]);
    }

    public function show(string $tenantSlug, string $locationSlug)
    {
        [$tenant, $location] = $this->resolve($tenantSlug, $locationSlug);

        return $this->renderBooking(
            $tenant,
            $location,
            route('booking.store', [$tenant->slug, $location->slug]),
        );
    }

    /** POST /book/{tenantSlug} — single-location shortcut (no location slug in URL). */
    public function storeLanding(Request $request, string $tenantSlug)
    {
        $tenant = Tenant::where('slug', $tenantSlug)->where('status', 'active')->firstOrFail();

        // Kein sole(): Bei mehreren Standorten waere das ein 500 statt einer
        // verstaendlichen Antwort.
        $bookable = Location::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->where('is_active', true)
            ->where('online_booking_enabled', true)
            ->get();

        abort_unless($bookable->count() === 1, 404);

        return $this->store($request, $tenantSlug, $bookable->first()->slug);
    }

    /** Public branding logo for a location (falls back to the tenant logo). */
    public function locationLogo(string $tenantSlug, string $locationSlug)
    {
        [$tenant, $location] = $this->resolve($tenantSlug, $locationSlug);
        $path = $location->brand_logo_path ?: $tenant->brand_logo_path;

        return $this->streamLogo($path);
    }

    /** Public branding logo for a tenant. */
    public function tenantLogo(string $tenantSlug)
    {
        $tenant = Tenant::where('slug', $tenantSlug)->where('status', 'active')->firstOrFail();

        return $this->streamLogo($tenant->brand_logo_path);
    }

    private function streamLogo(?string $path)
    {
        abort_if($path === null || $path === '' || ! Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
        ]);
    }

    private function renderBooking(Tenant $tenant, Location $location, string $storeUrl = '')
    {
        $upcomingEvents = Event::withoutGlobalScope('tenant')
            ->where('location_id', $location->id)
            ->where('is_public', true)
            ->where('status', 'published')
            ->where('starts_at', '>', now())
            ->count();

        [$dateMin, $dateMax] = $this->calendarBounds($location);

        $data = [
            'tenant' => $tenant,
            'location' => $location,
            'settings' => $location->effectiveSettings(),
            'upcomingEvents' => $upcomingEvents,
            'storeUrl' => $storeUrl ?: route('booking.store', [$tenant->slug, $location->slug]),
            'dateMin' => $dateMin,
            'dateMax' => $dateMax,
            // Tisch beim Buchen halten: Minuten oder null (aus, Salon, Modus „Nach Personen“).
            'holdMinutes' => $tenant->isSalon() ? null : $location->effectiveSettings()->tableHoldMinutes(),
        ];

        if ($tenant->isSalon()) {
            $data['services'] = Service::where('location_id', $location->id)
                ->where('is_active', true)
                ->with('staff')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
        }

        return view('public.booking', $data);
    }

    /**
     * Grenzen des Kalenders: ab heute bis zum Buchungshorizont, bei gesetzter
     * Saison gekürzt auf den ersten und letzten buchbaren Tag darin. Liegt im
     * Horizont kein Saisontag, bleibt der volle Zeitraum – der Saison-Hinweis
     * nennt dann den nächsten Start.
     *
     * @return array{0: string, 1: string}
     */
    private function calendarBounds(Location $location): array
    {
        $today = CarbonImmutable::now($location->timezone)->startOfDay();
        $horizon = $today->addDays((int) $location->effectiveSettings()->max_advance_days);
        $window = $this->seasons->bookableWindow($location, $today, $horizon);

        return [
            ($window['first'] ?? $today)->toDateString(),
            ($window['last'] ?? $horizon)->toDateString(),
        ];
    }

    public function slots(Request $request, string $tenantSlug, string $locationSlug)
    {
        [$tenant, $location] = $this->resolve($tenantSlug, $locationSlug);

        if ($tenant->isSalon()) {
            return $this->salonSlots($request, $location);
        }

        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'party_size' => ['required', 'integer', 'min:1', 'max:100'],
            'hold' => ['nullable', 'string', 'max:64'],
        ]);

        $localDate = CarbonImmutable::parse($validated['date'], $location->timezone)->startOfDay();
        // Mit der Kennung des Gastes: Den Tisch, den er gerade hält, sieht er weiter als frei.
        $slots = $this->availability->slotsFor($location, $localDate, (int) $validated['party_size'], [
            'hold_token' => $validated['hold'] ?? null,
        ]);

        $available = array_values(array_filter($slots, fn ($s) => $s['available']));

        $response = [
            'date' => $validated['date'],
            'slots' => array_map(fn ($s) => $s['time'], $available),
            // Je Uhrzeit das tatsaechliche Datum. Bei einem Fenster ueber
            // Mitternacht gehoert "00:30" zum Folgetag; ohne diese Angabe baut
            // das Formular daraus den angefragten Tag 00:30 und bucht die
            // Nacht davor - 24 Stunden vor dem angeklickten Slot.
            'slot_dates' => array_column($available, 'date', 'time'),
        ];

        if ($available === []) {
            // Außerhalb der buchbaren Saison: warmer Hinweis statt Alternativen.
            $seasonNotice = $this->seasonNotice($location, $localDate);
            if ($seasonNotice !== null) {
                $response['season_notice'] = $seasonNotice;

                return response()->json($response);
            }

            // Annahmeschluss für heute erreicht: Hinweis mit Uhrzeit, Telefon
            // und Sprung zum nächsten Tag statt Warteliste und Alternativen.
            $dayNotice = $this->dayClosedNotice($location, $localDate);
            if ($dayNotice !== null) {
                $response['day_notice'] = $dayNotice;

                return response()->json($response);
            }

            $partySize = (int) $validated['party_size'];
            $maxParty = $this->largestBookableParty($location);

            if ($maxParty !== null && $partySize > $maxParty) {
                // Gruppe ist generell zu groß – Warteliste/Alternativen helfen nicht
                $response['oversized'] = true;
                $response['max_party'] = $maxParty;
                $response['phone'] = $location->phone;
            } else {
                $desired = $localDate->setTime(19, 0);
                $response['alternatives'] = $this->availability->alternatives($location, $desired, $partySize);
                $response['next_slots'] = $this->availability->nextSlots($location, $localDate, $partySize);
                $response['party_size'] = $partySize;
                $response['waitlist_available'] = $location->effectiveSettings()->waitlist_enabled;
            }
        }

        return response()->json($response);
    }

    /**
     * Warmer Hinweis, wenn der angefragte Tag außerhalb der buchbaren Saison
     * liegt. Gebucht werden kann jederzeit – nur dieser Tag liegt außerhalb.
     * Darum nennt der Text den ersten buchbaren Tag, und der Sprung-Knopf
     * stellt ihn im Formular ein. null, wenn der Tag in Saison liegt oder gar
     * keine Saison gesetzt ist.
     *
     * @return array{text: string, next_date: ?string, jump_label: ?string}|null
     */
    private function seasonNotice(Location $location, CarbonImmutable $localDate, bool $salon = false): ?array
    {
        if ($this->seasons->isBookable($location, $localDate)) {
            return null;
        }

        $du = $location->effectiveSettings()->du();

        // Ab heute ist kein Tag mehr buchbar, etwa nach der letzten einmaligen
        // Saison: „Wähl einen anderen Tag“ führte dann ins Leere.
        if ($this->seasons->nextOpening($location, CarbonImmutable::now($location->timezone)->startOfDay()) === null) {
            $what = $salon ? 'Termine' : 'Reservierungen';

            return [
                'text' => 'Zurzeit nehmen wir online keine '.$what.' an. '
                    .($du ? 'Schau gern später wieder vorbei.' : 'Schauen Sie gern später wieder vorbei.'),
                'next_date' => null,
                'jump_label' => null,
            ];
        }

        $next = $this->seasons->nextOpening($location, $localDate);

        if ($next === null) {
            return [
                'text' => $du ? 'An diesem Tag haben wir geschlossen. Wähl gern einen anderen Tag.' : 'An diesem Tag haben wir geschlossen. Wählen Sie gern einen anderen Tag.',
                'next_date' => null,
                'jump_label' => null,
            ];
        }

        $tag = $next->locale('de')->translatedFormat('j. F');
        $greeting = $du ? 'Schön, dass du da bist!' : 'Schön, dass Sie da sind!';
        $ahead = match (true) {
            $salon && $du => 'Deinen Termin kannst du schon jetzt buchen – wähl',
            $salon => 'Ihren Termin können Sie schon jetzt buchen – wählen Sie',
            $du => 'Reservieren kannst du schon jetzt – wähl',
            default => 'Reservieren können Sie schon jetzt – wählen Sie',
        };

        return [
            'text' => $greeting.' An diesem Tag haben wir geschlossen. '.$ahead.' einfach einen Tag ab dem '.$tag.'.',
            'next_date' => $next->toDateString(),
            'jump_label' => 'Zum '.$tag,
        ];
    }

    /**
     * Hinweis, wenn der Annahmeschluss für diesen Geschäftstag erreicht ist,
     * mit Sprung zum nächsten Tag, sofern er im Buchungshorizont liegt. null,
     * wenn der Tag online noch offen ist.
     *
     * @return array{text: string, next_date: ?string, jump_label: ?string}|null
     */
    private function dayClosedNotice(Location $location, CarbonImmutable $localDate): ?array
    {
        if (! $this->bookingWindow->closedForTheDay($location, $localDate)) {
            return null;
        }

        $next = $localDate->addDay();
        $horizon = CarbonImmutable::now($location->timezone)->addDays((int) $location->effectiveSettings()->max_advance_days);
        $inHorizon = $next->startOfDay()->lte($horizon);
        $tomorrow = $next->isSameDay(CarbonImmutable::now($location->timezone)->addDay());

        return [
            'text' => $this->bookingWindow->closedMessage($location),
            'next_date' => $inHorizon ? $next->toDateString() : null,
            'jump_label' => $inHorizon ? ($tomorrow ? __('Zu morgen') : __('Zum :day', ['day' => $next->locale('de')->translatedFormat('j. F')])) : null,
        ];
    }

    /**
     * Largest party that is bookable online at this location (smallest of the
     * online cap and the actual seating capacity). Null = effectively unlimited.
     */
    private function largestBookableParty(Location $location): ?int
    {
        $settings = $location->effectiveSettings();
        $capByCapacity = null;

        if (in_array($settings->capacity_mode, ['table', 'hybrid'], true)) {
            $maxTable = (int) $location->tables()
                ->where('is_active', true)->where('online_bookable', true)->max('max_capacity');
            $maxCombo = (int) $location->tableCombinations()
                ->where('is_active', true)->where('online_bookable', true)->max('max_capacity');
            $capByCapacity = max($maxTable, $maxCombo);
        }

        if (in_array($settings->capacity_mode, ['person', 'hybrid'], true) && $settings->max_covers_per_slot) {
            $byCovers = (int) $settings->max_covers_per_slot;
            $capByCapacity = $capByCapacity === null ? $byCovers : max($capByCapacity, $byCovers);
        }

        $values = array_filter([
            $settings->max_party_online ? (int) $settings->max_party_online : null,
            $capByCapacity ?: null,
        ], fn ($v) => $v !== null);

        return $values === [] ? null : min($values);
    }

    private function salonSlots(Request $request, Location $location): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => ['integer'],
            'staff_member_id' => ['nullable', 'integer'],
        ]);

        $services = $this->resolveServices($location, $validated['service_ids']);
        if ($services->isEmpty()) {
            return response()->json(['date' => $validated['date'], 'slots' => [], 'staff_slots' => []]);
        }

        $localDate = CarbonImmutable::parse($validated['date'], $location->timezone)->startOfDay();
        $staffId = (int) ($validated['staff_member_id'] ?? 0);

        $slotsByStaff = $this->salonAvailability->slotsByStaffForServices($location, $services, $localDate);
        $slots = $slotsByStaff[$staffId] ?? $slotsByStaff[0] ?? [];
        $available = array_values(array_filter($slots, fn ($s) => $s['available']));

        // Provide per-staff availability so the frontend can show who is free
        $staffInfo = [];
        foreach ($slotsByStaff as $id => $staffSlots) {
            if ($id === 0) {
                continue;
            }
            $staffInfo[$id] = array_values(array_filter($staffSlots, fn ($s) => $s['available']));
        }

        // Der Kalendertag je Uhrzeit, wie im Restaurantpfad: Bei Arbeitszeiten
        // ueber Mitternacht gehoert "00:30" zum Folgetag. Ohne diese Angabe
        // setzte das Formular den gewaehlten Tag ein und buchte den Termin
        // 24 Stunden zu frueh.
        $slotDates = [];
        foreach ($available as $s) {
            if (! empty($s['start_utc'])) {
                $slotDates[$s['time']] = CarbonImmutable::parse($s['start_utc'])
                    ->setTimezone($location->timezone)->toDateString();
            }
        }

        $response = [
            'date' => $validated['date'],
            'slots' => array_map(fn ($s) => $s['time'], $available),
            'slot_dates' => $slotDates,
            'staff_slots' => $staffInfo,
        ];

        if ($available === []) {
            // Wie im Restaurantpfad: erst die Saison, dann der Annahmeschluss.
            $seasonNotice = $this->seasonNotice($location, $localDate, salon: true);
            if ($seasonNotice !== null) {
                $response['season_notice'] = $seasonNotice;
            } elseif (($dayNotice = $this->dayClosedNotice($location, $localDate)) !== null) {
                $response['day_notice'] = $dayNotice;
            }
        }

        return response()->json($response);
    }

    /**
     * Load active services for a location, preserving the requested order and
     * eager-loading staff for eligibility checks.
     *
     * @param  array<int, int|string>  $serviceIds
     * @return Collection<int, Service>
     */
    private function resolveServices(Location $location, array $serviceIds): Collection
    {
        $ids = collect($serviceIds)->map(fn ($id) => (int) $id)->unique()->values();

        $services = Service::where('location_id', $location->id)
            ->where('is_active', true)
            ->whereIn('id', $ids)
            ->with('staff')
            ->get()
            ->keyBy('id');

        // Keep the order the customer picked
        return $ids->map(fn ($id) => $services->get($id))->filter()->values();
    }

    /**
     * Read-only floor plan with table availability for a date/time/party size.
     * Opt-in per location; restaurant mode only. Exposes no guest data.
     */
    public function floorplan(Request $request, string $tenantSlug, string $locationSlug): JsonResponse
    {
        [$tenant, $location] = $this->resolve($tenantSlug, $locationSlug);
        abort_if($tenant->isSalon(), 404);

        $settings = $location->effectiveSettings();
        abort_unless($settings->public_floorplan_enabled, 404);

        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
            'party_size' => ['required', 'integer', 'min:1', 'max:100'],
            'hold' => ['nullable', 'string', 'max:64'],
        ]);

        $partySize = (int) $validated['party_size'];
        $duration = $settings->durationFor($partySize);
        $buffer = (int) $settings->buffer_minutes;

        $startUtc = CarbonImmutable::parse($validated['date'].' '.$validated['time'], $location->timezone)->utc();
        $windowStart = $startUtc->subMinutes($buffer);
        $windowEnd = $startUtc->addMinutes($duration + $buffer);

        $busy = $this->tableAssignment->busyTableIds($location, $windowStart, $windowEnd, null);
        // Tische, die andere Gäste gerade halten, zeigt der Plan als belegt; den eigenen als frei.
        if ($settings->table_hold_enabled) {
            $busy = array_merge($busy, $this->holds->heldTableIds($location, $windowStart, $windowEnd, $validated['hold'] ?? null));
        }

        $zonesByRoom = FloorZone::where('location_id', $location->id)
            ->orderBy('sort_order')
            ->get(['id', 'room_id', 'name', 'color', 'opacity', 'points'])
            ->groupBy('room_id')
            ->map(fn ($zs) => $zs->map(fn ($z) => [
                'id' => $z->id, 'name' => $z->name,
                'color' => $z->color, 'opacity' => $z->opacity, 'points' => $z->points,
            ])->values());

        // Geschlossene Räume und Räume, deren Gästegrenze diese Gruppe
        // überschreiten würde – dieselbe Regel wie in der Tischsuche.
        $blockedRooms = array_merge(
            $this->tableAssignment->blockedRoomIds($location, $windowStart, $windowEnd),
            $this->tableAssignment->roomsOverGuestLimit($location, $startUtc, $startUtc->addMinutes($duration), $partySize),
        );

        $rooms = $location->rooms()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with(['tables' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->get()
            ->map(fn ($room) => [
                'id' => $room->id,
                'name' => $room->name,
                'is_outdoor' => (bool) $room->is_outdoor,
                'plan_width' => (int) $room->plan_width,
                'plan_height' => (int) $room->plan_height,
                'plan_width_m' => $room->plan_width_m,
                'plan_height_m' => $room->plan_height_m,
                'zones' => $zonesByRoom->get($room->id, collect())->values()->all(),
                'tables' => $room->tables->map(function (RestaurantTable $t) use ($busy, $blockedRooms, $partySize) {
                    $status = 'available';
                    if (! $t->online_bookable || in_array($t->room_id, $blockedRooms, true)) {
                        $status = 'unavailable';
                    } elseif (in_array($t->id, $busy, true)) {
                        $status = 'occupied';
                    } elseif ($partySize < $t->min_capacity || $partySize > $t->max_capacity) {
                        $status = 'unsuitable';
                    }

                    return [
                        'id' => $t->id,
                        'name' => $t->name,
                        'status' => $status,
                        'selectable' => $status === 'available',
                        'capacity' => $t->min_capacity.'–'.$t->max_capacity,
                        'seats' => $t->seatPositions(),
                        'pos_x' => (int) $t->pos_x,
                        'pos_y' => (int) $t->pos_y,
                        'width' => (int) ($t->width ?: 60),
                        'height' => (int) ($t->height ?: 60),
                        'rotation' => (int) $t->rotation,
                        'shape' => $t->shape ?: 'rect',
                    ];
                })->values(),
            ])
            ->filter(fn ($room) => $room['tables']->isNotEmpty())
            ->values();

        return response()->json(['rooms' => $rooms]);
    }

    /**
     * POST /book/{tenant}/{location}/hold — hält den Tisch für die gewählte Uhrzeit, während der Gast seine Angaben
     * einträgt (Einstellung „Tisch beim Buchen halten“).
     *
     * Hat der Gast im Tischplan einen Tisch gewählt, hält Swayy diesen, sonst den Tisch, den die Zuteilung jetzt nehmen
     * würde. Ist nichts frei, antwortet die Seite mit held=false; der Gast bucht trotzdem, und das Absenden prüft erneut.
     * Ein neues Halten mit derselben Kennung ersetzt das alte, etwa wenn der Gast eine andere Uhrzeit wählt.
     */
    public function hold(Request $request, string $tenantSlug, string $locationSlug): JsonResponse
    {
        [$tenant, $location] = $this->resolve($tenantSlug, $locationSlug);
        abort_if($tenant->isSalon(), 404);

        $settings = $location->effectiveSettings();
        $minutes = $settings->tableHoldMinutes();
        if ($minutes === null) {
            return response()->json(['held' => false]);
        }

        $today = CarbonImmutable::now($location->timezone)->toDateString();
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.$today],
            'slot_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:'.$today],
            'time' => ['required', 'date_format:H:i'],
            'party_size' => ['required', 'integer', 'min:'.$settings->min_party_online, 'max:'.$settings->max_party_online],
            'table_id' => ['nullable', 'integer'],
            'hold' => ['nullable', 'string', 'max:64'],
        ], [
            'date.*' => __('Das Datum fehlt oder liegt in der Vergangenheit. Bitte den Tag neu wählen.'),
            'slot_date.*' => __('Das Datum fehlt oder liegt in der Vergangenheit. Bitte den Tag neu wählen.'),
            'time.*' => __('Die Uhrzeit fehlt. Bitte eine Uhrzeit wählen.'),
            'party_size.*' => __('Die Personenzahl passt nicht zu den Online-Buchungen dieses Betriebs. Bitte die Personenzahl neu wählen.'),
        ]);

        $token = $this->holds->validToken($validated['hold'] ?? null) ? $validated['hold'] : null;
        $partySize = (int) $validated['party_size'];
        $startLocal = CarbonImmutable::parse(($validated['slot_date'] ?? $validated['date']).' '.$validated['time'], $location->timezone);
        $startUtc = $startLocal->utc();
        $endUtc = $startUtc->addMinutes($settings->durationFor($partySize));
        $tableId = ! empty($validated['table_id']) && $settings->public_floorplan_enabled ? (int) $validated['table_id'] : null;

        $hold = DB::transaction(function () use ($location, $settings, $token, $partySize, $startLocal, $startUtc, $endUtc, $tableId, $minutes) {
            // Dieselbe Tagessperre wie das Buchen: Zwei Gäste halten so nicht gleichzeitig denselben Tisch, und eine
            // Buchung, die gerade läuft, sieht das Halten erst, wenn es feststeht.
            $this->lifecycle->lockSlot($location, $startLocal);

            if ($tableId === null) {
                $check = $this->availability->checkExact($location, $startLocal, $partySize, ['online' => true, 'hold_token' => $token]);
                $tableIds = $check['available'] ? $check['table_ids'] : [];
            } else {
                $tableIds = $this->freeChosenTable($location, $settings, $tableId, $partySize, $startLocal, $startUtc, $endUtc, $token);
            }

            if ($tableIds === []) {
                // Nichts zu halten: Ein altes Halten derselben Kennung gilt nicht mehr für die neue Wahl.
                $this->holds->release($location, $token);

                return null;
            }

            return $this->holds->hold($location, $token, $tableIds, $startUtc, $endUtc, $minutes);
        });

        if ($hold === null) {
            return response()->json(['held' => false]);
        }

        return response()->json([
            'held' => true,
            'hold' => $hold->token,
            'until' => $hold->expires_at->copy()->setTimezone($location->timezone)->format('H:i'),
            'seconds' => max(0, (int) now()->diffInSeconds($hold->expires_at, false)),
        ]);
    }

    /**
     * Der im Tischplan gewählte Tisch, wenn er für die Gruppe passt, online buchbar ist und im Zeitraum niemand sonst ihn
     * belegt oder hält; sonst eine leere Liste.
     *
     * @return array<int, int>
     */
    private function freeChosenTable(
        Location $location,
        LocationSettings $settings,
        int $tableId,
        int $partySize,
        CarbonImmutable $startLocal,
        CarbonImmutable $startUtc,
        CarbonImmutable $endUtc,
        ?string $token,
    ): array {
        $table = $location->tables()->where('is_active', true)->where('online_bookable', true)->whereKey($tableId)->first();
        if ($table === null || $partySize < $table->min_capacity || $partySize > $table->max_capacity) {
            return [];
        }

        $blocked = $this->availability->bookingBlockReason($location, $startLocal, $startUtc, $endUtc, [$table->id], [
            'online' => true,
            'party_size' => $partySize,
        ]);
        if ($blocked !== null) {
            return [];
        }

        $buffer = (int) $settings->buffer_minutes;
        $windowStart = $startUtc->subMinutes($buffer);
        $windowEnd = $endUtc->addMinutes($buffer);
        $busy = array_merge(
            $this->tableAssignment->busyTableIds($location, $windowStart, $windowEnd, null),
            $this->holds->heldTableIds($location, $windowStart, $windowEnd, $token),
        );

        return in_array((int) $table->id, $busy, true) ? [] : [(int) $table->id];
    }

    public function store(Request $request, string $tenantSlug, string $locationSlug)
    {
        [$tenant, $location] = $this->resolve($tenantSlug, $locationSlug);

        if ($tenant->isSalon()) {
            return $this->storeSalon($request, $location);
        }

        $settings = $location->effectiveSettings();

        // Honeypot: bots fill the hidden "website" field
        if ($request->filled('website')) {
            abort(422);
        }

        $rules = [
            // Heute AM STANDORT, nicht in UTC: Sonst weist die Regel abends in
            // westlichen Zeitzonen legitime Buchungen fuer denselben Tag ab.
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.CarbonImmutable::now($location->timezone)->toDateString()],
            'time' => ['required', 'date_format:H:i'],
            'party_size' => ['required', 'integer', 'min:'.$settings->min_party_online, 'max:'.$settings->max_party_online],
            'name' => ['required', 'string', 'max:120'],
            'occasion' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:1000'],
            'allergies' => ['nullable', 'string', 'max:500'],
            'privacy_accepted' => ['accepted'],
            'newsletter' => ['nullable', 'boolean'],
            'table_id' => ['nullable', 'integer'],
            // Das Datum des angeklickten Slots. Weicht nur bei Fenstern ueber
            // Mitternacht vom Datum im Kalender ab - dann aber entscheidend.
            'slot_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:'.CarbonImmutable::now($location->timezone)->toDateString()],
            // Kennung des gehaltenen Tisches (hold()). Eine ungültige Kennung zählt wie keine.
            'hold_token' => ['nullable', 'string', 'max:64'],
        ];
        foreach (['email' => 'email:rfc|'.ContactFieldRules::emailMax(), 'phone' => 'string|'.ContactFieldRules::phoneMax()] as $field => $rule) {
            $fieldRule = $settings->bookingFieldRule($field);
            if ($fieldRule === 'required') {
                $rules[$field] = array_merge(['required'], explode('|', $rule));
            } elseif ($fieldRule === 'optional') {
                $rules[$field] = array_merge(['nullable'], explode('|', $rule));
            }
        }

        $validated = $request->validate($rules);

        $startLocal = CarbonImmutable::parse(
            ($validated['slot_date'] ?? $validated['date']).' '.$validated['time'],
            $location->timezone
        );

        // Optional: guest picked a specific table on the public floor plan.
        //
        // Nur wenn der Tischplan auch oeffentlich ist. Die Ansicht selbst ist
        // laengst abgesichert, dieses Feld war es nicht: Ein Betrieb, der den
        // Tischplan bewusst ausgeschaltet laesst, geht davon aus, dass Gaeste
        // keinen Tisch aussuchen - per Formular ging es trotzdem, samt
        // Aushebeln der gesamten Tischzuteilung.
        $tableIds = [];
        if (! empty($validated['table_id']) && $settings->public_floorplan_enabled) {
            $party = (int) $validated['party_size'];
            $table = $location->tables()
                ->where('is_active', true)
                ->where('online_bookable', true)
                ->where('id', (int) $validated['table_id'])
                ->first();

            // Capacity check (mirrors RestaurantTable::fitsParty without extra seats)
            $fits = $table !== null
                && $party >= $table->min_capacity
                && $party <= $table->max_capacity;

            if (! $fits) {
                return back()
                    ->withErrors(['table_id' => __('Der gewählte Tisch ist für diese Personenzahl nicht verfügbar.')])
                    ->withInput();
            }
            $tableIds = [(int) $table->id];
        }

        $needsConfirm = $this->needsEmailConfirmation($location, $validated['email'] ?? null);

        try {
            $reservation = $this->lifecycle->create($location, [
                'party_size' => (int) $validated['party_size'],
                'start_local' => $startLocal,
                'source' => 'online',
                'guest_name' => $validated['name'],
                'guest_email' => $validated['email'] ?? null,
                'guest_phone' => $validated['phone'] ?? null,
                'guest_note' => $validated['note'] ?? null,
                'allergy_note' => $validated['allergies'] ?? null,
                'occasion' => $validated['occasion'] ?? null,
                'table_ids' => $tableIds,
                'table_chosen_by_guest' => $tableIds !== [],
                'hold_token' => $validated['hold_token'] ?? null,
                'email_confirmation_required' => $needsConfirm,
                // Ohne array_filter: Ein NICHT gesetzter Haken faellt sonst aus
                // dem Array, und der Widerruf wird nie verbucht - der Gast
                // bleibt im Verteiler, und in der Einwilligungshistorie fehlt
                // der Eintrag, den Art. 7 Abs. 3 verlangt.
                'consents' => [
                    'privacy' => true,
                    'newsletter' => (bool) ($validated['newsletter'] ?? false),
                ],
                'ip' => $request->ip(),
            ]);
        } catch (ValidationException $e) {
            $alternatives = $this->availability->alternatives($location, $startLocal, (int) $validated['party_size']);
            $response = back()->withErrors($e->errors())->withInput();

            // Ist die gewuenschte Uhrzeit selbst noch buchbar, lag der Fehler
            // woanders, etwa am Wunschtisch, den inzwischen ein anderer Gast
            // haelt oder gebucht hat. Der Hinweis "Dieser Zeitpunkt ist nicht
            // mehr verfuegbar" samt derselben Uhrzeit als Alternative wuerde
            // der Meldung zum Tisch widersprechen; der Tischplan zeigt die
            // freien Tische ohnehin.
            if (in_array($startLocal->format('H:i'), $alternatives['same_day'] ?? [], true)) {
                return $response;
            }

            return $response->with('alternatives', $alternatives);
        }

        if ($needsConfirm && $reservation->guest) {
            $this->guestAuth->sendVerification($reservation->guest, $reservation);
        }

        return redirect()->route('booking.confirmation', [
            'code' => $reservation->code,
            'token' => $reservation->manage_token,
        ])->with('email_confirmation_sent', $needsConfirm)
            ->with('newsletter_signup', $this->newsletters->announcesConfirmationMail($location->tenant, (bool) ($validated['newsletter'] ?? false)));
    }

    private function storeSalon(Request $request, Location $location): RedirectResponse
    {
        if ($request->filled('website')) {
            abort(422);
        }

        $validated = $request->validate([
            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => ['integer'],
            'staff_member_id' => ['nullable', 'integer'],
            // after_or_equal fehlte hier - im Restaurantpfad steht es laengst.
            // Ohne die Grenze liess sich ein Termin an einem Datum in der
            // Vergangenheit anlegen; er zaehlt als aktiv und verstopft den
            // Kalender der Mitarbeiterin.
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.CarbonImmutable::now($location->timezone)->toDateString()],
            // Der Kalendertag des gewaehlten Slots. Bei Arbeitszeiten ueber
            // Mitternacht ist er ein anderer als der gewaehlte Tag. Dieselbe
            // Untergrenze wie am Tag selbst - sonst faende sich hier der Weg
            // in die Vergangenheit, den der Restaurantpfad laengst zu hat.
            'slot_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:'.CarbonImmutable::now($location->timezone)->toDateString()],
            'time' => ['required', 'date_format:H:i'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', ContactFieldRules::emailMax()],
            'phone' => ['nullable', 'string', ContactFieldRules::phoneMax()],
            'note' => ['nullable', 'string', 'max:1000'],
            'privacy_accepted' => ['accepted'],
            'newsletter' => ['nullable', 'boolean'],
        ]);

        $services = $this->resolveServices($location, $validated['service_ids']);
        if ($services->isEmpty()) {
            return back()->withErrors(['service_ids' => __('Bitte mindestens eine Leistung wählen.')])->withInput();
        }

        $duration = $this->salonAvailability->combinedDuration($services);
        $startLocal = CarbonImmutable::parse(
            ($validated['slot_date'] ?? $validated['date']).' '.$validated['time'],
            $location->timezone
        );
        $startUtc = $startLocal->utc();

        // Resolve staff member (explicit choice or gap-optimised auto-assign).
        // The member must offer *all* chosen services and be free for the total.
        $staffMemberId = (int) ($validated['staff_member_id'] ?? 0);
        if ($staffMemberId > 0) {
            $staff = StaffMember::where('location_id', $location->id)
                ->where('is_active', true)
                ->findOrFail($staffMemberId);
            if (! $this->salonAvailability->isStaffAvailableForServices($staff, $services, $startUtc, $location)) {
                return back()->withErrors(['time' => __('Dieser Mitarbeiter ist zu diesem Zeitpunkt nicht verfügbar.')])->withInput();
            }
        } else {
            $staff = $this->salonAvailability->firstAvailableStaffForServices($services, $startUtc, $location);
            if ($staff === null) {
                return back()->withErrors(['time' => __('Zu diesem Zeitpunkt ist kein Mitarbeiter verfügbar. Bitte einen anderen Termin wählen.')])->withInput();
            }
        }

        // Der Salon-Pfad ueberspringt die Tischsuche (skip_availability_check),
        // damit gilt die Zeitpruefung des Standorts hier nicht automatisch mit.
        // Ohne diesen Aufruf koennte ein Gast am geschlossenen Feiertag, in einer
        // Sperrzeit oder zwei Minuten vor dem Termin buchen.
        $blockReason = $this->availability->bookingBlockReason(
            $location,
            $startLocal,
            $startUtc,
            $startUtc->addMinutes($duration),
            [],
            // Vorlaufzeit und Buchungshorizont galten hier nie: Die beiden
            // Zweige der Fehlermeldung unten waren toter Code, weil
            // bookingBlockReason sie gar nicht kannte. Ein Termin "in zwei
            // Minuten" ging trotz 60 Minuten Vorlauf durch.
            // Ein Termin zaehlt als eine Person, so greift "Max. Gaeste" einer
            // Sperrzeit auch im Salon.
            ['online' => true, 'party_size' => 1],
        );
        // Manche Salons pflegen nur Arbeitszeiten je Mitarbeiter und gar keine
        // Öffnungszeiten des Standorts. Dort ist "ausserhalb der Öffnungszeiten"
        // kein Ausschlussgrund – sonst waere nach dieser Änderung kein Termin
        // mehr buchbar. Sperrzeiten und Vorlaufzeit gelten trotzdem.
        if ($blockReason === 'outside_opening_hours'
            && ! $location->openingHours()->where('weekday', $startLocal->dayOfWeekIso - 1)->exists()) {
            $blockReason = null;
        }

        if ($blockReason !== null) {
            $meldung = match ($blockReason) {
                'lead_time' => __('Für diesen Termin ist es leider etwas zu kurzfristig – bitte wählen Sie einen späteren Zeitpunkt.'),
                'same_day_closed' => $this->bookingWindow->closedMessage($location),
                'too_far_ahead' => __('Dieser Termin liegt noch zu weit in der Zukunft.'),
                'blackout' => __('Zu diesem Zeitpunkt haben wir leider geschlossen. Bitte wählen Sie einen anderen Tag.'),
                'covers_full' => __('Zu diesem Zeitpunkt sind leider alle Termine vergeben – bitte wählen Sie eine andere Uhrzeit.'),
                'outside_season' => __('An diesem Tag nehmen wir online keine Termine an. Bitte wählen Sie einen anderen Tag.'),
                default => __('Zu dieser Uhrzeit haben wir leider geschlossen. Bitte wählen Sie eine Zeit innerhalb der Öffnungszeiten.'),
            };

            return back()->withErrors(['time' => $meldung])->withInput();
        }

        $needsConfirm = $this->needsEmailConfirmation($location, $validated['email']);

        try {
            $reservation = $this->lifecycle->create($location, [
                'party_size' => 1,
                'start_local' => $startLocal,
                'duration_minutes' => $duration,
                'source' => 'online',
                'service_id' => $services->first()->id, // primary service
                'service_ids' => $services->pluck('id')->all(), // Anzahlungsregeln prüfen alle; create schreibt auch die Zuordnung
                'staff_member_id' => $staff->id,
                'guest_name' => $validated['name'],
                'guest_email' => $validated['email'],
                'guest_phone' => $validated['phone'] ?? null,
                'guest_note' => $validated['note'] ?? null,
                'skip_availability_check' => true,
                'email_confirmation_required' => $needsConfirm,
                'consents' => [
                    'privacy' => true,
                    'newsletter' => (bool) ($validated['newsletter'] ?? false),
                ],
                'ip' => $request->ip(),
            ]);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        if ($needsConfirm && $reservation->guest) {
            $this->guestAuth->sendVerification($reservation->guest, $reservation);
        }

        return redirect()->route('booking.confirmation', [
            'code' => $reservation->code,
            'token' => $reservation->manage_token,
        ])->with('email_confirmation_sent', $needsConfirm)
            ->with('newsletter_signup', $this->newsletters->announcesConfirmationMail($location->tenant, (bool) ($validated['newsletter'] ?? false)));
    }

    public function confirmation(string $code, string $token)
    {
        $reservation = $this->findByCodeAndToken($code, $token);
        $location = $reservation->location()->withoutGlobalScope('tenant')->first();

        return view('public.confirmation', [
            'reservation' => $reservation,
            'location' => $location,
            // Zustellstatus der Mail, die der Gast gerade bekommt. null: Die
            // Seite wartet nicht (abgeschaltet oder keine frische Mail).
            'delivery' => $location !== null ? app(MailDeliveryStatus::class)->forGuest($reservation, $location) : null,
        ]);
    }

    /**
     * Zustellstatus für die Bestätigungsseite, die alle paar Sekunden nachfragt.
     */
    public function mailStatus(string $code, string $token): JsonResponse
    {
        $reservation = $this->findByCodeAndToken($code, $token);
        $location = $reservation->location()->withoutGlobalScope('tenant')->first();
        $delivery = $location !== null ? app(MailDeliveryStatus::class)->forGuest($reservation, $location) : null;

        return response()->json($delivery ?? ['state' => 'none'])
            ->header('Cache-Control', 'no-store');
    }

    public function manage(string $code, string $token)
    {
        $reservation = $this->findByCodeAndToken($code, $token);
        $location = $reservation->location()->withoutGlobalScope('tenant')->first();
        $settings = $location->effectiveSettings();

        $deadline = $reservation->start_at->copy()->subMinutes($settings->cancellation_deadline_minutes);
        $cancellable = $reservation->status->isActive() && now()->lt($deadline);

        $tenant = Tenant::find($reservation->tenant_id);
        $payEnabled = $tenant !== null
            && in_array($reservation->payment_status, ['required', 'pending'], true)
            && $reservation->payment_amount_minor > 0
            && $reservation->status->isActive()
            && app(PaymentProviderManager::class)->isConfigured($tenant);

        return view('public.manage', [
            'reservation' => $reservation,
            'location' => $location,
            'cancellable' => $cancellable,
            'deadline' => $deadline,
            'payEnabled' => $payEnabled,
        ]);
    }

    /**
     * Laeuft gerade wirklich ein Bezahlvorgang?
     *
     * Dieselbe Kulanzfrist wie in ExpireUnpaidReservations: Ein Vorgang, den
     * seit einer Viertelstunde niemand mehr angefasst hat, ist kein laufender
     * Vorgang mehr, sondern ein geschlossener Tab.
     */
    private function hasFreshCheckout(Reservation $reservation): bool
    {
        return PaymentIntent::withoutGlobalScopes()
            ->where('reservation_id', $reservation->id)
            ->where('status', 'pending')
            ->where('updated_at', '>', now()->subMinutes(ExpireUnpaidReservations::CHECKOUT_GRACE_MINUTES))
            ->exists();
    }

    public function cancel(Request $request, string $code, string $token)
    {
        $reservation = $this->findByCodeAndToken($code, $token);
        $location = $reservation->location()->withoutGlobalScope('tenant')->first();
        $settings = $location->effectiveSettings();

        // Der Grund landet in einer varchar(255)-Spalte. Ungeprueft brach die
        // Stornierung auf PostgreSQL mit einem Serverfehler ab - der Gast sah
        // eine Fehlerseite, die Buchung blieb stehen, und der Betrieb hielt
        // einen Tisch fuer jemanden frei, der nicht kommt. Ein laengerer
        // Erklaertext ist dabei der normale Weg dorthin, kein Angriff.
        $validated = $request->validate(['reason' => ['nullable', 'string', 'max:255']]);

        if (! $reservation->status->isActive()) {
            return back()->withErrors(['status' => __('Diese Reservierung kann nicht mehr storniert werden.')]);
        }

        // Payment in flight: the Stripe webhook has not arrived yet.
        // Block cancellation until payment is confirmed or the deadline expires,
        // so we never end up with money received on a cancelled reservation.
        //
        // Massgeblich ist ein FRISCHER Bezahlvorgang, nicht das Feld allein:
        // `payment_status` bleibt auf 'pending' stehen, wenn der Gast den Tab
        // beim Anbieter einfach schliesst. Wer nur das Feld prueft, sperrt die
        // Stornierung fuer immer - dieselbe Kulanzfrist benutzt der
        // Fristablauf.
        if ($reservation->payment_status === 'pending' && $this->hasFreshCheckout($reservation)) {
            return back()->withErrors(['status' => __('Deine Zahlung wird gerade verarbeitet. Bitte warte kurz und versuche es erneut.')]);
        }

        if (now()->gte($reservation->start_at->copy()->subMinutes($settings->cancellation_deadline_minutes))) {
            return back()->withErrors(['status' => __('Die Stornierungsfrist ist abgelaufen. Bitte kontaktieren Sie uns telefonisch.')]);
        }

        $this->lifecycle->transition(
            $reservation,
            ReservationStatus::CancelledByGuest,
            null,
            'guest',
            $validated['reason'] ?? null
        );

        // Within the cancellation deadline → request a deposit refund per policy
        $refund = $this->refunds->requestForReservation($reservation->fresh(), 'guest_cancel');

        return view('public.cancelled', [
            'location' => $location,
            'refund' => $refund,
        ]);
    }

    public function rescheduleShow(string $code, string $token)
    {
        $reservation = $this->findByCodeAndToken($code, $token);
        $location = $reservation->location()->withoutGlobalScope('tenant')->first();
        $tenant = Tenant::find($reservation->tenant_id);
        $settings = $location->effectiveSettings();

        abort_unless($reservation->status->isActive(), 410);
        if (now()->gte($reservation->start_at->copy()->subMinutes($settings->modification_deadline_minutes))) {
            return view('public.reschedule', [
                'reservation' => $reservation, 'location' => $location, 'tenant' => $tenant,
                'tooLate' => true, 'isSalon' => $tenant?->isSalon() ?? false,
                'serviceIds' => [], 'staffId' => 0,
            ]);
        }

        [$dateMin, $dateMax] = $this->calendarBounds($location);

        return view('public.reschedule', [
            'reservation' => $reservation,
            'location' => $location,
            'tenant' => $tenant,
            'settings' => $settings,
            'dateMin' => $dateMin,
            'dateMax' => $dateMax,
            'tooLate' => false,
            'isSalon' => $tenant?->isSalon() ?? false,
            'serviceIds' => $reservation->services->pluck('id')->all(),
            'staffId' => (int) ($reservation->staff_member_id ?? 0),
        ]);
    }

    public function reschedule(Request $request, string $code, string $token)
    {
        $reservation = $this->findByCodeAndToken($code, $token);
        $location = $reservation->location()->withoutGlobalScope('tenant')->first();
        $settings = $location->effectiveSettings();

        abort_unless($reservation->status->isActive(), 410);
        if (now()->gte($reservation->start_at->copy()->subMinutes($settings->modification_deadline_minutes))) {
            return back()->withErrors(['time' => __('Die Umbuchungsfrist ist abgelaufen.')]);
        }

        $isSalon = $location->tenant()->first()?->isSalon() ?? false;

        $rules = [
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
            // Wie beim Buchen: Bei Oeffnungszeiten ueber Mitternacht gehoert
            // "00:30" zum Folgetag. Ohne diese Angabe baut die Umbuchung den
            // Zeitpunkt aus dem Kalendertag und schiebt den Termin 24 Stunden
            // nach vorne - genau der Fehler, der im Buchungsweg schon behoben
            // ist.
            'slot_date' => ['nullable', 'date_format:Y-m-d'],
        ];
        if (! $isSalon) {
            $rules['party_size'] = [
                'required', 'integer',
                'min:'.$settings->min_party_online,
                'max:'.$settings->max_party_online,
            ];
        }

        $range = ['min' => $settings->min_party_online, 'max' => $settings->max_party_online];
        $sizeMessage = __('Online lässt sich die Reservierung auf :min bis :max Personen ändern. Bitte eine Zahl aus der Auswahl wählen oder den Betrieb direkt ansprechen.', $range);
        $validated = $request->validate($rules, [
            'party_size.min' => $sizeMessage,
            'party_size.max' => $sizeMessage,
            'party_size.required' => __('Bitte die Personenzahl wählen.'),
            'party_size.integer' => __('Bitte die Personenzahl aus der Auswahl wählen.'),
        ]);

        $newStartLocal = CarbonImmutable::parse(
            ($validated['slot_date'] ?? $validated['date']).' '.$validated['time'],
            $reservation->timezone
        );
        $newPartySize = $isSalon ? null : (int) $validated['party_size'];

        try {
            $this->lifecycle->reschedule($reservation, $newStartLocal, $newPartySize, null, 'guest');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->route('booking.manage', [
            'code' => $reservation->code, 'token' => $reservation->manage_token,
        ])->with('success', __('Ihr Termin wurde umgebucht.'));
    }

    public function joinWaitlist(Request $request, string $tenantSlug, string $locationSlug)
    {
        [, $location] = $this->resolve($tenantSlug, $locationSlug);

        try {
            return $this->storeWaitlistEntry($request, $location);
        } catch (ValidationException $e) {
            // Das Formular sendet per fetch und folgt keiner Weiterleitung:
            // Ohne JSON-Antwort sähe der Gast nie, woran der Eintrag scheitert.
            if (! $request->wantsJson()) {
                throw $e;
            }

            return response()->json(['message' => Arr::first(Arr::flatten($e->errors())), 'errors' => $e->errors()], 422);
        }
    }

    private function storeWaitlistEntry(Request $request, Location $location)
    {

        if ($request->filled('website')) {
            abort(422);
        }

        $settings = $location->effectiveSettings();

        $validated = $request->validate([
            // after_or_equal fehlte hier. Aus einem Datum in der Vergangenheit
            // wird eine Ablauffrist, die schon vorbei ist: Der Eintrag wird vom
            // naechsten Aufraeumlauf abgeraeumt und nie einem Angebot
            // zugeordnet - der Gast bekommt trotzdem die volle Zusage.
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.CarbonImmutable::now($location->timezone)->toDateString()],
            'time' => ['nullable', 'date_format:H:i'],
            'party_size' => ['required', 'integer', 'min:'.$settings->min_party_online, 'max:'.$settings->max_party_online],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', ContactFieldRules::emailMax()],
            'phone' => ['nullable', 'string', ContactFieldRules::phoneMax()],
            'privacy_accepted' => ['accepted'],
        ]);

        // Das Formular bietet die Warteliste außerhalb der Saison nicht an;
        // eine direkte Anfrage darf sie trotzdem nicht erreichen.
        if (! $this->seasons->isBookable($location, CarbonImmutable::parse($validated['date'], $location->timezone))) {
            throw ValidationException::withMessages(['date' => $this->lifecycle->availabilityMessage('outside_season')]);
        }

        $this->waitlist->createEntry($location, [
            'guest_name' => $validated['name'],
            'guest_email' => $validated['email'],
            'guest_phone' => $validated['phone'] ?? null,
            'party_size' => (int) $validated['party_size'],
            'desired_date' => $validated['date'],
            'desired_time' => $validated['time'] ?? null,
            'source' => 'online',
        ]);

        return view('public.waitlist-joined', ['location' => $location]);
    }

    /**
     * Embeddable JS snippet: injects the booking page as an iframe.
     * Usage: <script src="https://app.example.com/embed/{tenant}/{location}.js" defer></script>
     *        <div id="swayy-widget"></div>
     */
    public function embedScript(string $tenantSlug, string $locationSlug)
    {
        [$tenant, $location] = $this->resolve($tenantSlug, $locationSlug);

        $src = $this->jsString(route('booking.show', [$tenantSlug, $locationSlug]));
        // Salons buchen Termine; der Titel liest sich für Screenreader wie die Buchungsseite.
        $title = $this->jsString(($tenant->isSalon() ? __('Termin buchen') : __('Tisch reservieren')).' – '.$location->name);

        // Die Höhe meldet die Buchungsseite per postMessage. Sie gilt nur von der eigenen Adresse und
        // nur als Zahl; andere Fenster der Website können das iframe so nicht verformen.
        $js = <<<JS
        (function () {
            var container = document.getElementById('swayy-widget') || document.currentScript.parentNode;
            var src = {$src};
            var origin = new URL(src).origin;
            var iframe = document.createElement('iframe');
            iframe.src = src;
            iframe.title = {$title};
            iframe.style.cssText = 'width:100%;min-height:760px;border:0;border-radius:12px;';
            iframe.loading = 'lazy';
            iframe.allow = 'payment';
            container.appendChild(iframe);
            window.addEventListener('message', function (e) {
                var height = e.data && Number(e.data.swayyHeight);
                if (e.origin === origin && height > 0) iframe.style.height = height + 'px';
            });
        })();
        JS;

        return response($js, 200, [
            'Content-Type' => 'application/javascript; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * Popup-button widget: injects a branded button that opens the booking page in a modal overlay.
     * Usage: <script src=".../widget/{tenant}/{location}/popup.js" data-label="Reservieren" data-color="#0f766e" data-float="1" defer></script>
     */
    public function popupScript(string $tenantSlug, string $locationSlug): Response
    {
        [$tenant, $location] = $this->resolve($tenantSlug, $locationSlug);

        $src = $this->jsString(route('booking.show', [$tenantSlug, $locationSlug]));
        $salon = $tenant->isSalon();
        $title = $this->jsString(($salon ? __('Terminbuchung') : __('Reservierung')).' – '.$location->name);
        // Derselbe Knopftext wie im Baukasten unter „Buchungsseite & Widget“ (BookingPageController).
        $defLabel = $this->jsString($salon ? __('Termin buchen') : __('Jetzt reservieren'));
        // Markenfarbe des Betriebs, sonst die Vorgabe aus den Einstellungen.
        $defaultColor = (string) config('swayy.ui.default_brand_color');
        $defColor = $this->jsString($tenant->brand_primary_color ?: $defaultColor);

        $js = <<<JS
(function () {
    var s = document.currentScript;
    var label   = (s && s.dataset.label) || {$defLabel};
    var color   = (s && s.dataset.color) || {$defColor};
    var isFloat = !!(s && s.dataset.float === '1');
    var src     = {$src};
    var ttl     = {$title};

    var css = document.createElement('style');
    css.textContent =
        '.swayy-btn{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;background:var(--swayy-c,{$defaultColor});color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:15px;font-weight:600;cursor:pointer;line-height:1.25;transition:filter .15s;white-space:nowrap}' +
        '.swayy-btn:hover{filter:brightness(1.1)}' +
        '.swayy-btn--float{position:fixed;bottom:24px;right:24px;z-index:9998;box-shadow:0 4px 24px rgba(0,0,0,.22)}' +
        '.swayy-overlay{position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:9999;display:flex;align-items:flex-end;justify-content:center}' +
        '@media(min-width:640px){.swayy-overlay{align-items:center;padding:16px}}' +
        '.swayy-modal{width:100%;max-width:640px;max-height:92dvh;background:#fff;border-radius:16px 16px 0 0;overflow:hidden;display:flex;flex-direction:column}' +
        '@media(min-width:640px){.swayy-modal{border-radius:16px}}' +
        '.swayy-modal-head{display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid #e7e5e4;flex-shrink:0}' +
        '.swayy-modal-title{font-size:14px;font-weight:600;color:#1c1917}' +
        '.swayy-close{border:none;background:none;cursor:pointer;color:#78716c;font-size:18px;line-height:1;padding:4px 8px;border-radius:6px}' +
        '.swayy-close:hover{background:#f5f5f4}' +
        '.swayy-iframe{flex:1;border:none;width:100%;min-height:520px}';
    document.head.appendChild(css);

    var icon = '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';

    // Knopftext, Name des Standorts und Titel kommen als Text ins Dokument der Website, nie als Markup:
    // data-label setzt der Betrieb, den Namen pflegt er in Swayy, und ein Anführungszeichen darin brach
    // vorher das title-Attribut auf. Markup ist nur das feste Symbol.
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'swayy-btn' + (isFloat ? ' swayy-btn--float' : '');
    btn.style.setProperty('--swayy-c', color);
    btn.innerHTML = icon;
    btn.appendChild(document.createTextNode(label));
    var origin = new URL(src).origin;

    function mountBtn() {
        if (isFloat) { document.body.appendChild(btn); }
        else if (s && s.parentNode) { s.parentNode.insertBefore(btn, s.nextSibling); }
        else { document.body.appendChild(btn); }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', mountBtn);
    } else {
        mountBtn();
    }

    btn.addEventListener('click', function () {
        var overlay = document.createElement('div');
        overlay.className = 'swayy-overlay';
        var modal = document.createElement('div');
        modal.className = 'swayy-modal';
        var head = document.createElement('div');
        head.className = 'swayy-modal-head';
        var heading = document.createElement('span');
        heading.className = 'swayy-modal-title';
        heading.textContent = label;
        var close = document.createElement('button');
        close.className = 'swayy-close';
        close.type = 'button';
        close.setAttribute('aria-label', 'Schließen');
        close.textContent = '×';
        head.appendChild(heading);
        head.appendChild(close);
        var iframe = document.createElement('iframe');
        iframe.className = 'swayy-iframe';
        iframe.src = src;
        iframe.title = ttl;
        iframe.allow = 'payment';
        iframe.loading = 'lazy';
        modal.appendChild(head);
        modal.appendChild(iframe);
        overlay.appendChild(modal);
        document.body.appendChild(overlay);
        document.body.style.overflow = 'hidden';

        // Die Höhe gilt nur von der eigenen Buchungsseite und nur als Zahl.
        function onMessage(e) {
            var height = e.data && Number(e.data.swayyHeight);
            if (e.origin === origin && height > 0) iframe.style.minHeight = (height + 20) + 'px';
        }
        function closeModal() {
            document.body.removeChild(overlay);
            document.body.style.overflow = '';
            document.removeEventListener('keydown', onEsc);
            window.removeEventListener('message', onMessage);
        }
        function onEsc(e) { if (e.key === 'Escape') closeModal(); }

        close.addEventListener('click', closeModal);
        overlay.addEventListener('click', function (e) { if (e.target === overlay) closeModal(); });
        document.addEventListener('keydown', onEsc);
        window.addEventListener('message', onMessage);
    });
})();
JS;

        return response($js, 200, [
            'Content-Type' => 'application/javascript; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /** Single-location shortcut: /embed/{tenant}.js */
    public function embedScriptSingle(string $tenantSlug): Response
    {
        [$tenantSlug, $locationSlug] = $this->resolveSingleLocation($tenantSlug);

        return $this->embedScript($tenantSlug, $locationSlug);
    }

    /** Single-location shortcut: /widget/{tenant}/popup.js */
    public function popupScriptSingle(string $tenantSlug): Response
    {
        [$tenantSlug, $locationSlug] = $this->resolveSingleLocation($tenantSlug);

        return $this->popupScript($tenantSlug, $locationSlug);
    }

    /** Resolves the best bookable location for a tenant-slug-only URL.
     *  Priority: location with same slug as tenant → sole bookable location → 404. */
    private function resolveSingleLocation(string $tenantSlug): array
    {
        $tenant = Tenant::where('slug', $tenantSlug)->where('status', 'active')->firstOrFail();

        $base = Location::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->where('is_active', true)
            ->where('online_booking_enabled', true);

        // sole() wirft bei mehreren Treffern eine Ausnahme, die als 500 endet -
        // nicht als 404. Betroffen waren genau die Adressen, die ein Betrieb
        // auf seiner eigenen Website einbindet: Waechst er von einem auf zwei
        // Standorte, lieferte das eingebundene Skript ab sofort einen
        // Serverfehler, und der Reservierungsknopf verschwand von der Seite.
        $location = (clone $base)->where('slug', $tenantSlug)->first();

        if ($location === null) {
            $bookable = $base->get();
            abort_unless($bookable->count() === 1, 404);
            $location = $bookable->first();
        }

        return [$tenant->slug, $location->slug];
    }

    /**
     * @return array{0: Tenant, 1: Location}
     */
    private function resolve(string $tenantSlug, string $locationSlug): array
    {
        $tenant = Tenant::where('slug', $tenantSlug)->where('status', 'active')->firstOrFail();

        $location = Location::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->where('slug', $locationSlug)
            ->where('is_active', true)
            ->where('online_booking_enabled', true)
            ->firstOrFail();

        return [$tenant, $location];
    }

    private function jsString(string $value): string
    {
        return json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    private function findByCodeAndToken(string $code, string $token): Reservation
    {
        $reservation = Reservation::withoutGlobalScope('tenant')
            ->where('code', $code)
            ->firstOrFail();

        if (! hash_equals($reservation->manage_token, $token)) {
            abort(404);
        }

        return $reservation;
    }
}
