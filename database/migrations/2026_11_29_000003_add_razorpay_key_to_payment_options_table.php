<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_options', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_options', 'razorpay_key')) {
                $table->string('razorpay_key')->nullable()->after('gateway_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payment_options', function (Blueprint $table) {
            if (Schema::hasColumn('payment_options', 'razorpay_key')) {
                $table->dropColumn('razorpay_key');
            }
        });
    }
};
