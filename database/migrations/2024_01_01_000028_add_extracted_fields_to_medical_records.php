<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            $table->string('blood_type', 10)->nullable()->after('verified');
            $table->string('hemoglobin', 20)->nullable()->after('blood_type');
            $table->string('blood_pressure', 20)->nullable()->after('hemoglobin');
            $table->string('weight', 20)->nullable()->after('blood_pressure');
            $table->date('exam_date')->nullable()->after('weight');
            $table->string('doctor_name')->nullable()->after('exam_date');
            $table->string('extraction_status')->default('pending')->after('doctor_name'); // pending, success, failed
            $table->text('extraction_notes')->nullable()->after('extraction_status');
        });
    }

    public function down(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            $table->dropColumn(['blood_type','hemoglobin','blood_pressure','weight','exam_date','doctor_name','extraction_status','extraction_notes']);
        });
    }
};
