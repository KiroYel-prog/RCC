<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('blood_donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('donated_at');
            $table->string('venue')->nullable();
            $table->string('blood_type', 5)->nullable();
            $table->decimal('volume_ml', 6, 2)->nullable(); // e.g. 450.00 ml
            $table->string('status')->default('completed'); // completed, deferred
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('file_path')->nullable();
            $table->string('file_data_mime')->nullable();
            $table->longText('file_data')->nullable(); // base64
            $table->string('original_name')->nullable();
            $table->boolean('verified')->default(false); // admin can verify
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
        Schema::dropIfExists('blood_donations');
    }
};
