<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Location;
use App\Models\SeasonPeriod;
use Carbon\CarbonImmutable;

/**
 * Buchbare Saisons: Fenster je Standort, jährlich oder einmalig. Ein Tag ist
 * buchbar, wenn er in mindestens ein Fenster fällt. Ohne Fenster gilt keine
 * Einschränkung (abwärtskompatibel). Jährliche Fenster werden über
 * Monat*100+Tag verglichen, damit der Jahreswechsel natürlich funktioniert;
 * einmalige über das ganze Datum.
 */
class SeasonService
{
    public function isBookable(Location $location, CarbonImmutable $localDate): bool
    {
        $periods = $location->seasonPeriods;

        if ($periods->isEmpty()) {
            return true;
        }

        foreach ($periods as $period) {
            if ($this->withinWindow($localDate, $period)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Der nächste lokale Tag ab $fromLocal, der wieder in Saison liegt – für den
     * freundlichen Hinweis auf der Buchungsseite. null, wenn kein Fenster
     * gesetzt ist (dann gibt es keine Saison-Sperre).
     */
    public function nextOpening(Location $location, CarbonImmutable $fromLocal): ?CarbonImmutable
    {
        if ($location->seasonPeriods->isEmpty()) {
            return null;
        }

        $day = $fromLocal->startOfDay();

        // Ein voller Jahreskreis genügt, um bei jedem jährlichen Fenster den
        // nächsten Start zu treffen.
        for ($i = 0; $i <= 366; $i++) {
            if ($this->isBookable($location, $day)) {
                return $day;
            }
            $day = $day->addDay();
        }

        // Ein einmaliges Fenster kann weiter als ein Jahr entfernt beginnen.
        $later = $location->seasonPeriods
            ->reject(fn (SeasonPeriod $period) => $period->repeatsYearly())
            ->map(fn (SeasonPeriod $period) => $fromLocal->startOfDay()->setDate($period->start_year, $period->start_month, $period->start_day))
            ->filter(fn (CarbonImmutable $start) => $start->gte($fromLocal->startOfDay()))
            ->sortBy(fn (CarbonImmutable $start) => $start->getTimestamp())
            ->first();

        return $later;
    }

    /**
     * Erster und letzter buchbarer Tag zwischen $from und $until (beide
     * einschließlich) – für die Grenzen des Kalenders auf der Buchungsseite.
     * Ohne Fenster ist das der ganze Zeitraum; null, wenn darin kein einziger
     * Tag in Saison liegt.
     *
     * @return array{first: CarbonImmutable, last: CarbonImmutable}|null
     */
    public function bookableWindow(Location $location, CarbonImmutable $from, CarbonImmutable $until): ?array
    {
        $from = $from->startOfDay();
        $until = $until->startOfDay();

        if ($location->seasonPeriods->isEmpty()) {
            return ['first' => $from, 'last' => $until];
        }

        $first = null;
        $last = null;

        for ($day = $from; $day->lte($until); $day = $day->addDay()) {
            if ($this->isBookable($location, $day)) {
                $first ??= $day;
                $last = $day;
            }
        }

        return $first === null || $last === null ? null : ['first' => $first, 'last' => $last];
    }

    private function withinWindow(CarbonImmutable $date, SeasonPeriod $period): bool
    {
        $md = $date->month * 100 + $date->day;
        $start = $period->start_month * 100 + $period->start_day;
        $end = $period->end_month * 100 + $period->end_day;

        if (! $period->repeatsYearly()) {
            $day = $date->year * 10000 + $md;

            return $day >= $period->start_year * 10000 + $start && $day <= $period->end_year * 10000 + $end;
        }

        return $start <= $end
            ? ($md >= $start && $md <= $end)
            : ($md >= $start || $md <= $end);
    }
}
