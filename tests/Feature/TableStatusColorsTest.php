<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TenantType;
use App\Mail\TemplatedMail;
use App\Models\Reservation;
use App\Services\NotificationTemplateRenderer;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\CreatesTenants;
use Tests\Concerns\ReadsSwayyConfig;
use Tests\TestCase;

/**
 * Freie Tische sind in allen Tischplänen grün, belegte rot, und die
 * Reservierungsbestätigung nennt den Tisch.
 */
class TableStatusColorsTest extends TestCase
{
    use CreatesTenants, ReadsSwayyConfig, RefreshDatabase;

    public function test_defaults_are_green_for_free_and_red_for_occupied(): void
    {
        [$config] = $this->swayyConfig([]);

        $this->assertSame('#22c55e', $config['ui']['table_free_color']);
        $this->assertSame('#dc2626', $config['ui']['table_occupied_color']);
    }

    public function test_colors_come_from_the_environment_and_reject_typos(): void
    {
        [$config] = $this->swayyConfig(['SWAYY_UI_TABLE_FREE_COLOR' => '#00AA00', 'SWAYY_UI_TABLE_OCCUPIED_COLOR' => 'rot']);

        $this->assertSame('#00aa00', $config['ui']['table_free_color']);
        $this->assertSame('#dc2626', $config['ui']['table_occupied_color']);
        $this->assertDocumentedInEnvExample([
            'SWAYY_UI_TABLE_FREE_COLOR', 'SWAYY_UI_TABLE_OCCUPIED_COLOR', 'SWAYY_UI_TABLE_UNSUITABLE_COLOR',
            'SWAYY_UI_TABLE_UNAVAILABLE_COLOR', 'SWAYY_UI_TABLE_NO_SHOW_COLOR',
        ]);
    }

    public function test_public_booking_page_uses_the_configured_colors_with_readable_text(): void
    {
        config(['swayy.ui.table_free_color' => '#aaeeaa', 'swayy.ui.table_occupied_color' => '#990000']);
        $setup = $this->createTenantSetup();
        $setup['location']->settings->update(['public_floorplan_enabled' => true]);
        $this->clearTenantContext();

        $html = $this->get('/book/'.$setup['tenant']->slug.'/'.$setup['location']->slug)->assertOk()->getContent();

        // Legende und Plan nehmen dieselben Werte; die Schrift passt sich der Fläche an.
        $this->assertStringContainsString('background:#aaeeaa', $html);
        $this->assertStringContainsString('background:#990000', $html);
        $this->assertStringContainsString('"available":{"background":"#aaeeaa","text":"#1c1917"}', $html);
        $this->assertStringContainsString('"occupied":{"background":"#990000","text":"#ffffff"}', $html);
        // Auch die gelben Tische stehen in der Legende.
        $this->assertStringContainsString('style="background:#fde68a"></span>Größe passt nicht', $html);
    }

    public function test_online_booking_with_chosen_table_sends_a_mail_naming_it(): void
    {
        Mail::fake();
        $setup = $this->createTenantSetup();
        $setup['location']->settings->update(['public_floorplan_enabled' => true]);
        $this->clearTenantContext();

        $this->post('/book/'.$setup['tenant']->slug.'/'.$setup['location']->slug, [
            'date' => CarbonImmutable::now('Europe/Berlin')->addDay()->toDateString(), 'time' => '19:00', 'party_size' => 2,
            'name' => 'Max Mustermann', 'email' => 'gast@example.test', 'phone' => '+49 451 123456',
            'table_id' => $setup['tables'][1]->id, 'privacy_accepted' => '1',
        ])->assertRedirect();

        Mail::assertQueued(TemplatedMail::class, fn (TemplatedMail $mail): bool => $mail->frame?->type === 'reservation_confirmed'
            && str_contains($mail->mailBody, 'Tisch: T2'));
    }

    public function test_admin_table_plans_use_the_same_colors(): void
    {
        config(['swayy.ui.table_free_color' => '#117711', 'swayy.ui.table_occupied_color' => '#771111']);
        $setup = $this->createTenantSetup();
        $owner = $this->createMember($setup['tenant']);

        foreach (['/admin/reservations/create', '/admin/floorplan'] as $url) {
            $html = $this->actingAs($owner)->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('#117711', $html, $url);
            $this->assertStringContainsString('#771111', $html, $url);
        }
    }

    public function test_confirmation_mail_names_the_table(): void
    {
        $setup = $this->createTenantSetup();
        $reservation = $this->reservation($setup);
        $reservation->tables()->attach($setup['tables'][1]->id);

        $renderer = app(NotificationTemplateRenderer::class);
        $this->assertStringContainsString("\nTisch: T2\n", $renderer->render('reservation_confirmed', $reservation)['body']);

        $setup['location']->settings->update(['guest_address' => 'du']);
        $this->assertStringContainsString("\nTisch: T2\n", $renderer->render('reservation_confirmed', $reservation->fresh())['body']);
    }

    public function test_confirmation_mail_does_not_repeat_the_word_table(): void
    {
        $setup = $this->createTenantSetup();
        $setup['tables'][1]->update(['name' => 'Tisch 7']);
        $reservation = $this->reservation($setup);
        $reservation->tables()->attach($setup['tables'][1]->id);

        $body = app(NotificationTemplateRenderer::class)->render('reservation_confirmed', $reservation)['body'];

        $this->assertStringContainsString("\nTisch: 7\n", $body);

        $setup['tables'][1]->update(['name' => 'Lounge 4 mit Feuerstelle']);
        $body = app(NotificationTemplateRenderer::class)->render('reservation_confirmed', $reservation->fresh())['body'];

        $this->assertStringContainsString("\nTisch: Lounge 4 mit Feuerstelle\n", $body);
    }

    public function test_confirmation_mail_without_table_has_no_table_line(): void
    {
        $setup = $this->createTenantSetup();

        $body = app(NotificationTemplateRenderer::class)->render('reservation_confirmed', $this->reservation($setup))['body'];

        $this->assertStringNotContainsString('Tisch:', $body);
        $this->assertStringContainsString('Reservierungsnummer:', $body);
    }

    public function test_salon_template_editor_offers_no_table_line(): void
    {
        $setup = $this->createTenantSetup();
        $setup['tenant']->update(['type' => TenantType::Salon]);
        $owner = $this->createMember($setup['tenant']);

        $html = $this->actingAs($owner)->get('/admin/templates')->assertOk()->getContent();

        $this->assertStringNotContainsString('{table_name}', $html);
    }

    /**
     * @param  array<string, mixed>  $setup
     */
    private function reservation(array $setup): Reservation
    {
        $start = CarbonImmutable::now('Europe/Berlin')->addDay()->setTime(19, 0);

        return Reservation::create([
            'tenant_id' => $setup['tenant']->id,
            'location_id' => $setup['location']->id,
            'party_size' => 2,
            'reservation_date' => $start->toDateString(),
            'start_at' => $start->utc(),
            'end_at' => $start->addMinutes(120)->utc(),
            'timezone' => 'Europe/Berlin',
            'status' => 'confirmed',
            'source' => 'online',
            'guest_name_snapshot' => 'Max Mustermann',
        ]);
    }
}
