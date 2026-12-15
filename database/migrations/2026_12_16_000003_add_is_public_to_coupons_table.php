<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // is_public = false: voucher không hiện ở Kho Voucher, chỉ được tặng (vd: quà đăng ký nhận tin)
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->boolean('is_public')->default(true)->after('is_active');
        });

        // BEAUTE là quà đăng ký nhận tin -> ẩn khỏi Kho Voucher
        DB::table('coupons')->where('code', 'BEAUTE')->update(['is_public' => false]);
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn('is_public');
        });
    }
};
