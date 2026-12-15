<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Mỗi đơn dùng được 1 voucher giảm giá (coupon_id) + 1 voucher freeship (shipping_coupon_id)
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('shipping_coupon_id')->nullable()->after('coupon_id')
                  ->constrained('coupons')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('shipping_coupon_id');
        });
    }
};
