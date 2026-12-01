<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Ein buchbares Fenster eines Standorts: ohne Jahreszahl jedes Jahr (z. B.
 * 1. April bis 31. Oktober), mit start_year und end_year einmalig. Fällt kein
 * Fenster auf einen Tag, nimmt die Online-Buchung an diesem Tag keine
 * Reservierung an. Ohne Fenster gilt keine Einschränkung; ein abgelaufenes
 * einmaliges Fenster zählt weiter als Fenster. Welche Tage buchbar sind,
 * entscheidet der SeasonService.
 */
class SeasonPeriod extends Model
{
    use BelongsToTenant, HasFactory;

    protected $fillable = [
        'tenant_id', 'location_id', 'label',
        'start_month', 'start_day', 'end_month', 'end_day', 'sort_order',
        'start_year', 'end_year',
    ];

    protected function casts(): array
    {
        return [
            'start_month' => 'integer',
            'start_day' => 'integer',
            'end_month' => 'integer',
            'end_day' => 'integer',
            'sort_order' => 'integer',
            'start_year' => 'integer',
            'end_year' => 'integer',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /** @return array<int, string> */
    public static function months(): array
    {
        return [
            1 => 'Januar', 2 => 'Februar', 3 => 'März', 4 => 'April',
            5 => 'Mai', 6 => 'Juni', 7 => 'Juli', 8 => 'August',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Dezember',
        ];
    }

    public function repeatsYearly(): bool
    {
        return $this->start_year === null || $this->end_year === null;
    }

    /** Ist ein einmaliges Fenster am Tag $today (Standortzeit) schon vorbei? */
    public function isExpired(CarbonImmutable $today): bool
    {
        return ! $this->repeatsYearly()
            && sprintf('%04d-%02d-%02d', $this->end_year, $this->end_month, $this->end_day) < $today->toDateString();
    }

    /** Lesbare Spanne, z. B. „1. April – 31. Oktober“, bei einmaligen Fenstern mit Jahreszahlen. */
    public function rangeLabel(): string
    {
        $months = self::months();
        $part = fn (int $m, int $d, ?int $year): string => $d.'. '.($months[$m] ?? '').($year === null ? '' : ' '.$year);
        $once = ! $this->repeatsYearly();

        return $part($this->start_month, $this->start_day, $once ? $this->start_year : null)
            .' – '.$part($this->end_month, $this->end_day, $once ? $this->end_year : null);
    }
}
