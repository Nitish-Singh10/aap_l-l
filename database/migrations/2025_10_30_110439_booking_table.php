<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Customer name
            $table->string('phone'); // Customer phone
            $table->string('branch'); // Branch name
            $table->string('date'); // Booking date
            $table->string('slot_time'); // Slot time
            $table->decimal('total', 10, 2); // Total price
            $table->json('booked_services'); // JSON field to store services
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
