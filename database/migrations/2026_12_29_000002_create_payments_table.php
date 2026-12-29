<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Payment of a booking. The full card number and CVV are never stored.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained('bookings')->cascadeOnDelete();
            $table->string('method', 20)->default('credit_card');
            $table->string('card_holder', 100);
            $table->string('card_brand', 20);
            $table->string('card_last4', 4);
            $table->string('transaction_id', 40)->unique();
            $table->decimal('amount', 10, 2);
            $table->unsignedTinyInteger('status')->default(1)->comment('1 = Paid, 2 = Refunded');
            $table->timestamp('paid_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
