<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_reference')->nullable()->after('payment_status');
            $table->string('payment_slip_path')->nullable()->after('payment_reference');
            $table->timestamp('payment_slip_uploaded_at')->nullable()->after('payment_slip_path');
            $table->timestamp('payment_verified_at')->nullable()->after('payment_slip_uploaded_at');
            $table->timestamp('paid_at')->nullable()->after('payment_verified_at');
            $table->timestamp('cancelled_at')->nullable()->after('paid_at');
            $table->timestamp('refunded_at')->nullable()->after('cancelled_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_reference',
                'payment_slip_path',
                'payment_slip_uploaded_at',
                'payment_verified_at',
                'paid_at',
                'cancelled_at',
                'refunded_at',
            ]);
        });
    }
};
