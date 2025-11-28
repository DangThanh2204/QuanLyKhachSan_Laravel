@extends('layouts.app')

@section('title', $phong->LoaiPhong . ' - ' . $phong->MaPhong)

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('rooms.all') }}" class="text-decoration-none">Phòng</a></li>
            <li class="breadcrumb-item active text-primary">{{ $phong->LoaiPhong }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Hình ảnh phòng & Thông tin -->
        <div class="col-lg-8">
            <!-- Gallery hình ảnh -->
            <div class="card modern-card mb-4">
                <div class="card-body p-0">
                    <div class="room-gallery position-relative">
                        <img src="{{ asset($phong->AnhPhong) }}" class="main-image w-100" alt="{{ $phong->LoaiPhong }}" id="mainImage">
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-success bg-opacity-90 text-white fs-6 px-3 py-2">
                                <i class="fas fa-star me-1"></i>Nổi bật
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thông tin chi tiết -->
            <div class="card modern-card mb-4">
                <div class="card-header bg-transparent border-bottom-0 pb-0">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h1 class="h2 mb-2 fw-bold text-dark">{{ $phong->LoaiPhong }} - {{ $phong->MaPhong }}</h1>
                            <div class="d-flex align-items-center gap-3">
                                <span class="badge status-badge fs-6 
                                    @if($phong->TrangThai == 'Trong') status-available
                                    @elseif($phong->TrangThai == 'DaDat') status-booked
                                    @elseif($phong->TrangThai == 'DangSuDung') status-occupied
                                    @else status-maintenance @endif">
                                    <i class="fas fa-circle me-1 small"></i>{{ $phong->TrangThai }}
                                </span>
                                <div class="rating-stars">
                                    @php
                                        $avgRating = $danhGia->avg('Diem') ?? 0;
                                    @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star{{ $i <= $avgRating ? ' active' : '' }}"></i>
                                    @endfor
                                    <span class="ms-2 text-muted">({{ $danhGia->count() }} đánh giá)</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <p class="text-primary fw-bold display-6 mb-0">
                                {{ number_format($phong->Gia, 0, ',', '.') }}<small class="fs-4 text-muted"> VNĐ/đêm</small>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Mô tả -->
                    <div class="mb-4">
                        <h5 class="section-title mb-3">
                            <i class="fas fa-info-circle me-2 text-primary"></i>Mô tả phòng
                        </h5>
                        <p class="text-dark fs-6 mb-0">
                            Phòng {{ $phong->LoaiPhong }} được thiết kế hiện đại với không gian thoải mái, 
                            mang đến cho quý khách trải nghiệm nghỉ dưỡng tuyệt vời. 
                            Phòng được trang bị đầy đủ tiện nghi cao cấp và dịch vụ chuyên nghiệp.
                        </p>
                    </div>

                    <div class="row g-4">
                        <!-- Tiện nghi -->
                        <div class="col-md-6">
                            <h5 class="section-title mb-3">
                                <i class="fas fa-home me-2 text-primary"></i>Tiện nghi phòng
                            </h5>
                            <div class="amenities-grid">
                                <div class="amenity-item">
                                    <div class="amenity-icon-wrapper">
                                        <i class="fas fa-wifi"></i>
                                    </div>
                                    <span>WiFi miễn phí</span>
                                </div>
                                <div class="amenity-item">
                                    <div class="amenity-icon-wrapper">
                                        <i class="fas fa-tv"></i>
                                    </div>
                                    <span>TV màn hình phẳng</span>
                                </div>
                                <div class="amenity-item">
                                    <div class="amenity-icon-wrapper">
                                        <i class="fas fa-snowflake"></i>
                                    </div>
                                    <span>Điều hòa</span>
                                </div>
                                <div class="amenity-item">
                                    <div class="amenity-icon-wrapper">
                                        <i class="fas fa-shower"></i>
                                    </div>
                                    <span>Phòng tắm riêng</span>
                                </div>
                                <div class="amenity-item">
                                    <div class="amenity-icon-wrapper">
                                        <i class="fas fa-tshirt"></i>
                                    </div>
                                    <span>Máy sấy tóc</span>
                                </div>
                                <div class="amenity-item">
                                    <div class="amenity-icon-wrapper">
                                        <i class="fas fa-wine-glass-alt"></i>
                                    </div>
                                    <span>Mini bar</span>
                                </div>
                            </div>
                        </div>

                        <!-- Dịch vụ -->
                        <div class="col-md-6">
                            <h5 class="section-title mb-3">
                                <i class="fas fa-concierge-bell me-2 text-primary"></i>Dịch vụ bao gồm
                            </h5>
                            <div class="amenities-grid">
                                <div class="amenity-item">
                                    <div class="amenity-icon-wrapper">
                                        <i class="fas fa-broom"></i>
                                    </div>
                                    <span>Dọn phòng hàng ngày</span>
                                </div>
                                <div class="amenity-item">
                                    <div class="amenity-icon-wrapper">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <span>An ninh 24/7</span>
                                </div>
                                <div class="amenity-item">
                                    <div class="amenity-icon-wrapper">
                                        <i class="fas fa-parking"></i>
                                    </div>
                                    <span>Bãi đỗ xe</span>
                                </div>
                                <div class="amenity-item">
                                    <div class="amenity-icon-wrapper">
                                        <i class="fas fa-swimming-pool"></i>
                                    </div>
                                    <span>Hồ bơi</span>
                                </div>
                                <div class="amenity-item">
                                    <div class="amenity-icon-wrapper">
                                        <i class="fas fa-dumbbell"></i>
                                    </div>
                                    <span>Phòng gym</span>
                                </div>
                                <div class="amenity-item">
                                    <div class="amenity-icon-wrapper">
                                        <i class="fas fa-utensils"></i>
                                    </div>
                                    <span>Bữa sáng</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Đánh giá -->
            <div class="card modern-card">
                <div class="card-header bg-transparent border-bottom-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="section-title mb-0">
                            <i class="fas fa-star me-2 text-primary"></i>Đánh giá từ khách hàng
                        </h5>
                        <span class="badge bg-primary fs-6">{{ $danhGia->count() }} đánh giá</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($danhGia->count() > 0)
                        <div class="reviews-container">
                            @foreach($danhGia as $dg)
                            <div class="review-item">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <strong class="d-block fs-6">{{ $dg->khachHang->HoTen }}</strong>
                                        <div class="rating-stars small mt-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star{{ $i <= $dg->Diem ? ' active' : '' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $dg->NgayDanhGia->format('d/m/Y') }}</small>
                                </div>
                                <p class="review-content mb-0 text-dark">{{ $dg->NoiDung }}</p>
                            </div>
                            @if(!$loop->last)
                                <hr class="my-4">
                            @endif
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted mb-2">Chưa có đánh giá nào</h5>
                            <p class="text-muted mb-0">Hãy là người đầu tiên đánh giá phòng này</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar đặt phòng -->
        <div class="col-lg-4">
            <div class="sticky-booking-sidebar">
                <div class="card modern-card booking-card">
                    <div class="card-body">
                        <div class="price-section text-center mb-4">
                            <span class="price-display">{{ number_format($phong->Gia, 0, ',', '.') }}</span>
                            <span class="price-period">VNĐ / đêm</span>
                        </div>
                        
                        @if($phong->TrangThai == 'Trong')
                            <div class="availability-badge available mb-4">
                                <i class="fas fa-check-circle me-2"></i>
                                <span class="fw-bold">Phòng có sẵn để đặt</span>
                            </div>
                            
                            @auth
                                @if(Auth::user()->VaiTro === 'KhachHang')
                                    <a href="{{ route('booking.create.from-room', $phong->MaPhong) }}" 
                                       class="btn btn-book-now w-100 mb-3">
                                        <i class="fas fa-calendar-plus me-2"></i>Đặt phòng ngay
                                    </a>
                                @else
                                    <button class="btn btn-secondary w-100 mb-3 py-3" disabled>
                                        <i class="fas fa-info-circle me-2"></i>Chỉ khách hàng có thể đặt phòng
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-warning w-100 mb-3 py-3">
                                    <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập để đặt phòng
                                </a>
                            @endauth
                        @else
                            <div class="availability-badge unavailable mb-4">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <span class="fw-bold">
                                    @if($phong->TrangThai == 'DaDat')
                                        Phòng đã được đặt
                                    @elseif($phong->TrangThai == 'DangSuDung')
                                        Phòng đang có khách
                                    @else
                                        Phòng đang bảo trì
                                    @endif
                                </span>
                            </div>
                            <button class="btn btn-secondary w-100 py-3" disabled>
                                <i class="fas fa-ban me-2"></i>Không thể đặt phòng
                            </button>
                        @endif

                        <!-- Thông tin chính sách -->
                        <div class="policy-info mt-4 pt-4">
                            <h6 class="text-white mb-3">Chính sách ưu đãi:</h6>
                            <div class="policy-item">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Miễn phí hủy trước 24 giờ</span>
                            </div>
                            <div class="policy-item">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Thanh toán an toàn</span>
                            </div>
                            <div class="policy-item">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Hỗ trợ 24/7</span>
                            </div>
                            <div class="policy-item">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Bữa sáng miễn phí</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Phòng tương tự -->
                @if($phongTuongTu->count() > 0)
                <div class="card modern-card mt-4">
                    <div class="card-header bg-transparent border-bottom-0">
                        <h5 class="section-title mb-0">
                            <i class="fas fa-door-open me-2 text-primary"></i>Phòng tương tự
                        </h5>
                    </div>
                    <div class="card-body">
                        @foreach($phongTuongTu as $phongTT)
                        <div class="similar-room-item">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset($phongTT->AnhPhong) }}" 
                                     class="similar-room-image" 
                                     alt="{{ $phongTT->MaPhong }}">
                                <div class="similar-room-info flex-grow-1 ms-3">
                                    <h6 class="mb-1 fw-bold">{{ $phongTT->MaPhong }}</h6>
                                    <p class="text-primary mb-1 fw-bold fs-5">
                                        {{ number_format($phongTT->Gia, 0, ',', '.') }} VNĐ
                                    </p>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('rooms.show', $phongTT->MaPhong) }}" 
                                           class="btn btn-outline-primary btn-sm">
                                            Xem chi tiết
                                        </a>
                                        @if($phongTT->TrangThai == 'Trong')
                                            <a href="{{ route('user.booking.create', $phongTT->MaPhong) }}" 
                                               class="btn btn-primary btn-sm">
                                                Đặt ngay
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if(!$loop->last)
                                <hr class="my-3">
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Modern Card Design */
.modern-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 40px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    overflow: hidden;
    background: #fff;
}

