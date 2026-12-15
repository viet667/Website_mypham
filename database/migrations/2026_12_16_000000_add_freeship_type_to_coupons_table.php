<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE coupons MODIFY type ENUM('percent', 'fixed', 'freeship') NOT NULL");
    }

    public function down(): void
    {
        DB::table('coupons')->where('type', 'freeship')->delete();
        DB::statement("ALTER TABLE coupons MODIFY type ENUM('percent', 'fixed') NOT NULL");
    }
};
