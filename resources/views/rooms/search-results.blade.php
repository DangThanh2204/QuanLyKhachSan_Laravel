@extends('layouts.app')

@section('title', 'Kết quả tìm kiếm phòng')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Kết quả tìm kiếm phòng</h2>
                <a href="{{ route('rooms.search') }}" class="btn btn-outline-primary">
                    <i class="fas fa-search me-2"></i>Tìm lại
                </a>
            </div>

            @if($rooms->count() > 0)
                <div class="row">
                    @foreach($rooms as $phong)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset($phong->AnhPhong) }}" 
                                 class="card-img-top" 
                                 alt="{{ $phong->LoaiPhong }}"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title">{{ $phong->LoaiPhong }}</h5>
                                <p class="card-text text-muted mb-2">{{ $phong->MaPhong }}</p>
                                <p class="text-primary fw-bold h5 mb-3">
                                    {{ number_format($phong->Gia, 0, ',', '.') }} VNĐ/đêm
                                </p>
                                
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('rooms.show', $phong->MaPhong) }}" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i> Chi tiết
                                    </a>
                                    
                                    @auth
                                        @if(Auth::user()->VaiTro === 'KhachHang')
                                            <a href="{{ route('user.booking.create', $phong->MaPhong) }}" 
                                               class="btn btn-primary btn-sm">
                                                <i class="fas fa-calendar-plus me-1"></i> Đặt ngay
                                            </a>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-sign-in-alt me-1"></i> Đặt phòng
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-bed fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Không tìm thấy phòng phù hợp</h4>
                    <p class="text-muted">Vui lòng thử lại với tiêu chí tìm kiếm khác.</p>
                    <a href="{{ route('rooms.search') }}" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Tìm lại phòng
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection