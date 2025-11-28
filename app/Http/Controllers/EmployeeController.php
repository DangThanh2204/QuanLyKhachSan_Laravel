<?php

namespace App\Http\Controllers;

use App\Models\TaiKhoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = TaiKhoan::where('VaiTro', 'NhanVien')
                            ->orderBy('NgayTao', 'desc')
                            ->paginate(10);
        
        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'TenDangNhap' => 'required|unique:taikhoan|max:50',
            'Email' => 'required|email|unique:taikhoan',
            'HoTen' => 'required|max:100',
            'SoDienThoai' => 'required|max:20',
        ]);

        // Tạo mã tài khoản mới
        $latestEmployee = TaiKhoan::where('VaiTro', 'NhanVien')
                                ->orderBy('NgayTao', 'desc')
                                ->first();
        
        $newId = 'NV001'; // Mã mặc định
        if ($latestEmployee) {
            $lastNumber = intval(substr($latestEmployee->MaTaiKhoan, 2));
            $newId = 'NV' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        }

        $employee = new TaiKhoan();
        $employee->MaTaiKhoan = $newId;
        $employee->TenDangNhap = $request->TenDangNhap;
        $employee->MatKhau = Hash::make('123456'); // Mật khẩu mặc định
        $employee->Email = $request->Email;
        $employee->HoTen = $request->HoTen;
        $employee->SoDienThoai = $request->SoDienThoai;
        $employee->VaiTro = 'NhanVien';
        $employee->NgayTao = now();
        $employee->save();

        return redirect()->route('admin.employees.index')
                        ->with('success', 'Thêm nhân viên thành công! Mật khẩu mặc định: 123456');
    }

    public function show($id)
    {
        $employee = TaiKhoan::where('MaTaiKhoan', $id)
                           ->where('VaiTro', 'NhanVien')
                           ->firstOrFail();
        
        return view('admin.employees.show', compact('employee'));
    }

    public function edit($id)
    {
        $employee = TaiKhoan::where('MaTaiKhoan', $id)
                           ->where('VaiTro', 'NhanVien')
                           ->firstOrFail();
        
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Email' => 'required|email|unique:taikhoan,Email,' . $id . ',MaTaiKhoan',
            'HoTen' => 'required|max:100',
            'SoDienThoai' => 'required|max:20',
        ]);

        $employee = TaiKhoan::where('MaTaiKhoan', $id)
                           ->where('VaiTro', 'NhanVien')
                           ->firstOrFail();

        $employee->update([
            'Email' => $request->Email,
            'HoTen' => $request->HoTen,
            'SoDienThoai' => $request->SoDienThoai
        ]);

        return redirect()->route('admin.employees.index')
                        ->with('success', 'Cập nhật thông tin nhân viên thành công!');
    }

    public function destroy($id)
    {
        $employee = TaiKhoan::where('MaTaiKhoan', $id)
                           ->where('VaiTro', 'NhanVien')
                           ->firstOrFail();

        // Kiểm tra xem nhân viên có liên quan đến các bản ghi khác không
        $hasRelatedRecords = DB::table('khachhang')
                              ->where('MaTaiKhoan', $id)
                              ->exists();

        if ($hasRelatedRecords) {
            return redirect()->route('admin.employees.index')
                            ->with('error', 'Không thể xóa nhân viên vì có dữ liệu liên quan!');
        }

        $employee->delete();

        return redirect()->route('admin.employees.index')
                        ->with('success', 'Xóa nhân viên thành công!');
    }

    public function resetPassword($id)
    {
        $employee = TaiKhoan::where('MaTaiKhoan', $id)
                           ->where('VaiTro', 'NhanVien')
                           ->firstOrFail();

        $newPassword = '123456';
        $employee->MatKhau = Hash::make($newPassword);
        $employee->save();

        return redirect()->back()
                        ->with('success', 'Đặt lại mật khẩu thành công! Mật khẩu mới: 123456');
    }
}