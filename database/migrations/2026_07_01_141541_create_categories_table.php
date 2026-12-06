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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();     // id của danh mục cha
            $table->string('name')->nullable();                      // tên danh mục
            $table->string('slug')->nullable();                      // đường dẫn URL
            $table->string('image')->nullable();                     // ảnh đại diện
            $table->text('description')->nullable();                 // mô tả danh mục
            $table->integer('sort_order')->default(0);               // thứ tự sắp xếp
            $table->boolean('is_active')->default(true);             // trạng thái danh mục
            $table->timestamps();

            $table->foreign('parent_id')->references('id')->on('categories')->onDelete('set null');   // thiết lập khóa ngoại cho parent_id, khi danh mục cha bị xóa thì parent_id sẽ được đặt thành null
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
