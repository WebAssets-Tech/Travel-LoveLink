<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no', 50)->unique();
            $table->string('razorpay_payment_id', 120)->index();
            $table->string('razorpay_order_id', 120)->nullable();
            $table->string('razorpay_signature', 255)->nullable();
            $table->boolean('is_verified')->default(false);
            $table->string('customer_name', 150)->nullable();
            $table->string('customer_email', 160)->nullable();
            $table->string('customer_phone', 40)->nullable();
            $table->string('booking_reference', 220)->nullable();
            $table->text('notes')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 12)->default('INR');
            $table->string('status', 30)->default('paid');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_receipts');
    }
};
