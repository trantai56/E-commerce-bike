<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();        // Mã giảm giá
            $table->enum('type', ['percent','fixed']); // Kiểu giảm: %
            $table->decimal('discount', 10, 2);     // Số % hoặc số tiền
            $table->integer('quantity')->default(0); // Số lượng mã
            $table->string('target')->nullable();   // Đối tượng (vd: all, user_id,...)
            $table->dateTime('start_date')->nullable(); // Thời gian bắt đầu
            $table->dateTime('end_date')->nullable();   // Thời gian hết hạn
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};

