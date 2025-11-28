@extends('layouts.app')

@section('title', 'Tất cả phòng - Hotel Manager')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-5 fw-bold text-primary mb-3">Tất cả phòng</h1>
            <p class="lead text-muted">Khám phá tất cả các phòng có sẵn tại khách sạn của chúng tôi</p>
        </div>
    </div>

    <!-- Bộ lọc -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card modern-card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark">Ngày đến:</label>
                            <div class="input-group">
                                <input type="date" class="form-control modern-select" id="checkInDate">
                                <span class="input-group-text"><i class="fas fa-calendar-day"></i></span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark">Ngày đi:</label>
                            <div class="input-group">
                                <input type="date" class="form-control modern-select" id="checkOutDate">
                                <span class="input-group-text"><i class="fas fa-calendar-week"></i></span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark">Loại phòng:</label>
                            <select class="form-select modern-select" id="roomTypeFilter">
                                <option value="all">Tất cả loại phòng</option>
                                @foreach($phongTheoLoai as $loaiPhong => $phongsTrongLoai)
                                <option value="{{ $loaiPhong }}">{{ $loaiPhong }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button class="btn btn-primary w-100 modern-btn" onclick="filterRooms()">
                                <i class="fas fa-filter me-2"></i>Lọc phòng
                            </button>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                <span id="filterMessage">Chọn ngày đến và ngày đi để xem phòng trống</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thống kê nhanh -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title mb-1">{{ $phongs->count() }}</h3>
                            <p class="card-text mb-0 opacity-90">Tổng số phòng</p>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-bed fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title mb-1" id="availableRoomsCount">{{ $phongs->where('TrangThai', 'Trong')->count() }}</h3>
                            <p class="card-text mb-0 opacity-90">Phòng trống</p>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-door-open fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title mb-1">{{ $phongs->whereIn('TrangThai', ['DaDat', 'DangSuDung'])->count() }}</h3>
                            <p class="card-text mb-0 opacity-90">Đang sử dụng</p>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-users fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card bg-secondary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title mb-1">{{ $phongs->where('TrangThai', 'BaoTri')->count() }}</h3>
                            <p class="card-text mb-0 opacity-90">Đang bảo trì</p>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-tools fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading state -->
    <div id="room-loading" class="text-center my-5" style="display: none;">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-3 text-muted">Đang tải danh sách phòng trống...</p>
    </div>

    <!-- Danh sách phòng -->
    <div id="room-list-container">
        @foreach($phongTheoLoai as $loaiPhong => $phongsTrongLoai)
        <div class="col-12 mb-5 room-type-section" data-room-type="{{ $loaiPhong }}">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="text-primary fw-bold mb-2">
                        <i class="fas fa-door-open me-2"></i>{{ $loaiPhong }}
                    </h3>
                    <p class="text-muted mb-0">
                        <i class="fas fa-hashtag me-1"></i><span class="room-count">{{ $phongsTrongLoai->count() }}</span> phòng có sẵn
                    </p>
                </div>
                <div class="text-end">
                    <span class="badge price-badge bg-primary fs-6 px-3 py-2">
                        <i class="fas fa-tag me-1"></i>
                        Giá từ {{ number_format($phongsTrongLoai->min('Gia'), 0, ',', '.') }} VNĐ
                    </span>
                </div>
            </div>

            <div class="row">
                @foreach($phongsTrongLoai as $phong)
                <div class="col-md-6 col-lg-4 col-xl-3 mb-4 room-card" 
                     data-type="{{ $phong->LoaiPhong }}" 
                     data-status="{{ $phong->TrangThai }}"
                     data-room-id="{{ $phong->MaPhong }}"
                     data-price="{{ $phong->Gia }}">
                    <div class="card modern-room-card h-100">
                        <div class="position-relative overflow-hidden">
                            @if($phong->AnhPhong)
                                <img src="{{ Storage::disk('public')->exists($phong->AnhPhong) ? asset('storage/' . $phong->AnhPhong) : asset('images/default-room.jpg') }}" 
                                     class="card-img-top room-image" 
                                     alt="{{ $phong->LoaiPhong }}"
                                     style="height: 220px; object-fit: cover;"
                                     onerror="this.src='{{ asset('images/default-room.jpg') }}'">
                            @else
                                <img src="{{ asset('images/default-room.jpg') }}" 
                                     class="card-img-top room-image" 
                                     alt="{{ $phong->LoaiPhong }}"
                                     style="height: 220px; object-fit: cover;">
                            @endif
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge status-badge 
                                    @if($phong->TrangThai == 'Trong') status-available
                                    @elseif($phong->TrangThai == 'DaDat') status-booked
                                    @elseif($phong->TrangThai == 'DangSuDung') status-occupied
                                    @else status-maintenance @endif">
                                    <i class="fas fa-circle me-1 small"></i>{{ $phong->TrangThai }}
                                </span>
                            </div>
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge bg-dark bg-opacity-75 text-white">
                                    <i class="fas fa-star me-1"></i>{{ number_format($phong->Gia, 0, ',', '.') }} VNĐ
                                </span>
                            </div>
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <div class="mb-3">
                                <h5 class="card-title fw-bold text-dark mb-2">{{ $phong->MaPhong }}</h5>
                                <p class="card-text text-muted small mb-2">
                                    <i class="fas fa-door-open me-1 text-primary"></i>{{ $phong->LoaiPhong }}
                                </p>
                                <p class="text-primary fw-bold h4 mb-3">
                                    {{ number_format($phong->Gia, 0, ',', '.') }}<small class="text-muted fs-6"> VNĐ/đêm</small>
                                </p>
                                
                                <!-- Tiện nghi cơ bản -->
                                <div class="room-amenities mb-3">
                                    <div class="d-flex flex-wrap gap-2">
                                        <small class="text-muted">
                                            <i class="fas fa-wifi text-primary me-1"></i>WiFi
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-tv text-primary me-1"></i>TV
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-snowflake text-primary me-1"></i>AC
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-shower text-primary me-1"></i>Tắm riêng
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-auto">
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('rooms.show', $phong->MaPhong) }}" 
                                       class="btn btn-outline-primary btn-sm flex-fill">
                                        <i class="fas fa-eye me-1"></i> Chi tiết
                                    </a>
                                    
                                    @auth
                                        @if(Auth::user()->VaiTro === 'KhachHang')
                                            <a href="{{ route('user.booking.create', $phong->MaPhong) }}" 
                                               class="btn btn-primary btn-sm flex-fill book-btn"
                                               data-room-id="{{ $phong->MaPhong }}">
                                                <i class="fas fa-calendar-plus me-1"></i> Đặt ngay
                                            </a>
                                        @else
                                            <button class="btn btn-secondary btn-sm flex-fill" disabled>
                                                <i class="fas fa-info-circle me-1"></i> Đặt phòng
                                            </button>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-warning btn-sm flex-fill">
                                            <i class="fas fa-sign-in-alt me-1"></i> Đặt phòng
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

    <!-- Không có phòng -->
    <div id="no-rooms-message" class="text-center py-5" style="display: none;">
        <div class="empty-state">
            <i class="fas fa-bed fa-4x text-muted mb-4"></i>
            <h4 class="text-muted mb-3">Không có phòng nào phù hợp</h4>
            <p class="text-muted mb-4">Không tìm thấy phòng nào phù hợp với tiêu chí lọc của bạn.</p>
            <button class="btn btn-primary" onclick="resetFilters()">
                <i class="fas fa-refresh me-2"></i>Đặt lại bộ lọc
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let selectedCheckIn = null;
let selectedCheckOut = null;

