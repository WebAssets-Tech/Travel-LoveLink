<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_options', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_options', 'accepted_cards')) {
                $table->string('accepted_cards')->nullable()->after('branch_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payment_options', function (Blueprint $table) {
            if (Schema::hasColumn('payment_options', 'accepted_cards')) {
                $table->dropColumn('accepted_cards');
            }
        });
    }
};
