<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Prüfregeln und Meldungen für Öffnungszeiten und Saison. Die Seite
 * „Öffnungszeiten“ und der Einrichtungsassistent speichern über dieselben
 * Regeln, die Vorschau prüft ihre Fenster ebenso.
 * Die Grenzen stehen in config/swayy.php (opening_hours.*).
 *
 * Neben den Regeln für einzelne Felder prüft after() die Fenster eines Tages
 * gegeneinander: gleiche Uhrzeit, zu viele Fenster, Überschneidung. Eine
 * Liste, die mehr Zeilen hat als die Woche (das Siebenfache der Fenster je
 * Tag) oder der Tag zulässt, weist schon die Regel für die Liste ab, und
 * after() prüft sie nicht weiter: Die Prüfung der Überschneidung vergleicht
 * Paare und wächst quadratisch mit der Zahl der Zeilen.
 */
final class OpeningHoursRules
{
    /** Minuten eines Tages; ein Fenster über Mitternacht endet am nächsten Tag. */
    private const DAY_MINUTES = 1440;

    /** Minuten einer Woche: Die Woche läuft im Kreis, ein Fenster am Sonntagabend reicht in den Montag. */
    private const WEEK_MINUTES = 10080;

    /**
     * Das Raster eines Uhrzeitfelds (Attribut step) in Sekunden. Es folgt
     * opening_hours.time_step_minutes ($gridMinutes). Eine gespeicherte Zeit
     * neben dem Raster, etwa 11:32 bei Schritten von fünf Minuten, bekommt
     * Minutenschritte: Die Prüfung des Browsers lehnte sonst das Formular der
     * ganzen Woche wegen dieses Feldes ab. Ein leeres Feld folgt dem Raster.
     */
    public static function timeStep(?string $time, int $gridMinutes): int
    {
        $minutes = self::minutes($time);
        $grid = max(1, $gridMinutes);

        return ($minutes === null || $minutes % $grid === 0 ? $grid : 1) * 60;
    }

    /**
     * Regeln für die Woche beim Speichern.
     *
     * @return array<string, list<string>>
     */
    public static function rules(): array
    {
        return ['hours' => ['present', 'array', 'max:'.self::weekLimit()], 'hours.*' => ['array']] + self::fieldRules('hours.*.', withWeekday: true);
    }

    /**
     * Regeln für die Vorschau: ein Wochentag und die Fenster dieses Tages.
     *
     * @return array<string, list<string>>
     */
    public static function windowRules(): array
    {
        return [
            'weekday' => ['required', 'integer', 'between:0,6'],
            'windows' => ['present', 'array', 'max:'.self::dayLimit()],
            'windows.*' => ['array'],
        ] + self::fieldRules('windows.*.', withWeekday: false);
    }

    /**
     * Meldungen der Prüfung für eine Liste mit dem Namen $prefix ("hours"
     * beim Speichern, "windows" in der Vorschau). Sie nennen die Ursache und
     * den nächsten Schritt; jede Regel hat einen eigenen Text, damit keine
     * Standardmeldung von Laravel erscheint.
     *
     * @return array<string, string>
     */
    public static function messages(string $prefix = 'hours'): array
    {
        $format = __('Die Zeitfenster haben ein unbekanntes Format. Bitte die Seite neu laden und noch einmal speichern.');
        $weekday = __('Dieser Wochentag ist unbekannt. Bitte die Seite neu laden.');
        $time = __('Bitte die Uhrzeit als HH:MM eintragen, etwa 11:30.');

        $messages = [
            "{$prefix}.present" => $prefix === 'hours'
                ? __('Die Öffnungszeiten fehlen in der Anfrage. Bitte die Seite neu laden und noch einmal speichern.')
                : __('Die Zeitfenster fehlen in der Anfrage. Bitte die Seite neu laden.'),
            "{$prefix}.array" => $format,
            "{$prefix}.max" => $prefix === 'hours'
                ? __('Die Woche hat zu viele Zeitfenster (höchstens :max). Bitte Fenster zusammenlegen und erneut speichern.')
                : __('Der Tag hat zu viele Zeitfenster (höchstens :max). Bitte Fenster zusammenlegen.'),
            "{$prefix}.*.array" => __('Ein Zeitfenster hat ein unbekanntes Format. Bitte die Seite neu laden und noch einmal speichern.'),
            "{$prefix}.*.opens_at.required" => __('Bitte bei jedem Zeitfenster eintragen, wann es beginnt.'),
            "{$prefix}.*.opens_at.date_format" => $time,
            "{$prefix}.*.closes_at.required" => __('Bitte bei jedem Zeitfenster eintragen, wann es endet.'),
            "{$prefix}.*.closes_at.date_format" => $time,
            "{$prefix}.*.service_name.string" => __('Bitte die Bezeichnung als Text eintragen.'),
            "{$prefix}.*.service_name.max" => __('Die Bezeichnung darf höchstens :max Zeichen haben. Bitte kürzer fassen.'),
        ];

        $weekdayKeys = $prefix === 'hours' ? 'hours.*.weekday' : 'weekday';
        foreach (['required', 'integer', 'between'] as $rule) {
            $messages["{$weekdayKeys}.{$rule}"] = $weekday;
        }

        return $messages;
    }

