<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom ini sudah dibuat di migrasi create_orders_tables; lewati jika sudah ada.
        if (!Schema::hasColumn('orders', 'tracking_number')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('tracking_number')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        // Dibiarkan kosong: kolom dimiliki oleh migrasi create_orders_tables.
    }
};
