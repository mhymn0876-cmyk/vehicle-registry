<?php

use App\Models\DrivingLicense;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 1) التحقق من الهوية: الرقم الوطني + رقم رخصة القيادة
Route::post('/verify', function (Request $request) {
    $data = $request->validate([
        'national_id'    => 'required|string',
        'license_number' => 'required|string',
    ]);

    $license = DrivingLicense::with('person')
        ->where('national_id', $data['national_id'])
        ->where('license_number', $data['license_number'])
        ->first();

    if (! $license) {
        return response()->json(['valid' => false, 'message' => 'البيانات غير متطابقة'], 404);
    }

    return response()->json(['valid' => true, 'person' => $license->person, 'license' => $license]);
});

// 2) كل المركبات المسجلة باسم رقم وطني
Route::get('/persons/{nationalId}/vehicles', function (string $nationalId) {
    return Vehicle::where('owner_national_id', $nationalId)->get();
});

// 3) مركبة برقم اللوحة (للشرطي عند تحرير مخالفة)
Route::get('/vehicles/{plate}', function (string $plate) {
    return Vehicle::with('owner')->findOrFail($plate);
});

// 4) رخصة القيادة لشخص برقمه الوطني (لما يكون السائق هو مالك المركبة)
Route::get('/persons/{nationalId}/license', function (string $nationalId) {
    return DrivingLicense::with('person')->where('national_id', $nationalId)->latest('expiry_date')->firstOrFail();
});

// 5) رخصة القيادة برقمها، مع اسم صاحبها (لما يكون السائق شخص آخر)
Route::get('/licenses/{number}', function (string $number) {
    return DrivingLicense::with('person')->findOrFail(strtoupper($number));
});
