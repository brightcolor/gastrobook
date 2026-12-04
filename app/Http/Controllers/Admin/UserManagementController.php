<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Settings\Concerns\RespondsToSettingsForms;
use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Models\User;
use App\Rules\AssignableRole;
use App\Services\AuditLogger;
use App\Services\PlanLimitService;
use App\Support\ContactFieldRules;
use App\Support\RoleAssignment;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Einstellungen › Betrieb › Team & Rollen: Mitglieder, Rollen,
 * Standortfreigaben und offene Einladungen.
 */
class UserManagementController extends Controller
{
    use RespondsToSettingsForms;

    public function __construct(
        private readonly TenantContext $context,
        private readonly AuditLogger $audit,
        private readonly PlanLimitService $limits,
    ) {}

    public function index(Request $request)
    {
        $tenant = $this->context->tenant();
        $locations = $tenant->locations()->orderBy('name')->get();
        // Die zugeteilten Standorte gleich mitladen: Die Ansicht fragte sie
        // je Mitglied UND je Standort einzeln ab - bei elf Mitgliedern und
        // zehn Standorten waren das hundert zusaetzliche Abfragen fuer eine
        // einzige Seite.
        $memberships = $tenant->memberships()->with('user.allowedLocations:id,name')->get();

        return view('admin.users.index', [
            'tenant' => $tenant,
            'memberships' => $memberships,
            // Welche Mitgliedschaften die angemeldete Person aendern darf (siehe RoleAssignment::managementRefusal).
            'manageable' => $memberships->mapWithKeys(fn (TenantUser $m) => [
                $m->id => RoleAssignment::managementRefusal($request->user(), $tenant, $m->role) === null,
            ]),
            'invitations' => Invitation::whereNull('accepted_at')->where('expires_at', '>', now())->orderBy('expires_at')->get(),
            'roleOptions' => $this->labels($this->assignableRoles($request, $tenant)),
            'allRoles' => array_keys((array) config('permissions.roles')),
            'locations' => $locations,
            'hasSeveralLocations' => $locations->count() > 1,
            'canManageRoles' => $request->user()->canInTenant('users.roles.manage', $tenant),
            'tz' => $this->context->location()?->timezone ?? config('swayy.locations.default_timezone'),
        ]);
    }

