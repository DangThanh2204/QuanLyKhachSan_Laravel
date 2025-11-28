<?php

namespace App\Http\Controllers;

use App\Models\Phong;
use App\Models\DanhGia; // Thêm dòng này
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    // Hiển thị danh sách phòng
	public function index()
	{
		$rooms = Phong::all();
		return view('admin.rooms.index', compact('rooms'));
	}

    // Hiển thị form tạo phòng mới
    public function create()
    {
        return view('admin.rooms.create');
    }

    // Lưu phòng mới
    public function store(Request $request)
	{
		$request->validate([
			'MaPhong'    => 'required|unique:phong,MaPhong|max:20',
			'LoaiPhong'  => 'required|max:50',
			'Gia'        => 'required|numeric|min:0',
			'TrangThai'  => 'required|in:Trong,DaDat,DangSuDung,BaoTri',
			'AnhPhong'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
		]);

		$room = new Phong();
		$room->MaPhong = $request->MaPhong;
		$room->LoaiPhong = $request->LoaiPhong;
		$room->Gia = $request->Gia;
		$room->TrangThai = $request->TrangThai;

		// Xử lý upload ảnh
		if ($request->hasFile('AnhPhong')) {
			$file = $request->file('AnhPhong');
			$filename = time() . '_' . $file->getClientOriginalName();
			$path = $file->storeAs('uploads/rooms', $filename, 'public');
			$room->AnhPhong = $path;
		}

		$room->save();

		return redirect()->route('admin.rooms.index')
			->with('success', 'Thêm phòng thành công!');
	}

    // Hiển thị form chỉnh sửa phòng
    public function edit(Phong $room)
    {
        return view('admin.rooms.edit', compact('room'));
    }

    // Cập nhật phòng
    public function update(Request $request, Phong $room)
	{
		$request->validate([
			'LoaiPhong'  => 'required|max:50',
			'Gia'        => 'required|numeric|min:0',
			'TrangThai'  => 'required|in:Trong,DaDat,DangSuDung,BaoTri',
			'AnhPhong'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
		]);

		$room->LoaiPhong = $request->LoaiPhong;
		$room->Gia = $request->Gia;
		$room->TrangThai = $request->TrangThai;

		// Xử lý upload ảnh mới
		if ($request->hasFile('AnhPhong')) {
			// Xóa ảnh cũ nếu có
			if ($room->AnhPhong && Storage::disk('public')->exists($room->AnhPhong)) {
				Storage::disk('public')->delete($room->AnhPhong);
			}

			$file = $request->file('AnhPhong');
			$filename = time() . '_' . $file->getClientOriginalName();
			$path = $file->storeAs('uploads/rooms', $filename, 'public');
			$room->AnhPhong = $path;
		}

		$room->save();

		return redirect()->route('admin.rooms.index')
			->with('success', 'Cập nhật phòng thành công!');
	}

    // Xóa phòng
    public function destroy(Phong $room)
    {
        // Xóa ảnh nếu có
        if ($room->AnhPhong && Storage::disk('public')->exists($room->AnhPhong)) {
            Storage::disk('public')->delete($room->AnhPhong);
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Xóa phòng thành công!');
    }
	
	// Tìm kiếm phòng
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'checkin' => 'required|date|after_or_equal:today',
            'checkout' => 'required|date|after:checkin',
            'guests' => 'nullable|integer|min:1',
            'room_type' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $rooms = Phong::where('TrangThai', 'Trong');

        if ($request->filled('room_type')) {
            $rooms->where('LoaiPhong', 'like', '%' . $request->room_type . '%');
        }

        $rooms = $rooms->get();

        if ($request->ajax()) {
            return view('home.partials.search-results', compact('rooms'))->render();
        }

        return view('rooms.search-results', compact('rooms'));
    }
	
	public function all()
    {
        $phongs = Phong::all();
        
        // Nhóm phòng theo loại để hiển thị
        $phongTheoLoai = $phongs->groupBy('LoaiPhong');
        
        return view('rooms.all', compact('phongs', 'phongTheoLoai'));
    }

    /**
     * Hiển thị chi tiết phòng
     */
    public function show($maPhong)
    {
        $phong = Phong::where('MaPhong', $maPhong)->firstOrFail();
        
        // Lấy đánh giá của phòng
        $danhGia = DanhGia::where('MaPhong', $maPhong)
            ->with('khachHang')
            ->orderBy('NgayDanhGia', 'desc')
            ->get();
            
        // Lấy các phòng cùng loại để gợi ý
        $phongTuongTu = Phong::where('LoaiPhong', $phong->LoaiPhong)
            ->where('MaPhong', '!=', $maPhong)
            ->where('TrangThai', 'Trong')
            ->take(4)
            ->get();

        return view('rooms.show', compact('phong', 'danhGia', 'phongTuongTu'));
    }
	
}