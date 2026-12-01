<?php

declare(strict_types=1);

namespace Tests\Feature;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

/**
 * Außerhalb der Saison bekommt der Gast keinen leeren Kalender, sondern einen
 * warmen Hinweis mit dem nächsten Saisonstart.
 */
class SeasonNoticeTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    /**
     * @param  array<string, mixed>  $setup
     */
    private function prepare(array $setup, string $guestAddress = 'Sie'): void
    {
        $setup['location']->settings()->update([
            'max_advance_days' => 365, 'min_lead_minutes' => 0, 'guest_address' => $guestAddress,
        ]);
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

    public function test_out_of_season_the_response_names_the_next_opening(): void
    {
        $setup = $this->createTenantSetup();
        $this->prepare($setup);
        $this->clearTenantContext();
        $this->travelTo(CarbonImmutable::parse('2026-06-15 10:00', $setup['location']->timezone));

        $resp = $this->getJson($this->slotsUrl($setup, '2026-12-02'))->assertOk();

        $resp->assertJsonPath('season_notice.next_date', '2027-04-01');
        $resp->assertJsonPath('season_notice.jump_label', 'Zum 1. April');

        // Gebucht werden kann schon jetzt – nur der gewählte Tag liegt außerhalb.
        // Der Text darf nicht klingen, als öffne die Buchung erst zum Saisonstart.
        $text = (string) $resp->json('season_notice.text');
        $this->assertStringContainsString('schon jetzt', $text);
        $this->assertStringContainsString('ab dem 1. April', $text);
        $this->assertStringNotContainsString('wieder ab dem', $text);
    }

    public function test_the_notice_follows_the_informal_tone(): void
    {
        $setup = $this->createTenantSetup();
        $this->prepare($setup, 'du');
        $this->clearTenantContext();
        $this->travelTo(CarbonImmutable::parse('2026-06-15 10:00', $setup['location']->timezone));

        $text = (string) $this->getJson($this->slotsUrl($setup, '2026-12-02'))->assertOk()->json('season_notice.text');

        $this->assertStringContainsString('du da bist', $text);
        $this->assertStringContainsString('Reservieren kannst du schon jetzt', $text);
        $this->assertStringNotContainsString('Sie da sind', $text);
    }

    public function test_in_season_there_is_no_notice(): void
    {
        $setup = $this->createTenantSetup();
        $this->prepare($setup);
        $this->clearTenantContext();
        $this->travelTo(CarbonImmutable::parse('2026-06-15 10:00', $setup['location']->timezone));

        $this->assertNull($this->getJson($this->slotsUrl($setup, '2026-07-01'))->assertOk()->json('season_notice'));
    }

    /**
     * @param  array<string, mixed>  $setup
     */
    private function prepareOneTime(array $setup, string $guestAddress): void
    {
        $setup['location']->settings()->update([
            'max_advance_days' => 365, 'min_lead_minutes' => 0, 'guest_address' => $guestAddress,
        ]);
        $setup['location']->seasonPeriods()->create([
            'tenant_id' => $setup['tenant']->id,
            'start_year' => 2026, 'start_month' => 11, 'start_day' => 23,
            'end_year' => 2027, 'end_month' => 1, 'end_day' => 10,
        ]);
    }

    public function test_after_the_last_one_time_season_the_notice_says_that_nothing_is_open(): void
    {
        foreach (['Sie' => 'Schauen Sie gern später wieder vorbei.', 'du' => 'Schau gern später wieder vorbei.'] as $address => $ending) {
            $setup = $this->createTenantSetup();
            $this->prepareOneTime($setup, $address);
            $this->clearTenantContext();
            $this->travelTo(CarbonImmutable::parse('2027-02-01 10:00', $setup['location']->timezone));

            $resp = $this->getJson($this->slotsUrl($setup, '2027-02-03'))->assertOk();

            $resp->assertJsonPath('season_notice.text', 'Zurzeit nehmen wir online keine Reservierungen an. '.$ending);
            $resp->assertJsonPath('season_notice.next_date', null);
        }
    }

    public function test_while_the_one_time_season_still_runs_a_later_day_asks_for_another_day(): void
    {
        $setup = $this->createTenantSetup();
        $this->prepareOneTime($setup, 'Sie');
        $this->clearTenantContext();
        $this->travelTo(CarbonImmutable::parse('2026-12-01 10:00', $setup['location']->timezone));

        $text = (string) $this->getJson($this->slotsUrl($setup, '2027-01-13'))->assertOk()->json('season_notice.text');

        $this->assertSame('An diesem Tag haben wir geschlossen. Wählen Sie gern einen anderen Tag.', $text);
    }
}
