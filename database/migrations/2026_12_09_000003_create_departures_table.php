<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->string('kloter_code')->unique();
            $table->date('departure_date');
            $table->date('return_date');
            $table->string('embarkation_city');
            $table->unsignedSmallInteger('quota');
            $table->unsignedSmallInteger('seats_taken')->default(0);
            $table->string('status')->default('open');
            $table->date('manasik_date')->nullable();
            $table->string('manasik_location')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departures');
    }
};
