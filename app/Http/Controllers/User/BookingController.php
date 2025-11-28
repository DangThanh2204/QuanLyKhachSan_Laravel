<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Phong;
use App\Models\DatPhong;
use App\Models\KhachHang;
use App\Models\DichVu;
use App\Models\ThanhToan;
use App\Models\HoaDon;
use App\Models\DatDichVu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $phongTrong = Phong::where('TrangThai', 'Trong')->get();
        $dichVu = DichVu::all();
        
        return view('user.booking.index', compact('phongTrong', 'dichVu'));
    }
    public function show($maDatPhong)
{
    // Lấy thông tin khách hàng từ tài khoản đăng nhập
    $user = Auth::user();
    $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();

    if (!$khachHang) {
        return redirect()->route('profile.show')->with('error', 'Không tìm thấy thông tin khách hàng.');
    }

    // Lấy thông tin đặt phòng với các quan hệ
    $booking = DatPhong::with([
        'phong',
        'datDichVu.dichVu',
        'thanhToan.hoaDon'
    ])
    ->where('MaDatPhong', $maDatPhong)
    ->where('MaKhachHang', $khachHang->MaKhachHang)
    ->firstOrFail();

    // Lấy toàn bộ dịch vụ khả dụng (bất kể đã chọn hay chưa)
    $availableServices = DichVu::where('TrangThai', 'KhaDung')->get();

    return view('user.booking.show', compact('booking', 'availableServices'));
}
public function cancel($maDatPhong)
{
    // Kiểm tra booking có tồn tại
    $user = Auth::user();
    $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();
    
    $booking = DatPhong::where('MaDatPhong', $maDatPhong)
                      ->where('MaKhachHang', $khachHang->MaKhachHang)
                      ->firstOrFail();

    // Chỉ cho phép hủy khi trạng thái là 'DaDat'
    if ($booking->TrangThai !== 'DaDat') {
        return redirect()->back()->with('error', 'Không thể hủy đơn đặt phòng này.');
    }

    // Cập nhật trạng thái
    $booking->update(['TrangThai' => 'Huy']);
    
    // Cập nhật trạng thái phòng về 'Trong'
    Phong::where('MaPhong', $booking->MaPhong)->update(['TrangThai' => 'Trong']);

    return redirect()->back()->with('success', 'Hủy đặt phòng thành công!');
}

