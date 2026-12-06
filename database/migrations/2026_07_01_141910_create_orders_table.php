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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');   // thiết lập khóa ngoại cho user_id, khi người dùng bị xóa thì các đơn hàng liên quan cũng sẽ bị xóa
            $table->foreignId('coupon_id')->nullable()->constrained()->onDelete('set null');   // thiết lập khóa ngoại cho coupon_id, khi mã giảm giá bị xóa thì coupon_id sẽ được đặt thành null
            $table->string('order_code')->unique();   // mã đơn hàng
            $table->string('receiver_name')->nullable();   // tên người nhận
            $table->string('receiver_phone', 20)->nullable();   // số điện
            $table->string('receiver_address')->nullable();   // địa chỉ giao hàng
            $table->decimal('subtotal', 12, 2);   // tổng số tiền đơn hàng
            $table->decimal('discount', 12, 2)->default(0);   // tiền giảm
            $table->decimal('shipping_fee', 12, 2);   // phí vận chuyển
            $table->decimal('total', 12, 2);   // tổng số tiền phải thanh toán

            $table->enum('status', [
                'pending',    // chờ xác nhận
                'confirmed',  // đã xác nhận
                'processing', // đang xử lý
                'shipping',   // đang giao
                'delivered',  // đã giao
                'cancelled',  // đã hủy
                'refunded',   // hoàn tiền
            ])->default('pending');   // trạng thái đơn hàng

            $table->enum('payment_method', ['cod', 'bank_transfer', 'momo', 'vnpay'])
              ->default('cod');

            $table->text('note')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
