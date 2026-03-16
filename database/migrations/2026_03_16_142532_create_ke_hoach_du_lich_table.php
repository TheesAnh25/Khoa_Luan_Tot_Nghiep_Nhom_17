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
        Schema::create('ke_hoach_du_lich', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('nguoi_dung_id');
            $table->bigInteger('dia_diem_id');

            $table->date('ngay_bat_dau');
            $table->date('ngay_ket_thuc');

            $table->decimal('ngan_sach', 10, 2);
            $table->integer('so_nguoi');

            $table->string('loai_khach_san');

            $table->enum('trang_thai', [
                'ban_nhap',
                'da_xac_nhan',
                'hoan_thanh',
                'da_huy'
            ]);

            $table->boolean('duoc_ai_tao');

            $table->timestamp('ngay_tao')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ke_hoach_du_lich');
    }
};