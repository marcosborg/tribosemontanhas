<?php

use App\Models\CarTrack;
use App\Models\WeeklyVehicleExpense;
use App\Services\CarTrackClassificationService;
use App\Services\WeeklyMileageImporter;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $classifier = app(CarTrackClassificationService::class);
        CarTrack::where('classification_status', CarTrackClassificationService::STATUS_MANUAL)
            ->whereIn('classification_reason', ['missing_usage', 'missing_driver'])
            ->eachById(fn (CarTrack $track) => $classifier->resolvePendingDriver($track));

        $mileage = app(WeeklyMileageImporter::class);
        WeeklyVehicleExpense::with('tvde_week')
            ->where('status', WeeklyVehicleExpense::STATUS_REVIEW)
            ->where('status_reason', 'Sem motorista na semana')
            ->where('distance_km', 0)
            ->eachById(function (WeeklyVehicleExpense $expense) use ($mileage) {
                if ($expense->tvde_week) {
                    $mileage->validateParkedWeek($expense, $expense->tvde_week);
                }
            });
    }

    public function down(): void
    {
        // Keep resolved records because they may have been used in subsequent weekly accounts.
    }
};
