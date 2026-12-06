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
        Schema::create('product_tag', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->onDelete('cascade');   // thiết lập khóa ngoại cho product_id, khi sản phẩm bị xóa thì các bản ghi liên quan trong bảng product_tag cũng sẽ bị xóa
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');       // thiết lập khóa ngoại cho tag_id, khi thẻ bị xóa thì các bản ghi liên quan trong bảng product_tag cũng sẽ bị xóa
            $table->primary(['product_id', 'tag_id']);                             // khoá chính kép, tránh trùng
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_tag');
    }
};
