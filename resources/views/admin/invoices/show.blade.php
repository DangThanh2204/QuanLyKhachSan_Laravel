@extends('layouts.admin')

@section('title', 'Chi tiết hóa đơn')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-file-invoice me-2"></i>Chi tiết hóa đơn</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.invoices.index') }}">Hóa đơn</a></li>
                <li class="breadcrumb-item active">Chi tiết</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="admin-card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-receipt me-1"></i>
                            Thông tin hóa đơn #{{ $invoice->MaHoaDon }}
                        </div>
                        <div>
                            <a href="{{ route('admin.invoices.print', $invoice) }}" class="btn btn-secondary" target="_blank">
                                <i class="fas fa-print me-1"></i> In hóa đơn
                            </a>
                            <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left me-1"></i> Quay lại
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Thông tin khách hàng</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Mã KH:</strong></td>
                                    <td>{{ $invoice->khachHang->MaKhachHang }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Họ tên:</strong></td>
                                    <td>{{ $invoice->khachHang->HoTen }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Số điện thoại:</strong></td>
                                    <td>{{ $invoice->khachHang->SoDienThoai }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $invoice->khachHang->Email }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Thông tin thanh toán</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Mã thanh toán:</strong></td>
                                    <td>{{ $invoice->thanhToan->MaThanhToan }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Phương thức:</strong></td>
                                    <td>
                                        @if($invoice->thanhToan->PhuongThuc == 'TienMat')
                                            <span class="badge bg-success">Tiền mặt</span>
                                        @elseif($invoice->thanhToan->PhuongThuc == 'The')
                                            <span class="badge bg-info">Thẻ</span>
                                        @else
                                            <span class="badge bg-warning">Ví điện tử</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Ngày thanh toán:</strong></td>
                                    <td>{{ date('d/m/Y H:i', strtotime($invoice->thanhToan->NgayThanhToan)) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <h5>Chi tiết đặt phòng</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Mã đặt phòng</th>
                                    <th>Phòng</th>
                                    <th>Ngày đến</th>
                                    <th>Ngày đi</th>
                                    <th>Số ngày</th>
                                    <th>Giá phòng</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $datPhong = $invoice->thanhToan->datPhong;
                                    $soNgay = \Carbon\Carbon::parse($datPhong->NgayDen)->diffInDays($datPhong->NgayDi);
                                    $tienPhong = $datPhong->phong->Gia * $soNgay;
                                @endphp
                                <tr>
                                    <td>{{ $datPhong->MaDatPhong }}</td>
                                    <td>{{ $datPhong->phong->TenPhong }} ({{ $datPhong->phong->MaPhong }})</td>
                                    <td>{{ date('d/m/Y', strtotime($datPhong->NgayDen)) }}</td>
                                    <td>{{ date('d/m/Y', strtotime($datPhong->NgayDi)) }}</td>
                                    <td>{{ $soNgay }} ngày</td>
                                    <td>{{ number_format($datPhong->phong->Gia) }} VNĐ</td>
                                    <td>{{ number_format($tienPhong) }} VNĐ</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @if($datPhong->datDichVu->count() > 0)
                    <h5 class="mt-4">Dịch vụ sử dụng</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Tên dịch vụ</th>
                                    <th>Số lượng</th>
                                    <th>Đơn giá</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($datPhong->datDichVu as $dichVu)
                                <tr>
                                    <td>{{ $dichVu->dichVu->TenDichVu }}</td>
                                    <td>{{ $dichVu->SoLuong }}</td>
                                    <td>{{ number_format($dichVu->dichVu->Gia) }} VNĐ</td>
                                    <td>{{ number_format($dichVu->TongTien) }} VNĐ</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-card">
                <div class="card-header">
                    <i class="fas fa-money-bill me-1"></i>
                    Tổng hợp thanh toán
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Tiền phòng:</strong></td>
                            <td class="text-end">{{ number_format($tienPhong) }} VNĐ</td>
                        </tr>
                        <tr>
                            <td><strong>Tiền dịch vụ:</strong></td>
                            <td class="text-end">{{ number_format($datPhong->datDichVu->sum('TongTien')) }} VNĐ</td>
                        </tr>
                        <tr>
                            <td><strong>Tổng cộng:</strong></td>
                            <td class="text-end"><h5 class="text-primary">{{ number_format($invoice->TongTien) }} VNĐ</h5></td>
                        </tr>
                    </table>
                    
                    <div class="mt-3">
                        <strong>Ngày xuất hóa đơn:</strong>
                        <p>{{ date('d/m/Y', strtotime($invoice->NgayXuat)) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection