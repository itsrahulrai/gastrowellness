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
            if (!Schema::hasColumn('orders', 'shiprocket_order_id')) {
                $table->string('shiprocket_order_id')->nullable()->after('shipping_partner');
            }
            if (!Schema::hasColumn('orders', 'shiprocket_shipment_id')) {
                $table->string('shiprocket_shipment_id')->nullable()->after('shiprocket_order_id');
            }
            if (!Schema::hasColumn('orders', 'shiprocket_awb')) {
                $table->string('shiprocket_awb')->nullable()->after('shiprocket_shipment_id');
            }
            if (!Schema::hasColumn('orders', 'shiprocket_courier_name')) {
                $table->string('shiprocket_courier_name')->nullable()->after('shiprocket_awb');
            }
            if (!Schema::hasColumn('orders', 'shiprocket_status')) {
                $table->string('shiprocket_status')->nullable()->after('shiprocket_courier_name');
            }
            if (!Schema::hasColumn('orders', 'shiprocket_response')) {
                $table->json('shiprocket_response')->nullable()->after('shiprocket_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = ['shiprocket_order_id', 'shiprocket_shipment_id', 'shiprocket_awb', 'shiprocket_courier_name', 'shiprocket_status', 'shiprocket_response'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