.modern-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
}

/* Room Gallery */
.room-gallery {
    border-radius: 20px;
    overflow: hidden;
}

.main-image {
    height: 500px;
    object-fit: cover;
    border-radius: 20px;
}

/* Status Badges */
.status-badge {
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.9rem;
    border: 2px solid transparent;
}

.status-available {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
    border-color: rgba(40, 167, 69, 0.3);
}

.status-booked {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
    border-color: rgba(255, 193, 7, 0.3);
}

.status-occupied {
    background: rgba(0, 123, 255, 0.1);
    color: #007bff;
    border-color: rgba(0, 123, 255, 0.3);
}

.status-maintenance {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
    border-color: rgba(108, 117, 125, 0.3);
}

/* Rating Stars */
.rating-stars {
    display: flex;
    align-items: center;
}

.rating-stars i {
    color: #dee2e6;
    margin-right: 4px;
    font-size: 1.1rem;
}

.rating-stars i.active {
    color: #ffc107;
}

.rating-stars.small i {
    font-size: 0.9rem;
    margin-right: 2px;
}

/* Section Titles */
.section-title {
    color: #2c3e50;
    font-weight: 700;
    font-size: 1.3rem;
    margin-bottom: 1rem;
}

/* Amenities Grid */
.amenities-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 15px;
}

