<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_options', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('option_type', 32)->default('bank')->index(); // bank | upi | gateway
            $table->string('account_holder')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('ifsc_code', 64)->nullable();
            $table->string('branch_name')->nullable();
            $table->string('upi_id')->nullable();
            $table->string('qr_code')->nullable();
            $table->string('gateway_url')->nullable();
            $table->text('note')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('status')->default(1)->index();
            $table->timestamps();
        });

        // Seed the existing live Razorpay link so Method 1 works out of the box and stays editable in Admin
        DB::table('payment_options')->insert([
            'title' => 'Razorpay Online Payment',
            'option_type' => 'gateway',
            'gateway_url' => 'https://razorpay.me/@lovelinktours',
            'note' => 'Instant confirmation via Credit/Debit Cards, UPI apps, or NetBanking.',
            'sort_order' => 1,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_options');
    }
};
