<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 12)->unique();
            $table->foreignId('room_id')->constrained()->restrictOnDelete();
            $table->string('guest_name');
            $table->string('guest_phone', 32);
            $table->string('guest_email')->nullable();
            $table->unsignedTinyInteger('adults')->default(2);
            $table->unsignedTinyInteger('children')->default(0);
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedSmallInteger('nights');
            $table->decimal('total', 10, 2);
            $table->char('currency', 3)->default('SAR');
            $table->string('status', 16)->default('pending');
            $table->text('notes')->nullable();
            $table->string('locale', 5)->default('ar');
            $table->string('source', 20)->default('website');
            $table->timestamps();

            $table->index(['room_id', 'check_in', 'check_out']);
            $table->index(['status', 'check_in']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
