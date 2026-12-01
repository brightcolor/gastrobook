<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Location;
use App\Models\SeasonPeriod;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

/**
 * Buchbare Saisons im Admin anlegen, löschen und gegen Fehleingaben schützen.
 */
class SeasonAdminTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    public function test_a_season_window_can_be_created(): void
    {
        $setup = $this->createTenantSetup();
        $admin = $this->createMember($setup['tenant'], 'tenant_owner');
        $this->clearTenantContext();

        $this->actingAs($admin)->postJson('/admin/settings/seasons', [
            'label' => 'Sommersaison',
            'start_month' => 4, 'start_day' => 1,
            'end_month' => 10, 'end_day' => 31,
        ])->assertOk();

        $season = SeasonPeriod::withoutGlobalScopes()->sole();
        $this->assertSame('Sommersaison', $season->label);
        $this->assertSame(4, $season->start_month);
        $this->assertSame(31, $season->end_day);
        $this->assertSame($setup['location']->id, $season->location_id);
    }

    public function test_an_impossible_day_is_refused_with_a_clear_message(): void
    {
        $setup = $this->createTenantSetup();
        $admin = $this->createMember($setup['tenant'], 'tenant_owner');
        $this->clearTenantContext();

        $this->actingAs($admin)->postJson('/admin/settings/seasons', [
            'start_month' => 2, 'start_day' => 31, // 31. Februar gibt es nicht
            'end_month' => 10, 'end_day' => 31,
        ])->assertStatus(422)
            ->assertJsonPath(
                'errors.start_day.0',
                'Diesen Tag gibt es in dem Monat nicht. Bitte einen gültigen Tag wählen.'
            );

        $this->assertDatabaseCount('season_periods', 0);
    }

    public function test_a_season_can_be_deleted(): void
    {
        $setup = $this->createTenantSetup();
        $admin = $this->createMember($setup['tenant'], 'tenant_owner');
        $season = $setup['location']->seasonPeriods()->create([
            'tenant_id' => $setup['tenant']->id,
            'start_month' => 4, 'start_day' => 1, 'end_month' => 10, 'end_day' => 31,
        ]);
        $this->clearTenantContext();

        $this->actingAs($admin)->delete('/admin/settings/seasons/'.$season->id)->assertRedirect();

        $this->assertDatabaseCount('season_periods', 0);
    }

    public function test_a_season_of_another_tenant_is_not_reachable(): void
    {
        $setup = $this->createTenantSetup();
        $admin = $this->createMember($setup['tenant'], 'tenant_owner');
        $foreign = $this->createTenantSetup();
        $foreignSeason = $foreign['location']->seasonPeriods()->create([
            'tenant_id' => $foreign['tenant']->id,
            'start_month' => 4, 'start_day' => 1, 'end_month' => 10, 'end_day' => 31,
        ]);
        $this->clearTenantContext();

        $this->actingAs($admin)->delete('/admin/settings/seasons/'.$foreignSeason->id)->assertNotFound();

        $this->assertSame(1, SeasonPeriod::withoutGlobalScopes()->count());
    }

    public function test_the_opening_hours_page_shows_the_season_section(): void
    {
        $setup = $this->createTenantSetup();
        $admin = $this->createMember($setup['tenant'], 'tenant_owner');
        $setup['location']->seasonPeriods()->create([
            'tenant_id' => $setup['tenant']->id, 'label' => 'Sommersaison',
            'start_month' => 4, 'start_day' => 1, 'end_month' => 10, 'end_day' => 31,
        ]);
        $this->clearTenantContext();

        $this->actingAs($admin)->get('/admin/settings/opening-hours')
            ->assertOk()
            ->assertSee('Buchbare Saison', false)
            ->assertSee('Sommersaison', false)
            ->assertSee('1. April', false);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function oneTime(array $overrides = []): array
    {
        return array_merge([
            'label' => 'Weihnachtsmarkt',
            'repeats_yearly' => '0',
            'start_day' => 23, 'start_month' => 11, 'start_year' => 2026,
            'end_day' => 10, 'end_month' => 1, 'end_year' => 2027,
        ], $overrides);
    }

    /**
     * @return array{admin: User, location: Location}
     */
    private function ownerInDecember(): array
    {
        $setup = $this->createTenantSetup();
        $admin = $this->createMember($setup['tenant'], 'tenant_owner');
        $this->clearTenantContext();
        $this->travelTo(CarbonImmutable::parse('2026-12-01 10:00', $setup['location']->timezone));

        return ['admin' => $admin, 'location' => $setup['location']];
    }

    public function test_a_one_time_season_stores_its_years(): void
    {
        ['admin' => $admin] = $this->ownerInDecember();

        $this->actingAs($admin)->postJson('/admin/settings/seasons', $this->oneTime())->assertOk();

        $season = SeasonPeriod::withoutGlobalScopes()->sole();
        $this->assertSame(2026, $season->start_year);
        $this->assertSame(2027, $season->end_year);
        $this->assertFalse($season->repeatsYearly());
    }

    public function test_a_yearly_season_ignores_the_hidden_year_fields(): void
    {
        ['admin' => $admin] = $this->ownerInDecember();

        $this->actingAs($admin)->postJson('/admin/settings/seasons', $this->oneTime(['repeats_yearly' => '1', 'start_year' => 'x', 'end_year' => '']))
            ->assertOk();

        $season = SeasonPeriod::withoutGlobalScopes()->sole();
        $this->assertNull($season->start_year);
        $this->assertNull($season->end_year);
    }

    public function test_a_one_time_season_needs_both_years(): void
    {
        ['admin' => $admin] = $this->ownerInDecember();

        $this->actingAs($admin)->postJson('/admin/settings/seasons', $this->oneTime(['start_year' => '', 'end_year' => '']))
            ->assertStatus(422)
            ->assertJsonPath('errors.start_year.0', 'Bitte das Jahr als Zahl von 2025 bis 2031 eintragen.')
            ->assertJsonPath('errors.end_year.0', 'Bitte das Jahr als Zahl von 2025 bis 2031 eintragen.');

        $this->assertDatabaseCount('season_periods', 0);
    }

    public function test_the_year_limit_follows_the_setting(): void
    {
        config(['swayy.opening_hours.season_years_ahead' => 1]);
        ['admin' => $admin] = $this->ownerInDecember();

        $this->actingAs($admin)->postJson('/admin/settings/seasons', $this->oneTime(['start_year' => 2028, 'end_year' => 2029]))
            ->assertStatus(422)
            ->assertJsonPath('errors.start_year.0', 'Bitte das Jahr als Zahl von 2025 bis 2027 eintragen.');
    }

    public function test_the_end_must_not_lie_before_the_start(): void
    {
        ['admin' => $admin] = $this->ownerInDecember();

        $this->actingAs($admin)->postJson('/admin/settings/seasons', $this->oneTime(['end_year' => 2026]))
            ->assertStatus(422)
            ->assertJsonPath('errors.end_year.0', 'Das Ende liegt vor dem Beginn. Bitte ein späteres Ende wählen. Geht die Saison über den Jahreswechsel, gehört beim Ende das Folgejahr dazu.');
    }

    public function test_a_season_in_the_past_is_refused(): void
    {
        ['admin' => $admin] = $this->ownerInDecember();

        $this->actingAs($admin)->postJson('/admin/settings/seasons', $this->oneTime(['start_year' => 2025, 'end_year' => 2026]))
            ->assertStatus(422)
            ->assertJsonPath('errors.end_year.0', 'Diese Saison liegt in der Vergangenheit. Bitte ein Ende ab heute wählen.');
    }

    public function test_the_leap_day_needs_a_leap_year(): void
    {
        ['admin' => $admin] = $this->ownerInDecember();

        $this->actingAs($admin)->postJson('/admin/settings/seasons', $this->oneTime([
            'start_day' => 29, 'start_month' => 2, 'start_year' => 2027, 'end_day' => 31, 'end_month' => 3,
        ]))->assertStatus(422)
            ->assertJsonPath('errors.start_day.0', 'Diesen Tag gibt es in dem Monat nicht. Bitte einen gültigen Tag wählen.');
    }

    public function test_the_list_marks_one_time_and_expired_seasons(): void
    {
        ['admin' => $admin, 'location' => $location] = $this->ownerInDecember();
        foreach ([[2026, 2027, 'Winter'], [2025, 2026, 'Vorjahr']] as [$from, $until, $label]) {
            $location->seasonPeriods()->create([
                'tenant_id' => $location->tenant_id, 'label' => $label,
                'start_year' => $from, 'start_month' => 11, 'start_day' => 23,
                'end_year' => $until, 'end_month' => 1, 'end_day' => 10,
            ]);
        }

        $this->actingAs($admin)->get('/admin/settings/opening-hours')
            ->assertOk()
            ->assertSee('23. November 2026 – 10. Januar 2027')
            ->assertSee('Einmalig')
            ->assertSee('Abgelaufen')
            ->assertSee('Jedes Jahr wiederholen');
    }
}
