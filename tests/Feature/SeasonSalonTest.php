<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TenantType;
use App\Models\Service;
use App\Models\StaffMember;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

/**
 * Die buchbare Saison gilt auch im Salon: Außerhalb bietet die Terminliste
 * keine Uhrzeit an, die Seite erklärt das in Salon-Worten, und der Kalender
 * ist auf die Saison gekürzt.
 */
class SeasonSalonTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    /** Beide Testtage sind Mittwoche. */
    private const IN_SEASON = '2026-07-01';

    private const OFF_SEASON = '2026-12-02';

    /**
     * @return array{setup: array<string, mixed>, service: Service, staff: StaffMember}
     */
    private function salon(string $guestAddress = 'Sie'): array
    {
        $setup = $this->createTenantSetup();
        $setup['tenant']->update(['type' => TenantType::Salon]);
        $setup['location']->settings()->update(['max_advance_days' => 365, 'min_lead_minutes' => 0, 'guest_address' => $guestAddress]);
        $service = Service::create([
            'tenant_id' => $setup['tenant']->id, 'location_id' => $setup['location']->id,
            'name' => 'Schnitt', 'duration_minutes' => 30, 'buffer_minutes' => 0, 'is_active' => true,
        ]);
        $staff = StaffMember::create([
            'tenant_id' => $setup['tenant']->id, 'location_id' => $setup['location']->id, 'name' => 'Anna', 'is_active' => true,
        ]);
        $staff->services()->attach($service);

        return ['setup' => $setup, 'service' => $service, 'staff' => $staff];
    }

    /**
     * @param  array<string, mixed>  $setup
     */
    private function summerSeason(array $setup): void
    {
        $setup['location']->seasonPeriods()->create([
            'tenant_id' => $setup['tenant']->id,
            'start_month' => 4, 'start_day' => 1, 'end_month' => 10, 'end_day' => 31,
        ]);
    }

    private function visitAt(string $localTime, string $timezone): void
    {
        $this->clearTenantContext();
        $this->travelTo(CarbonImmutable::parse($localTime, $timezone));
    }

    /**
     * @param  array<string, mixed>  $setup
     */
    private function bookingUrl(array $setup): string
    {
        return '/book/'.$setup['tenant']->slug.'/'.$setup['location']->slug;
    }

    /**
     * @param  array<string, mixed>  $setup
     */
    private function slotsUrl(array $setup, string $date, Service $service): string
    {
        return $this->bookingUrl($setup).'/slots?date='.$date.'&service_ids[]='.$service->id;
    }

    public function test_the_appointment_list_follows_the_season(): void
    {
        ['setup' => $setup, 'service' => $service, 'staff' => $staff] = $this->salon();
        $this->summerSeason($setup);
        $this->visitAt('2026-06-15 10:00', $setup['location']->timezone);

        $inside = $this->getJson($this->slotsUrl($setup, self::IN_SEASON, $service))->assertOk();
        $this->assertNotEmpty($inside->json('slots'));
        $this->assertNull($inside->json('season_notice'));

        $outside = $this->getJson($this->slotsUrl($setup, self::OFF_SEASON, $service))->assertOk();
        $this->assertSame([], $outside->json('slots'));
        $this->assertSame([], $outside->json('staff_slots.'.$staff->id));
    }

    public function test_outside_the_season_the_notice_speaks_of_appointments(): void
    {
        $texts = [
            'Sie' => 'Schön, dass Sie da sind! An diesem Tag haben wir geschlossen. Ihren Termin können Sie schon jetzt buchen – wählen Sie einfach einen Tag ab dem 1. April.',
            'du' => 'Schön, dass du da bist! An diesem Tag haben wir geschlossen. Deinen Termin kannst du schon jetzt buchen – wähl einfach einen Tag ab dem 1. April.',
        ];

        foreach ($texts as $address => $text) {
            ['setup' => $setup, 'service' => $service] = $this->salon($address);
            $this->summerSeason($setup);
            $this->visitAt('2026-06-15 10:00', $setup['location']->timezone);

            $response = $this->getJson($this->slotsUrl($setup, self::OFF_SEASON, $service))->assertOk();

            $response->assertJsonPath('season_notice.text', $text);
            $response->assertJsonPath('season_notice.next_date', '2027-04-01');
            $response->assertJsonPath('season_notice.jump_label', 'Zum 1. April');
        }
    }

    public function test_without_any_open_day_the_notice_says_that_no_appointments_are_taken(): void
    {
        ['setup' => $setup, 'service' => $service] = $this->salon();
        $setup['location']->seasonPeriods()->create([
            'tenant_id' => $setup['tenant']->id,
            'start_year' => 2026, 'start_month' => 11, 'start_day' => 23,
            'end_year' => 2027, 'end_month' => 1, 'end_day' => 10,
        ]);
        $this->visitAt('2027-02-01 10:00', $setup['location']->timezone);

        $this->getJson($this->slotsUrl($setup, '2027-02-03', $service))->assertOk()
            ->assertJsonPath('season_notice.text', 'Zurzeit nehmen wir online keine Termine an. Schauen Sie gern später wieder vorbei.');
    }

    public function test_the_salon_calendar_is_trimmed_to_the_season_and_shows_the_notice(): void
    {
        ['setup' => $setup] = $this->salon();
        $setup['location']->seasonPeriods()->create([
            'tenant_id' => $setup['tenant']->id,
            'start_month' => 11, 'start_day' => 23, 'end_month' => 1, 'end_day' => 10,
        ]);
        $this->visitAt('2026-10-07 10:00', $setup['location']->timezone);
        $setup['location']->settings()->update(['max_advance_days' => 200]);

        $html = (string) $this->get($this->bookingUrl($setup))->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/id="salonDate"\s+min="2026-11-23"\s+max="2027-01-10"\s+value="2026-11-23"/', $html);
        $this->assertStringContainsString('data.season_notice || data.day_notice', $html);
    }

    public function test_without_a_season_the_salon_calendar_covers_the_advance_horizon(): void
    {
        ['setup' => $setup] = $this->salon();
        $setup['location']->settings()->update(['max_advance_days' => 90]);
        $this->visitAt('2026-10-07 10:00', $setup['location']->timezone);

        $html = (string) $this->get($this->bookingUrl($setup))->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/id="salonDate"\s+min="2026-10-07"\s+max="2027-01-05"\s+value="2026-10-07"/', $html);
    }
}
