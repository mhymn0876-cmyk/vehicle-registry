<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $primaryKey = 'plate_number';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['plate_number', 'owner_national_id', 'chassis_number', 'make', 'model', 'color',
                           'manufacture_year', 'registration_expiry'];

    public function owner() { return $this->belongsTo(Person::class, 'owner_national_id', 'national_id'); }
}
