<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DanhGia;
use App\Models\KhachHang;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = DanhGia::with(['khachHang', 'phong', 'datPhong'])
            ->orderBy('NgayDanhGia', 'desc');

        // Tìm kiếm
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('NoiDung', 'like', "%{$search}%")
                  ->orWhere('MaDanhGia', 'like', "%{$search}%")
                  ->orWhereHas('khachHang', function($q) use ($search) {
                      $q->where('HoTen', 'like', "%{$search}%")
                        ->orWhere('SoDienThoai', 'like', "%{$search}%");
                  })
                  ->orWhereHas('phong', function($q) use ($search) {
                      $q->where('LoaiPhong', 'like', "%{$search}%");
                  });
            });
        }

        // Lọc theo điểm
        if ($request->has('rating') && $request->rating) {
            $query->where('Diem', $request->rating);
        }

        // Lọc theo ngày
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('NgayDanhGia', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('NgayDanhGia', '<=', $request->end_date);
        }

        $reviews = $query->paginate(10);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function show(DanhGia $review)
    {
        $review->load(['khachHang', 'phong', 'datPhong']);
        return view('admin.reviews.show', compact('review'));
    }

    public function reply(Request $request, DanhGia $review)
    {
        $request->validate([
            'noi_dung_phan_hoi' => 'required|string|max:1000'
        ]);

        $review->update([
            'NoiDungPhanHoi' => $request->noi_dung_phan_hoi,
            'NgayPhanHoi' => now()
        ]);

        return redirect()->back()->with('success', 'Phản hồi đã được gửi thành công!');
    }

    public function updateReply(Request $request, DanhGia $review)
    {
        $request->validate([
            'noi_dung_phan_hoi' => 'required|string|max:1000'
        ]);

        $review->update([
            'NoiDungPhanHoi' => $request->noi_dung_phan_hoi,
            'NgayPhanHoi' => now()
        ]);

        return redirect()->back()->with('success', 'Phản hồi đã được cập nhật thành công!');
    }

    public function destroy(DanhGia $review)
    {
        $review->delete();
        return redirect()->route('admin.reviews.index')->with('success', 'Đánh giá đã được xóa thành công!');
    }
}