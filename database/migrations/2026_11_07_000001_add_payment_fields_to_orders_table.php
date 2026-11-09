<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('payment_reference')->nullable()->after('tracking_number');
            $table->string('payment_url')->nullable()->after('payment_reference');
            $table->string('payment_method')->nullable()->after('payment_url');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn(['payment_reference', 'payment_url', 'payment_method']);
        });
    }
};
