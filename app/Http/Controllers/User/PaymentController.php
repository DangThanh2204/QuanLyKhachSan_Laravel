<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DatPhong;
use App\Models\ThanhToan;
use App\Models\HoaDon;
use App\Models\KhachHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function showPaymentForm($maDatPhong)
    {
        $datPhong = DatPhong::with(['phong', 'datDichVu.dichVu'])
                           ->where('MaDatPhong', $maDatPhong)
                           ->firstOrFail();

        // Tính tổng tiền
        $tongTien = $this->calculateTotalAmount($datPhong);

        return view('user.payment.index', compact('datPhong', 'tongTien'));
    }

    public function processPayment(Request $request, $maDatPhong)
    {
        $request->validate([
            'phuong_thuc' => 'required|in:TienMat,The,ViDienTu'
        ]);

        $datPhong = DatPhong::with(['phong', 'datDichVu.dichVu'])
                           ->where('MaDatPhong', $maDatPhong)
                           ->firstOrFail();

        $tongTien = $this->calculateTotalAmount($datPhong);

        // Tạo mã thanh toán và hóa đơn
        $maThanhToan = 'TT' . time();
        $maHoaDon = 'HD' . time();

        // Tạo thanh toán
        $thanhToan = ThanhToan::create([
            'MaThanhToan' => $maThanhToan,
            'MaDatPhong' => $maDatPhong,
            'SoTien' => $tongTien,
            'PhuongThuc' => $request->phuong_thuc,
            'NgayThanhToan' => now()
        ]);

        // Tạo hóa đơn
        $hoaDon = HoaDon::create([
            'MaHoaDon' => $maHoaDon,
            'MaThanhToan' => $maThanhToan,
            'MaKhachHang' => $datPhong->MaKhachHang,
            'TongTien' => $tongTien,
            'NgayXuat' => now()
        ]);

        // Cập nhật điểm tích lũy cho khách hàng
        $this->updateLoyaltyPoints($datPhong->MaKhachHang, $tongTien);

        // Gửi xác nhận thanh toán đến admin
        $this->sendPaymentConfirmation($thanhToan, $hoaDon);

        return redirect()->route('user.payment.success', $maHoaDon)
                         ->with('success', 'Thanh toán thành công!');
    }

    public function paymentSuccess($maHoaDon)
    {
        $hoaDon = HoaDon::with(['thanhToan.datPhong.phong', 'khachHang'])
                        ->where('MaHoaDon', $maHoaDon)
                        ->firstOrFail();

        return view('user.payment.success', compact('hoaDon'));
    }

    private function calculateTotalAmount($datPhong)
    {
        $soNgay = Carbon::parse($datPhong->NgayDen)->diffInDays(Carbon::parse($datPhong->NgayDi));
        $tienPhong = $datPhong->phong->Gia * $soNgay;
        
        $tienDichVu = $datPhong->datDichVu->sum('TongTien');
        
        return $tienPhong + $tienDichVu;
    }

    private function updateLoyaltyPoints($maKhachHang, $tongTien)
    {
        $diemTichLuy = floor($tongTien / 100000); // 100,000 VND = 1 điểm
        KhachHang::where('MaKhachHang', $maKhachHang)
                 ->increment('DiemTichLuy', $diemTichLuy);
    }

    private function sendPaymentConfirmation($thanhToan, $hoaDon)
    {
        // Gửi thông báo thanh toán đến admin/nhân viên
        // Triển khai email/notification
    }
}