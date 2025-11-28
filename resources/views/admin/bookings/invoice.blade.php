@extends('layouts.admin')

@section('title', 'Hóa đơn #' . $invoice->MaHoaDon)

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Hóa đơn #{{ $invoice->MaHoaDon }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Quản lý đặt phòng</a></li>
                    <li class="breadcrumb-item active">Hóa đơn</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('admin.bookings.printInvoice', $invoice->MaHoaDon) }}" 
               class="btn btn-primary" target="_blank">
                <i class="fas fa-print"></i> In hóa đơn
            </a>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>
</div>

<div class="admin-card">
    <div class="card-body">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-md-6">
                <h3>KHÁCH SẠN HOTEL MANAGER</h3>
                <p>123 Đường ABC, Quận 1, TP.HCM</p>
                <p>Điện thoại: 028 1234 5678</p>
                <p>Email: info@hotelmanager.com</p>
            </div>
            <div class="col-md-6 text-end">
                <h2 class="text-primary">HÓA ĐƠN THANH TOÁN</h2>
                <p><strong>Mã hóa đơn:</strong> {{ $invoice->MaHoaDon }}</p>
                <p><strong>Ngày xuất:</strong> {{ date('d/m/Y H:i', strtotime($invoice->NgayXuat)) }}</p>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="row mb-4">
            <div class="col-md-6">
                <h5>Thông tin khách hàng</h5>
                <p><strong>Họ tên:</strong> {{ $booking->khachHang->HoTen }}</p>
                <p><strong>SĐT:</strong> {{ $booking->khachHang->SoDienThoai }}</p>
                <p><strong>Email:</strong> {{ $booking->khachHang->Email }}</p>
            </div>
            <div class="col-md-6">
                <h5>Thông tin đặt phòng</h5>
                <p><strong>Mã đặt phòng:</strong> {{ $booking->MaDatPhong }}</p>
                <p><strong>Phòng:</strong> {{ $booking->phong->MaPhong }}</p>
                <p><strong>Loại phòng:</strong> {{ $booking->phong->LoaiPhong }}</p>
            </div>
        </div>

        <!-- Booking Details -->
        <div class="mb-4">
            <h5>Chi tiết lưu trú</h5>
            <table class="table table-bordered">
                <tr>
                    <td><strong>Ngày nhận phòng:</strong></td>
                    <td>{{ date('d/m/Y', strtotime($booking->NgayDen)) }}</td>
                    <td><strong>Ngày trả phòng:</strong></td>
                    <td>{{ date('d/m/Y', strtotime($booking->NgayDi)) }}</td>
                    <td><strong>Số đêm:</strong></td>
                    <td>{{ \Carbon\Carbon::parse($booking->NgayDen)->diffInDays($booking->NgayDi) }} đêm</td>
                </tr>
            </table>
        </div>

        <!-- Invoice Details -->
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>STT</th>
                        <th>Dịch vụ</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $stt = 1;
                        $total = 0;
                    @endphp
                    
                    <!-- Phòng -->
                    <tr>
                        <td>{{ $stt++ }}</td>
                        <td>Phòng {{ $booking->phong->MaPhong }} - {{ $booking->phong->LoaiPhong }}</td>
                        <td>{{ number_format($booking->phong->Gia) }} VNĐ/đêm</td>
                        <td>{{ \Carbon\Carbon::parse($booking->NgayDen)->diffInDays($booking->NgayDi) }} đêm</td>
                        <td>{{ number_format($booking->phong->Gia * \Carbon\Carbon::parse($booking->NgayDen)->diffInDays($booking->NgayDi)) }} VNĐ</td>
                    </tr>
                    @php
                        $total += $booking->phong->Gia * \Carbon\Carbon::parse($booking->NgayDen)->diffInDays($booking->NgayDi);
                    @endphp

                    <!-- Dịch vụ -->
                    @foreach($booking->datDichVu as $service)
                    <tr>
                        <td>{{ $stt++ }}</td>
                        <td>{{ $service->dichVu->TenDichVu }}</td>
                        <td>{{ number_format($service->dichVu->Gia) }} VNĐ</td>
                        <td>{{ $service->SoLuong }}</td>
                        <td>{{ number_format($service->TongTien) }} VNĐ</td>
                    </tr>
                    @php
                        $total += $service->TongTien;
                    @endphp
                    @endforeach
                </tbody>
                <tfoot class="table-secondary">
                    <tr>
                        <td colspan="4" class="text-end"><strong>Tổng cộng:</strong></td>
                        <td><strong>{{ number_format($total) }} VNĐ</strong></td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-end"><strong>Đã thanh toán:</strong></td>
                        <td><strong class="text-success">{{ number_format($invoice->TongTien) }} VNĐ</strong></td>
                    </tr>
                    @if($invoice->TongTien < $total)
                    <tr>
                        <td colspan="4" class="text-end"><strong>Còn nợ:</strong></td>
                        <td><strong class="text-danger">{{ number_format($total - $invoice->TongTien) }} VNĐ</strong></td>
                    </tr>
                    @elseif($invoice->TongTien > $total)
                    <tr>
                        <td colspan="4" class="text-end"><strong>Tiền thừa:</strong></td>
                        <td><strong class="text-info">{{ number_format($invoice->TongTien - $total) }} VNĐ</strong></td>
                    </tr>
                    @endif
                </tfoot>
            </table>
        </div>

        <!-- Payment Info -->
        <div class="row mt-4">
            <div class="col-md-6">
                <h5>Thông tin thanh toán</h5>
                <p><strong>Phương thức:</strong> 
                    @if($booking->thanhToan->PhuongThuc == 'TienMat')
                        Tiền mặt
                    @elseif($booking->thanhToan->PhuongThuc == 'The')
                        Thẻ
                    @else
                        Ví điện tử
                    @endif
                </p>
                <p><strong>Ngày thanh toán:</strong> {{ date('d/m/Y H:i', strtotime($booking->thanhToan->NgayThanhToan)) }}</p>
                
                <!-- QR Code for ViDienTu -->
                @if($booking->thanhToan->PhuongThuc == 'ViDienTu')
                <div class="mt-3">
                    <h6>QR Code thanh toán</h6>
                    <div id="qrcode" class="mt-2"></div>
                    <small class="text-muted">Quét mã QR để thanh toán qua ví điện tử</small>
                </div>
                @endif
            </div>
            <div class="col-md-6 text-end">
                <div class="mt-4">
                    <p><strong>Nhân viên thu ngân</strong></p>
                    <p class="mt-5">(Ký và ghi rõ họ tên)</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <p class="text-muted">Cảm ơn quý khách đã sử dụng dịch vụ của chúng tôi!</p>
            <p class="text-muted">Hẹn gặp lại quý khách trong những lần sau</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($booking->thanhToan->PhuongThuc == 'ViDienTu')
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tạo QR code với thông tin thanh toán
    const paymentInfo = {
        maHoaDon: '{{ $invoice->MaHoaDon }}',
        soTien: {{ $invoice->TongTien }},
        ngayTao: '{{ $invoice->NgayXuat }}',
        khachHang: '{{ $booking->khachHang->HoTen }}'
    };
    
    const qrData = JSON.stringify(paymentInfo);
    
    QRCode.toCanvas(document.getElementById('qrcode'), qrData, {
        width: 150,
        height: 150,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    }, function(error) {
        if (error) console.error(error);
    });
});
</script>
@endif
@endpush