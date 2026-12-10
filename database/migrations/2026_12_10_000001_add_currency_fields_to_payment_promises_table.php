<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_promises', function (Blueprint $table) {
            $table->string('currency')->default('MXN')->after('amount');
            $table->decimal('exchange_rate', 10, 4)->nullable()->after('currency');
            $table->decimal('equivalent_amount_mxn', 12, 2)->nullable()->after('exchange_rate');
        });
    }

    public function down(): void
    {
        Schema::table('payment_promises', function (Blueprint $table) {
            $table->dropColumn(['currency', 'exchange_rate', 'equivalent_amount_mxn']);
        });
    }
};
