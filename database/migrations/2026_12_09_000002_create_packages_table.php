<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('category')->index();
            $table->unsignedSmallInteger('duration_days');
            $table->string('airline');
            $table->string('hotel_makkah');
            $table->unsignedTinyInteger('hotel_makkah_stars')->default(5);
            $table->string('hotel_madinah');
            $table->unsignedTinyInteger('hotel_madinah_stars')->default(5);
            $table->unsignedBigInteger('price_quad');
            $table->unsignedBigInteger('price_triple');
            $table->unsignedBigInteger('price_double');
            $table->unsignedBigInteger('dp_amount');
            $table->unsignedBigInteger('agent_commission_amount')->default(0);
            $table->string('image_path')->nullable();
            $table->text('summary');
            $table->json('inclusions');
            $table->json('exclusions');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
