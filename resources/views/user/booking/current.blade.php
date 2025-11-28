@extends('layouts.profile')

@section('title', 'Quản lý đặt phòng - Hotel Manager')

@push('styles')
<style>
.booking-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 15px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    overflow: hidden;
}

.booking-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.booking-header {
    background: linear-gradient(135deg, #2c3e50, #1a2530);
    color: white;
    padding: 1.5rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.booking-status {
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
}

.status-dadat { background: #f39c12; color: white; }
.status-dacheckin { background: #3498db; color: white; }
.status-dacheckout { background: #27ae60; color: white; }
.status-huy { background: #e74c3c; color: white; }

.room-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
}

.service-badge {
    background: rgba(52, 152, 219, 0.1);
    border: 1px solid #3498db;
    color: #3498db;
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.8rem;
    margin-right: 0.5rem;
    margin-bottom: 0.5rem;
}

.review-stars {
    color: #f39c12;
    font-size: 1.2rem;
}

.action-btn {
    border-radius: 10px;
    padding: 0.5rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.empty-state {
    text-align: center;
    padding: 3rem;
    color: #7f8c8d;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.hotel-reply {
    background: linear-gradient(135deg, #f8fffe 0%, #f0fff4 100%);
    border-left: 4px solid #28a745;
    padding: 1rem;
    border-radius: 8px;
    margin-top: 0.5rem;
}

.review-content {
    border-left: 3px solid #3498db;
    padding-left: 1rem;
    margin: 0.5rem 0;
}
</style>
@endpush

@section('content')
<div class="booking-management-container">
    <div class="container-fluid px-4 py-5">
        {{-- Header --}}
        <div class="page-header text-center mb-5">
            <h1 class="display-4 fw-bold text-white mb-3">
                <i class="fas fa-calendar-alt me-3"></i>Quản lý đặt phòng
            </h1>
            <p class="lead text-white-50">Theo dõi và quản lý các đặt phòng của bạn</p>
        </div>

        <div class="row">
            {{-- Đặt phòng hiện tại --}}
            <div class="col-12 mb-5">
                <div class="booking-card">
                    <div class="booking-header">
                        <h4 class="mb-0">
                            <i class="fas fa-clock me-2"></i>Đặt phòng đang hoạt động
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        @if($currentBookings->count() > 0)
                            <div class="row g-4">
                                @foreach($currentBookings as $booking)
                                <div class="col-md-6 col-lg-4">
                                    <div class="card h-100 border-0 shadow-sm">
                                        @if($booking->phong && $booking->phong->AnhPhong)
                                        <img src="{{ asset('storage/' . $booking->phong->AnhPhong) }}" 
                                             class="room-image" 
                                             alt="Phòng {{ $booking->MaPhong }}">
                                        @else
                                        <div class="room-image bg-light d-flex align-items-center justify-content-center">
                                            <i class="fas fa-bed fa-3x text-muted"></i>
                                        </div>
                                        @endif
                                        
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="card-title text-primary mb-0">{{ $booking->phong->LoaiPhong ?? 'N/A' }}</h6>
                                                <span class="booking-status status-{{ strtolower($booking->TrangThai) }}">
                                                    @if($booking->TrangThai == 'DaCheckOut') Hoàn thành
                                                    @elseif($booking->TrangThai == 'Huy') Đã hủy
                                                    @elseif($booking->TrangThai == 'DaCheckIn') Đang sử dụng
                                                    @elseif($booking->TrangThai == 'DaDat') Đã đặt
                                                    @else {{ $booking->TrangThai }} @endif
                                                </span>
                                            </div>
                                            
                                            <p class="card-text small text-muted mb-2">
                                                <i class="fas fa-door-open me-1"></i>Mã phòng: {{ $booking->MaPhong }}
                                            </p>
                                            
                                            <div class="booking-dates mb-3">
                                                <div class="d-flex justify-content-between small">
                                                    <span><i class="fas fa-sign-in-alt me-1 text-success"></i>{{ \Carbon\Carbon::parse($booking->NgayDen)->format('d/m/Y') }}</span>
                                                    <span><i class="fas fa-sign-out-alt me-1 text-danger"></i>{{ \Carbon\Carbon::parse($booking->NgayDi)->format('d/m/Y') }}</span>
                                                </div>
                                                <div class="text-center small text-muted mt-1">
                                                    {{ \Carbon\Carbon::parse($booking->NgayDen)->diffInDays(\Carbon\Carbon::parse($booking->NgayDi)) }} ngày
                                                </div>
                                            </div>

                                            {{-- Dịch vụ đã đặt --}}
                                            @if($booking->datDichVu->count() > 0)
                                            <div class="services-section mb-3">
                                                <small class="text-muted d-block mb-2">Dịch vụ đã đặt:</small>
                                                <div class="d-flex flex-wrap">
                                                    @foreach($booking->datDichVu as $service)
                                                    <span class="service-badge">
                                                        {{ $service->dichVu->TenDichVu }} (x{{ $service->SoLuong }})
                                                    </span>
                                                    @endforeach
                                                </div>
                                            </div>
                                            @endif

                                            <div class="booking-actions">
                                                <div class="d-grid gap-2">
                                                    <a href="{{ route('user.booking.show', $booking->MaDatPhong) }}" 
                                                       class="btn btn-outline-primary btn-sm action-btn">
                                                        <i class="fas fa-eye me-1"></i> Chi tiết
                                                    </a>
                                                    
                                                    @if(in_array($booking->TrangThai, ['DaDat', 'DaCheckIn']) && !$booking->thanhToan)
                                                    <a href="{{ route('user.payment.show', $booking->MaDatPhong) }}" 
                                                       class="btn btn-success btn-sm action-btn">
                                                        <i class="fas fa-credit-card me-1"></i> Thanh toán
                                                    </a>
                                                    @endif
                                                    
                                                    @if($booking->TrangThai == 'DaDat')
                                                    <form action="{{ route('user.bookings.cancel', $booking->MaDatPhong) }}" 
                                                          method="POST" 
                                                          onsubmit="return confirm('Bạn có chắc chắc muốn hủy đặt phòng này?')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-outline-danger btn-sm action-btn w-100">
                                                            <i class="fas fa-times me-1"></i> Hủy đặt
                                                        </button>
                                                    </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <i class="fas fa-bed"></i>
                                <h5>Không có đặt phòng đang hoạt động</h5>
                                <p class="text-muted">Bạn chưa có đặt phòng nào đang hoạt động.</p>
                                <a href="{{ route('user.booking.index') }}" class="btn btn-primary">
                                    <i class="fas fa-search me-2"></i> Đặt phòng ngay
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Đặt phòng đã hoàn thành (có thể đánh giá) --}}
            <div class="col-12">
                <div class="booking-card">
                    <div class="booking-header">
                        <h4 class="mb-0">
                            <i class="fas fa-check-circle me-2"></i>Đặt phòng đã hoàn thành
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        @if($completedBookings->count() > 0)
                            <div class="row g-4">
                                @foreach($completedBookings as $booking)
                                <div class="col-md-6 col-lg-4">
                                    <div class="card h-100 border-0 shadow-sm">
                                        @if($booking->phong && $booking->phong->AnhPhong)
                                        <img src="{{ asset('storage/' . $booking->phong->AnhPhong) }}" 
                                             class="room-image" 
                                             alt="Phòng {{ $booking->MaPhong }}">
                                        @else
                                        <div class="room-image bg-light d-flex align-items-center justify-content-center">
                                            <i class="fas fa-bed fa-3x text-muted"></i>
                                        </div>
                                        @endif
                                        
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="card-title text-primary mb-0">{{ $booking->phong->LoaiPhong ?? 'N/A' }}</h6>
                                                <span class="booking-status status-dacheckout">
                                                    Đã hoàn thành
                                                </span>
                                            </div>
                                            
                                            <p class="card-text small text-muted mb-2">
                                                <i class="fas fa-door-open me-1"></i>Mã phòng: {{ $booking->MaPhong }}
                                            </p>
                                            
                                            <div class="mb-3">
                                                <small class="text-muted">Ngày ở: </small>
                                                <div class="small">
                                                    {{ \Carbon\Carbon::parse($booking->NgayDen)->format('d/m/Y') }} - 
                                                    {{ \Carbon\Carbon::parse($booking->NgayDi)->format('d/m/Y') }}
                                                </div>
                                            </div>

                                            {{-- Đánh giá --}}
                                            <div class="review-section mb-3">
                                                @if($booking->danhGia)
                                                    <div class="review-content">
                                                        <div class="d-flex align-items-center mb-2">
                                                            <div class="review-stars me-2">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    <i class="fas fa-star{{ $i <= $booking->danhGia->Diem ? '' : '-half-alt' }}"></i>
                                                                @endfor
                                                            </div>
                                                            <small class="text-muted">Đã đánh giá</small>
                                                        </div>
                                                        <p class="small text-muted mb-2">{{ Str::limit($booking->danhGia->NoiDung, 50) }}</p>
                                                        
                                                        {{-- Phản hồi từ khách sạn --}}
                                                        @if($booking->danhGia->NoiDungPhanHoi)
                                                        <div class="hotel-reply">
                                                            <div class="d-flex align-items-center mb-1">
                                                                <i class="fas fa-hotel text-success me-1 fa-sm"></i>
                                                                <small class="text-success fw-bold">Phản hồi từ khách sạn</small>
                                                                <small class="text-muted ms-2">
                                                                    {{ \Carbon\Carbon::parse($booking->danhGia->NgayPhanHoi)->format('d/m/Y') }}
                                                                </small>
                                                            </div>
                                                            <p class="small mb-0">{{ Str::limit($booking->danhGia->NoiDungPhanHoi, 60) }}</p>
                                                        </div>
                                                        @else
                                                        <div class="alert alert-info py-1 mt-2">
                                                            <small>
                                                                <i class="fas fa-info-circle me-1"></i>
                                                                Đang chờ phản hồi từ khách sạn
                                                            </small>
                                                        </div>
                                                        @endif
                                                    </div>
                                                @else
                                                    <div class="text-center">
                                                        <small class="text-muted d-block mb-2">Bạn chưa đánh giá phòng này</small>
                                                        <a href="{{ route('user.reviews.create', $booking->MaDatPhong) }}" 
                                                           class="btn btn-outline-warning btn-sm action-btn">
                                                            <i class="fas fa-star me-1"></i> Viết đánh giá
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="booking-actions">
                                                <div class="d-grid gap-2">
                                                    <a href="{{ route('user.booking.show', $booking->MaDatPhong) }}" 
                                                       class="btn btn-outline-primary btn-sm action-btn">
                                                        <i class="fas fa-eye me-1"></i> Xem chi tiết
                                                    </a>
                                                    
                                                    @if($booking->danhGia)
                                                    <div class="d-flex gap-2">
                                                        <a href="{{ route('user.reviews.edit', $booking->danhGia->MaDanhGia) }}" 
                                                           class="btn btn-outline-info btn-sm action-btn flex-fill">
                                                            <i class="fas fa-edit me-1"></i> Sửa đánh giá
                                                        </a>
                                                        <a href="{{ route('user.reviews.index') }}" 
                                                           class="btn btn-outline-success btn-sm action-btn flex-fill">
                                                            <i class="fas fa-list me-1"></i> Xem tất cả
                                                        </a>
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <i class="fas fa-calendar-check"></i>
                                <h5>Chưa có đặt phòng hoàn thành</h5>
                                <p class="text-muted">Các đặt phòng đã hoàn thành sẽ xuất hiện ở đây.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Hiệu ứng hover cho card
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px)';
            this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
        });
    });
});
</script>
@endpush