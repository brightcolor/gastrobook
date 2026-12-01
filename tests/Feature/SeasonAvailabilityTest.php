<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TenantType;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\StaffMember;
use App\Services\ReservationLifecycleService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

/**
 * Außerhalb der buchbaren Saison nimmt die Online-Buchung keine Reservierung an
 * – weder zeigt die Slot-Liste Termine, noch geht eine Buchung durch. Ohne
 * Saisonfenster bleibt alles wie bisher.
 */
class SeasonAvailabilityTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    /** Beide Testtage sind Mittwoche – gleiche Öffnungszeiten, nur die Saison unterscheidet. */
    private const IN_SEASON = '2026-07-01';   // innerhalb 1. Apr – 31. Okt

    private const OFF_SEASON = '2026-12-02';   // außerhalb

    /**
     * @param  array<string, mixed>  $setup
     */
    private function setupWithSeason(array $setup): void
    {
        $setup['location']->settings()->update(['max_advance_days' => 365, 'min_lead_minutes' => 0]);
        $setup['location']->seasonPeriods()->create([
            'tenant_id' => $setup['tenant']->id,
            'start_month' => 4, 'start_day' => 1, 'end_month' => 10, 'end_day' => 31,
        ]);
    }

    /**
     * @param  array<string, mixed>  $setup
     */
    private function slotsUrl(array $setup, string $date): string
    {
        return '/book/'.$setup['tenant']->slug.'/'.$setup['location']->slug.'/slots?date='.$date.'&party_size=2';
    }

    private function freezeToSummer(string $tz): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-06-15 10:00', $tz));
    }

    public function test_a_date_outside_the_season_has_no_slots(): void
    {
        $setup = $this->createTenantSetup();
        $this->setupWithSeason($setup);
        $this->clearTenantContext();
        $this->freezeToSummer($setup['location']->timezone);

        $this->assertNotEmpty($this->getJson($this->slotsUrl($setup, self::IN_SEASON))->assertOk()->json('slots'));
        $this->assertEmpty($this->getJson($this->slotsUrl($setup, self::OFF_SEASON))->assertOk()->json('slots'));
    }

    public function test_without_a_season_every_date_has_slots(): void
    {
        $setup = $this->createTenantSetup();
        $setup['location']->settings()->update(['max_advance_days' => 365, 'min_lead_minutes' => 0]);
        $this->clearTenantContext();
        $this->freezeToSummer($setup['location']->timezone);

        $this->assertNotEmpty($this->getJson($this->slotsUrl($setup, self::OFF_SEASON))->assertOk()->json('slots'));
    }

    public function test_a_booking_outside_the_season_is_refused(): void
    {
        Mail::fake();
        $setup = $this->createTenantSetup();
        $this->setupWithSeason($setup);
        $this->clearTenantContext();
        $this->freezeToSummer($setup['location']->timezone);

        $url = '/book/'.$setup['tenant']->slug.'/'.$setup['location']->slug;
        $daten = [
            'time' => '19:00', 'party_size' => 2, 'name' => 'Frau Kessler',
            'email' => 'kessler@example.test', 'phone' => '+49 30 000000', 'privacy_accepted' => '1',
        ];

        $this->post($url, $daten + ['date' => self::OFF_SEASON])->assertSessionHasErrors();
        $this->assertDatabaseCount('reservations', 0);

        $this->post($url, $daten + ['date' => self::IN_SEASON])->assertRedirect();
        $this->assertSame(1, Reservation::withoutGlobalScopes()->count());
    }

    /** Der Fall, für den es die einmalige Saison gibt: Die nächste Wintersaison bleibt zu. */
    public function test_a_one_time_season_keeps_next_winter_closed_even_inside_the_advance_horizon(): void
    {
        $setup = $this->createTenantSetup();
        $setup['location']->settings()->update(['max_advance_days' => 200, 'min_lead_minutes' => 0]);
        $setup['location']->seasonPeriods()->create([
            'tenant_id' => $setup['tenant']->id,
            'start_year' => 2026, 'start_month' => 11, 'start_day' => 23,
            'end_year' => 2027, 'end_month' => 1, 'end_day' => 10,
        ]);
        $this->clearTenantContext();
        $this->travelTo(CarbonImmutable::parse('2027-05-12 10:00', $setup['location']->timezone));

        // Mittwoch, 24.11.2027: 196 Tage voraus, mit jährlicher Saison buchbar.
        $this->assertEmpty($this->getJson($this->slotsUrl($setup, '2027-11-24'))->assertOk()->json('slots'));
    }

    public function test_the_public_waitlist_refuses_a_day_outside_the_season(): void
    {
        $setup = $this->createTenantSetup();
        $this->setupWithSeason($setup);
        $this->clearTenantContext();
        $this->freezeToSummer($setup['location']->timezone);

        $url = '/book/'.$setup['tenant']->slug.'/'.$setup['location']->slug.'/waitlist';
        $data = ['party_size' => 2, 'name' => 'Frau Kessler', 'email' => 'kessler@example.test', 'privacy_accepted' => 1];

        $this->postJson($url, $data + ['date' => self::OFF_SEASON])
            ->assertStatus(422)
            ->assertJsonPath('errors.date.0', 'Für diesen Tag nehmen wir online keine Reservierungen an. Bitte wählen Sie einen anderen Tag.');
        $this->assertDatabaseCount('waitlist_entries', 0);

        $this->postJson($url, $data + ['date' => self::IN_SEASON])->assertOk();
        $this->assertDatabaseCount('waitlist_entries', 1);
    }

    public function test_the_refusal_outside_the_season_names_cause_and_next_step(): void
    {
        $lifecycle = app(ReservationLifecycleService::class);

        $this->assertSame(
            'Für diesen Tag nehmen wir online keine Reservierungen an. Bitte wählen Sie einen anderen Tag.',
            $lifecycle->availabilityMessage('outside_season'),
        );
        $this->assertSame(
            'Dieser Tag liegt außerhalb der buchbaren Saison. Wähle einen Tag innerhalb der Saison oder ergänze sie unter Einstellungen › Öffnungszeiten.',
            $lifecycle->reasonMessage('outside_season', 'user'),
        );
    }

    public function test_a_salon_booking_outside_the_season_names_the_day_as_cause(): void
    {
        Mail::fake();
        $setup = $this->createTenantSetup();
        $setup['tenant']->update(['type' => TenantType::Salon]);
        $this->setupWithSeason($setup);
        $service = Service::create([
            'tenant_id' => $setup['tenant']->id, 'location_id' => $setup['location']->id,
            'name' => 'Schnitt', 'duration_minutes' => 30, 'buffer_minutes' => 0, 'is_active' => true,
        ]);
        $staff = StaffMember::create([
            'tenant_id' => $setup['tenant']->id, 'location_id' => $setup['location']->id, 'name' => 'Anna', 'is_active' => true,
        ]);
        $staff->services()->attach($service);
        $this->clearTenantContext();
        $this->freezeToSummer($setup['location']->timezone);

        $this->post('/book/'.$setup['tenant']->slug.'/'.$setup['location']->slug, [
            'date' => self::OFF_SEASON, 'time' => '19:00', 'service_ids' => [$service->id],
            'name' => 'Frau Kessler', 'email' => 'kessler@example.test', 'phone' => '+49 30 000000', 'privacy_accepted' => '1',
        ])->assertSessionHasErrors(['time' => 'An diesem Tag nehmen wir online keine Termine an. Bitte wählen Sie einen anderen Tag.']);

        $this->assertDatabaseCount('reservations', 0);
    }
}
