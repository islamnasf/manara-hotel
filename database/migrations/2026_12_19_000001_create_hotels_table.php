<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('tagline_ar')->nullable();
            $table->string('tagline_en')->nullable();
            $table->text('intro_ar')->nullable();
            $table->text('intro_en')->nullable();
            $table->longText('description_ar')->nullable();
            $table->longText('description_en')->nullable();
            $table->string('city_ar')->default('مكة المكرمة');
            $table->string('city_en')->default('Makkah');
            $table->string('address_ar')->nullable();
            $table->string('address_en')->nullable();
            $table->string('distance_ar')->nullable();
            $table->string('distance_en')->nullable();
            $table->unsignedTinyInteger('stars')->default(5);
            $table->string('whatsapp')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->decimal('map_lat', 10, 7)->nullable();
            $table->decimal('map_lng', 10, 7)->nullable();
            $table->string('check_in_time', 5)->default('15:00');
            $table->string('check_out_time', 5)->default('12:00');
            $table->char('currency', 3)->default('SAR');
            $table->json('amenities')->nullable();
            $table->text('policies_ar')->nullable();
            $table->text('policies_en')->nullable();
            $table->string('hero_image')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
