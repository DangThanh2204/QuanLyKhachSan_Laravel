@extends('layouts.app')

@section('title', 'Kết quả tìm phòng - Hotel Manager')

@section('content')
<div class="booking-container">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-search me-2"></i>Kết quả tìm phòng</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('user.booking.index') }}">Đặt phòng</a></li>
                    <li class="breadcrumb-item active">Kết quả tìm kiếm</li>
                </ol>
            </nav>
        </div>

        <div class="search-info glass-card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <strong>Ngày đến:</strong> {{ \Carbon\Carbon::parse($ngayDen)->format('d/m/Y') }}
                    </div>
                    <div class="col-md-4">
                        <strong>Ngày đi:</strong> {{ \Carbon\Carbon::parse($ngayDi)->format('d/m/Y') }}
                    </div>
                    <div class="col-md-4">
                        <strong>Số phòng tìm thấy:</strong> {{ $phongTrong->count() }}
                    </div>
                </div>
            </div>
        </div>

        @if($phongTrong->count() > 0)
            <div class="row">
                @foreach($phongTrong as $phong)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="room-card glass-card">
                            <div class="room-image">
                                @if($phong->AnhPhong)
                                    <img src="{{ asset('storage/' . $phong->AnhPhong) }}" alt="{{ $phong->LoaiPhong }}" class="img-fluid">
                                @else
                                    <div class="no-image d-flex align-items-center justify-content-center">
                                        <i class="fas fa-bed fa-3x text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="room-info">
                                <h5 class="room-title">{{ $phong->LoaiPhong }}</h5>
                                <p class="room-code"><small>Mã phòng: {{ $phong->MaPhong }}</small></p>
                                <div class="room-features">
                                    <span class="badge bg-primary mb-2">{{ $phong->LoaiPhong }}</span>
                                    <span class="badge bg-success">Còn trống</span>
                                </div>
                                <div class="room-price">
                                    {{ number_format($phong->Gia, 0, ',', '.') }} VND/đêm
                                </div>
                                <div class="room-actions mt-3">
                                    <a href="{{ route('user.booking.create', ['maPhong' => $phong->MaPhong, 'ngay_den' => $ngayDen, 'ngay_di' => $ngayDi]) }}" 
                                       class="btn btn-primary w-100">
                                        <i class="fas fa-calendar-check me-2"></i>Đặt ngay
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-results glass-card text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">Không tìm thấy phòng phù hợp</h4>
                <p class="text-muted">Không có phòng trống trong khoảng thời gian bạn chọn.</p>
                <a href="{{ route('user.booking.index') }}" class="btn btn-primary mt-3">
                    <i class="fas fa-arrow-left me-2"></i>Quay lại tìm kiếm
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<link href="{{ asset('css/user/booking.css') }}" rel="stylesheet">
@endpush