    /**
     * Prüft die Fenster gegeneinander und liefert die Fehler nach Feld
     * ("hours.3.opens_at"). Der Schlüssel der Zeile bleibt, wie das Formular
     * ihn sendet (0, n1, c4). Zeilen mit unlesbarem Wochentag oder unlesbarer
     * Uhrzeit meldet schon die Prüfung der einzelnen Felder.
     *
     * - Öffnen und Schließen zur selben Uhrzeit ergeben ein Fenster von 24
     *   Stunden, wie die Buchungsseite es liest (TimeSlotService::makeWindow).
     * - Mehr Zeilen als die Woche (7 × opening_hours.windows_per_day_max) oder,
     *   bei $sameDay, der Tag zulässt: ein Fehler an der Liste ($prefix), sonst
     *   nichts. Die Gruppierung und die Prüfung der Überschneidung entfallen.
     * - Mehr Fenster als opening_hours.windows_per_day_max an einem Tag:
     *   Fehler am ersten überzähligen Fenster.
     * - Überschneidung auf der Zeitachse: Ein Fenster über Mitternacht endet am
     *   nächsten Tag und kann sich mit dessen Fenstern überschneiden, der
     *   Sonntag mit dem Montag. Fenster am frühen Morgen und am späten Abend
     *   desselben Wochentags liegen dagegen weit auseinander. Der Fehler steht
     *   am Fenster, das auf der Zeitachse später beginnt. Ein Fenster, das
     *   nicht nach seinem Beginn endet (auch bei gleicher Uhrzeit), reicht in den
     *   nächsten Tag: 10:00–10:00 überschneidet sich mit den Fenstern des
     *   Folgetags vor 10:00, 00:00–00:00 schließt dagegen genau an den Folgetag an.
     *
     * @param  array<array-key, mixed>  $rows  Zeilen mit weekday, opens_at, closes_at
     * @param  bool  $sameDay  alle Zeilen gehören zu einem Datum (Vorschau, dort ohne weekday): Die Zeitachse ist eine Gerade ohne Wochenkreis
     * @param  ?int  $maxWindows  Höchstzahl der Fenster je Tag; ohne Angabe gilt opening_hours.windows_per_day_max. Die Ausnahmen prüfen ihre eigene Grenze selbst und übergeben hier PHP_INT_MAX.
     * @return array<string, string>
     */
    public static function after(array $rows, string $prefix = 'hours', bool $sameDay = false, ?int $maxWindows = null): array
    {
        $max = $maxWindows ?? self::dayLimit();

        // Laravel führt die Prüfung nach den Regeln auch aus, wenn eine Regel schon abgewiesen hat.
        $rowLimit = $sameDay ? $max : self::weekOf($max);
        if (count($rows) > $rowLimit) {
            return [$prefix => self::tooMany($prefix, $rowLimit)];
        }

        $errors = [];

        /** @var array<int, list<array{key: array-key, day: int, opens: ?int, closes: ?int}>> $days */
        $days = [];
        foreach ($rows as $key => $row) {
            if (! is_array($row)) {
                continue;
            }
            $day = $sameDay ? 0 : self::weekday($row['weekday'] ?? null);
            if ($day === null) {
                continue;
            }
            $days[$day][] = [
                'key' => $key,
                'day' => $day,
                'opens' => self::minutes($row['opens_at'] ?? null),
                'closes' => self::minutes($row['closes_at'] ?? null),
            ];
        }

        foreach ($days as $windows) {
            if (count($windows) > $max) {
                $errors["{$prefix}.{$windows[$max]['key']}.opens_at"] = __('An einem Tag gehen höchstens :max Zeitfenster. Bitte Fenster zusammenlegen.', ['max' => $max]);
            }
        }

        foreach (self::overlaps(array_merge(...array_values($days)), weekly: ! $sameDay) as $key => $other) {
            $errors["{$prefix}.{$key}.opens_at"] ??= $other['day'] === null
                ? __('Dieses Zeitfenster überschneidet sich mit :window am selben Tag. Bitte die Zeiten anpassen oder die Fenster zusammenlegen.', ['window' => $other['window']])
                : __('Dieses Zeitfenster überschneidet sich mit :day :window. Bitte die Zeiten anpassen oder die Fenster zusammenlegen.', ['day' => $other['day'], 'window' => $other['window']]);
        }

        return $errors;
    }

