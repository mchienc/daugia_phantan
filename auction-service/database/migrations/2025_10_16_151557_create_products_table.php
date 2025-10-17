<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id(); // Mã sản phẩm
        $table->string('name');
        $table->text('description');
        $table->string('image_url')->nullable();
        $table->decimal('start_price', 15, 2); // Giá khởi điểm
        $table->timestamps(); // Tự động tạo cột created_at và updated_at
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