// Khởi tạo ngày
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const tomorrowStr = tomorrow.toISOString().split('T')[0];
    
    document.getElementById('checkInDate').value = today;
    document.getElementById('checkOutDate').value = tomorrowStr;
    
    selectedCheckIn = today;
    selectedCheckOut = tomorrowStr;
    
    updateFilterMessage();
});

// Cập nhật thông báo lọc
function updateFilterMessage() {
    const checkIn = document.getElementById('checkInDate').value;
    const checkOut = document.getElementById('checkOutDate').value;
    const message = document.getElementById('filterMessage');
    
    if (checkIn && checkOut) {
        const nights = calculateNights(checkIn, checkOut);
        message.innerHTML = `<i class="fas fa-info-circle me-2"></i>Đang hiển thị phòng trống từ ${formatDate(checkIn)} đến ${formatDate(checkOut)} (${nights} đêm)`;
    } else {
        message.innerHTML = `<i class="fas fa-info-circle me-2"></i>Chọn ngày đến và ngày đi để xem phòng trống`;
    }
}

// Tính số đêm
function calculateNights(checkIn, checkOut) {
    const start = new Date(checkIn);
    const end = new Date(checkOut);
    const diffTime = Math.abs(end - start);
    return Math.ceil(diffTime / (1000 * 60 * 60 * 24));
}

// Định dạng ngày
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('vi-VN');
}

// Lọc phòng
function filterRooms() {
    const checkIn = document.getElementById('checkInDate').value;
    const checkOut = document.getElementById('checkOutDate').value;
    const typeFilter = document.getElementById('roomTypeFilter').value;
    
    if (!checkIn || !checkOut) {
        alert('Vui lòng chọn cả ngày đến và ngày đi');
        return;
    }
    
    if (new Date(checkOut) <= new Date(checkIn)) {
        alert('Ngày đi phải sau ngày đến');
        return;
    }
    
    selectedCheckIn = checkIn;
    selectedCheckOut = checkOut;
    
    // Hiển thị loading
    document.getElementById('room-loading').style.display = 'block';
    document.getElementById('room-list-container').style.display = 'none';
    document.getElementById('no-rooms-message').style.display = 'none';
    
    // Gọi API để lấy phòng trống
    fetchAvailableRooms(checkIn, checkOut, typeFilter);
}

