<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_promises', function (Blueprint $table) {
            $table->text('species_description')->nullable()->after('amount');
            $table->string('payment_type')->nullable()->change();
            $table->decimal('amount', 10, 2)->nullable()->change();
            $table->date('date')->nullable()->change();
            $table->unsignedBigInteger('radiomarathon_key_id')->nullable()->change();
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->text('species_description')->nullable()->after('amount');
        });
    }

    public function down(): void
    {
        Schema::table('payment_promises', function (Blueprint $table) {
            $table->dropColumn('species_description');
            $table->string('payment_type')->nullable(false)->change();
            $table->decimal('amount', 10, 2)->nullable(false)->change();
            $table->date('date')->nullable(false)->change();
            $table->unsignedBigInteger('radiomarathon_key_id')->nullable(false)->change();
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn('species_description');
        });
    }
};
