<?php

namespace App\Http\Controllers;

use App\Models\TaiKhoan;
use App\Models\KhachHang;
use App\Models\DatPhong;
use App\Models\HoaDon;
use App\Models\ThanhToan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the user's profile
     */
    public function show()
    {
        $user = Auth::user();

        // Nếu người dùng là khách hàng thì lấy thông tin Khách hàng và các đơn đặt phòng
        if ($user->VaiTro === 'KhachHang') {
            // Tìm khách hàng dựa trên MaTaiKhoan
            $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();
            
            if ($khachHang) {
                // Lấy tất cả đặt phòng của khách hàng này
                $datPhong = DatPhong::where('MaKhachHang', $khachHang->MaKhachHang)
                    ->with('phong') // Eager load thông tin phòng
                    ->orderBy('NgayDat', 'desc')
                    ->get();
                
                // Tính số hóa đơn đã thanh toán dựa trên bảng HoaDon và ThanhToan
                $soHoaDonDaThanhToan = HoaDon::where('MaKhachHang', $khachHang->MaKhachHang)
                    ->whereHas('thanhToan', function($query) {
                        $query->where('SoTien', '>', 0);
                    })
                    ->count();
                
                // Tính điểm tích lũy: mỗi 100,000 VND = 1 điểm
                $tongTienDaThanhToan = HoaDon::where('MaKhachHang', $khachHang->MaKhachHang)
                    ->whereHas('thanhToan', function($query) {
                        $query->where('SoTien', '>', 0);
                    })
                    ->sum('TongTien');
                
                $diemTichLuy = floor($tongTienDaThanhToan / 100000);
                
                // Cập nhật điểm tích lũy vào bảng khachhang nếu khác với hiện tại
                if ($khachHang->DiemTichLuy != $diemTichLuy) {
                    $khachHang->update(['DiemTichLuy' => $diemTichLuy]);
                }
                
            } else {
                $datPhong = collect();
                $soHoaDonDaThanhToan = 0;
                $diemTichLuy = 0;
            }
        } 
        // Nếu là nhân viên hoặc admin thì không có thông tin khách hàng, chỉ xem hồ sơ cá nhân
        else {
            $khachHang = null;
            $datPhong = collect();
            $soHoaDonDaThanhToan = 0;
            $diemTichLuy = 0;
        }

        return view('profile.show', compact('user', 'khachHang', 'datPhong', 'soHoaDonDaThanhToan', 'diemTichLuy'));
    }

    /**
     * Show the form for editing the profile
     */
    public function edit()
    {
        $user = Auth::user();
        $khachHang = null;
        
        if ($user->VaiTro === 'KhachHang') {
            $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();
        }
        
        return view('profile.edit', compact('user', 'khachHang'));
    }

    /**
     * Update the user's profile information
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'TenDangNhap' => 'required|string|max:50|unique:taikhoan,TenDangNhap,' . $user->MaTaiKhoan . ',MaTaiKhoan',
            'Email' => 'required|email|max:100|unique:taikhoan,Email,' . $user->MaTaiKhoan . ',MaTaiKhoan',
            'HoTen' => 'nullable|string|max:100',
            'SoDienThoai' => 'nullable|string|max:20',
            'DiaChi' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Xử lý upload avatar
        $avatarPath = $user->Avatar; // Giữ avatar cũ nếu không upload mới
        
        if ($request->hasFile('avatar')) {
            // Xóa avatar cũ nếu tồn tại
            if ($user->Avatar && Storage::exists('public/' . $user->Avatar)) {
                Storage::delete('public/' . $user->Avatar);
            }
            
            // Lưu avatar mới
            $avatarFile = $request->file('avatar');
            $avatarName = 'avatar_' . $user->MaTaiKhoan . '_' . time() . '.' . $avatarFile->getClientOriginalExtension();
            $avatarPath = $avatarFile->storeAs('uploads/avatars', $avatarName, 'public');
        }

        // Cập nhật thông tin tài khoản
        $userData = [
            'TenDangNhap' => $request->TenDangNhap,
            'Email' => $request->Email,
            'HoTen' => $request->HoTen,
            'SoDienThoai' => $request->SoDienThoai,
        ];
        
        // Chỉ thêm avatar vào dữ liệu nếu có upload
        if ($request->hasFile('avatar')) {
            $userData['Avatar'] = $avatarPath;
        }
        
        $user->update($userData);

        // Nếu là khách hàng, cập nhật thông tin trong bảng khachhang
        if ($user->VaiTro === 'KhachHang') {
            $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();
            if ($khachHang) {
                $khachHang->update([
                    'HoTen' => $request->HoTen ?? $khachHang->HoTen,
                    'Email' => $request->Email ?? $khachHang->Email,
                    'SoDienThoai' => $request->SoDienThoai ?? $khachHang->SoDienThoai,
                    'DiaChi' => $request->DiaChi ?? $khachHang->DiaChi,
                ]);
            }
        }

        return redirect()->route('profile.show')
            ->with('success', 'Cập nhật thông tin thành công!');
    }

    /**
     * Update only avatar
     */
    public function updateAvatar(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('error', 'Ảnh không hợp lệ. Vui lòng chọn ảnh JPG, PNG, GIF hoặc WebP dưới 2MB.');
        }

        // Xóa avatar cũ nếu tồn tại
        if ($user->Avatar && Storage::exists('public/' . $user->Avatar)) {
            Storage::delete('public/' . $user->Avatar);
        }
        
        // Lưu avatar mới
        $avatarFile = $request->file('avatar');
        $avatarName = 'avatar_' . $user->MaTaiKhoan . '_' . time() . '.' . $avatarFile->getClientOriginalExtension();
        $avatarPath = $avatarFile->storeAs('uploads/avatars', $avatarName, 'public');

        $user->update(['Avatar' => $avatarPath]);

        return redirect()->route('profile.edit')
            ->with('success', 'Cập nhật ảnh đại diện thành công!');
    }

    /**
     * Show the form for changing password
     */
    public function showChangePasswordForm()
    {
        return view('profile.change-password');
    }

    /**
     * Change the user's password
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'current_password' => [
                'required',
                function ($attribute, $value, $fail) use ($user) {
                    if (!Hash::check($value, $user->MatKhau)) {
                        $fail('Mật khẩu hiện tại không đúng.');
                    }
                },
            ],
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user->update([
            'MatKhau' => Hash::make($request->new_password)
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Đổi mật khẩu thành công!');
    }

    /**
     * Remove avatar
     */
    public function removeAvatar()
    {
        $user = Auth::user();
        
        if ($user->Avatar && Storage::exists('public/' . $user->Avatar)) {
            Storage::delete('public/' . $user->Avatar);
        }
        
        $user->update(['Avatar' => null]);

        return redirect()->route('profile.edit')
            ->with('success', 'Đã xóa ảnh đại diện!');
    }
}