    public function invite(Request $request)
    {
        $tenant = $this->context->tenant();

        if (! $this->limits->canAdd($tenant, 'max_users')) {
            return $this->limitReached($request, $tenant);
        }

        $validated = $request->validate([
            // max before email:rfc: since Laravel 13.44 an oversized address fails
            // the format check too, and the limit message must come first.
            'email' => ['required', 'bail', ContactFieldRules::emailMax(), 'email:rfc'],
            'role' => ['required', new AssignableRole($request->user(), $tenant)],
            'all_locations' => ['nullable', 'boolean'],
            'location_ids' => ['nullable', 'array'],
            'location_ids.*' => ['integer'],
        ], [
            'email.required' => __('Bitte die E-Mail-Adresse der Person eintragen.'),
            'email.email' => __('Die E-Mail-Adresse ist unvollständig. Bitte in der Form name@beispiel.de eintragen.'),
            'email.max' => __('Die E-Mail-Adresse ist zu lang. Bitte höchstens :max Zeichen verwenden.'),
            'role.required' => __('Bitte eine Rolle wählen.'),
        ]);

        $allLocations = $request->boolean('all_locations', true);
        if (! $allLocations && empty($validated['location_ids'])) {
            return $this->failed($request, 'location_ids', __('Bitte mindestens einen Standort auswählen oder „Alle Standorte“ anhaken.'));
        }

        // Existing user → direct membership, otherwise invitation token
        $user = User::where('email', strtolower($validated['email']))->first();
        if ($user !== null) {
            // Niemand aendert ueber diese Route seine eigene Freigabe. Sonst
            // reicht users.invite, um sich selbst in einen bisher gesperrten
            // Standort einzutragen - jede andere Aenderung an einer
            // Mitgliedschaft liegt hinter users.roles.manage.
            abort_if($user->id === $request->user()->id, 403, __('Deine eigene Rolle und deine Standorte ändert eine andere Person mit Rechten für das Team. Bitte sie darum.'));

            // Eine bestehende Mitgliedschaft bleibt, wie sie ist: Sie zu
            // erweitern ist eine Aenderung an fremden Rechten und gehoert
            // nicht zum Einladen. Eine neue entsteht unter der Sperre des
            // Tarifs, damit zwei gleichzeitige Einladungen nicht beide den
            // letzten freien Zugang bekommen.
            $membership = TenantUser::where('tenant_id', $tenant->id)->where('user_id', $user->id)->first()
                ?? $this->limits->createWithinLimit($tenant, 'max_users', function () use ($tenant, $user, $validated, $allLocations) {
                    $membership = TenantUser::firstOrCreate(
                        ['tenant_id' => $tenant->id, 'user_id' => $user->id],
                        ['role' => $validated['role'], 'all_locations' => $allLocations]
                    );

                    if ($membership->wasRecentlyCreated && ! $allLocations) {
                        $locationIds = collect($validated['location_ids'] ?? [])
                            ->filter(fn ($id) => $tenant->locations()->where('id', $id)->exists());
                        foreach ($locationIds as $locationId) {
                            DB::table('location_user')->insertOrIgnore([
                                'location_id' => $locationId,
                                'user_id' => $user->id,
                                'tenant_id' => $tenant->id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }

                    return $membership;
                });

            if ($membership === null) {
                return $this->limitReached($request, $tenant);
            }

            if (! $membership->wasRecentlyCreated) {
                // Rollen und Standorte ändern nur Personen mit users.roles.manage; die anderen erfahren, wer das kann.
                return $this->failed($request, 'email', $request->user()->canInTenant('users.roles.manage', $tenant)
                    ? __('Diese Person gehört schon zum Team. Rolle und Standorte änderst du direkt in der Liste.')
                    : __('Diese Person gehört schon zum Team. Rolle und Standorte ändert eine Person mit der Rolle :roles.', ['roles' => $this->roleManagerLabels()]));
            }

            $this->audit->log('user.added', $user, null, ['role' => $validated['role']]);

            return $this->saved($request, __(':name gehört jetzt zum Team.', ['name' => $user->name]), reload: true);
        }

        $invitation = Invitation::create([
            'tenant_id' => $tenant->id,
            'email' => strtolower($validated['email']),
            'role' => $validated['role'],
            'all_locations' => $allLocations,
            'location_ids' => $validated['location_ids'] ?? null,
            'invited_by' => $request->user()->id,
        ]);

        $this->audit->log('user.invited', $invitation, null, ['email' => $invitation->email, 'role' => $invitation->role]);

        return $this->saved($request, __('Einladung für :email angelegt. Den Link findest du unter „Offene Einladungen“ zum Kopieren.', [
            'email' => $invitation->email,
        ]), reload: true);
    }

    /**
     * Antwort, wenn der Tarif keinen weiteren Zugang zulässt.
     */
    private function limitReached(Request $request, Tenant $tenant)
    {
        $limit = (int) $tenant->limit('max_users');

        return $this->failed($request, 'email', trans_choice(
            'Dein Tarif umfasst einen Zugang, und der ist vergeben.|Dein Tarif umfasst :count Zugänge, und alle sind vergeben.',
            $limit,
            ['count' => $limit],
        ).' '.($request->user()->canInTenant('billing.manage', $tenant)
            ? __('Für weitere Personen den Tarif unter „Abo & Rechnungen“ wechseln oder einen Zugang entfernen.')
            : __('Für weitere Personen bitte eine Person mit Zugang zu „Abo & Rechnungen“ fragen.')));
    }

    /**
     * Welche Rollen darf dieser Benutzer vergeben?
     *
     * Die Regel steht in RoleAssignment; die Pruefung beim Speichern
     * (AssignableRole) nutzt dieselbe. Wer nur einladen darf, bekommt nur
     * Rollen angeboten, deren Rechte er selbst alle hat.
     *
     * @return array<int, string>
     */
    private function assignableRoles(Request $request, Tenant $tenant): array
    {
        $user = $request->user();

        return $user !== null ? RoleAssignment::assignable($user, $tenant) : [];
    }

    /**
     * Die Rollen, die Rollen und Standorte ändern dürfen (users.roles.manage),
     * als Satzteil: „Inhaber“ oder „Administration“. Sie ergeben sich aus
     * config/permissions.php und folgen jeder Änderung dort.
     */
    private function roleManagerLabels(): string
    {
        $labels = collect((array) config('permissions.roles'))
            ->filter(fn (mixed $permissions) => in_array('*', (array) $permissions, true) || in_array('users.roles.manage', (array) $permissions, true))
            ->keys()
            ->map(fn (string $role) => '„'.__("roles.{$role}.label").'“')
            ->values()
            ->all();
        $last = array_pop($labels);

        return $labels === [] ? (string) $last : implode(', ', $labels).' oder '.$last;
    }

    /**
     * @param  array<int, string>  $roles
     * @return array<string, string> Rolle => Bezeichnung
     */
    private function labels(array $roles): array
    {
        return collect($roles)->mapWithKeys(fn (string $role) => [$role => __("roles.{$role}.label")])->all();
    }

    public function updateRole(Request $request, TenantUser $membership)
    {
        $tenant = $this->context->tenant();
        abort_if($membership->tenant_id !== $tenant->id, 404);
        if ($refusal = RoleAssignment::managementRefusal($request->user(), $tenant, $membership->role)) {
            return $this->failed($request, 'role', $refusal);
        }

        $validated = $request->validate([
            'role' => ['required', new AssignableRole($request->user(), $tenant)],
        ]);

        // The last owner cannot be demoted
        if ($membership->role === 'tenant_owner' && $validated['role'] !== 'tenant_owner') {
            $owners = $tenant->memberships()->where('role', 'tenant_owner')->count();
            if ($owners <= 1) {
                return $this->failed($request, 'role', __('Der Betrieb braucht mindestens einen Inhaber. Mach zuerst eine andere Person zum Inhaber, dann kannst du diese Rolle ändern.'));
            }
        }

        $old = $membership->role;
        $membership->update(['role' => $validated['role']]);

        $this->audit->log('user.role_changed', $membership, ['role' => $old], ['role' => $validated['role']]);

        return $this->saved($request, __('Rolle von :name ist jetzt „:role“.', [
            'name' => $membership->user?->name,
            'role' => __("roles.{$validated['role']}.label"),
        ]));
    }

    /**
     * Standortfreigaben einer bestehenden Mitgliedschaft aendern.
     *
     * Frueher lief das ueber "Benutzer einladen" mit - und weil dort nur
     * `users.invite` verlangt wird, konnte sich damit jeder selbst einen
     * gesperrten Standort freischalten. Das Erweitern ist eine Aenderung an
     * fremden Rechten und gehoert darum hierher, hinter dasselbe Recht wie die
     * Rolle. Ohne diesen Weg gaebe es gar keinen mehr: Ein Mitglied, das
     * zusaetzlich an einem zweiten Standort arbeitet, muesste sonst entfernt
     * und neu eingeladen werden.
     */
    public function updateLocations(Request $request, TenantUser $membership)
    {
        $tenant = $this->context->tenant();
        abort_if($membership->tenant_id !== $tenant->id, 404);
        // Auch hier nicht die eigene Freigabe.
        abort_if($membership->user_id === $request->user()->id, 403, __('Deine eigene Rolle und deine Standorte ändert eine andere Person mit Rechten für das Team. Bitte sie darum.'));
        if ($refusal = RoleAssignment::managementRefusal($request->user(), $tenant, $membership->role)) {
            return $this->failed($request, 'role', $refusal);
        }

        $validated = $request->validate([
            'all_locations' => ['nullable', 'boolean'],
            'location_ids' => ['nullable', 'array'],
            'location_ids.*' => ['integer'],
        ]);

        $alle = $request->boolean('all_locations');
        $locationIds = $alle
            ? collect()
            : collect($validated['location_ids'] ?? [])
                ->map(fn ($id) => (int) $id)
                ->filter(fn (int $id) => $tenant->locations()->where('id', $id)->exists())
                ->values();

        // Eine Mitgliedschaft ohne "alle Standorte" und ohne einen einzigen
        // freigegebenen ist der Zustand, in dem gar kein Standort aufgeloest
        // werden kann - genau daran fiel frueher die Standortschranke auf.
        if (! $alle && $locationIds->isEmpty()) {
            return $this->failed($request, 'location_ids', __('Bitte mindestens einen Standort auswählen oder „Alle Standorte“ anhaken.'));
        }

        $vorher = [
            'all_locations' => (bool) $membership->all_locations,
            'location_ids' => DB::table('location_user')
                ->where('user_id', $membership->user_id)
                ->where('tenant_id', $tenant->id)
                ->pluck('location_id')->all(),
        ];

        DB::transaction(function () use ($membership, $tenant, $alle, $locationIds) {
            $membership->update(['all_locations' => $alle]);

            DB::table('location_user')
                ->where('user_id', $membership->user_id)
                ->where('tenant_id', $tenant->id)
                ->delete();

            foreach ($locationIds as $locationId) {
                DB::table('location_user')->insert([
                    'location_id' => $locationId,
                    'user_id' => $membership->user_id,
                    'tenant_id' => $tenant->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        $this->audit->log('user.locations_changed', $membership, $vorher, [
            'all_locations' => $alle,
            'location_ids' => $locationIds->all(),
        ]);

        return $this->saved($request, __('Standorte von :name gespeichert.', ['name' => $membership->user?->name]), reload: true);
    }

    public function remove(Request $request, TenantUser $membership)
    {
        $tenant = $this->context->tenant();
        abort_if($membership->tenant_id !== $tenant->id, 404);
        abort_if($membership->user_id === $request->user()->id, 422, __('Du kannst dich nicht selbst entfernen. Bitte eine andere Person mit Rechten für das Team fragen.'));
        if ($refusal = RoleAssignment::managementRefusal($request->user(), $tenant, $membership->role)) {
            return $this->failed($request, 'role', $refusal);
        }

        if ($membership->role === 'tenant_owner'
            && $tenant->memberships()->where('role', 'tenant_owner')->count() <= 1) {
            return $this->failed($request, 'role', __('Der Betrieb braucht mindestens einen Inhaber. Mach zuerst eine andere Person zum Inhaber, dann kannst du diese Person entfernen.'));
        }

        $name = $membership->user?->name;
        $this->audit->log('user.removed', $membership, ['user_id' => $membership->user_id, 'role' => $membership->role]);
        $membership->delete();

        return $this->saved($request, __(':name ist aus dem Team entfernt.', ['name' => $name]), reload: true);
    }

    public function deleteUser(Request $request, TenantUser $membership)
    {
        $tenant = $this->context->tenant();
        abort_if($membership->tenant_id !== $tenant->id, 404);
        abort_if($membership->user_id === $request->user()->id, 422, __('Dein eigenes Konto löschst du unter „Mein Konto“.'));
        if ($refusal = RoleAssignment::managementRefusal($request->user(), $tenant, $membership->role)) {
            return $this->failed($request, 'role', $refusal);
        }

        if ($membership->role === 'tenant_owner'
            && $tenant->memberships()->where('role', 'tenant_owner')->count() <= 1) {
            return $this->failed($request, 'delete', __('Der Betrieb braucht mindestens einen Inhaber. Mach zuerst eine andere Person zum Inhaber, dann kannst du dieses Konto löschen.'));
        }

        $user = User::findOrFail($membership->user_id);
        $otherTenants = $user->tenants()->where('tenants.id', '!=', $tenant->id)->exists();

        if ($otherTenants) {
            $this->audit->log('user.removed', $membership, ['user_id' => $user->id]);
            $membership->delete();

            return $this->saved($request, __(':name ist aus dem Team entfernt. Das Konto bleibt, weil die Person zu einem weiteren Betrieb gehört.', ['name' => $user->name]), reload: true);
        }

        $this->audit->log('user.deleted', $user, ['email' => $user->email, 'name' => $user->name]);
        $user->delete();

        return $this->saved($request, __('Das Konto von :name ist gelöscht.', ['name' => $user->name]), reload: true);
    }
}