    /**
     * Die Jahre, die eine einmalige Saison tragen darf: vom Vorjahr (eine
     * laufende Saison über den Jahreswechsel) bis
     * opening_hours.season_years_ahead Jahre im Voraus.
     *
     * @return array{0: int, 1: int}
     */
    public static function seasonYears(int $currentYear): array
    {
        return [$currentYear - 1, $currentYear + (int) config('swayy.opening_hours.season_years_ahead')];
    }

    /**
     * Regeln für die Saison. Bei einer jährlichen Saison zählen die
     * Jahresfelder nicht: Das Formular sendet sie auch verborgen mit.
     *
     * @return array<string, list<string>>
     */
    public static function seasonRules(bool $repeats, int $currentYear): array
    {
        [$first, $last] = self::seasonYears($currentYear);
        $year = ['required', 'integer', "between:{$first},{$last}"];

        return ($repeats ? [] : ['start_year' => $year, 'end_year' => $year]) + [
            'repeats_yearly' => ['nullable', 'boolean'],
            'label' => ['nullable', 'string', 'max:'.(int) config('swayy.opening_hours.season_label_max')],
            'start_month' => ['required', 'integer', 'between:1,12'],
            'start_day' => ['required', 'integer', 'between:1,31'],
            'end_month' => ['required', 'integer', 'between:1,12'],
            'end_day' => ['required', 'integer', 'between:1,31'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function seasonMessages(int $currentYear): array
    {
        [$first, $last] = self::seasonYears($currentYear);
        $year = __('Bitte das Jahr als Zahl von :first bis :last eintragen.', ['first' => $first, 'last' => $last]);
        $month = __('Bitte einen Monat aus der Liste wählen.');
        $day = __('Bitte den Tag als Zahl von 1 bis 31 eintragen.');
        $messages = [
            'label.string' => __('Bitte die Bezeichnung als Text eintragen.'),
            'label.max' => __('Die Bezeichnung darf höchstens :max Zeichen haben. Bitte kürzer fassen.'),
            'repeats_yearly.boolean' => __('Die Angabe „Jedes Jahr wiederholen“ ist unbekannt. Bitte die Seite neu laden.'),
        ];
        foreach (['required', 'integer', 'between'] as $rule) {
            $messages["start_year.{$rule}"] = $year;
            $messages["end_year.{$rule}"] = $year;
            $messages["start_month.{$rule}"] = $month;
            $messages["end_month.{$rule}"] = $month;
            $messages["start_day.{$rule}"] = $day;
            $messages["end_day.{$rule}"] = $day;
        }

        return $messages;
    }

    /** Höchstzahl der Fenster an einem Tag (opening_hours.windows_per_day_max). */
    private static function dayLimit(): int
    {
        return (int) config('swayy.opening_hours.windows_per_day_max');
    }

    /** Höchstzahl der Fenster einer Woche. */
    private static function weekLimit(): int
    {
        return self::weekOf(self::dayLimit());
    }

    /** Das Siebenfache einer Tagesgrenze; die Grenze PHP_INT_MAX („prüft der Aufrufer selbst“) bleibt, wie sie ist. */
    private static function weekOf(int $perDay): int
    {
        return $perDay > intdiv(PHP_INT_MAX, 7) ? PHP_INT_MAX : 7 * $perDay;
    }

    private static function tooMany(string $prefix, int $limit): string
    {
        return $prefix === 'hours'
            ? __('Die Woche hat zu viele Zeitfenster (höchstens :max). Bitte Fenster zusammenlegen und erneut speichern.', ['max' => $limit])
            : __('Der Tag hat zu viele Zeitfenster (höchstens :max). Bitte Fenster zusammenlegen.', ['max' => $limit]);
    }

    /**
     * Regeln der Felder eines Zeitfensters unter $path ("hours.*.").
     *
     * @return array<string, list<string>>
     */
    private static function fieldRules(string $path, bool $withWeekday): array
    {
        $rules = [];
        if ($withWeekday) {
            $rules[$path.'weekday'] = ['required', 'integer', 'between:0,6'];
        }

        return $rules + [
            $path.'opens_at' => ['required', 'date_format:H:i'],
            $path.'closes_at' => ['required', 'date_format:H:i'],
            $path.'service_name' => ['nullable', 'string', 'max:'.(int) config('swayy.opening_hours.name_max')],
        ];
    }

    /**
     * Fenster, die sich mit einem anderen Fenster überschneiden, auf der
     * Zeitachse der Woche (Montag 0:00 bis Sonntag 24:00, im Kreis) oder, bei
     * $weekly = false, auf einer Geraden für ein einzelnes Datum. Ein Fenster
     * beginnt zur Öffnungszeit seines Tages und dauert bis zur Schließzeit,
     * über Mitternacht bis zum nächsten Tag. Ergebnis: Schlüssel der Zeile, die
     * später beginnt => das andere Fenster mit Zeitraum ("11:00–15:00") und,
     * wenn es an einem anderen Wochentag beginnt, dessen Name. Je Fenster zählt
     * der erste Treffer. Endet ein Fenster nicht nach seinem Beginn, reicht es
     * in den nächsten Tag; bei gleicher Uhrzeit dauert es 24 Stunden.
     *
     * @param  list<array{key: array-key, day: int, opens: ?int, closes: ?int}>  $windows
     * @return array<array-key, array{window: string, day: ?string}>
     */
    private static function overlaps(array $windows, bool $weekly): array
    {
        $line = [];
        foreach ($windows as $order => $window) {
            if ($window['opens'] === null || $window['closes'] === null) {
                continue;
            }
            $start = ($weekly ? $window['day'] * self::DAY_MINUTES : 0) + $window['opens'];
            $length = $window['closes'] > $window['opens'] ? $window['closes'] - $window['opens'] : $window['closes'] - $window['opens'] + self::DAY_MINUTES;
            $line[] = $window + ['order' => $order, 'start' => $start, 'end' => $start + $length];
        }
        usort($line, fn (array $a, array $b) => [$a['start'], $a['order']] <=> [$b['start'], $b['order']]);

        // Im Kreis der Woche liegt jedes Fenster auch eine Woche früher und eine Woche später.
        $shifts = $weekly ? [0, self::WEEK_MINUTES, -self::WEEK_MINUTES] : [0];

        $found = [];
        foreach ($line as $i => $a) {
            foreach (array_slice($line, $i + 1) as $b) {
                foreach ($shifts as $shift) {
                    if ($a['start'] >= $b['end'] + $shift || $a['end'] <= $b['start'] + $shift) {
                        continue;
                    }
                    // Das Fenster, das auf der Zeitachse später beginnt, trägt den Fehler und nennt das andere.
                    [$later, $earlier] = [$b['start'] + $shift, $b['order']] > [$a['start'], $a['order']] ? [$b, $a] : [$a, $b];
                    $found[$later['key']] ??= [
                        'window' => self::clock($earlier['opens']).'–'.self::clock($earlier['closes']),
                        'day' => $weekly && $earlier['day'] !== $later['day'] ? Weekdays::NAMES[$earlier['day']] : null,
                    ];
                    break;
                }
            }
        }

        return $found;
    }

    private static function weekday(mixed $value): ?int
    {
        if (is_string($value) && ctype_digit($value)) {
            $value = (int) $value;
        }

        return is_int($value) && $value >= 0 && $value <= 6 ? $value : null;
    }

    /** Minuten seit Mitternacht für "HH:MM", sonst null. */
    private static function minutes(mixed $value): ?int
    {
        if (! is_string($value) || preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $value, $match) !== 1) {
            return null;
        }

        return (int) $match[1] * 60 + (int) $match[2];
    }

    private static function clock(int $minutes): string
    {
        return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
    }
}
