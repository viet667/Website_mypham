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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');   // thiết lập khóa ngoại cho order_id, khi đơn hàng bị xóa thì các thanh toán liên quan cũng sẽ bị xóa
            $table->string('method');   // phương thức thanh toán
            $table->decimal('amount', 12, 2);   // số tiền thanh toán
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');   // trạng thái thanh toán
            $table->string('transaction_id')->nullable();   // mã giao dịch từ cổng thanh toán
            $table->timestamp('paid_at')->nullable();   // thời gian thanh toán
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
