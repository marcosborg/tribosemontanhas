<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CarTrack extends Model
{
    use SoftDeletes, HasFactory;

    public const CLASSIFICATION_REASONS = [
        'manual_driver' => 'Motorista atribuído manualmente',
        'normal_driver' => 'Motorista responsavel',
        'management_vehicle' => 'Viatura de gestao',
        'personal_usage' => 'Utilizacao pessoal',
        'missing_vehicle' => 'Matricula/viatura nao encontrada',
        'missing_usage' => 'Sem utilizacao ativa',
        'missing_driver' => 'Sem motorista imputavel',
        'missing_company' => 'Sem empresa na viatura',
        'annual_fee' => 'Anuidade Via Verde',
    ];

    public $table = 'car_tracks';

    protected $dates = [
        'date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'date',
        'license_plate',
        'value',
        'tvde_week_id',
        'vehicle_item_id',
        'driver_id',
        'company_id',
        'classification_status',
        'classification_reason',
        'source_filename',
        'source_row_number',
        'source_fingerprint',
        'service_description',
        'market_description',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function tvde_week()
    {
        return $this->belongsTo(TvdeWeek::class, 'tvde_week_id');
    }

    public function vehicle_item()
    {
        return $this->belongsTo(VehicleItem::class, 'vehicle_item_id');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}
