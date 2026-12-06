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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');   // thiết lập khóa ngoại cho order_id, khi đơn hàng bị xóa thì các bản ghi liên quan trong bảng order_items cũng sẽ bị xóa
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); //
            $table->string('product_name');                       // tên sản phẩm
            $table->string('product_image')->nullable();                 // ảnh sản phẩm
            $table->integer('quantity');                 // số lượng sản phẩm
            $table->decimal('unit_price', 12, 2);                 // giá sản phẩm
            $table->decimal('total_price', 12, 2);                 // tổng giá
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
