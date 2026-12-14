<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            if (!Schema::hasColumn('addresses', 'province_id')) {
                $table->string('province_id', 10)->nullable()->after('city');
                $table->string('province_name', 100)->nullable()->after('province_id');
                $table->string('regency_id', 10)->nullable()->after('province_name');
                $table->string('regency_name', 100)->nullable()->after('regency_id');
                $table->string('district_id', 15)->nullable()->after('regency_name');
                $table->string('district_name', 100)->nullable()->after('district_id');
                $table->string('village_id', 20)->nullable()->after('district_name');
                $table->string('village_name', 100)->nullable()->after('village_id');
                $table->decimal('latitude', 10, 7)->nullable()->after('postal_code');
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'shipping_province')) {
                $table->string('shipping_province', 100)->nullable()->after('shipping_city');
                $table->string('shipping_regency', 100)->nullable()->after('shipping_province');
                $table->string('shipping_district', 100)->nullable()->after('shipping_regency');
                $table->string('shipping_village', 100)->nullable()->after('shipping_district');
                $table->string('shipping_postal_code', 10)->nullable()->after('shipping_village');
                $table->decimal('shipping_lat', 10, 7)->nullable()->after('shipping_postal_code');
                $table->decimal('shipping_lng', 10, 7)->nullable()->after('shipping_lat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $cols = ['province_id', 'province_name', 'regency_id', 'regency_name', 'district_id', 'district_name', 'village_id', 'village_name', 'latitude', 'longitude'];
            $existing = array_filter($cols, fn ($c) => Schema::hasColumn('addresses', $c));
            if ($existing) $table->dropColumn($existing);
        });

        Schema::table('orders', function (Blueprint $table) {
            $cols = ['shipping_province', 'shipping_regency', 'shipping_district', 'shipping_village', 'shipping_postal_code', 'shipping_lat', 'shipping_lng'];
            $existing = array_filter($cols, fn ($c) => Schema::hasColumn('orders', $c));
            if ($existing) $table->dropColumn($existing);
        });
    }
};
