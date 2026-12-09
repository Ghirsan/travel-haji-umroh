<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pilgrims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('nik', 32);
            $table->string('passport_number')->nullable();
            $table->string('gender', 10);
            $table->date('birth_date')->nullable();
            $table->string('phone')->nullable();
            $table->json('document_checklist');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pilgrims');
    }
};
