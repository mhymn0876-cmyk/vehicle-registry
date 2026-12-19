<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $primaryKey = 'plate_number';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['plate_number', 'owner_national_id', 'chassis_number', 'make', 'model', 'color',
                           'manufacture_year', 'registration_expiry', 'inspection_expiry', 'insurance_company',
                           'insurance_expiry', 'road_tax_expiry'];

    protected $casts = [
        'registration_expiry' => 'date:Y-m-d', 'inspection_expiry' => 'date:Y-m-d',
        'insurance_expiry' => 'date:Y-m-d', 'road_tax_expiry' => 'date:Y-m-d',
    ];

    public function owner() { return $this->belongsTo(Person::class, 'owner_national_id', 'national_id'); }
}