public function addServices(Request $request, $maDatPhong)
{
    $request->validate([
        'dich_vu' => 'required|array',
        'dich_vu.*' => 'exists:dichvu,MaDichVu',
        'so_luong' => 'required|integer|min:1|max:10'
    ]);

    // Kiểm tra booking có tồn tại và chưa checkout
    $user = Auth::user();
    $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();
    
    $booking = DatPhong::where('MaDatPhong', $maDatPhong)
                      ->where('MaKhachHang', $khachHang->MaKhachHang)
                      ->firstOrFail();

    if (!in_array($booking->TrangThai, ['DaDat', 'DaCheckIn'])) {
        return redirect()->back()->with('error', 'Không thể thêm dịch vụ cho đơn đặt phòng này.');
    }

    // Thêm dịch vụ mới
    foreach ($request->dich_vu as $maDichVu) {
        $dichVu = DichVu::findOrFail($maDichVu);
        $soLuong = $request->so_luong;
        $tongTien = $dichVu->Gia * $soLuong;

        DatDichVu::create([
            'MaDatDichVu' => 'DDV' . time() . $maDichVu . rand(100, 999),
            'MaDatPhong' => $maDatPhong,
            'MaDichVu' => $maDichVu,
            'SoLuong' => $soLuong,
            'TongTien' => $tongTien
        ]);
    }

    return redirect()->back()->with('success', 'Thêm dịch vụ thành công!');
}

    public function searchRooms(Request $request)
    {
        $request->validate([
            'ngay_den' => 'required|date',
            'ngay_di' => 'required|date|after:ngay_den',
            'loai_phong' => 'nullable|string'
        ]);

        $ngayDen = $request->ngay_den;
        $ngayDi = $request->ngay_di;
        $loaiPhong = $request->loai_phong;

        // Tìm phòng trống trong khoảng thời gian
        $phongTrong = Phong::where('TrangThai', 'Trong')
            ->when($loaiPhong, function($query) use ($loaiPhong) {
                return $query->where('LoaiPhong', $loaiPhong);
            })
            ->whereDoesntHave('datPhong', function($query) use ($ngayDen, $ngayDi) {
                $query->where(function($q) use ($ngayDen, $ngayDi) {
                    $q->whereBetween('NgayDen', [$ngayDen, $ngayDi])
                      ->orWhereBetween('NgayDi', [$ngayDen, $ngayDi])
                      ->orWhere(function($q2) use ($ngayDen, $ngayDi) {
                          $q2->where('NgayDen', '<=', $ngayDen)
                             ->where('NgayDi', '>=', $ngayDi);
                      });
                })->whereIn('TrangThai', ['DaDat', 'DaCheckIn']);
            })
            ->get();

        return view('user.booking.search-results', compact('phongTrong', 'ngayDen', 'ngayDi'));
    }

    public function create($maPhong, Request $request)
    {
        $phong = Phong::findOrFail($maPhong);
        $dichVu = DichVu::all();
        $ngayDen = $request->ngay_den;
        $ngayDi = $request->ngay_di;

        return view('user.booking.create', compact('phong', 'dichVu', 'ngayDen', 'ngayDi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ma_phong' => 'required|exists:phong,MaPhong',
            'ngay_den' => 'required|date',
            'ngay_di' => 'required|date|after:ngay_den',
            'dich_vu' => 'nullable|array',
            'dich_vu.*' => 'exists:dichvu,MaDichVu'
        ]);

        // Lấy thông tin khách hàng từ tài khoản đăng nhập
        $user = Auth::user();
        $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();

        if (!$khachHang) {
            return redirect()->back()->with('error', 'Không tìm thấy thông tin khách hàng.');
        }

        // Tạo mã đặt phòng
        $maDatPhong = 'DP' . time();

        // Tạo đặt phòng
        $datPhong = DatPhong::create([
            'MaDatPhong' => $maDatPhong,
            'MaKhachHang' => $khachHang->MaKhachHang,
            'MaPhong' => $request->ma_phong,
            'NgayDat' => Carbon::now(),
            'NgayDen' => $request->ngay_den,
            'NgayDi' => $request->ngay_di,
            'TrangThai' => 'DaDat'
        ]);

        // Cập nhật trạng thái phòng
        Phong::where('MaPhong', $request->ma_phong)->update(['TrangThai' => 'DaDat']);

        // Thêm dịch vụ nếu có
        if ($request->dich_vu) {
            foreach ($request->dich_vu as $maDichVu) {
                $dichVu = DichVu::find($maDichVu);
                DatDichVu::create([
                    'MaDatDichVu' => 'DDV' . time() . $maDichVu,
                    'MaDatPhong' => $maDatPhong,
                    'MaDichVu' => $maDichVu,
                    'SoLuong' => 1,
                    'TongTien' => $dichVu->Gia
                ]);
            }
        }

        // Gửi thông báo đến admin/nhân viên (sẽ triển khai sau)
        $this->sendBookingNotification($datPhong);

        return redirect()->route('user.booking.confirmation', $maDatPhong)
                         ->with('success', 'Đặt phòng thành công! Vui lòng thanh toán để hoàn tất.');
    }

    public function confirmation($maDatPhong)
    {
        $datPhong = DatPhong::with(['phong', 'khachHang', 'datDichVu.dichVu'])
                           ->where('MaDatPhong', $maDatPhong)
                           ->firstOrFail();

        return view('user.booking.confirmation', compact('datPhong'));
    }

    private function sendBookingNotification($datPhong)
    {
        // Triển khai gửi email/thông báo đến admin/nhân viên
        // Có thể sử dụng Notification, Mail, hoặc WebSocket
    }
    public function createFromRoom($maPhong)
    {
        $phong = Phong::where('MaPhong', $maPhong)->firstOrFail();
        
        // Chuyển hướng đến trang đặt phòng với phòng đã chọn
        return redirect()->route('user.booking.create', $phong->MaPhong);
    }
   // Thêm vào BookingController.php
public function currentBookings()
{
    $user = Auth::user();
    $khachHang = KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();

    if (!$khachHang) {
        return redirect()->route('profile.show')->with('error', 'Không tìm thấy thông tin khách hàng.');
    }

    // Lấy các đặt phòng đang hoạt động (đã đặt, đang sử dụng)
    $currentBookings = DatPhong::with([
        'phong',
        'datDichVu.dichVu',
        'thanhToan'
    ])
    ->where('MaKhachHang', $khachHang->MaKhachHang)
    ->whereIn('TrangThai', ['DaDat', 'DaCheckIn'])
    ->orderBy('NgayDen', 'asc')
    ->get();

    // Lấy các đặt phòng đã hoàn thành (có thể đánh giá) - SỬA QUAN HỆ Ở ĐÂY
    $completedBookings = DatPhong::with([
        'phong',
        'datDichVu.dichVu',
        'thanhToan',
        'danhGia' // QUAN HỆ ĐÃ ĐƯỢC THÊM VÀO MODEL
    ])
    ->where('MaKhachHang', $khachHang->MaKhachHang)
    ->where('TrangThai', 'DaCheckOut')
    ->orderBy('NgayDi', 'desc')
    ->get();

    return view('user.booking.current', compact('currentBookings', 'completedBookings'));
}
}