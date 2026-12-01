<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Mail\Layout\GuestText;
use App\Mail\Layout\MailFrameFactory;
use App\Models\BlackoutPeriod;
use App\Models\Location;
use App\Models\Refund;
use App\Models\Reservation;
use App\Models\ReservationStatusHistory;
use App\Models\RestaurantTable;
use App\Models\Service;
use App\Models\StaffMember;
use App\Models\User;
use App\Services\Mail\MailDeliveryLog;
use App\Support\NewsletterSignup;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class ReservationLifecycleService
{
    public function __construct(
        private readonly ReservationAvailabilityService $availability,
        private readonly SalonAvailabilityService $salonAvailability,
        private readonly TableAssignmentService $tableAssignment,
        private readonly GuestProfileService $guests,
        private readonly PaymentRequirementService $payments,
        private readonly NoShowRiskService $noShowRisk,
        private readonly NotificationTemplateRenderer $templates,
        private readonly WebhookDispatchService $webhooks,
        private readonly AuditLogger $audit,
        private readonly GuestMailSender $mailSender,
        private readonly TableHolds $holds,
        private readonly MailDeliveryLog $deliveryLog,
        private readonly OnlineBookingWindow $bookingWindow,
    ) {}

    /**
     * Create a reservation with availability re-check, automatic table
     * assignment, guest profile linking, deposit rules, history, audit,
     * webhook and confirmation mail.
     *
     * @param array{
     *     party_size: int, start_local: CarbonImmutable, source: string,
     *     guest_name: string, guest_email?: ?string, guest_phone?: ?string,
     *     guest_note?: ?string, allergy_note?: ?string, internal_note?: ?string,
     *     occasion?: ?string, room_id?: ?int, table_ids?: array<int>,
     *     consents?: array<string,bool>, ip?: ?string, event_id?: ?int,
     *     skip_availability_check?: bool, duration_minutes?: ?int,
     *     service_id?: ?int, service_ids?: array<int>, staff_member_id?: ?int,
     *     ad_hoc?: bool, allow_staff_conflict?: bool, hold_token?: ?string,
     * } $data
     */
    public function create(Location $location, array $data, ?User $actor = null): Reservation
    {
        $online = $data['source'] === 'online';
        $settings = $location->effectiveSettings();
        $startLocal = $data['start_local'];
        // Int erzwingen: Die "integer"-Regel der Validierung prüft nur, sie
        // castet nicht. Eine Dauer aus dem Formular käme sonst als String in
        // addMinutes() und bricht unter strengem Carbon-Typ mit TypeError ab.
        $duration = (int) ($data['duration_minutes'] ?? $settings->durationFor($data['party_size']));
        $startUtc = $startLocal->utc();
        $endUtc = $startUtc->addMinutes($duration);

        return DB::transaction(function () use ($location, $data, $actor, $online, $settings, $startLocal, $startUtc, $endUtc, $duration) {
            $tableIds = $data['table_ids'] ?? [];

            // Bucht das Team im Adminbereich, nennt die Ablehnung die genaue
            // Sperrzeit. Online-Buchungen und die API ohne angemeldete Person
            // bekommen die Gast-Formulierung, ohne internen Grund.
            $forTeam = $actor !== null && ! $online;

            // Die Sperre steht bewusst VOR der Ausnahme: Der Salon-Pfad
            // ueberspringt zwar die Tischsuche, braucht aber dieselbe
            // Serialisierung – sonst pruefen zwei gleichzeitige Anfragen beide
            // "frei" und belegen dieselbe Person doppelt.
            // Der Schluessel haengt am Betriebstag, nicht am Startzeitpunkt:
            // ueberlappende Buchungen starten selten sekundengleich.
            $this->lockSlot($location, $startLocal);

            // Belegungen "ab jetzt" (Walk-in, Gast von der Warteliste
            // uebernehmen) entstehen an der Uhr, nicht am Slot-Raster. Ohne
            // dieses Kennzeichen scheitern sie an der Rasterpruefung, egal wie
            // weit der Betrieb geoeffnet hat.
            $adHoc = (bool) ($data['ad_hoc'] ?? false);

            // Salon: die Person selbst pruefen, und zwar HIER, unter der
            // Sperre. Aufrufer pruefen vorher und rufen dann mit
            // skip_availability_check auf - dann sagt die Sperre zwar, wer
            // zuerst schreibt, aber beide Anfragen beruhen auf demselben
            // veralteten "ist frei". Zwei Gaeste auf denselben Termin bei
            // derselben Stylistin kamen so beide durch.
            // Nicht ueber skip_availability_check: Das setzen Aufrufer, die
            // vorher selbst geprueft haben - genau die sollen hier NOCHMAL
            // geprueft werden. Das ausdrueckliche Ueberbuchen haengt an einer
            // eigenen Berechtigung und braucht darum ein eigenes Kennzeichen;
            // ohne das war der Weg fuer Salons tot.
            // Die zugewiesene Person wird unter einer geteilten Sperre gelesen,
            // auch beim ausdruecklichen Ueberbuchen (lockAssignedStaff).
            $staff = $this->lockAssignedStaff($location, $data);
            if ($staff !== null && ! ($data['allow_staff_conflict'] ?? false)
                && ! $this->salonAvailability->canStaffTake($staff, $duration, $startUtc, $location)) {
                throw ValidationException::withMessages([
                    'start_at' => __('Dieser Zeitpunkt ist leider gerade vergeben – bitte wählen Sie eine andere Zeit.'),
                ]);
            }

            if (! ($data['skip_availability_check'] ?? false)) {
                if ($tableIds === []) {
                    $check = $this->availability->checkExact($location, $startLocal, $data['party_size'], [
                        // Ohne die Dauer rechnet checkExact mit der Standarddauer
                        // und prueft ein zu kurzes Fenster – der zugeteilte Tisch
                        // waere im hinteren Teil womoeglich schon vergeben.
                        'duration' => $duration,
                        'online' => $online,
                        'room_id' => $data['room_id'] ?? null,
                        'ad_hoc' => $adHoc,
                        // Die eigenen gehaltenen Tische des Gastes zählen für ihn als frei.
                        'hold_token' => $data['hold_token'] ?? null,
                    ]);
                    if (! $check['available']) {
                        throw ValidationException::withMessages([
                            'start_at' => $forTeam
                                ? $this->teamBlockMessage((string) $check['reason'], $location, $startUtc, $endUtc)
                                : $this->availabilityMessage($check['reason'], $location),
                        ]);
                    }
                    $tableIds = $check['table_ids'];
                } else {
                    // Manually chosen tables: even here the slot must respect
                    // opening/special hours and blackouts — otherwise a picked
                    // table would let staff/guests book a closed day or a
                    // blacked-out time. Overbooking still goes via the
                    // skip_availability_check flag (permission-gated upstream).
                    $blockReason = $this->availability->bookingBlockReason($location, $startLocal, $startUtc, $endUtc, $tableIds, [
                        'ad_hoc' => $adHoc,
                        'online' => $online,
                        'party_size' => $data['party_size'],
                    ]);
                    if ($blockReason !== null) {
                        throw ValidationException::withMessages([
                            'start_at' => $forTeam
                                ? $this->teamBlockMessage($blockReason, $location, $startUtc, $endUtc, $tableIds)
                                : $this->availabilityMessage($blockReason, $location),
                        ]);
                    }

                    // Conflict check; overbooking requires permission upstream.
                    // Mit Pufferzeit wie in der automatischen Zuteilung: Ohne
                    // sie belegt ein gewaehlter Tisch die Minute, in der der
                    // vorige Gast noch abraeumt.
                    $puffer = (int) $settings->buffer_minutes;
                    $busy = $this->tableAssignment->busyTableIds(
                        $location,
                        $startUtc->subMinutes($puffer),
                        $endUtc->addMinutes($puffer),
                        null
                    );
                    // Auf der Buchungsseite zählen auch Tische, die andere Gäste gerade halten.
                    if ($online && $settings->table_hold_enabled) {
                        $busy = array_merge($busy, $this->holds->heldTableIds(
                            $location,
                            $startUtc->subMinutes($puffer),
                            $endUtc->addMinutes($puffer),
                            $data['hold_token'] ?? null,
                        ));
                    }
                    $conflicts = array_intersect($tableIds, $busy);
                    if ($conflicts !== []) {
                        throw ValidationException::withMessages([
                            'table_ids' => $forTeam
                                ? __('Mindestens ein gewählter Tisch ist in diesem Zeitraum bereits belegt.')
                                : $this->tableGoneMessage($location, false),
                        ]);
                    }
                }
            }

            // Salon: Die gebuchten Leistungen werden hier, unter der Transaktion, gelesen und gesperrt.
            $bookedServices = $this->lockBookedServices($location, $data);

            // Guest profile (skip for anonymous walk-ins)
            $guest = null;
            if (! empty($data['guest_email']) || ! empty($data['guest_phone'])) {
                $guest = $this->guests->findOrCreate($location->tenant, [
                    'name' => $data['guest_name'],
                    'email' => $data['guest_email'] ?? null,
                    'phone' => $data['guest_phone'] ?? null,
                    'allergies' => $data['allergy_note'] ?? null,
                    'source' => $online ? 'online_booking' : $data['source'],
                ]);

                $newsletterText = $online
                    ? NewsletterSignup::consentText($location->tenant, $location->tenant->isSalon() ? NewsletterSignup::FORM_SALON : NewsletterSignup::FORM_RESTAURANT)
                    : null;
                $this->guests->recordBookingConsents($guest, $location->tenant, $data['consents'] ?? [], $online ? 'booking_widget' : 'staff', $data['ip'] ?? null, $newsletterText);
            }

            // Initial status
            $emailConfirm = $data['email_confirmation_required'] ?? false;
            $status = ReservationStatus::Confirmed;
            if ($data['source'] === 'walk_in') {
                $status = ReservationStatus::Seated;
            } elseif ($online && $settings->freigabeVonHand()) {
                $status = ReservationStatus::Requested;
            }
            // Die Buchung wartet auf den Klick in der Bestätigungsmail. Erst
            // der Klick macht daraus eine Anfrage (Freigabe von Hand) oder eine
            // bestätigte Reservierung, siehe GuestPortalController::verify().
            // Der Tisch bleibt so lange gehalten.
            if ($emailConfirm) {
                $status = ReservationStatus::PendingConfirmation;
            }

            // Deposit / no-show protection
            $paymentStatus = 'not_required';
            $paymentAmount = null;
            $paymentDueAt = null;
            // Salon: the booked services decide too – service_ids carries the
            // whole combination, service_id only the primary one.
            $serviceIds = $data['service_ids'] ?? array_filter([$data['service_id'] ?? null]);
            $rule = $this->payments->requirementFor(
                $location,
                $startLocal,
                $data['party_size'],
                $data['event_id'] ?? null,
                $data['room_id'] ?? null,
                array_values(array_map('intval', $serviceIds)),
            );
            // Eine Regel ueber 0 Euro ist anlegbar (Betrag pro Person und
            // Grundbetrag duerfen beide 0 sein). Sie darf keine Buchung
            // aufhalten: Der Gast bekaeme eine Aufforderung ueber 0,00 EUR und
            // einen Bezahlvorgang, den kein Anbieter annimmt.
            if ($rule !== null && $online && $rule->amountFor($data['party_size']) > 0) {
                $paymentStatus = 'required';
                $paymentAmount = $rule->amountFor($data['party_size']);
                // Die Frist erst starten, wenn der Gast von ihr erfahren kann.
                // Verlangt der Standort eine Bestätigung der Adresse, wird die
                // Zahlungsaufforderung bis zum Klick zurückgehalten – eine ab
                // jetzt laufende Stunde wäre abgelaufen, bevor die Mail
                // überhaupt gelesen wurde. GuestPortalController::verify()
                // setzt sie beim Bestätigen.
                $paymentDueAt = $emailConfirm
                    ? null
                    : now()->addMinutes($rule->payment_deadline_minutes);
                if ($rule->type !== 'card_guarantee') {
                    $status = ReservationStatus::PaymentPending;
                }
            }

            $reservation = Reservation::create([
                'tenant_id' => $location->tenant_id,
                'location_id' => $location->id,
                'guest_id' => $guest?->id,
                'event_id' => $data['event_id'] ?? null,
                'party_size' => $data['party_size'],
                'reservation_date' => $startLocal->toDateString(),
                'start_at' => $startUtc,
                'end_at' => $endUtc,
                'timezone' => $location->timezone,
                'status' => $status,
                'source' => $data['source'],
                'table_chosen_by_guest' => $data['table_chosen_by_guest'] ?? false,
                'occasion' => $data['occasion'] ?? null,
                'guest_name_snapshot' => $data['guest_name'],
                'guest_email_snapshot' => $data['guest_email'] ?? null,
                'guest_phone_snapshot' => $data['guest_phone'] ?? null,
                'guest_note' => $data['guest_note'] ?? null,
                'allergy_note' => $data['allergy_note'] ?? null,
                'internal_note' => $data['internal_note'] ?? null,
                'service_id' => $data['service_id'] ?? null,
                'staff_member_id' => $data['staff_member_id'] ?? null,
                'payment_status' => $paymentStatus,
                'payment_amount_minor' => $paymentAmount,
                'currency' => $paymentAmount !== null ? $location->currency : null,
                'payment_due_at' => $paymentDueAt,
                'deposit_rule_id' => $rule?->id,
                'confirmed_at' => $status === ReservationStatus::Confirmed ? now() : null,
                'seated_at' => $status === ReservationStatus::Seated ? now() : null,
                'no_show_risk' => $this->noShowRisk->score($guest, $data['party_size']),
                'created_by' => $actor?->id,
            ]);

            if ($tableIds !== []) {
                $this->lockChosenTables($location, $tableIds, match (true) {
                    $forTeam => $this->teamTableGoneMessage(),
                    (bool) ($data['table_chosen_by_guest'] ?? false) => $this->tableGoneMessage($location, true),
                    default => $this->availabilityMessage('no_table'),
                });
                $reservation->tables()->sync($tableIds);
            }

            // Gebucht: Das Halten ist erfüllt und gibt seine Tische frei.
            if ($online) {
                $this->holds->release($location, $data['hold_token'] ?? null);
            }

            // Mehrere Leistungen: Reihenfolge und Werte zum Zeitpunkt der Buchung stehen mit dem Termin fest, solange die
            // Leistungen gesperrt sind. Diese Stelle schreibt die Zuordnung allein.
            $composition = collect($data['service_ids'] ?? [])->map(fn ($id) => (int) $id)->filter()->unique()->values();
            if ($composition->isNotEmpty()) {
                $reservation->services()->sync($composition->mapWithKeys(fn (int $id, int $position) => [
                    $id => [
                        'sort_order' => $position,
                        'duration_minutes' => $bookedServices[$id]->duration_minutes,
                        'price_minor' => $bookedServices[$id]->price_minor,
                    ],
                ])->all());
            }

            ReservationStatusHistory::create([
                'tenant_id' => $location->tenant_id,
                'reservation_id' => $reservation->id,
                'from_status' => null,
                'to_status' => $status->value,
                'user_id' => $actor?->id,
                'actor' => $actor ? 'user' : ($online ? 'guest' : 'system'),
            ]);

            $this->audit->log('reservation.created', $reservation, null, [
                'code' => $reservation->code,
                'status' => $status->value,
                'party_size' => $reservation->party_size,
                'start_at' => $startUtc->toIso8601String(),
            ], null, $actor, $location->tenant_id);

            DB::afterCommit(function () use ($reservation, $location, $status, $emailConfirm) {
                $this->webhooks->dispatch($location->tenant, 'reservation.created', $this->webhookPayload($reservation));
                // When email confirmation is required, the caller sends the
                // verification mail instead of the normal confirmation mail.
                if ($reservation->guest_email_snapshot && ! $emailConfirm) {
                    // Anzahlungspflichtige Buchungen brauchen die Aufforderung
                    // per Mail. Ohne sie hat der Gast den Zahlungslink nur auf
                    // der Bestätigungsseite - schließt er den Tab, verliert
                    // er den Tisch, ohne je erfahren zu haben, warum.
                    $templateKey = match ($status) {
                        ReservationStatus::PaymentPending => 'payment_pending',
                        ReservationStatus::Requested => 'reservation_requested',
                        default => 'reservation_confirmed',
                    };
                    if (in_array($status, [ReservationStatus::Confirmed, ReservationStatus::Requested, ReservationStatus::PaymentPending], true)) {
                        $this->sendGuestMail($reservation, $templateKey);
                    }
                }
                // Wartet die Buchung noch auf den Klick des Gastes, ist sie
                // noch keine Anfrage. Das Team erfährt davon, sobald die
                // Adresse bestätigt ist (GuestPortalController::verify()).
                if (! $emailConfirm) {
                    $this->sendOwnerNotification($reservation, $location);
                }
            });

            return $reservation;
        });
    }

    /**
     * Validated status transition with history, side effects, audit, webhooks.
     */
    public function transition(
        Reservation $reservation,
        ReservationStatus $to,
        ?User $actor = null,
        string $actorType = 'user',
        ?string $reason = null,
        ?string $note = null,
        ?CarbonInterface $seatedAt = null,
        bool $allowConflict = false,
        bool $notifyGuest = true,
    ): Reservation {
        if (! $reservation->status->canTransitionTo($to)) {
            throw ValidationException::withMessages([
                'status' => __('Statuswechsel von :from nach :to ist nicht erlaubt.', [
                    'from' => $reservation->status->value, 'to' => $to->value,
                ]),
            ]);
        }

        return DB::transaction(function () use ($reservation, $to, $actor, $actorType, $reason, $note, $seatedAt, $allowConflict, $notifyGuest) {
            // Der Ausgangsstatus wird INNERHALB der Transaktion unter Sperre
            // frisch gelesen. Vorher stammte er aus dem uebergebenen Objekt und
            // war womoeglich Minuten alt: Der Fristablauf las "wartet auf
            // Zahlung", waehrend der Zahlungseingang die Buchung bereits
            // bestaetigt hatte, und schrieb sie danach auf "verfallen" - Geld
            // beim Betrieb, kein Tisch beim Gast.
            $gesperrt = Reservation::withoutGlobalScopes()->lockForUpdate()->find($reservation->id);
            $from = $gesperrt?->status ?? $reservation->status;
            $reservation->setAttribute('status', $from);

            if (! $from->canTransitionTo($to)) {
                throw ValidationException::withMessages([
                    'status' => __('Statuswechsel von :from nach :to ist nicht erlaubt.', [
                        'from' => $from->value, 'to' => $to->value,
                    ]),
                ]);
            }

            // Wieder freigeben (storniert, abgelehnt oder vom Gast abgesagt ->
            // bestaetigt): nur durch das Team. Fuer Gast, System und Schnittstelle
            // bleibt es beim Verbot von frueher - ein spaeter Zahlungseingang oder
            // ein erneuter Aufruf darf keine beendete Buchung wiederbeleben.
            $reopen = $from->isReopenable() && $to === ReservationStatus::Confirmed;
            if ($reopen && $actorType !== 'user') {
                throw ValidationException::withMessages([
                    'status' => __('Statuswechsel von :from nach :to ist nicht erlaubt.', [
                        'from' => $from->value, 'to' => $to->value,
                    ]),
                ]);
            }
            // Prueft Platz und Anzahlung und liefert die Tische, die die Buchung
            // danach haelt. Wirft eine verstaendliche Meldung, wenn sie nicht
            // mehr passt - dann bleibt der Status, wie er ist.
            $reopenTables = $reopen ? $this->claimForReopen($reservation, $allowConflict) : null;

            $updates = ['status' => $to];

            match ($to) {
                ReservationStatus::Confirmed => $updates['confirmed_at'] = now(),
                // Actual check-in time: an explicitly chosen time (staff may
                // correct it in the check-in dialog) wins over an earlier
                // seated_at, which wins over "now".
                ReservationStatus::Seated, ReservationStatus::PartiallyArrived => $updates['seated_at'] = $seatedAt ?? $gesperrt?->seated_at ?? $reservation->seated_at ?? now(),
                ReservationStatus::Completed => $updates['departed_at'] = now(),
                ReservationStatus::CancelledByGuest,
                ReservationStatus::CancelledByRestaurant,
                ReservationStatus::Rejected => $updates['cancelled_at'] = now(),
                default => null,
            };

            // Zurueck aus 'seated': Der Check-in war ein Fehlklick, also faellt
            // auch der Zeitstempel wieder weg - sonst steht die Buchung
            // dauerhaft als "war da" im Verlauf.
            if ($from === ReservationStatus::Seated && $to !== ReservationStatus::Completed) {
                $updates['seated_at'] = null;
            }

            // Wieder freigegeben: Der Stornozeitpunkt gilt nicht mehr.
            if ($reopen) {
                $updates['cancelled_at'] = null;
            }

            // When an admin manually confirms a reservation that previously
            // failed payment (e.g. waived fee, collected offline), clear the
            // failed payment status so the record isn't perpetually misleading.
            //
            // 'required' gehoert genauso dazu: Bestaetigt der Betrieb
            // telefonisch und erlaesst die Anzahlung oder kassiert bar, blieb
            // die Forderung sonst stehen - der Gast sah in seiner Ansicht
            // weiter "Jetzt bezahlen" und konnte Geld ueberweisen, das der
            // Betrieb danach wieder zurueckbuchen muss. 'pending' bleibt
            // unangetastet: Dort laeuft gerade ein Vorgang.
            // Aus der gesperrten Zeile lesen, nicht aus dem uebergebenen Modell:
            // Kommt die Zahlung waehrenddessen an, stuende dort noch 'required',
            // und das Bestaetigen loeschte den Nachweis einer Anzahlung, die
            // tatsaechlich gezahlt wurde.
            $zahlungsstand = $gesperrt?->payment_status ?? $reservation->payment_status;

            if ($to === ReservationStatus::Confirmed
                && in_array($zahlungsstand, ['failed', 'required'], true)) {
                $updates['payment_status'] = 'not_required';
                $updates['payment_due_at'] = null;
            }

            $reservation->update($updates);

            if ($reopenTables !== null) {
                $this->lockChosenTables($reservation->location()->withoutGlobalScope('tenant')->firstOrFail(), $reopenTables, $this->teamTableGoneMessage());
                $reservation->tables()->sync($reopenTables);
            }

            ReservationStatusHistory::create([
                'tenant_id' => $reservation->tenant_id,
                'reservation_id' => $reservation->id,
                'from_status' => $from->value,
                'to_status' => $to->value,
                'user_id' => $actor?->id,
                'actor' => $actorType,
                'reason' => $reason,
                'note' => $note,
            ]);

            // Guest statistics
            $guest = $reservation->guest;
            if ($guest !== null) {
                // Korrektur NoShow -> Completed: Der Gast kam doch. Ohne diese
                // Ruecknahme traegt das Profil dauerhaft einen No-Show zu viel,
                // mit dem No-Show-Risiko und Stammgast-Erkennung weiterrechnen.
                if ($from === ReservationStatus::NoShow
                    && $to === ReservationStatus::Completed
                    && $guest->no_show_count > 0) {
                    $guest->decrement('no_show_count');
                }

                // Dasselbe fuer "Gast hat doch nicht abgesagt": Die Absage wurde
                // mitgezaehlt (siehe unten) und faellt mit der Freigabe wieder weg.
                if ($reopen
                    && $from === ReservationStatus::CancelledByGuest
                    && $guest->cancellation_count > 0) {
                    $guest->decrement('cancellation_count');
                }

                match ($to) {
                    ReservationStatus::Completed => $this->guests->registerVisit($guest, $reservation->party_size),
                    ReservationStatus::NoShow => $guest->increment('no_show_count'),
                    ReservationStatus::CancelledByGuest => $guest->increment('cancellation_count'),
                    default => null,
                };
            }

            $this->audit->log('reservation.status_changed', $reservation, ['status' => $from->value], ['status' => $to->value], ['reason' => $reason], $actor, $reservation->tenant_id);

            $webhookEvent = match ($to) {
                ReservationStatus::Confirmed => 'reservation.confirmed',
                ReservationStatus::CancelledByGuest, ReservationStatus::CancelledByRestaurant => 'reservation.cancelled',
                ReservationStatus::NoShow => 'reservation.no_show',
                ReservationStatus::Seated => 'reservation.seated',
                ReservationStatus::Completed => 'reservation.completed',
                default => 'reservation.updated',
            };

            $tenant = $reservation->tenant()->first();

            DB::afterCommit(function () use ($reservation, $tenant, $webhookEvent, $to, $notifyGuest) {
                if ($tenant !== null) {
                    $this->webhooks->dispatch($tenant, $webhookEvent, $this->webhookPayload($reservation));
                }

                if ($reservation->guest_email_snapshot && $notifyGuest) {
                    $templateKey = match ($to) {
                        ReservationStatus::Confirmed => 'reservation_confirmed',
                        ReservationStatus::CancelledByGuest, ReservationStatus::CancelledByRestaurant => 'reservation_cancelled',
                        ReservationStatus::Rejected => 'reservation_rejected',
                        default => null,
                    };
                    if ($templateKey !== null) {
                        $this->sendGuestMail($reservation, $templateKey);
                    }
                }
            });

            return $reservation->refresh();
        });
    }

    /**
     * Move a reservation to different tables (drag & drop / table swap).
     *
     * @param  array<int>  $tableIds
     */
    public function reassignTables(Reservation $reservation, array $tableIds, ?User $actor = null, bool $allowConflict = false): void
    {
        $location = $reservation->location()->withoutGlobalScope('tenant')->first();

        // Nur Tische DIESES Standorts. Es gibt keine Standortbedingung auf der
        // Verknuepfungstabelle, und die Kollisionspruefung unten kann einen
        // fremden Tisch nie sehen - sie fragt die Belegung des eigenen
        // Standorts ab. Ohne diese Zeile liesse sich hier ein Tisch eintragen,
        // den es an diesem Standort nicht gibt.
        $fremde = array_diff(
            $tableIds,
            $location->tables()->whereIn('id', $tableIds)->pluck('id')->map('intval')->all()
        );
        if ($fremde !== []) {
            throw ValidationException::withMessages([
                'table_ids' => __('Mindestens ein Tisch gehört nicht zu diesem Standort.'),
            ]);
        }

        // Pruefen und Schreiben unter derselben Sperre wie Neuanlage und
        // Umbuchung. Ohne sie sehen zwei gleichzeitige Tischwechsel denselben
        // freien Tisch und tragen ihn beide ein.
        [$old, $conflicts] = DB::transaction(function () use ($reservation, $location, $tableIds, $allowConflict, $actor) {
            $this->lockSlot($location, CarbonImmutable::parse($reservation->localStart()));

            // Mit Pufferzeit, wie die automatische Zuteilung. Ohne sie stossen
            // zwei Buchungen auf die Minute aneinander, waehrend die Automatik
            // denselben Tisch gesperrt haette - der Tisch ist beim Eintreffen
            // des zweiten Gastes noch nicht abgeraeumt.
            $puffer = (int) $location->effectiveSettings()->buffer_minutes;
            $busy = $this->tableAssignment->busyTableIds(
                $location,
                CarbonImmutable::parse($reservation->start_at)->subMinutes($puffer),
                CarbonImmutable::parse($reservation->end_at)->addMinutes($puffer),
                $reservation->id
            );

            $conflicts = array_intersect($tableIds, $busy);
            if ($conflicts !== [] && ! $allowConflict) {
                throw ValidationException::withMessages([
                    'table_ids' => __('Tisch ist in diesem Zeitraum bereits belegt.'),
                ]);
            }

            $old = $reservation->tables()->pluck('restaurant_tables.id')->all();
            $this->lockChosenTables($location, $tableIds, $this->teamTableGoneMessage());
            $reservation->tables()->sync($tableIds);

            $this->audit->log(
                $conflicts !== [] ? 'reservation.tables_overbooked' : 'reservation.tables_changed',
                $reservation,
                ['table_ids' => $old],
                ['table_ids' => $tableIds],
                null,
                $actor,
                $reservation->tenant_id
            );

            return [$old, $conflicts];
        });

        // Counter-proposal: the staff changed a table the guest had picked
        // themselves. Inform the guest about the new table and drop the
        // "guest wish" flag (it's now a staff assignment).
        $oldSorted = array_map('intval', $old);
        $newSorted = array_map('intval', $tableIds);
        sort($oldSorted);
        sort($newSorted);
        $changed = $oldSorted !== $newSorted;

        if ($reservation->table_chosen_by_guest && $changed && $reservation->guest_email_snapshot) {
            $newNames = RestaurantTable::withoutGlobalScope('tenant')
                ->whereIn('id', $tableIds)->pluck('name')->implode(', ');
            $tenant = $reservation->tenant()->first();
            $du = $location->effectiveSettings()->du();

            $vars = [
                'name' => GuestText::inline($reservation->guest_name_snapshot),
                'date' => $reservation->localStart()->format('d.m.Y'),
                'time' => $reservation->localStart()->format('H:i'),
                'tables' => $newNames ?: '—',
                'loc' => $location->name,
                'code' => $reservation->code,
            ];

            $subject = $du
                ? __('Tischänderung zu deiner Reservierung :code – :loc', $vars)
                : __('Tischänderung zu Ihrer Reservierung :code – :loc', $vars);

            $this->deliveryLog->queue(Mail::to($reservation->guest_email_snapshot, $reservation->guest_name_snapshot), $this->mailSender->toGuest(
                $subject,
                $du
                    ? __("Hallo :name,\n\nwir haben dir einen anderen Tisch zugewiesen, damit alles gut passt. Sonst bleibt deine Reservierung, wie sie ist.\n\nDatum: :date\nUhrzeit: :time Uhr\nTisch: :tables\nReservierungsnummer: :code\n\nBei Fragen melde dich gern.\n:loc", $vars)
                    : __("Hallo :name,\n\nwir haben Ihnen einen anderen Tisch zugewiesen, damit alles gut passt. Sonst bleibt Ihre Reservierung, wie sie ist.\n\nDatum: :date\nUhrzeit: :time Uhr\nTisch: :tables\nReservierungsnummer: :code\n\nBei Fragen melden Sie sich gern.\n:loc", $vars),
                $tenant,
                $location,
                $reservation,
                'reservation_table_changed',
            ), [
                'tenant_id' => $reservation->tenant_id,
                'location_id' => $reservation->location_id,
                'reservation_id' => $reservation->id,
                'template_key' => 'reservation_table_changed',
                'recipient' => $reservation->guest_email_snapshot,
                'subject' => $subject,
            ]);

            $reservation->update(['table_chosen_by_guest' => false]);
        }
    }

    /**
     * Move a reservation to a new start time (guest/staff reschedule). Keeps the
     * duration, re-checks availability (tables for restaurants, staff for salons)
     * and reassigns tables when needed.
     */
    public function reschedule(Reservation $reservation, CarbonImmutable $newStartLocal, ?int $newPartySize = null, ?User $actor = null, string $actorType = 'guest', bool $notifyGuest = true): Reservation
    {
        $location = $reservation->location()->withoutGlobalScope('tenant')->first();
        $partySize = $newPartySize ?? $reservation->party_size;
        $duration = (int) $reservation->start_at->diffInMinutes($reservation->end_at);
        $startUtc = $newStartLocal->utc();
        $endUtc = $startUtc->addMinutes($duration);

        // Umbuchen muss dieselben Zeitgrenzen einhalten wie die Neuanlage:
        // Vorlauf, Annahmeschluss und Vorausbuchungsgrenze. Der Vorlauf deckt
        // zugleich die Vergangenheit ab (bei Vorlauf 0 wird er zu "vor jetzt").
        // Ausgenommen ist der Fall, in dem nur die Personenzahl geaendert wird -
        // dort ist der Zeitpunkt unveraendert und darf nicht neu gemessen werden.
        if ($actorType === 'guest' && ! $newStartLocal->equalTo($reservation->localStart())) {
            $timeReason = $this->bookingWindow->blockReason($location, $newStartLocal);
            if ($timeReason !== null) {
                throw ValidationException::withMessages(['time' => $this->availabilityMessage($timeReason, $location)]);
            }
        }

        // Das Team verschiebt mit den Regeln des Teams: ohne Vorlauf und
        // Vorausbuchungsgrenze (siehe oben), ohne Online-Personengrenzen und mit
        // Meldungen an das Team statt an den Gast.
        $istGast = $actorType === 'guest';

        return DB::transaction(function () use ($reservation, $location, $newStartLocal, $startUtc, $endUtc, $duration, $partySize, $actor, $actorType, $istGast, $notifyGuest) {
            $tableIds = null;

            // Dieselbe Sperre wie bei der Neuanlage. Ohne sie pruefen zwei
            // gleichzeitige Umbuchungen beide "frei" und landen auf demselben
            // Tisch - oder eine Umbuchung schiebt sich in den Platz, den eine
            // gerade laufende Neuanlage schon fuer sich geprueft hat.
            $this->lockSlot($location, $newStartLocal);

            // Moving a booking has to respect opening hours, special hours and
            // blackouts just like creating one. Without this a guest could
            // reschedule straight into a closed day – finding a free table says
            // nothing about whether the business is open at all.
            // Mit Personenzahl, damit "Max. Gaeste" einer Sperrzeit auch hier
            // gilt (im Salon gibt es keine andere Pruefung dafuer). Die eigene
            // Reservierung zaehlt dabei nicht mit.
            $platz = ['party_size' => $partySize, 'exclude_reservation_id' => $reservation->id];
            $blockReason = $this->availability->bookingBlockReason($location, $newStartLocal, $startUtc, $endUtc, [], $platz);
            if ($blockReason !== null) {
                throw ValidationException::withMessages([
                    'time' => $istGast
                        ? $this->availabilityMessage($blockReason, $location)
                        : $this->teamBlockMessage($blockReason, $location, $startUtc, $endUtc),
                ]);
            }

            if ($reservation->staff_member_id) {
                // Salon: dieselbe Pruefung wie bei der Neuanlage – Arbeitszeiten,
                // Abwesenheiten und Pufferzeit, nicht nur "hat gerade nichts
                // anderes". Sonst schiebt ein Gast seinen Termin per Aenderungs-
                // link in den Urlaub der Stylistin.
                $staff = StaffMember::withoutGlobalScope('tenant')->find($reservation->staff_member_id);
                $available = $staff !== null && $this->salonAvailability->canStaffTake(
                    $staff,
                    (int) $duration,
                    $startUtc,
                    $location,
                    $reservation->id,
                );
                if (! $available) {
                    throw ValidationException::withMessages(['time' => $istGast
                        ? __('Dieser Zeitpunkt ist leider gerade vergeben – bitte wählen Sie eine andere Zeit.')
                        : __('Die Person ist zu dieser Zeit nicht verfügbar. Wähle eine andere Zeit.')]);
                }
            } else {
                // Dieselbe Pruefung wie bei der Neuanlage statt eines Nachbaus:
                // Der reine Tischcheck kannte weder das Platzlimit noch den
                // Kapazitaetsmodus "Plaetze" - dort gibt es gar keine Tische,
                // und jede Umbuchung lief ins Leere.
                $check = $this->availability->checkExact($location, $newStartLocal, $partySize, [
                    'duration' => $duration,
                    'online' => $istGast,
                    'exclude_reservation_id' => $reservation->id,
                ]);
                if (! $check['available']) {
                    throw ValidationException::withMessages([
                        'time' => $istGast
                            ? $this->availabilityMessage((string) $check['reason'], $location)
                            : $this->teamBlockMessage((string) $check['reason'], $location, $startUtc, $endUtc),
                    ]);
                }

                // Im Platzmodus kommen bewusst keine Tische zurueck. Dann darf
                // $tableIds null bleiben, sonst raeumt der sync() weiter unten
                // eine vorhandene Zuordnung ab.
                $tableIds = $check['table_ids'] !== [] ? $check['table_ids'] : null;

                // Das Team hat die Tische von Hand gewaehlt (oder eine Gruppe
                // zusammengestellt): Sie bleiben, solange sie zur neuen Zeit frei
                // sind und fuer die Personenzahl reichen. Nur die Automatik fuer
                // den Gast darf sie neu verteilen.
                if (! $istGast && $tableIds !== null) {
                    $behalten = $this->currentTablesIfFree($reservation, $location, $startUtc, $endUtc, $partySize);
                    if ($behalten !== null) {
                        $tableIds = $behalten;
                    }
                }

                if ($tableIds !== null) {
                    // The picked table may sit in a room that is blocked for this
                    // window even though the location as a whole is open.
                    $roomBlock = $this->availability->bookingBlockReason($location, $newStartLocal, $startUtc, $endUtc, $tableIds, $platz);
                    if ($roomBlock !== null) {
                        throw ValidationException::withMessages([
                            'time' => $istGast
                                ? $this->availabilityMessage($roomBlock, $location)
                                : $this->teamBlockMessage($roomBlock, $location, $startUtc, $endUtc, $tableIds),
                        ]);
                    }
                }
            }

            $anzahlung = $this->depositAfterReschedule($reservation, $location, $newStartLocal, $partySize, $actorType, $actor);

            $old = [
                'start_at' => $reservation->start_at->toIso8601String(),
                'end_at' => $reservation->end_at->toIso8601String(),
                'party_size' => $reservation->party_size,
            ];

            $reservation->update([
                'reservation_date' => $newStartLocal->toDateString(),
                'start_at' => $startUtc,
                'end_at' => $endUtc,
                'party_size' => $partySize,
            ] + $anzahlung);
            if ($tableIds !== null) {
                $this->lockChosenTables($location, $tableIds, $istGast ? $this->availabilityMessage('no_table') : $this->teamTableGoneMessage());
                $reservation->tables()->sync($tableIds);
            }

            ReservationStatusHistory::create([
                'tenant_id' => $reservation->tenant_id,
                'reservation_id' => $reservation->id,
                'from_status' => $reservation->status->value,
                'to_status' => $reservation->status->value,
                'user_id' => $actor?->id,
                'actor' => $actorType,
                'reason' => 'rescheduled',
            ]);

            $this->audit->log('reservation.rescheduled', $reservation, $old, [
                'start_at' => $startUtc->toIso8601String(),
                'end_at' => $endUtc->toIso8601String(),
            ], null, $actor, $reservation->tenant_id);

            DB::afterCommit(function () use ($reservation, $location, $anzahlung, $notifyGuest) {
                $this->webhooks->dispatch($location->tenant, 'reservation.updated', $this->webhookPayload($reservation));
                if ($reservation->guest_email_snapshot && $notifyGuest) {
                    // Verlangt der neue Zeitpunkt eine Anzahlung, die vorher
                    // keine war, ist die Zahlungsaufforderung die richtige
                    // Nachricht - eine Bestaetigung waere schlicht falsch.
                    $this->sendGuestMail(
                        $reservation,
                        ($anzahlung['payment_status'] ?? null) === 'required' ? 'payment_pending' : 'reservation_confirmed'
                    );
                }
            });

            return $reservation->refresh();
        });
    }

    /**
     * Die Anzahlungspflicht fuer den NEUEN Zeitpunkt, als Feldsatz zum
     * Mitschreiben beim Umbuchen.
     *
     * Ohne diesen Schritt konnte ein Gast die Anzahlung vollstaendig umgehen:
     * fuer zwei Personen an einem Dienstag buchen, nichts zahlen, danach per
     * Aenderungslink auf zwoelf Personen am Samstagabend umbuchen. Die
     * Reservierung behielt Betrag, Regel und Frist der alten Buchung - also
     * womoeglich gar keine.
     *
     * Regeln:
     *  - Noch nicht gezahlt: Betrag und Regel gelten neu. Entfaellt die
     *    Anzahlung, wird die Buchung bestaetigt; entsteht eine, laeuft die
     *    Frist ab jetzt und der Gast bekommt die Aufforderung.
     *  - Bereits gezahlt und der neue Zeitpunkt verlangt mehr: Der Gast kommt
     *    nicht durch, der Betrieb schon - dort steht die Differenz im
     *    Protokoll, damit sie jemand einsammeln kann.
     *  - Bereits gezahlt und der neue Zeitpunkt verlangt gleich viel oder
     *    weniger: Es bleibt, wie es ist. Ob zu viel Gezahltes zurueckgeht,
     *    entscheidet der Betrieb, nicht der Aenderungslink.
     *
     * @return array<string, mixed>
     */
    private function depositAfterReschedule(
        Reservation $reservation,
        Location $location,
        CarbonImmutable $newStartLocal,
        int $partySize,
        string $actorType,
        ?User $actor
    ): array {
        $serviceIds = $reservation->services()->withoutGlobalScopes()->pluck('services.id')->all();
        if ($serviceIds === [] && $reservation->service_id) {
            $serviceIds = [(int) $reservation->service_id];
        }

        $regel = $this->payments->requirementFor(
            $location,
            $newStartLocal,
            $partySize,
            $reservation->event_id,
            $reservation->tables()->first()?->room_id,
            array_values(array_map('intval', $serviceIds)),
        );
        $neuerBetrag = $regel !== null ? $regel->amountFor($partySize) : 0;

        $bezahlt = in_array($reservation->payment_status, ['paid', 'partially_refunded'], true);

        if ($bezahlt) {
            $gedeckt = (int) $reservation->payment_amount_minor;
            if ($neuerBetrag <= $gedeckt) {
                return [];
            }

            if ($actorType === 'guest') {
                throw ValidationException::withMessages([
                    'time' => __('Für diesen Zeitpunkt ist eine höhere Anzahlung nötig. Bitte wenden Sie sich an den Betrieb.'),
                ]);
            }

            $this->audit->log('reservation.deposit_shortfall', $reservation, null, [
                'covered_minor' => $gedeckt,
                'required_minor' => $neuerBetrag,
                'deposit_rule_id' => $regel?->id,
            ], null, $actor, $reservation->tenant_id);

            return [];
        }

        // Eine Regel ueber 0 Euro haelt keine Buchung auf - genauso wie bei der
        // Neuanlage. Der Gast bekaeme sonst eine Aufforderung ueber 0,00 EUR.
        if ($neuerBetrag <= 0) {
            $felder = [
                'payment_status' => 'not_required',
                'payment_amount_minor' => null,
                'currency' => null,
                'payment_due_at' => null,
                'deposit_rule_id' => null,
            ];
            if ($reservation->status === ReservationStatus::PaymentPending) {
                $felder['status'] = ReservationStatus::Confirmed;
                $felder['confirmed_at'] = now();
            }

            return $felder;
        }

        $felder = [
            'payment_status' => 'required',
            'payment_amount_minor' => $neuerBetrag,
            'currency' => $location->currency,
            'payment_due_at' => now()->addMinutes($regel->payment_deadline_minutes),
            'deposit_rule_id' => $regel->id,
        ];
        if ($regel->type !== 'card_guarantee') {
            $felder['status'] = ReservationStatus::PaymentPending;
            $felder['confirmed_at'] = null;
        }

        return $felder;
    }

    /**
     * Optional heads-up to the operator when a new reservation comes in, with
     * all relevant details. Off by default; recipient falls back to the
     * location's contact e-mail when no explicit address is configured.
     */
    public function sendOwnerNotification(Reservation $reservation, Location $location): void
    {
        $settings = $location->effectiveSettings();
        if (! $settings->owner_notification_enabled) {
            return;
        }

        $to = $settings->owner_notification_email ?: $location->email;
        if (! $to) {
            return;
        }

        $localStart = $reservation->start_at->copy()->setTimezone($reservation->timezone ?: $location->timezone);
        $tables = $reservation->tables->pluck('name')->implode(', ');
        $sourceLabel = trans()->has('reservations.source.'.$reservation->source, 'de')
            ? __('reservations.source.'.$reservation->source, [], 'de')
            : $reservation->source;

        $du = MailFrameFactory::ownerDu();
        $requested = $reservation->status === ReservationStatus::Requested;

        $intro = 'Eine neue Reservierung ist eingegangen. '.match (true) {
            $requested && $du => 'Sie wartet auf deine Bestätigung.',
            $requested => 'Sie wartet auf Ihre Bestätigung.',
            $du => 'Sie steht schon in deinem Reservierungsbuch.',
            default => 'Sie steht schon in Ihrem Reservierungsbuch.',
        };

        $reservierung = [
            'Datum: '.$localStart->format('d.m.Y'),
            'Uhrzeit: '.$localStart->format('H:i').' Uhr',
            'Personen: '.$reservation->party_size,
            'Tisch: '.($tables !== '' ? $tables : 'automatisch/offen'),
            'Status: '.__('reservations.status.'.$reservation->status->value, [], 'de'),
            'Reservierungsnummer: '.$reservation->code,
        ];
        // Gast-Eingaben auf eine Zeile ohne Adressen: Sie werden nie Knopf oder Tabelle.
        $gast = [
            'Gast: '.(GuestText::inline($reservation->guest_name_snapshot) ?: '—'),
            'E-Mail: '.($reservation->guest_email_snapshot ?: '—'),
            'Telefon: '.(GuestText::inline($reservation->guest_phone_snapshot) ?: '—'),
            'Quelle: '.$sourceLabel,
        ];
        if ($reservation->occasion) {
            $gast[] = 'Anlass: '.GuestText::inline($reservation->occasion);
        }
        if ($reservation->allergy_note) {
            $gast[] = 'Allergien: '.GuestText::inline($reservation->allergy_note);
        }
        if ($reservation->guest_note) {
            $gast[] = 'Gastnotiz: '.GuestText::inline($reservation->guest_note);
        }

        $body = implode("\n\n", [
            $intro,
            implode("\n", $reservierung),
            implode("\n", $gast),
            'Reservierung öffnen: '.route('admin.reservations.show', $reservation),
        ]);

        $tenant = $reservation->tenant()->first();
        $subject = 'Neue Reservierung – '.$localStart->format('d.m.').' '.$localStart->format('H:i').' · '
            .$reservation->guest_name_snapshot.' ('.$reservation->party_size.' P.)';

        $this->deliveryLog->queue(Mail::to($to, $location->name), $this->mailSender->toOperator(
            $subject,
            $body,
            $tenant,
            $location,
            $reservation->guest_email_snapshot,
            'operator_new_reservation',
        ), [
            'tenant_id' => $reservation->tenant_id,
            'location_id' => $reservation->location_id,
            'reservation_id' => $reservation->id,
            'template_key' => 'owner_new_reservation',
            'recipient' => $to,
            'subject' => $subject,
        ]);
    }

    /**
     * Salon: liest die zugewiesene Person unter einer geteilten Zeilensperre (FOR SHARE) und lehnt die Buchung ab, wenn es sie
     * an diesem Standort nicht mehr gibt. Ohne zugewiesene Person (Restaurant, Überbuchen ohne gefundene Person) ergibt sich null.
     *
     * Eine Person bleibt beim Löschen als Eintrag erhalten (Soft Delete); der Fremdschlüssel des Termins hielte also auch auf
     * eine gelöschte Person, und ihr Termin fehlte im Terminplan. Das Löschen (StaffMemberController) sperrt die Zeile mit
     * FOR UPDATE und prüft dann auf kommende Termine. Beide Sperren schließen einander aus: Hat die Buchung die Person zuerst
     * gelesen, sieht das Löschen ihren Termin; hat das Löschen zuerst festgeschrieben, findet die Buchung die Person nicht mehr.
     * Die Sperre gilt auch beim ausdrücklichen Überbuchen, denn dort entfällt nur die Prüfung der Zeiten.
     *
     * Reihenfolge der Sperren einer Buchung: Betriebstag (Advisory-Sperre), Person, Leistungen (nach Kennung). Person und
     * Leistungen sperren geteilt; ein Löschen sperrt exklusiv und hält dabei nur seine eine Zeile. So entsteht kein Kreis, in dem
     * zwei Aufträge aufeinander warten.
     *
     * @param  array<string, mixed>  $data
     */
    private function lockAssignedStaff(Location $location, array $data): ?StaffMember
    {
        $id = $data['staff_member_id'] ?? null;
        if ($id === null) {
            return null;
        }

        $staff = StaffMember::withoutGlobalScope('tenant')
            ->where('tenant_id', $location->tenant_id)
            ->where('location_id', $location->id)
            ->whereKey((int) $id)
            ->sharedLock()
            ->first();

        if ($staff === null) {
            throw ValidationException::withMessages([
                'staff_member_id' => __('Die gewählte Person steht nicht mehr zur Verfügung. Bitte eine andere Person wählen.'),
            ]);
        }

        return $staff;
    }

    /**
     * Salon: liest die gebuchten Leistungen unter einer geteilten Zeilensperre (FOR SHARE) und lehnt die Buchung ab, wenn eine
     * davon inzwischen gelöscht wurde.
     *
     * Eine Leistung bleibt beim Löschen als Eintrag erhalten (Soft Delete); der Fremdschlüssel des Termins hielte also auch
     * auf eine gelöschte Leistung. Das Löschen (ServiceController) sperrt die Zeile mit FOR UPDATE und prüft dann auf
     * kommende Termine. Beide Sperren schließen einander aus: Hat die Buchung die Leistung zuerst gelesen, sieht das Löschen
     * ihren Termin; hat das Löschen zuerst festgeschrieben, findet die Buchung die Leistung nicht mehr.
     *
     * Gesperrt wird die Vereinigung aus service_ids (alle Leistungen der Buchung) und service_id (die erste; sie steht in
     * reservations.service_id), in der Reihenfolge der Kennungen: Zwei Buchungen mit denselben Leistungen sperren in derselben
     * Reihenfolge.
     *
     * @param  array<string, mixed>  $data
     * @return Collection<int, Service> die gesperrten Leistungen, nach Kennung geschlüsselt
     */
    private function lockBookedServices(Location $location, array $data): Collection
    {
        $ids = collect([...(array) ($data['service_ids'] ?? []), $data['service_id'] ?? null])
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->sort()
            ->values();
        if ($ids->isEmpty()) {
            return new Collection;
        }

        $found = Service::withoutGlobalScope('tenant')
            ->where('tenant_id', $location->tenant_id)
            ->where('location_id', $location->id)
            ->whereIn('id', $ids)
            ->orderBy('id')
            ->sharedLock()
            ->get()
            ->keyBy('id');

        if ($found->count() < $ids->count()) {
            throw ValidationException::withMessages([
                'service_ids' => __('Mindestens eine gewählte Leistung wurde gerade entfernt. Bitte die Leistungen neu wählen.'),
            ]);
        }

        return $found;
    }

    /**
     * Liest die Tische einer Buchung unter einer geteilten Zeilensperre (FOR SHARE) und lehnt ab, wenn einer davon
     * inzwischen gelöscht wurde.
     *
     * Ein Tisch bleibt beim Löschen als Eintrag erhalten (Soft Delete); die Zuordnung hielte also auch auf einen
     * gelöschten Tisch. Das Löschen (RoomsController::deleteTable) sperrt die Zeile mit FOR UPDATE und zählt dann die
     * kommenden Reservierungen. Beide Sperren schließen einander aus: Hat die Buchung den Tisch zuerst gesperrt, zählt das
     * Löschen ihre Reservierung mit und lehnt ab; hat das Löschen zuerst festgeschrieben, findet die Buchung den Tisch
     * nicht mehr und sagt das dem Gast, bevor er eine Bestätigung sieht.
     *
     * Gesperrt wird in der Reihenfolge der Kennungen: Zwei Buchungen mit denselben Tischen sperren in derselben
     * Reihenfolge.
     *
     * @param  array<int>  $tableIds
     * @param  string  $message  die Meldung, wenn ein Tisch fehlt, passend zum Leser (Gast oder Team)
     */
    private function lockChosenTables(Location $location, array $tableIds, string $message): void
    {
        $ids = collect($tableIds)->map(fn ($id) => (int) $id)->unique()->sort()->values();
        if ($ids->isEmpty()) {
            return;
        }

        $found = RestaurantTable::withoutGlobalScope('tenant')
            ->where('location_id', $location->id)
            ->whereIn('id', $ids)
            ->orderBy('id')
            ->sharedLock()
            ->pluck('id');

        if ($found->count() < $ids->count()) {
            throw ValidationException::withMessages(['table_ids' => $message]);
        }
    }

    private function teamTableGoneMessage(): string
    {
        return __('Mindestens ein gewählter Tisch wurde gerade gelöscht. Bitte die Tische neu wählen.');
    }

    /**
     * Die Meldung an den Gast, wenn sein Tisch beim Absenden nicht mehr frei ist, in der Anrede des Betriebs.
     *
     * @param  bool  $deleted  der Tisch wurde gelöscht (sonst: inzwischen belegt)
     */
    private function tableGoneMessage(Location $location, bool $deleted): string
    {
        $du = $location->effectiveSettings()->du();
        $first = $deleted
            ? __('Der gewählte Tisch steht leider nicht mehr zur Verfügung.')
            : __('Der gewählte Tisch ist zu dieser Zeit leider nicht mehr frei.');

        return $first.' '.($du
            ? __('Bitte wähle einen anderen Tisch oder eine andere Uhrzeit.')
            : __('Bitte wählen Sie einen anderen Tisch oder eine andere Uhrzeit.'));
    }

    /**
     * Serialisiert konkurrierende Buchungsversuche desselben Standorts an
     * einem Betriebstag.
     *
     * Frueher hing der Schluessel am exakten Startzeitpunkt – zwei ueberlappende
     * Buchungen (19:00 und 19:30 bei zwei Stunden Dauer) bekamen dadurch
     * verschiedene Schluessel und liefen ungebremst nebeneinander. Genau das ist
     * der Normalfall, nicht die Ausnahme.
     *
     * Der Betriebstag statt des Kalendertags, damit ein Fenster ueber
     * Mitternacht nicht in zwei Sperren zerfaellt.
     */
    public function lockSlot(Location $location, CarbonImmutable $startLocal): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        // BEIDE moeglichen Betriebstage, in fester Reihenfolge - sonst faellt
        // die Serialisierung an der 06:00-Grenze auseinander: Eine Buchung um
        // 05:30 laeuft unter dem Schluessel des Vortags, eine um 06:00 unter
        // dem des laufenden Tags. Bei zwei Stunden Dauer ueberlappen die
        // beiden, halten sich aber gegenseitig nicht auf. Die feste Reihenfolge
        // (frueherer Tag zuerst) verhindert, dass zwei Anfragen sich
        // gegenseitig blockieren.
        $tage = [$startLocal->subDay()->toDateString(), $startLocal->toDateString()];
        sort($tage);

        foreach ($tage as $tag) {
            DB::statement('SELECT pg_advisory_xact_lock(?)', [
                crc32("swayy_booking_{$location->id}_{$tag}"),
            ]);
        }
    }

    public function sendGuestMail(Reservation $reservation, string $templateKey, array $extra = []): void
    {
        $rendered = $this->templates->render($templateKey, $reservation, $extra);
        $tenant = $reservation->tenant()->first();
        $location = $reservation->location()->withoutGlobalScope('tenant')->first();

        // Erst der Eintrag im Versandprotokoll, dann die Warteschlange: Die
        // Mail trägt die Message-ID des Eintrags, über die Versand und Postal
        // den Zustand melden.
        $this->deliveryLog->queue(
            Mail::to($reservation->guest_email_snapshot, $reservation->guest_name_snapshot),
            $this->mailSender->toGuest($rendered['subject'], $rendered['body'], $tenant, $location, $reservation, $templateKey),
            [
                'tenant_id' => $reservation->tenant_id,
                'location_id' => $reservation->location_id,
                'reservation_id' => $reservation->id,
                'template_key' => $templateKey,
                'recipient' => $reservation->guest_email_snapshot,
                'subject' => $rendered['subject'],
            ],
        );
    }

    private function webhookPayload(Reservation $reservation): array
    {
        return [
            'code' => $reservation->code,
            'status' => $reservation->status->value,
            'party_size' => $reservation->party_size,
            'date' => $reservation->reservation_date->toDateString(),
            'start_at' => $reservation->start_at->toIso8601String(),
            'end_at' => $reservation->end_at->toIso8601String(),
            'timezone' => $reservation->timezone,
            'source' => $reservation->source,
            'location_id' => $reservation->location_id,
            'guest_name' => $reservation->guest_name_snapshot,
        ];
    }

    /**
     * Die Tische, die eine Reservierung schon hat, wenn sie im Fenster frei sind
     * (mit Pufferzeit, wie die Automatik) und fuer die Personenzahl reichen;
     * sonst null.
     *
     * @return array<int>|null
     */
    private function currentTablesIfFree(Reservation $reservation, Location $location, CarbonImmutable $startUtc, CarbonImmutable $endUtc, int $partySize): ?array
    {
        $tische = $reservation->tables()->get();
        if ($tische->isEmpty()) {
            return null;
        }

        $kapazitaet = (int) $tische->sum(fn ($t) => $t->max_capacity + $t->extra_capacity);
        if ($kapazitaet > 0 && $partySize > $kapazitaet) {
            return null;
        }

        $ids = $tische->pluck('id')->map(fn ($id) => (int) $id)->all();
        $puffer = (int) $location->effectiveSettings()->buffer_minutes;
        $belegt = $this->tableAssignment->busyTableIds(
            $location,
            $startUtc->subMinutes($puffer),
            $endUtc->addMinutes($puffer),
            $reservation->id
        );

        return array_intersect($ids, $belegt) === [] ? $ids : null;
    }

    /**
     * Wieder freigeben: Darf die Reservierung ihren Platz zurueckbekommen, und
     * welche Tische haelt sie dann?
     *
     * Laeuft in der Transaktion des Statuswechsels, unter derselben Sperre wie
     * Neuanlage und Umbuchung. Die alten Tische bleiben, wenn sie im Fenster frei
     * sind; sonst sucht die Tischvergabe neu. Mit $allowConflict (Recht
     * "overbook.manual", entschieden im Controller) gelten Belegung und
     * Oeffnungszeiten nicht, die bisherigen Tische bleiben.
     *
     * @return array<int>|null null = die Zuordnung bleibt, wie sie ist (Salon, Platzmodus, Ueberbuchen)
     *
     * @throws ValidationException wenn sie nicht mehr passt; dann aendert sich nichts
     */
    private function claimForReopen(Reservation $reservation, bool $allowConflict): ?array
    {
        $location = $reservation->location()->withoutGlobalScope('tenant')->first();
        if ($location === null) {
            throw ValidationException::withMessages([
                'status' => __('Der Standort dieser Reservierung wurde nicht gefunden. Bitte lege eine neue Reservierung an.'),
            ]);
        }

        if (CarbonImmutable::parse($reservation->end_at)->lte(CarbonImmutable::now())) {
            throw ValidationException::withMessages([
                'status' => __('Die Reservierung liegt in der Vergangenheit und lässt sich nicht mehr freigeben. Bitte lege eine neue Reservierung an.'),
            ]);
        }

        // Eine Rueckerstattung der Anzahlung (laufend, genehmigt, ausgezahlt)
        // wuerde mit der Freigabe ins Leere laufen: Der Gast haette sein Geld
        // zurueck und die Buchung ihren Platz. Dann ist die Neuanlage der Weg,
        // weil sie die Anzahlung neu verlangt.
        $erstattet = in_array($reservation->payment_status, ['refunded', 'partially_refunded'], true)
            || Refund::withoutGlobalScopes()
                ->where('reservation_id', $reservation->id)
                ->whereNotIn('status', ['rejected', 'failed'])
                ->exists();
        if ($erstattet) {
            throw ValidationException::withMessages([
                'status' => __('Für die Anzahlung dieser Reservierung läuft oder lief eine Rückerstattung. Bitte lege eine neue Reservierung an, damit die Anzahlung neu verlangt wird.'),
            ]);
        }

        $startLocal = CarbonImmutable::parse($reservation->localStart());
        $startUtc = CarbonImmutable::parse($reservation->start_at)->utc();
        $endUtc = CarbonImmutable::parse($reservation->end_at)->utc();

        $this->lockSlot($location, $startLocal);

        if ($allowConflict) {
            return null;
        }

        $platz = ['party_size' => (int) $reservation->party_size, 'exclude_reservation_id' => $reservation->id];
        $grund = $this->availability->bookingBlockReason($location, $startLocal, $startUtc, $endUtc, [], $platz);
        if ($grund !== null) {
            throw ValidationException::withMessages(['status' => $this->teamBlockMessage($grund, $location, $startUtc, $endUtc)]);
        }

        if ($reservation->staff_member_id) {
            $staff = StaffMember::withoutGlobalScope('tenant')->find($reservation->staff_member_id);
            $dauer = (int) $reservation->start_at->diffInMinutes($reservation->end_at);
            $frei = $staff !== null && $this->salonAvailability->canStaffTake($staff, $dauer, $startUtc, $location, $reservation->id);
            if (! $frei) {
                throw ValidationException::withMessages([
                    'status' => __('Die Person ist zu dieser Zeit nicht mehr verfügbar. Verschiebe die Reservierung oder lege eine neue an.'),
                ]);
            }

            return null;
        }

        $behalten = $this->currentTablesIfFree($reservation, $location, $startUtc, $endUtc, (int) $reservation->party_size);
        if ($behalten !== null) {
            $raumGrund = $this->availability->bookingBlockReason($location, $startLocal, $startUtc, $endUtc, $behalten, $platz);
            if ($raumGrund === null) {
                return $behalten;
            }
        }

        $dauer = (int) $reservation->start_at->diffInMinutes($reservation->end_at);
        $check = $this->availability->checkExact($location, $startLocal, (int) $reservation->party_size, [
            'duration' => $dauer,
            'online' => false,
            'exclude_reservation_id' => $reservation->id,
        ]);
        if (! $check['available']) {
            throw ValidationException::withMessages(['status' => $this->teamBlockMessage((string) $check['reason'], $location, $startUtc, $endUtc)]);
        }

        // Im Platzmodus kommen bewusst keine Tische zurueck: Zuordnung bleibt.
        return $check['table_ids'] !== [] ? $check['table_ids'] : null;
    }

    /**
     * Die Meldung zu einem Ablehnungsgrund, passend zum Leser: Gaeste bekommen
     * die oeffentliche Formulierung, das Team eine, die sagt, was es tun kann.
     */
    public function reasonMessage(string $reason, string $actorType, ?Location $location = null): string
    {
        if ($actorType === 'guest') {
            return $this->availabilityMessage($reason, $location);
        }

        return match ($reason) {
            'blackout' => __('In diesem Zeitraum ist eine Sperrzeit eingetragen. Wähle eine andere Zeit oder nimm die Sperrzeit unter Einstellungen › Ausnahmen heraus.'),
            'outside_opening_hours' => __('Zu dieser Uhrzeit hat der Betrieb nicht geöffnet. Wähle eine Zeit innerhalb der Öffnungszeiten.'),
            'covers_full' => __('Zu dieser Zeit sind alle Plätze vergeben. Wähle eine andere Zeit oder gib Plätze frei.'),
            'no_table' => __('Zu dieser Zeit ist kein passender Tisch frei. Wähle eine andere Zeit oder Personenzahl oder gib einen Tisch frei.'),
            'outside_season' => __('Dieser Tag liegt außerhalb der buchbaren Saison. Wähle einen Tag innerhalb der Saison oder ergänze sie unter Einstellungen › Öffnungszeiten.'),
            default => __('Zu dieser Zeit ist kein Platz mehr frei. Wähle eine andere Zeit.'),
        };
    }

    /**
     * Die Meldung für das Team, wenn eine Prüfung einen Zeitraum ablehnt. Bei
     * einer Sperrzeit nennt sie Raum oder Betrieb, Zeitraum und Grund. Die
     * allgemeine Formulierung ließ offen, welche Sperre greift - und sagte bei
     * einem einzelnen gesperrten Raum, der ganze Betrieb sei geschlossen.
     *
     * @param  array<int>  $tableIds  gewählte Tische, für Sperrzeiten eines Raums
     */
    public function teamBlockMessage(string $reason, Location $location, CarbonImmutable $startUtc, CarbonImmutable $endUtc, array $tableIds = []): string
    {
        if ($reason === 'blackout') {
            $blackout = $this->availability->blockingBlackout($location, $startUtc, $endUtc, $tableIds);
            if ($blackout !== null) {
                return $this->blackoutMessage($blackout, $location->timezone);
            }
        }

        return $this->reasonMessage($reason, 'user');
    }

    private function blackoutMessage(BlackoutPeriod $blackout, string $tz): string
    {
        $from = CarbonImmutable::instance($blackout->starts_at)->setTimezone($tz);
        $until = CarbonImmutable::instance($blackout->ends_at)->setTimezone($tz);

        $period = $from->isSameDay($until)
            ? __('am :day von :from bis :until Uhr', ['day' => $from->format('d.m.Y'), 'from' => $from->format('H:i'), 'until' => $until->format('H:i')])
            : __('vom :from Uhr bis :until Uhr', ['from' => $from->format('d.m.Y, H:i'), 'until' => $until->format('d.m.Y, H:i')]);

        $roomName = $blackout->room_id !== null
            ? $blackout->room()->withoutGlobalScopes()->value('name')
            : null;

        $parts = [$roomName !== null
            ? __('Der Raum „:room“ ist :period gesperrt.', ['room' => $roomName, 'period' => $period])
            : __('Der ganze Betrieb ist :period gesperrt.', ['period' => $period])];

        $reason = rtrim(trim((string) $blackout->reason), '.!?');
        if ($reason !== '') {
            $parts[] = __('Grund: :reason.', ['reason' => $reason]);
        }

        $parts[] = $roomName !== null
            ? __('Wähle eine andere Zeit, Tische in einem anderen Raum oder nimm die Sperrzeit unter Einstellungen › Ausnahmen heraus.')
            : __('Wähle eine andere Zeit oder nimm die Sperrzeit unter Einstellungen › Ausnahmen heraus.');

        return implode(' ', $parts);
    }

    /**
     * Die Meldung zu einem Ablehnungsgrund - oeffentlich, damit jeder Weg, der
     * bookingBlockReason selbst aufruft, dieselbe Formulierung zeigt. Der
     * geteilte Walk-in hatte seine eigene, und die beschrieb nur einen der
     * moeglichen Gruende.
     */
    public function availabilityMessage(string $reason, ?Location $location = null): string
    {
        if ($reason === 'same_day_closed' && $location !== null) {
            return $this->bookingWindow->closedMessage($location);
        }

        return match ($reason) {
            'lead_time' => __('Für diesen Zeitpunkt ist es leider etwas zu kurzfristig – bitte wählen Sie einen Termin etwas weiter in der Zukunft.'),
            'too_far_ahead' => __('Dieser Termin liegt noch zu weit in der Zukunft. Bitte schauen Sie später noch einmal vorbei.'),
            'blackout' => __('Zu diesem Zeitpunkt sind wir leider geschlossen. Bitte wählen Sie einen anderen Tag.'),
            'outside_opening_hours' => __('Zu dieser Uhrzeit haben wir leider geschlossen. Bitte wählen Sie eine Zeit innerhalb der Öffnungszeiten.'),
            'covers_full' => __('Zu diesem Zeitpunkt sind leider alle Plätze vergeben – wie wäre es mit einem anderen Termin?'),
            'no_table' => __('Zu diesem Zeitpunkt ist kein passender Tisch mehr frei – bitte probieren Sie eine andere Zeit oder Personenzahl.'),
            'outside_season' => __('Für diesen Tag nehmen wir online keine Reservierungen an. Bitte wählen Sie einen anderen Tag.'),
            default => __('Dieser Zeitpunkt ist leider nicht mehr verfügbar – bitte wählen Sie einen anderen Termin.'),
        };
    }
}