.amenity-item {
    display: flex;
    align-items: center;
    padding: 12px 0;
    transition: all 0.3s ease;
}

.amenity-item:hover {
    transform: translateX(5px);
}

.amenity-icon-wrapper {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    color: white;
    font-size: 1.1rem;
}

/* Booking Sidebar */
.sticky-booking-sidebar {
    position: sticky;
    top: 100px;
    z-index: 100;
}

.booking-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 20px;
}

.booking-card .card-body {
    padding: 2.5rem;
}

.price-display {
    font-size: 3rem;
    font-weight: 800;
    line-height: 1;
    display: block;
}

.price-period {
    font-size: 1.2rem;
    opacity: 0.9;
    font-weight: 500;
}

/* Availability Badges */
.availability-badge {
    padding: 15px 20px;
    border-radius: 15px;
    text-align: center;
    font-weight: 600;
    font-size: 1.1rem;
}

.availability-badge.available {
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
}

.availability-badge.unavailable {
    background: rgba(255, 255, 255, 0.1);
    border: 2px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
}

/* Buttons */
.btn-book-now {
    background: #fff;
    color: #667eea;
    border: none;
    padding: 18px 20px;
    font-weight: 700;
    font-size: 1.2rem;
    border-radius: 15px;
    transition: all 0.3s ease;
    text-decoration: none;
    display: block;
    text-align: center;
}

.btn-book-now:hover {
    background: #f8f9fa;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    color: #667eea;
}

/* Policy Info */
.policy-info {
    border-top: 2px solid rgba(255, 255, 255, 0.3);
}

.policy-item {
    display: flex;
    align-items: center;
    margin-bottom: 12px;
    font-size: 1rem;
    opacity: 0.95;
}

/* Reviews */
.review-item {
    padding: 1rem 0;
}

.review-content {
    line-height: 1.7;
    color: #555;
    font-size: 1rem;
}

/* Similar Rooms */
.similar-room-image {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 12px;
    transition: transform 0.3s ease;
}

.similar-room-item:hover .similar-room-image {
    transform: scale(1.1);
}

.similar-room-info h6 {
    color: #2c3e50;
    font-weight: 700;
}

/* Responsive Design */
@media (max-width: 768px) {
    .main-image {
        height: 300px;
    }
    
    .price-display {
        font-size: 2.5rem;
    }
    
    .amenities-grid {
        grid-template-columns: 1fr;
    }
    
    .sticky-booking-sidebar {
        position: static;
        margin-top: 2rem;
    }
    
    .booking-card .card-body {
        padding: 2rem;
    }
}

/* Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card {
    animation: fadeInUp 0.6s ease-out;
}

/* Breadcrumb */
.breadcrumb {
    background: none;
    padding: 0;
}

.breadcrumb-item.active {
    color: #667eea;
    font-weight: 600;
}
</style>
@endpush

@push('scripts')
<script>
// Simple image gallery functionality
document.addEventListener('DOMContentLoaded', function() {
    const mainImage = document.getElementById('mainImage');
    
    // Add loading animation
    mainImage.addEventListener('load', function() {
        this.style.opacity = '1';
    });
    
    mainImage.style.opacity = '0';
    mainImage.style.transition = 'opacity 0.3s ease';
});

// Add smooth scrolling for better UX
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});
</script>
@endpush