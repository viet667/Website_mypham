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
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');   // thiết lập khóa ngoại cho user_id, khi người dùng bị xóa thì các bản ghi liên quan trong bảng addresses cũng sẽ bị xóa
            $table->string('receiver_name')->nullable();          // tên người nhận
            $table->string('phone', 20)->nullable();         // số điện thoại người nhận
            $table->string('province')->nullable();        // tỉnh thành
            $table->string('district')->nullable();        // quận huyện
            $table->string('ward')->nullable();            // phường xã
            $table->text('detail')->nullable();   // địa chỉ cụ thể
            $table->boolean('is_default')->default(false);  // địa chỉ mặc định
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
