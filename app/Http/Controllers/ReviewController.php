<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function create(Booking $booking)
    {
        // Kiểm tra user có quyền đánh giá booking này không
        if ($booking->MaKhachHang !== Auth::id() || $booking->TrangThai !== 'checked_out') {
            abort(403);
        }

        return view('user.reviews.create', compact('booking'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'MaDatPhong' => 'required|exists:datphong,id',
            'DiemDanhGia' => 'required|integer|between:1,5',
            'NoiDung' => 'required|string|max:500',
        ]);

        // Kiểm tra user có quyền đánh giá
        $booking = Booking::findOrFail($request->MaDatPhong);
        if ($booking->MaKhachHang !== Auth::id()) {
            abort(403);
        }

        // Kiểm tra đã đánh giá chưa
        if (Review::where('MaDatPhong', $request->MaDatPhong)->exists()) {
            return back()->with('error', 'Bạn đã đánh giá đặt phòng này rồi.');
        }

        Review::create([
            'MaDatPhong' => $request->MaDatPhong,
            'MaKhachHang' => Auth::id(),
            'DiemDanhGia' => $request->DiemDanhGia,
            'NoiDung' => $request->NoiDung,
            'TrangThai' => 'active',
        ]);

        return redirect()->route('user.bookings.index')
            ->with('success', 'Đánh giá của bạn đã được gửi thành công.');
    }
}