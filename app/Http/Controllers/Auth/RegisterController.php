<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\TaiKhoan;
use App\Models\KhachHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:100',
            'email' => 'required|email|unique:taikhoan,Email',
            'phone' => 'required|string|max:20',
            'username' => 'required|string|unique:taikhoan,TenDangNhap|max:50',
            'password' => 'required|string|min:6|confirmed',
            'agreeTerms' => 'required'
        ]);

        // Tạo mã tài khoản và mã khách hàng
        $maTaiKhoan = 'TK' . time() . rand(100, 999);
        $maKhachHang = 'KH' . time() . rand(100, 999);

        // Tạo tài khoản mới
        $taiKhoan = TaiKhoan::create([
            'MaTaiKhoan' => $maTaiKhoan,
            'TenDangNhap' => $request->username,
            'MatKhau' => Hash::make($request->password),
            'Email' => $request->email,
            'HoTen' => $request->fullname,
            'SoDienThoai' => $request->phone,
            'VaiTro' => 'KhachHang'
        ]);

        // Tạo khách hàng mới
        $khachHang = KhachHang::create([
            'MaKhachHang' => $maKhachHang,
            'HoTen' => $request->fullname,
            'Email' => $request->email,
            'SoDienThoai' => $request->phone,
            'DiaChi' => $request->address, // Có thể null
            'DiemTichLuy' => 0,
            'MaTaiKhoan' => $maTaiKhoan // Liên kết với tài khoản
        ]);

        // Đăng nhập tự động sau khi đăng ký
        Auth::login($taiKhoan);

        return redirect()->route('home')->with('success', 'Đăng ký tài khoản thành công!');
    }
}