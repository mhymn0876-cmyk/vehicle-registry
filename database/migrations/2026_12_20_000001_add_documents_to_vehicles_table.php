<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// أوراق المركبة: الفحص الفني والتأمين والدمغة (الترخيص موجود من قبل: registration_expiry)
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->date('inspection_expiry')->nullable()->after('registration_expiry');   // الفحص الفني
            $table->string('insurance_company', 100)->nullable()->after('inspection_expiry');
            $table->date('insurance_expiry')->nullable()->after('insurance_company');       // التأمين
            $table->date('road_tax_expiry')->nullable()->after('insurance_expiry');         // الدمغة (رسم الطرق)
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn(['inspection_expiry', 'insurance_company', 'insurance_expiry', 'road_tax_expiry']);
        });
    }
};
