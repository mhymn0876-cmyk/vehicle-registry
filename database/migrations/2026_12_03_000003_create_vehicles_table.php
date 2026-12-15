<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// منظومة التسجيل (محاكاة): المركبات
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->string('plate_number', 20)->primary();
            $table->string('owner_national_id', 20);
            $table->string('chassis_number', 30)->unique();
            $table->string('make', 50);
            $table->string('model', 50);
            $table->string('color', 30)->nullable();
            $table->unsignedSmallInteger('manufacture_year')->nullable();
            $table->date('registration_expiry')->nullable();
            $table->timestamps();

            $table->foreign('owner_national_id')->references('national_id')->on('persons')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
