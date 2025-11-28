<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DanhGia;
use App\Models\DatPhong;
use App\Models\Phong;
use App\Models\KhachHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();
        
        if (!$khachHang) {
            return redirect()->route('profile.show')->with('error', 'Không tìm thấy thông tin khách hàng.');
        }

        $reviews = DanhGia::with(['phong', 'datPhong'])
            ->where('MaKhachHang', $khachHang->MaKhachHang)
            ->orderBy('NgayDanhGia', 'desc')
            ->get();

        return view('user.reviews.index', compact('reviews'));
    }

    public function create($maDatPhong)
    {
        $user = Auth::user();
        $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();
        
        if (!$khachHang) {
            return redirect()->route('profile.show')->with('error', 'Không tìm thấy thông tin khách hàng.');
        }

        $datPhong = DatPhong::with(['phong'])
            ->where('MaDatPhong', $maDatPhong)
            ->where('MaKhachHang', $khachHang->MaKhachHang)
            ->where('TrangThai', 'DaCheckOut') // Chỉ cho đánh giá sau khi checkout
            ->firstOrFail();

        // Kiểm tra xem đã đánh giá chưa
        $existingReview = DanhGia::where('MaDatPhong', $maDatPhong)->first();
        if ($existingReview) {
            return redirect()->route('user.reviews.edit', $existingReview->MaDanhGia);
        }

        return view('user.reviews.create', compact('datPhong'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ma_dat_phong' => 'required|exists:datphong,MaDatPhong',
            'diem' => 'required|integer|between:1,5',
            'noi_dung' => 'required|string|max:1000'
        ]);

        $user = Auth::user();
        $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();
        
        if (!$khachHang) {
            return redirect()->route('profile.show')->with('error', 'Không tìm thấy thông tin khách hàng.');
        }

        $datPhong = DatPhong::findOrFail($request->ma_dat_phong);

        // Kiểm tra quyền sở hữu và trạng thái
        if ($datPhong->MaKhachHang !== $khachHang->MaKhachHang || $datPhong->TrangThai !== 'DaCheckOut') {
            return redirect()->back()->with('error', 'Bạn không có quyền đánh giá đặt phòng này.');
        }

        // Kiểm tra xem đã đánh giá chưa
        $existingReview = DanhGia::where('MaDatPhong', $request->ma_dat_phong)->first();
        if ($existingReview) {
            return redirect()->route('user.reviews.edit', $existingReview->MaDanhGia);
        }

        DanhGia::create([
            'MaDanhGia' => 'DG' . time(),
            'MaKhachHang' => $khachHang->MaKhachHang,
            'MaPhong' => $datPhong->MaPhong,
            'MaDatPhong' => $datPhong->MaDatPhong,
            'Diem' => $request->diem,
            'NoiDung' => $request->noi_dung,
            'NgayDanhGia' => now()
        ]);

        return redirect()->route('user.bookings.current')
            ->with('success', 'Đánh giá của bạn đã được gửi thành công!');
    }

    public function edit($maDanhGia)
    {
        $user = Auth::user();
        $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();
        
        if (!$khachHang) {
            return redirect()->route('profile.show')->with('error', 'Không tìm thấy thông tin khách hàng.');
        }

        $review = DanhGia::with(['phong', 'datPhong'])
            ->where('MaDanhGia', $maDanhGia)
            ->where('MaKhachHang', $khachHang->MaKhachHang)
            ->firstOrFail();

        return view('user.reviews.edit', compact('review'));
    }

    public function update(Request $request, $maDanhGia)
    {
        $request->validate([
            'diem' => 'required|integer|between:1,5',
            'noi_dung' => 'required|string|max:1000'
        ]);

        $user = Auth::user();
        $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();
        
        if (!$khachHang) {
            return redirect()->route('profile.show')->with('error', 'Không tìm thấy thông tin khách hàng.');
        }

        $review = DanhGia::where('MaDanhGia', $maDanhGia)
            ->where('MaKhachHang', $khachHang->MaKhachHang)
            ->firstOrFail();

        $review->update([
            'Diem' => $request->diem,
            'NoiDung' => $request->noi_dung,
            'NgayDanhGia' => now()
        ]);

        return redirect()->route('user.reviews.index')
            ->with('success', 'Đánh giá đã được cập nhật thành công!');
    }

    public function destroy($maDanhGia)
    {
        $user = Auth::user();
        $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();
        
        if (!$khachHang) {
            return redirect()->route('profile.show')->with('error', 'Không tìm thấy thông tin khách hàng.');
        }

        $review = DanhGia::where('MaDanhGia', $maDanhGia)
            ->where('MaKhachHang', $khachHang->MaKhachHang)
            ->firstOrFail();

        $review->delete();

        return redirect()->route('user.reviews.index')
            ->with('success', 'Đánh giá đã được xóa thành công!');
    }
}