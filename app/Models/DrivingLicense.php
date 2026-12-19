<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DrivingLicense extends Model
{
    protected $primaryKey = 'license_number';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['license_number', 'national_id', 'license_type', 'issue_date', 'expiry_date'];

    protected $casts = ['issue_date' => 'date:Y-m-d', 'expiry_date' => 'date:Y-m-d'];

    public function person() { return $this->belongsTo(Person::class, 'national_id', 'national_id'); }
}
