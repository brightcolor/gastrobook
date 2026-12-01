# Einmalige Saison mit Jahreszahl: Umsetzungsplan

> **For agentic workers:** REQUIRED SUB-SKILL: superpowers:executing-plans.
> Umsetzung in der laufenden Sitzung, ohne Subagenten (Agenten brauchen die
> Freigabe von Mathias).

**Goal:** Eine Saison lässt sich einmalig mit Jahreszahl anlegen.

**Architecture:** `season_periods` bekommt `start_year` und `end_year` (beide
leer = jedes Jahr). Die Datumsfrage bleibt allein im `SeasonService`.

**Spec:** `docs/superpowers/specs/2026-12-01-season-one-time-design.md`

## Global Constraints

- Anfragen ohne `repeats_yearly` legen eine jährliche Saison an.
- `SWAYY_OPENING_HOURS_SEASON_YEARS_AHEAD`, Vorgabe 5 (1 bis 20).
- Migration läuft beliebig oft.
- Meldungen deutsch mit Ursache und nächstem Schritt, Bezeichner englisch.
- Changelog mit `@@VERSION@@`, `config/version.php` bleibt unverändert.

## Review Focus

- Abgelaufene einmalige Saison als einzige: nichts buchbar, verständlicher Hinweis.
- Jahresfelder im verborgenen Zustand werden mitgesendet: bei jährlicher Saison ignoriert.
- 29. Februar in einem Jahr ohne Schalttag: abgelehnt.
- Nächster Start liegt mehr als 366 Tage voraus: wird trotzdem gefunden.
- Warteliste per direktem POST für einen Tag außerhalb der Saison: abgelehnt.

---

### Task 1: Datenmodell und Datumslogik

**Files:** neue Migration `database/migrations/2026_12_01_100000_add_years_to_season_periods.php`,
`app/Models/SeasonPeriod.php`, `app/Services/SeasonService.php`,
Test `tests/Unit/SeasonServiceTest.php`.

**Produces:** `SeasonPeriod::repeatsYearly(): bool`,
`SeasonPeriod::isExpired(CarbonImmutable $today): bool`, `rangeLabel()` mit
Jahreszahlen bei einmaligen Saisons.

- [ ] Tests: einmaliges Fenster (Grenztage, Folgejahr gesperrt), abgelaufen und
  allein (nichts buchbar, `nextOpening` null), Start weiter als 366 Tage,
  einmalig neben jährlich, `rangeLabel` und `isExpired`.
- [ ] Fehlschlag ansehen, umsetzen, Lauf grün, Commit.

### Task 2: Anlegen und Liste

**Files:** `app/Support/OpeningHoursRules.php` (`seasonRules(bool $repeats, int $year)`),
`app/Http/Controllers/Admin/Settings/OpeningHoursController.php`,
`config/swayy.php`, `app/Models/AuditLog.php`,
`resources/views/admin/settings/opening-hours.blade.php`,
Test `tests/Feature/SeasonAdminTest.php`.

- [ ] Tests: einmalig anlegen, Jahr fehlt, Ende vor Beginn, Vergangenheit,
  29.02.2027, verborgene Jahresfelder, andere Grenze per Config, Liste zeigt
  „Einmalig“ und „Abgelaufen“.
- [ ] Fehlschlag ansehen, umsetzen, Lauf grün, Commit.

### Task 3: Buchungswege und Meldungen

**Files:** `app/Http/Controllers/Public/PublicBookingController.php`
(`seasonNotice`, `joinWaitlist`, Salon-Meldung),
`app/Services/ReservationLifecycleService.php` (`reasonMessage`,
`availabilityMessage`), Tests `tests/Feature/SeasonNoticeTest.php`,
`tests/Feature/SeasonAvailabilityTest.php`.

- [ ] Tests: Kalender endet am 10.01.2027 auch im Mai 2027 gesperrt, Hinweis
  ohne künftigen Tag (du und Sie), Warteliste abgelehnt und innerhalb der
  Saison angenommen, Meldungen zu `outside_season`.
- [ ] Fehlschlag ansehen, umsetzen, Lauf grün, Commit.

### Task 4: Anleitung und Abschlussprüfung

**Files:** `CHANGELOG.md`, `README.md`,
`docs/handbuch/03-online-buchungen/02-zeiten-und-regeln.md`.

- [ ] Texte nachziehen, `php artisan test`, `vendor/bin/phpstan analyse`,
  `vendor/bin/pint --test`, JS-Tests, Build, PostgreSQL-Lauf, Browserprüfung.
