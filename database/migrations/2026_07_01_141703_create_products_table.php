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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('cascade');

            $table->string('name')->nullable();
            $table->string('slug')->unique();
            $table->decimal('sku', 10, 2)->unique()->nullable();   // mã sản phẩm
            $table->string('brand')->nullable();                   // thương hiệu
            $table->string('origin')->nullable();                  // xuất xứ
            $table->text('short_description')->nullable();         // mô tả ngắn
            $table->longText('description')->nullable();           // mô tả chi tiết
            $table->longText('how_to_use')->nullable();            // cách sử dụng
            $table->longText('ingredients')->nullable();           // thành phần

            $table->decimal('price', 12, 2)->nullable();           // giá gốc
            $table->decimal('sale_price', 12, 2)->nullable();      // giá khuyến mãi
            $table->integer('stock')->default(0);                  // số lượng tồn kho
            $table->integer('sold_count')->default(0);             // số lượng đã bán
            $table->integer('view_count')->default(0);             // số lượng lượt xem

            $table->boolean('is_featured')->default(false);        // sản phẩm nổi bật
            $table->boolean('is_flash_sale')->default(false);      // sản phẩm khuyến mãi
            $table->boolean('is_active')->default(true);           // trạng thái sản phẩm
            $table->timestamp('flash_sale_ends_at')->nullable();    // thời gian kết thúc khuyến mãi

            $table->timestamps();
            $table->softDeletes();                                 // xóa mềm
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
