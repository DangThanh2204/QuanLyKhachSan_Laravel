<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TaiKhoanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('TaiKhoan')->insert([
            [
                'MaTaiKhoan' => 'TK001',
                'TenDangNhap' => 'admin',
                'MatKhau' => Hash::make('123456'), // mật khẩu mã hoá
                'Email' => 'admin@gmail.com',
                'VaiTro' => 'Admin',
            ],
            [
                'MaTaiKhoan' => 'TK002',
                'TenDangNhap' => 'nhanvien01',
                'MatKhau' => Hash::make('123456'),
                'Email' => 'nv01@gmail.com',
                'VaiTro' => 'NhanVien',
            ],
            [
                'MaTaiKhoan' => 'TK003',
                'TenDangNhap' => 'khach01',
                'MatKhau' => Hash::make('123456'),
                'Email' => 'khach01@gmail.com',
                'VaiTro' => 'KhachHang',
            ],
        ]);
    }
}