// Gọi API lấy phòng trống
function fetchAvailableRooms(checkIn, checkOut, roomType) {
    // Thêm flag để tránh gọi liên tục
    if (window.isFetchingRooms) return;
    window.isFetchingRooms = true;
    
    // Giả lập API call
    setTimeout(() => {
        // Ẩn loading
        document.getElementById('room-loading').style.display = 'none';
        
        // ... phần xử lý kết quả ...
        
        // Cập nhật thông báo (không gọi hàm filter lại)
        updateFilterMessage();
        
        window.isFetchingRooms = false;
    }, 1000);
}

// Giả lập hàm kiểm tra phòng trống - trong thực tế sẽ call API
function isRoomAvailable(roomId, checkIn, checkOut) {
    // Giả sử 70% phòng trống
    return Math.random() > 0.3;
}

// Đặt lại bộ lọc
function resetFilters() {
    const today = new Date().toISOString().split('T')[0];
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const tomorrowStr = tomorrow.toISOString().split('T')[0];
    
    document.getElementById('checkInDate').value = today;
    document.getElementById('checkOutDate').value = tomorrowStr;
    document.getElementById('roomTypeFilter').value = 'all';
    
    filterRooms();
}

// Tự động lọc khi thay đổi ngày
document.getElementById('checkInDate').addEventListener('change', function() {
    updateFilterMessage();
});

document.getElementById('checkOutDate').addEventListener('change', function() {
    updateFilterMessage();
});

// Khởi tạo lọc khi trang load
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        filterRooms();
    }, 500);
});
</script>

<style>
/* Modern Card Design */
.modern-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 40px rgba(0, 0, 0, 0.08);
    background: #fff;
    transition: all 0.3s ease;
}

.modern-room-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
    overflow: hidden;
}

.modern-room-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
}

/* Stat Cards */
.stat-card {
    border: none;
    border-radius: 16px;
    transition: all 0.3s ease;
    background: linear-gradient(135deg, var(--bs-primary) 0%, #5a67d8 100%);
}

.stat-card.bg-success {
    background: linear-gradient(135deg, var(--bs-success) 0%, #38a169 100%);
}

.stat-card.bg-warning {
    background: linear-gradient(135deg, var(--bs-warning) 0%, #d69e2e 100%);
}

.stat-card.bg-secondary {
    background: linear-gradient(135deg, var(--bs-secondary) 0%, #718096 100%);
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.stat-icon {
    opacity: 0.8;
}

/* Room Card */
.room-image {
    border-radius: 20px 20px 0 0;
    transition: transform 0.3s ease;
}

.modern-room-card:hover .room-image {
    transform: scale(1.05);
}

/* Status Badges */
.status-badge {
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.8rem;
    border: 2px solid transparent;
}

.status-available {
    background: rgba(40, 167, 69, 0.15);
    color: #28a745;
    border-color: rgba(40, 167, 69, 0.3);
}

.status-booked {
    background: rgba(255, 193, 7, 0.15);
    color: #ffc107;
    border-color: rgba(255, 193, 7, 0.3);
}

.status-occupied {
    background: rgba(0, 123, 255, 0.15);
    color: #007bff;
    border-color: rgba(0, 123, 255, 0.3);
}

.status-maintenance {
    background: rgba(108, 117, 125, 0.15);
    color: #6c757d;
    border-color: rgba(108, 117, 125, 0.3);
}

/* Price Badge */
.price-badge {
    border-radius: 25px;
    font-weight: 600;
}

/* Room Amenities */
.room-amenities small {
    font-size: 0.75rem;
}

/* Form Elements */
.modern-select {
    border-radius: 12px;
    border: 2px solid #e2e8f0;
    padding: 12px 15px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.modern-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    transform: translateY(-2px);
}

.input-group-text {
    border-radius: 0 12px 12px 0;
    background: #f8f9fa;
    border: 2px solid #e2e8f0;
    border-left: none;
}

/* Button Styles */
.modern-btn {
    border-radius: 12px;
    font-weight: 600;
    padding: 12px 20px;
    transition: all 0.3s ease;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.modern-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
}

.btn {
    border-radius: 10px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.btn-outline-primary {
    border: 2px solid #667eea;
    color: #667eea;
    font-weight: 500;
}

.btn-outline-primary:hover {
    background: #667eea;
    border-color: #667eea;
    transform: translateY(-2px);
}

/* Loading Spinner */
.spinner-border {
    width: 3rem;
    height: 3rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .card-title {
        font-size: 1.1rem;
    }
    
    .room-image {
        height: 200px !important;
    }
    
    .btn-sm {
        padding: 0.5rem 0.75rem;
        font-size: 0.85rem;
    }
    
    .stat-card .card-body {
        padding: 1.5rem 1rem;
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

.room-card {
    animation: fadeInUp 0.6s ease-out;
}

/* Empty State */
.empty-state {
    padding: 3rem 1rem;
}

.empty-state i {
    opacity: 0.7;
}
</style>
@endpush