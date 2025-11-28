<?php

namespace App\Http\Controllers;

use App\Models\DichVu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    // Hiển thị danh sách dịch vụ với tìm kiếm và phân trang
    public function index(Request $request)
    {
        $query = DichVu::query();

        // Tìm kiếm theo tên dịch vụ, mã dịch vụ
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('TenDichVu', 'like', "%{$search}%")
                  ->orWhere('MaDichVu', 'like', "%{$search}%");
            });
        }

        $services = $query->orderBy('MaDichVu', 'asc')->paginate(10);

        return view('admin.services.index', compact('services'));
    }

    // Hiển thị form thêm dịch vụ
    public function create()
    {
        return view('admin.services.create');
    }

    // Lưu dịch vụ mới
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'TenDichVu' => 'required|string|max:100|unique:dichvu,TenDichVu',
            'Gia' => 'required|numeric|min:0',
            'TrangThai' => 'required|in:KhaDung,KhongKhaDung',
            'HinhAnh' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'MoTa' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Xử lý upload ảnh
        $hinhAnhPath = null;
        if ($request->hasFile('HinhAnh')) {
            $hinhAnhPath = $request->file('HinhAnh')->store('services', 'public');
        }

        // Tạo mã dịch vụ mới
        $lastService = DichVu::orderBy('MaDichVu', 'desc')->first();
        $maDichVu = 'DV001';
        if ($lastService) {
            $lastNumber = (int) substr($lastService->MaDichVu, 2);
            $maDichVu = 'DV' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        }

        DichVu::create([
            'MaDichVu' => $maDichVu,
            'TenDichVu' => $request->TenDichVu,
            'Gia' => $request->Gia,
            'TrangThai' => $request->TrangThai,
            'HinhAnh' => $hinhAnhPath,
            'MoTa' => $request->MoTa,
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Thêm dịch vụ thành công!');
    }

    // Hiển thị chi tiết dịch vụ
    public function show(DichVu $service)
    {
        $service->load('datDichVu.datPhong.khachHang');
        return view('admin.services.show', compact('service'));
    }

    // Hiển thị form chỉnh sửa dịch vụ
    public function edit(DichVu $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    // Cập nhật thông tin dịch vụ
    public function update(Request $request, DichVu $service)
    {
        $validator = Validator::make($request->all(), [
            'TenDichVu' => 'required|string|max:100|unique:dichvu,TenDichVu,' . $service->MaDichVu . ',MaDichVu',
            'Gia' => 'required|numeric|min:0',
            'TrangThai' => 'required|in:KhaDung,KhongKhaDung',
            'HinhAnh' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'MoTa' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Xử lý upload ảnh mới
        if ($request->hasFile('HinhAnh')) {
            // Xóa ảnh cũ nếu có
            if ($service->HinhAnh) {
                Storage::disk('public')->delete($service->HinhAnh);
            }
            $hinhAnhPath = $request->file('HinhAnh')->store('services', 'public');
            $service->HinhAnh = $hinhAnhPath;
        }

        $service->TenDichVu = $request->TenDichVu;
        $service->Gia = $request->Gia;
        $service->TrangThai = $request->TrangThai;
        $service->MoTa = $request->MoTa;
        $service->save();

        return redirect()->route('admin.services.index')
            ->with('success', 'Cập nhật thông tin dịch vụ thành công!');
    }

    // Xóa dịch vụ
    public function destroy(DichVu $service)
    {
        // Kiểm tra xem dịch vụ có được sử dụng trong đơn đặt phòng nào không
        if ($service->datDichVu()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Không thể xóa dịch vụ vì đã có đơn đặt phòng sử dụng!');
        }

        // Xóa ảnh nếu có
        if ($service->HinhAnh) {
            Storage::disk('public')->delete($service->HinhAnh);
        }

        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Xóa dịch vụ thành công!');
    }
}