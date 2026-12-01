<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Einmalige Saisons: Beide Jahre leer heißt „jedes Jahr“, damit
     * bestehende Zeilen unverändert gelten. Jede Spalte wird einzeln geprüft,
     * weil der Container bei einem zweiten Lauf nicht scheitern darf.
     */
    public function up(): void
    {
        foreach (['start_year' => 'sort_order', 'end_year' => 'start_year'] as $column => $after) {
            if (! Schema::hasColumn('season_periods', $column)) {
                Schema::table('season_periods', function (Blueprint $table) use ($column, $after) {
                    $table->unsignedSmallInteger($column)->nullable()->after($after);
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['start_year', 'end_year'] as $column) {
            if (Schema::hasColumn('season_periods', $column)) {
                Schema::table('season_periods', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
