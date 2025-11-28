<!-- File: confirmation.blade.php -->
@extends('layouts.app')

@section('title', 'Xác nhận đặt phòng - Hotel Manager')

@section('content')
<div class="booking-container">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-check-circle me-2 text-success"></i>Xác nhận đặt phòng</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('user.booking.index') }}">Đặt phòng</a></li>
                    <li class="breadcrumb-item active">Xác nhận</li>
                </ol>
            </nav>
        </div>

        <div class="booking-steps mb-4">
            <div class="step active">
                <div class="step-number">1</div>
                <div class="step-label">Chọn phòng</div>
            </div>
            <div class="step active">
                <div class="step-number">2</div>
                <div class="step-label">Thông tin đặt phòng</div>
            </div>
            <div class="step active">
                <div class="step-number">3</div>
                <div class="step-label">Xác nhận</div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="glass-card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Đặt phòng thành công!</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle fa-2x me-3"></i>
                                <div>
                                    <h5 class="alert-heading mb-1">Đặt phòng thành công!</h5>
                                    <p class="mb-0">Mã đặt phòng của bạn: <strong>{{ $datPhong->MaDatPhong }}</strong></p>
                                </div>
                            </div>
                        </div>

                        <div class="booking-details">
                            <h6 class="mb-3">Thông tin đặt phòng</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <strong>Mã đặt phòng:</strong> {{ $datPhong->MaDatPhong }}
                                    </div>
                                    <div class="info-item">
                                        <strong>Ngày đặt:</strong> {{ \Carbon\Carbon::parse($datPhong->NgayDat)->format('d/m/Y H:i') }}
                                    </div>
                                    <div class="info-item">
                                        <strong>Ngày nhận phòng:</strong> {{ \Carbon\Carbon::parse($datPhong->NgayDen)->format('d/m/Y') }}
                                    </div>
                                    <div class="info-item">
                                        <strong>Ngày trả phòng:</strong> {{ \Carbon\Carbon::parse($datPhong->NgayDi)->format('d/m/Y') }}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <strong>Số đêm:</strong> {{ \Carbon\Carbon::parse($datPhong->NgayDen)->diffInDays(\Carbon\Carbon::parse($datPhong->NgayDi)) }} đêm
                                    </div>
                                    <div class="info-item">
                                        <strong>Trạng thái:</strong> 
                                        <span class="badge bg-success">{{ $datPhong->TrangThai }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="room-info mb-4">
                            <h6 class="mb-3">Thông tin phòng</h6>
                            <div class="d-flex">
                                @if($datPhong->phong->AnhPhong)
                                    <img src="{{ asset('storage/' . $datPhong->phong->AnhPhong) }}" 
                                         alt="{{ $datPhong->phong->LoaiPhong }}" 
                                         class="img-fluid rounded me-3" style="width: 120px; height: 80px; object-fit: cover;">
                                @else
                                    <div class="no-image d-flex align-items-center justify-content-center bg-light rounded me-3" 
                                         style="width: 120px; height: 80px;">
                                        <i class="fas fa-bed text-muted"></i>
                                    </div>
                                @endif
                                <div>
                                    <h6 class="mb-1">{{ $datPhong->phong->LoaiPhong }}</h6>
                                    <p class="mb-1">Mã phòng: {{ $datPhong->phong->MaPhong }}</p>
                                    <p class="mb-0 text-primary fw-bold">{{ number_format($datPhong->phong->Gia, 0, ',', '.') }} VND/đêm</p>
                                </div>
                            </div>
                        </div>

                        @if($datPhong->datDichVu && $datPhong->datDichVu->count() > 0)
                        <div class="services-info mb-4">
                            <h6 class="mb-3">Dịch vụ đã chọn</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Tên dịch vụ</th>
                                            <th class="text-end">Đơn giá</th>
                                            <th class="text-end">Số lượng</th>
                                            <th class="text-end">Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($datPhong->datDichVu as $datDichVu)
                                        <tr>
                                            <td>{{ $datDichVu->dichVu->TenDichVu }}</td>
                                            <td class="text-end">{{ number_format($datDichVu->dichVu->Gia, 0, ',', '.') }} VND</td>
                                            <td class="text-end">{{ $datDichVu->SoLuong }}</td>
                                            <td class="text-end">{{ number_format($datDichVu->TongTien, 0, ',', '.') }} VND</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif

                        <div class="booking-summary">
                            <h6 class="mb-3">Tóm tắt chi phí</h6>
                            @php
                                $soNgay = \Carbon\Carbon::parse($datPhong->NgayDen)->diffInDays(\Carbon\Carbon::parse($datPhong->NgayDi));
                                $tienPhong = $datPhong->phong->Gia * $soNgay;
                                $tienDichVu = $datPhong->datDichVu->sum('TongTien');
                                $tongTien = $tienPhong + $tienDichVu;
                            @endphp
                            <div class="d-flex justify-content-between mb-2">
                                <span>Phòng ({{ $soNgay }} đêm × {{ number_format($datPhong->phong->Gia, 0, ',', '.') }} VND):</span>
                                <strong>{{ number_format($tienPhong, 0, ',', '.') }} VND</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Dịch vụ:</span>
                                <strong>{{ number_format($tienDichVu, 0, ',', '.') }} VND</strong>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <span><strong>Tổng cộng:</strong></span>
                                <strong class="text-primary fs-5">{{ number_format($tongTien, 0, ',', '.') }} VND</strong>
                            </div>
                        </div>

                        <div class="alert alert-info mt-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle fa-lg me-3"></i>
                                <div>
                                    <h6 class="alert-heading mb-1">Lưu ý quan trọng</h6>
                                    <p class="mb-0">Vui lòng thanh toán để hoàn tất quá trình đặt phòng. Bạn có thể thanh toán ngay hoặc thanh toán khi nhận phòng.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="glass-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Tiếp theo</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('user.payment.show', $datPhong->MaDatPhong) }}" 
                               class="btn btn-primary btn-lg">
                                <i class="fas fa-credit-card me-2"></i>Thanh toán ngay
                            </a>
                            <a href="{{ route('user.profile.show') }}" class="btn btn-outline-primary">
                                <i class="fas fa-history me-2"></i>Xem lịch sử đặt phòng
                            </a>
                            <a href="{{ route('user.booking.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-plus me-2"></i>Đặt thêm phòng
                            </a>
                        </div>
                    </div>
                </div>

                <div class="glass-card">
                    <div class="card-header">
                        <h5 class="mb-0">Hỗ trợ</h5>
                    </div>
                    <div class="card-body">
                        <div class="support-info">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-phone-alt text-primary me-3"></i>
                                <div>
                                    <small class="text-muted">Hotline hỗ trợ</small>
                                    <div class="fw-bold">1900 1234</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-envelope text-primary me-3"></i>
                                <div>
                                    <small class="text-muted">Email</small>
                                    <div class="fw-bold">support@hotelmanager.com</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-clock text-primary me-3"></i>
                                <div>
                                    <small class="text-muted">Thời gian làm việc</small>
                                    <div class="fw-bold">24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="{{ asset('css/user/booking.css') }}" rel="stylesheet">
<style>
    .support-info i {
        width: 20px;
        text-align: center;
    }
    .info-item {
        margin-bottom: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #f0f0f0;
    }
    .info-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
</style>
@endpush