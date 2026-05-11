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
      $table->foreignId('user_id')->constrained()->onDelete('cascade');
      $table->foreignId('service_id')->nullable()->constrained()->onDelete('set null');
      $table->foreignId('event_id')->nullable()->constrained()->onDelete('set null');
      $table->dateTime('booking_date');
      $table->string('status')->default('pending');
      $table->text('notes')->nullable();
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('bookings');
  }
};
