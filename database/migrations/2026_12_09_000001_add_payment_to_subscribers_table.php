<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscribers', function (Blueprint $table) {
            $table->dropColumn('plan');
        });

        Schema::table('subscribers', function (Blueprint $table) {
            $table->string('status')->default('Registered');
            $table->string('payment_method')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('subscribers', function (Blueprint $table) {
            $table->dropColumn(['status', 'payment_method']);
            $table->string('plan')->default('');
        });
    }
};
