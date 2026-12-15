<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $table = 'persons';
    protected $primaryKey = 'national_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['national_id', 'full_name', 'phone', 'birth_date'];

    public function licenses() { return $this->hasMany(DrivingLicense::class, 'national_id', 'national_id'); }
    public function vehicles() { return $this->hasMany(Vehicle::class, 'owner_national_id', 'national_id'); }
}
