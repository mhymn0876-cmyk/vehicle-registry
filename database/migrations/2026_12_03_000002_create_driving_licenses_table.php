<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// منظومة التسجيل (محاكاة): رخص القيادة
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driving_licenses', function (Blueprint $table) {
            $table->string('license_number', 30)->primary();
            $table->string('national_id', 20);
            $table->string('license_type', 50);
            $table->date('issue_date');
            $table->date('expiry_date');
            $table->timestamps();

            $table->foreign('national_id')->references('national_id')->on('persons')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driving_licenses');
    }
};
