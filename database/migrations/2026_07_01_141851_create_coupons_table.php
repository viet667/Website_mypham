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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();          // mã giảm giá
            $table->string('description')->nullable();   // mô tả mã giảm giá
            $table->enum('type', ['percent', 'fixed']);   // loại giảm giá: % hoặc cố định
            $table->decimal('value', 12, 2);           // giá trị giảm giá
            $table->decimal('min_order_value', 12, 2)->default(0);   // giá trị đơn hàng tối thiểu để áp dụng mã giảm giá
            $table->decimal('max_discount', 12, 2)->nullable();   // giá trị giảm giá tối đa
            $table->integer('uses_limit')->nullable();   // giới hạn số lần sử dụng
            $table->integer('uses_count')->default(0);   // số lần đã sử dụng
            $table->integer('per_user_limit')->default(1);   // giới hạn số lần sử dụng per user
            $table->boolean('is_active')->default(true);   // trạng thái mã giảm giá
            $table->date('expires_at')->nullable();   // ngày hết hạn
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
