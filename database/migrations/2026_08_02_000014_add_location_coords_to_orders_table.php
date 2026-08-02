<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('shipping_latitude', 10, 7)->nullable()->after('postal_code');
            $table->decimal('shipping_longitude', 10, 7)->nullable()->after('shipping_latitude');
            $table->string('shipping_maps_url')->nullable()->after('shipping_longitude');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_latitude', 'shipping_longitude', 'shipping_maps_url']);
        });
    }
};
