<?php

namespace Tests\Feature;

use App\Http\Requests\StoreDriverRequest;
use App\Http\Requests\UpdateDriverRequest;
use App\Models\CarTrack;
use App\Models\TvdeWeek;
use App\Models\VehicleUsage;
use App\Models\WeeklyVehicleExpense;
use App\Services\CarTrackClassificationService;
use App\Services\WeeklyMileageImporter;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CarolinaCorrectionsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        DB::statement('CREATE TABLE vehicle_items (id INTEGER PRIMARY KEY, license_plate TEXT, vehicle_type TEXT, deleted_at TEXT)');
        DB::statement('CREATE TABLE vehicle_usages (id INTEGER PRIMARY KEY, vehicle_item_id INTEGER, driver_id INTEGER, start_date TEXT, end_date TEXT, usage_exceptions TEXT, created_at TEXT, updated_at TEXT, deleted_at TEXT)');
        DB::statement('CREATE TABLE car_tracks (id INTEGER PRIMARY KEY, vehicle_item_id INTEGER, driver_id INTEGER, company_id INTEGER, date TEXT, license_plate TEXT, classification_status TEXT, classification_reason TEXT, source_fingerprint TEXT, value REAL, tvde_week_id INTEGER, created_at TEXT, updated_at TEXT, deleted_at TEXT)');
        DB::statement('CREATE TABLE weekly_vehicle_expenses (id INTEGER PRIMARY KEY, vehicle_item_id INTEGER, driver_id INTEGER, status TEXT, status_reason TEXT, distance_km REAL, weekly_km REAL, extra_km REAL, created_at TEXT, updated_at TEXT, deleted_at TEXT)');
        DB::statement('CREATE TABLE weekly_vehicle_mileage_allocations (id INTEGER PRIMARY KEY, weekly_vehicle_expense_id INTEGER, is_manual INTEGER)');
    }

    public function test_both_driver_forms_require_a_nonnegative_allowance(): void
    {
        foreach ([new StoreDriverRequest(), new UpdateDriverRequest()] as $request) {
            $rules = ['weekly_km_allowance' => $request->rules()['weekly_km_allowance']];
            $this->assertTrue(validator([], $rules)->fails());
            $this->assertTrue(validator(['weekly_km_allowance' => 0], $rules)->passes());
            $this->assertTrue(validator(['weekly_km_allowance' => -1], $rules)->fails());
        }
    }

    public function test_mileage_requires_full_week_of_parked_usage(): void
    {
        $week = new TvdeWeek();
        $week->setRawAttributes(['start_date' => '2026-12-07', 'end_date' => '2026-12-13']);
        $expense = WeeklyVehicleExpense::create(['vehicle_item_id' => 1, 'distance_km' => 0, 'status' => 'review']);
        $usage = VehicleUsage::create([
            'vehicle_item_id' => 1, 'start_date' => '2026-12-07 00:00:00',
            'end_date' => '2026-12-13 12:00:00', 'usage_exceptions' => 'maintenance',
        ]);

        $importer = app(WeeklyMileageImporter::class);
        $this->assertFalse($importer->validateParkedWeek($expense, $week));
        $usage->update(['end_date' => null]);
        $this->assertTrue($importer->validateParkedWeek($expense, $week));
        $this->assertSame('ready', $expense->refresh()->status);
        $this->assertSame('Sem motorista na semana', $expense->status_reason);
        $this->assertEquals(0, $expense->weekly_km);
    }

    public function test_an_explicit_driver_resolves_a_toll_without_vehicle_usage(): void
    {
        DB::statement('CREATE TABLE company_expenses (id INTEGER PRIMARY KEY, source_type TEXT, source_fingerprint TEXT, updated_at TEXT, deleted_at TEXT)');
        DB::statement('CREATE TABLE company_parks (id INTEGER PRIMARY KEY, tvde_week_id INTEGER, company_id INTEGER, source_type TEXT, deleted_at TEXT)');
        $track = app(\App\Services\CarTrackManualEntryService::class)->save([
            'destination' => 'driver', 'driver_id' => 42, 'license_plate' => 'AA-00-AA',
            'date' => '2026-12-09 12:00:00', 'value' => 2.50, 'tvde_week_id' => 1,
        ]);

        $this->assertSame('driver', $track->classification_status);
        $this->assertSame('manual_driver', $track->classification_reason);
        $this->assertEquals(42, $track->driver_id);
    }

    public function test_usage_correction_resolves_pending_toll_without_overwriting_manual_driver(): void
    {
        DB::table('vehicle_items')->insert(['id' => 1, 'license_plate' => 'AA-00-AA', 'vehicle_type' => 'fleet']);
        $usage = VehicleUsage::create([
            'vehicle_item_id' => 1, 'driver_id' => 42, 'start_date' => '2026-12-07 00:00:00', 'usage_exceptions' => 'usage',
        ]);
        DB::table('car_tracks')->insert([
            ['id' => 1, 'vehicle_item_id' => 1, 'driver_id' => null, 'license_plate' => 'AA-00-AA', 'date' => '2026-12-09 12:00:00', 'classification_status' => 'manual', 'classification_reason' => 'missing_driver'],
            ['id' => 2, 'vehicle_item_id' => 1, 'driver_id' => 43, 'license_plate' => 'AA-00-AA', 'date' => '2026-12-09 12:00:00', 'classification_status' => 'driver', 'classification_reason' => 'manual_driver'],
        ]);

        app(CarTrackClassificationService::class)->resolvePendingForUsage($usage);

        $this->assertSame('driver', CarTrack::findOrFail(1)->classification_status);
        $this->assertEquals(42, CarTrack::findOrFail(1)->driver_id);
        $this->assertEquals(43, CarTrack::findOrFail(2)->driver_id);
    }
}
