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
    Schema::create('auctions', function (Blueprint $table) {
        $table->id(); // Mã phiên đấu giá
        $table->foreignId('product_id')->constrained('products'); // Khóa ngoại tới bảng products
$table->timestamp('start_time')->nullable();
$table->timestamp('end_time')->nullable();
        $table->decimal('current_price', 15, 2)->nullable();
        $table->unsignedBigInteger('winner_id')->nullable(); // ID người thắng cuộc
        $table->enum('status', ['pending', 'running', 'finished'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('auctions');
    }
};
