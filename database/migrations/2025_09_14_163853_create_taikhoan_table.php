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
        Schema::create('TaiKhoan', function (Blueprint $table) {
			$table->string('MaTaiKhoan', 20)->primary();
			$table->string('TenDangNhap', 50)->unique();
			$table->string('MatKhau', 255);
			$table->string('Email', 100)->nullable();
			$table->enum('VaiTro', ['Admin', 'NhanVien', 'KhachHang'])->default('KhachHang');
			$table->timestamp('NgayTao')->useCurrent();
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taikhoan');
    }
};
