@extends('layouts.profile')

@section('title', 'Chi tiết đặt phòng - Hotel Manager')

@push('styles')
<style>
:root {
    --primary: #2c3e50;
    --primary-dark: #1a2530;
    --primary-light: #34495e;
    --secondary: #3498db;
    --secondary-dark: #2980b9;
    --secondary-light: #5dade2;
    --accent: #e74c3c;
    --accent-dark: #c0392b;
    --accent-light: #f1948a;
    --light: #ecf0f1;
    --light-gray: #f8f9fa;
    --dark: #2c3e50;
    --success: #2ecc71;
    --warning: #f39c12;
    --info: #17a2b8;
    
    --border-radius: 12px;
    --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.15);
    --transition: all 0.3s ease;
}

.booking-show-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
}

.floating-bg {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    animation: float 6s ease-in-out infinite;
}

.floating-bg-1 {
    width: 300px;
    height: 300px;
    top: -150px;
    right: -100px;
    animation-delay: 0s;
}

.floating-bg-2 {
    width: 200px;
    height: 200px;
    bottom: -100px;
    left: -50px;
    animation-delay: 3s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

.glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: var(--border-radius);
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: var(--shadow);
    transition: var(--transition);
    overflow: hidden;
}

.glass-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

.glass-card .card-header {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    padding: 1.5rem;
}

.glass-card .card-body {
    padding: 2rem;
}

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
}

.info-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: rgba(52, 152, 219, 0.05);
    border-radius: var(--border-radius);
    border-left: 4px solid var(--secondary);
    transition: var(--transition);
}

.info-item:hover {
    background: rgba(52, 152, 219, 0.1);
    transform: translateX(5px);
}

.info-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    color: white;
    font-size: 1.2rem;
}

.info-content {
    flex: 1;
}

.info-label {
    font-size: 0.9rem;
    color: var(--primary-light);
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.info-value {
    font-size: 1.1rem;
    color: var(--primary);
    font-weight: 700;
}

/* Services Grid - UPDATED for SQL images */
.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.service-card {
    position: relative;
}

.service-checkbox {
    display: none;
}

.service-label {
    display: block;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: var(--border-radius);
    padding: 1rem;
    text-align: center;
    cursor: pointer;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    height: 100%;
}

.service-label::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
    transform: scaleX(0);
    transition: var(--transition);
}

.service-checkbox:checked + .service-label {
    border-color: var(--secondary);
    background: rgba(52, 152, 219, 0.05);
    transform: translateY(-3px);
    box-shadow: var(--shadow);
}

.service-checkbox:checked + .service-label::before {
    transform: scaleX(1);
}

.service-checkbox:checked + .service-label::after {
    content: '✓';
    position: absolute;
    top: 10px;
    right: 10px;
    width: 25px;
    height: 25px;
    background: var(--success);
    color: white;
    border-radius: 50%;
    font-size: 0.9rem;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
}

/* Service Image from SQL */
.service-image-container {
    position: relative;
    margin-bottom: 1rem;
}

.service-image {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #e9ecef;
    transition: var(--transition);
}

.service-checkbox:checked + .service-label .service-image {
    border-color: var(--secondary);
    transform: scale(1.05);
}

.service-info {
    text-align: center;
}

.service-info h6 {
    color: var(--primary);
    font-weight: 700;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.service-price {
    color: var(--secondary);
    font-weight: 600;
    font-size: 1rem;
    margin: 0;
}

.service-description {
    color: var(--primary-light);
    font-size: 0.8rem;
    margin-top: 0.5rem;
    line-height: 1.3;
}

/* Default service image style */
.default-service-image {
    width: 100%;
    height: 120px;
    background: linear-gradient(135deg, var(--primary-light), var(--primary));
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
    margin-bottom: 1rem;
}

/* Quantity Selector */
.quantity-selector {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    max-width: 200px;
}

.quantity-btn {
    width: 40px;
    height: 40px;
    border: 2px solid var(--primary);
    background: white;
    color: var(--primary);
    border-radius: var(--border-radius);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
    font-weight: bold;
}

.quantity-btn:hover {
    background: var(--primary);
    color: white;
}

.quantity-input {
    text-align: center;
    border: 2px solid var(--primary);
    border-radius: var(--border-radius);
    font-weight: 600;
    color: var(--primary);
    height: 40px;
}

/* Selected Services Preview */
.selected-services-preview {
    background: linear-gradient(135deg, rgba(52, 152, 219, 0.1), rgba(155, 89, 182, 0.1));
    border-radius: var(--border-radius);
    padding: 1.5rem;
    border-left: 4px solid var(--secondary);
}

.preview-header {
    color: var(--primary);
    font-weight: 700;
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.services-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.service-preview-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: white;
    border-radius: 8px;
    border-left: 3px solid var(--secondary);
    gap: 1rem;
}

.service-preview-image {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 6px;
    border: 2px solid #e9ecef;
}

.service-preview-content {
    flex: 1;
}

.service-preview-name {
    color: var(--primary);
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.service-preview-details {
    color: var(--primary-light);
    font-size: 0.9rem;
}

.service-preview-total {
    color: var(--success);
    font-weight: 700;
    font-size: 1rem;
}

.price-amount {
    color: var(--success);
    font-weight: 700;
    font-size: 1.3rem;
}

/* Status Timeline */
.status-timeline {
    position: relative;
    padding-left: 2rem;
}

.status-timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.status-item {
    position: relative;
    margin-bottom: 2rem;
}

.status-dot {
    position: absolute;
    left: -2rem;
    top: 0;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #e9ecef;
    border: 3px solid white;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    transition: var(--transition);
}

.status-item.active .status-dot {
    background: var(--success);
    transform: scale(1.1);
}

.status-content {
    padding-left: 1rem;
}

/* Price Breakdown */
.price-breakdown .price-item {
    background: rgba(52, 152, 219, 0.05);
    border-left: 3px solid var(--secondary);
}

.price-total {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark)) !important;
    color: white;
}

/* Buttons */
.btn-primary {
    background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
    border: none;
    border-radius: var(--border-radius);
    padding: 0.75rem 2rem;
    font-weight: 600;
    transition: var(--transition);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
}

.btn-success {
    background: linear-gradient(135deg, var(--success), #27ae60);
    border: none;
    border-radius: var(--border-radius);
}

.btn-danger {
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    border: none;
    border-radius: var(--border-radius);
}

/* Service images in booked services table */
.service-image-table {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
    border: 2px solid #e9ecef;
}

/* Responsive */
@media (max-width: 768px) {
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .services-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    }
    
    .glass-card .card-body {
        padding: 1.5rem;
    }
    
    .service-preview-item {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
    
    .service-preview-content {
        text-align: center;
    }
}

/* Loading animation */
@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

.loading {
    animation: pulse 1.5s ease-in-out infinite;
}

/* Badge styles */
.badge {
    font-size: 0.8rem;
    padding: 0.5rem 1rem;
    border-radius: 20px;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quantity selector
    const decreaseBtn = document.getElementById('decreaseQty');
    const increaseBtn = document.getElementById('increaseQty');
    const quantityInput = document.getElementById('so_luong');
    
    if (decreaseBtn && increaseBtn && quantityInput) {
        decreaseBtn.addEventListener('click', () => {
            const currentValue = parseInt(quantityInput.value);
            if (currentValue > 1) {
                quantityInput.value = currentValue - 1;
                updateSelectedServices();
            }
        });
        
        increaseBtn.addEventListener('click', () => {
            const currentValue = parseInt(quantityInput.value);
            if (currentValue < 10) {
                quantityInput.value = currentValue + 1;
                updateSelectedServices();
            }
        });
        
        quantityInput.addEventListener('change', updateSelectedServices);
    }
    
    // Service selection
    const serviceCheckboxes = document.querySelectorAll('.service-checkbox');
    const selectedServicesPreview = document.getElementById('selectedServicesPreview');
    const servicesList = document.getElementById('servicesList');
    const totalServicePrice = document.getElementById('totalServicePrice');
    
    function updateSelectedServices() {
        const selectedServices = [];
        let totalPrice = 0;
        const quantity = parseInt(quantityInput?.value) || 1;
        
        serviceCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                const price = parseFloat(checkbox.dataset.price);
                const name = checkbox.dataset.name;
                const image = checkbox.dataset.image;
                const serviceTotal = price * quantity;
                
                selectedServices.push({
                    name: name,
                    price: price,
                    quantity: quantity,
                    total: serviceTotal,
                    image: image
                });
                
                totalPrice += serviceTotal;
            }
        });
        
        // Update preview
        if (selectedServices.length > 0) {
            selectedServicesPreview.style.display = 'block';
            servicesList.innerHTML = '';
            
            selectedServices.forEach(service => {
                const serviceElement = document.createElement('div');
                serviceElement.className = 'service-preview-item';
                serviceElement.innerHTML = `
                    ${service.image ? `
                    <img src="${service.image}" alt="${service.name}" class="service-preview-image">
                    ` : `
                    <div class="default-service-image">
                        <i class="fas fa-concierge-bell"></i>
                    </div>
                    `}
                    <div class="service-preview-content">
                        <div class="service-preview-name">${service.name}</div>
                        <div class="service-preview-details">
                            ${service.quantity} × ${service.price.toLocaleString()} VND
                        </div>
                    </div>
                    <div class="service-preview-total">
                        ${service.total.toLocaleString()} VND
                    </div>
                `;
                servicesList.appendChild(serviceElement);
            });
            
            totalServicePrice.textContent = totalPrice.toLocaleString() + ' VND';
        } else {
            selectedServicesPreview.style.display = 'none';
        }
    }
    
    serviceCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedServices);
    });
    
    // Form submission
    const addServicesForm = document.getElementById('addServicesForm');
    if (addServicesForm) {
        addServicesForm.addEventListener('submit', function(e) {
            const selectedServices = document.querySelectorAll('.service-checkbox:checked');
            if (selectedServices.length === 0) {
                e.preventDefault();
                alert('Vui lòng chọn ít nhất một dịch vụ!');
                return;
            }
            
            // Show loading state
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Đang xử lý...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });
    }
    
    // Initialize
    updateSelectedServices();
});
</script>
@endpush

@section('content')
<!-- Floating background elements -->
<div class="floating-bg floating-bg-1"></div>
<div class="floating-bg floating-bg-2"></div>

<main class="booking-show-container">
    <div class="container-fluid px-4 py-5">
        {{-- Header --}}
        <div class="page-header text-center mb-5">
            <h1 class="display-4 fw-bold text-white mb-3">
                <i class="fas fa-calendar-check me-3"></i>Chi tiết đặt phòng
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('profile.show') }}" class="text-white-50">Hồ sơ cá nhân</a></li>
                    <li class="breadcrumb-item active text-white">Chi tiết đặt phòng</li>
                </ol>
            </nav>
        </div>

        <div class="row g-4">
            {{-- Left column: Booking details --}}
            <div class="col-lg-8">
                {{-- Booking info card --}}
                <div class="glass-card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Thông tin đặt phòng</h5>
                        <span class="badge fs-6 
                            @if($booking->TrangThai == 'DaCheckOut') bg-success
                            @elseif($booking->TrangThai == 'Huy') bg-danger
                            @elseif($booking->TrangThai == 'DaCheckIn') bg-info
                            @elseif($booking->TrangThai == 'DaDat') bg-warning
                            @else bg-secondary @endif">
                            @if($booking->TrangThai == 'DaCheckOut') Hoàn thành
                            @elseif($booking->TrangThai == 'Huy') Đã hủy
                            @elseif($booking->TrangThai == 'DaCheckIn') Đang sử dụng
                            @elseif($booking->TrangThai == 'DaDat') Đã đặt
                            @else {{ $booking->TrangThai }} @endif
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="info-grid">
                            {{-- Các info item giữ nguyên --}}
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-hashtag"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Mã đặt phòng</div>
                                    <div class="info-value">{{ $booking->MaDatPhong }}</div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-calendar-plus"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Ngày đặt</div>
                                    <div class="info-value">{{ \Carbon\Carbon::parse($booking->NgayDat)->format('d/m/Y H:i') }}</div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-sign-in-alt"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Ngày đến</div>
                                    <div class="info-value">{{ \Carbon\Carbon::parse($booking->NgayDen)->format('d/m/Y') }}</div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-sign-out-alt"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Ngày đi</div>
                                    <div class="info-value">{{ \Carbon\Carbon::parse($booking->NgayDi)->format('d/m/Y') }}</div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Số ngày</div>
                                    <div class="info-value">
                                        <span class="badge bg-primary fs-6">
                                            {{ \Carbon\Carbon::parse($booking->NgayDen)->diffInDays(\Carbon\Carbon::parse($booking->NgayDi)) }} ngày
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-bed"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Phòng</div>
                                    <div class="info-value">{{ $booking->phong->LoaiPhong ?? 'N/A' }}</div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-door-open"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Mã phòng</div>
                                    <div class="info-value">{{ $booking->MaPhong }}</div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Giá phòng/đêm</div>
                                    <div class="info-value">{{ number_format($booking->phong->Gia ?? 0, 0, ',', '.') }} VND</div>
                                </div>
                            </div>
                        </div>

                        {{-- Room image --}}
                        @if($booking->phong && $booking->phong->AnhPhong)
                        <div class="mt-4 text-center">
                            <div class="info-label mb-3"><i class="fas fa-image me-2"></i>Hình ảnh phòng</div>
                            <img src="{{ asset('storage/' . $booking->phong->AnhPhong) }}" 
                                 alt="Ảnh phòng {{ $booking->MaPhong }}" 
                                 class="img-fluid rounded-3 shadow-lg" 
                                 style="max-height: 300px; width: auto; border: 3px solid rgba(52, 152, 219, 0.3);">
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Services card - UPDATED với ảnh từ SQL --}}
                @if($booking->datDichVu && $booking->datDichVu->count() > 0)
                <div class="glass-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-concierge-bell me-2"></i>Dịch vụ đã đặt</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th><i class="fas fa-image me-1"></i>Hình ảnh</th>
                                        <th><i class="fas fa-list me-1"></i>Tên dịch vụ</th>
                                        <th><i class="fas fa-boxes me-1"></i>Số lượng</th>
                                        <th><i class="fas fa-tag me-1"></i>Đơn giá</th>
                                        <th><i class="fas fa-calculator me-1"></i>Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($booking->datDichVu as $service)
                                    <tr>
                                        <td>
                                            @if($service->dichVu->HinhAnh)
                                                <img src="{{ $service->dichVu->getHinhAnhUrl() }}" 
                                                     alt="{{ $service->dichVu->TenDichVu }}" 
                                                     class="service-image-table">
                                            @else
                                                <div class="default-service-image" style="width: 60px; height: 60px; font-size: 1.2rem;">
                                                    <i class="fas fa-concierge-bell"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <strong class="d-block">{{ $service->dichVu->TenDichVu ?? 'N/A' }}</strong>
                                                @if($service->dichVu->MoTa)
                                                <small class="text-muted">{{ $service->dichVu->MoTa }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary rounded-pill fs-6">{{ $service->SoLuong }}</span>
                                        </td>
                                        <td class="fw-semibold">{{ number_format($service->dichVu->Gia ?? 0, 0, ',', '.') }} VND</td>
                                        <td class="fw-bold text-success fs-6">{{ number_format($service->TongTien, 0, ',', '.') }} VND</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Add more services - UPDATED với ảnh từ SQL --}}
                @if(in_array($booking->TrangThai, ['DaDat', 'DaCheckIn']))
                <div class="glass-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Đặt thêm dịch vụ</h5>
                    </div>
                    <div class="card-body">
                        <div class="service-selection">
                            <form action="{{ route('user.bookings.add-services', $booking->MaDatPhong) }}" method="POST" id="addServicesForm">
                                @csrf
                                
                                {{-- Service selection với ảnh từ SQL --}}
                                <div class="mb-4">
                                    <label class="form-label fw-bold mb-3 text-primary fs-5">
                                        <i class="fas fa-list-alt me-2"></i>Chọn dịch vụ:
                                    </label>
                                    <div class="services-grid">
                                        @foreach($availableServices as $service)
                                        <div class="service-card">
                                            <input type="checkbox" 
                                                   name="dich_vu[]" 
                                                   value="{{ $service->MaDichVu }}" 
                                                   id="service_{{ $service->MaDichVu }}" 
                                                   class="service-checkbox"
                                                   data-price="{{ $service->Gia }}"
                                                   data-name="{{ $service->TenDichVu }}"
                                                   data-image="{{ $service->HinhAnh ? $service->getHinhAnhUrl() : '' }}">
                                            <label for="service_{{ $service->MaDichVu }}" class="service-label">
                                                <div class="service-image-container">
                                                    @if($service->HinhAnh)
                                                    <img src="{{ $service->getHinhAnhUrl() }}" 
                                                         alt="{{ $service->TenDichVu }}" 
                                                         class="service-image">
                                                    @else
                                                    <div class="default-service-image">
                                                        <i class="fas fa-concierge-bell"></i>
                                                    </div>
                                                    @endif
                                                </div>
                                                <div class="service-info">
                                                    <h6 class="service-name">{{ $service->TenDichVu }}</h6>
                                                    <p class="service-price">{{ number_format($service->Gia, 0, ',', '.') }} VND</p>
                                                    @if($service->MoTa)
                                                    <p class="service-description">{{ Str::limit($service->MoTa, 60) }}</p>
                                                    @endif
                                                </div>
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                
                                {{-- Quantity selection --}}
                                <div class="row align-items-end">
                                    <div class="col-md-6">
                                        <label for="so_luong" class="form-label fw-bold text-primary">
                                            <i class="fas fa-boxes me-2"></i>Số lượng cho tất cả dịch vụ đã chọn:
                                        </label>
                                        <div class="quantity-selector">
                                            <button type="button" class="btn quantity-btn" id="decreaseQty">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" name="so_luong" id="so_luong" class="form-control quantity-input" value="1" min="1" max="10">
                                            <button type="button" class="btn quantity-btn" id="increaseQty">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <button type="submit" class="btn btn-primary btn-lg px-5 py-3" id="submitBtn">
                                            <i class="fas fa-cart-plus me-2"></i> Thêm dịch vụ
                                        </button>
                                    </div>
                                </div>
                                
                                {{-- Selected services preview với ảnh --}}
                                <div class="selected-services-preview mt-4" id="selectedServicesPreview" style="display: none;">
                                    <div class="preview-header">
                                        <strong><i class="fas fa-clipboard-list me-2"></i>Dịch vụ đã chọn:</strong>
                                    </div>
                                    <div id="servicesList" class="services-list mt-3"></div>
                                    <div class="preview-footer mt-3">
                                        <div class="total-price">
                                            <strong><i class="fas fa-receipt me-2"></i>Tổng tiền dịch vụ: </strong>
                                            <span id="totalServicePrice" class="price-amount">0 VND</span>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Payment information --}}
                @if($booking->thanhToan)
                <div class="glass-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Thông tin thanh toán</h5>
                    </div>
                    <div class="card-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-hashtag"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Mã thanh toán</div>
                                    <div class="info-value">{{ $booking->thanhToan->MaThanhToan }}</div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Số tiền</div>
                                    <div class="info-value text-success fw-bold fs-5">
                                        {{ number_format($booking->thanhToan->SoTien, 0, ',', '.') }} VND
                                    </div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Phương thức</div>
                                    <div class="info-value fw-semibold">
                                        @if($booking->thanhToan->PhuongThuc == 'TienMat')
                                            <i class="fas fa-money-bill me-2 text-success"></i>Tiền mặt
                                        @elseif($booking->thanhToan->PhuongThuc == 'The')
                                            <i class="fas fa-credit-card me-2 text-info"></i>Thẻ
                                        @elseif($booking->thanhToan->PhuongThuc == 'ViDienTu')
                                            <i class="fas fa-mobile-alt me-2 text-primary"></i>Ví điện tử
                                        @else
                                            {{ $booking->thanhToan->PhuongThuc }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Ngày thanh toán</div>
                                    <div class="info-value">
                                        {{ \Carbon\Carbon::parse($booking->thanhToan->NgayThanhToan)->format('d/m/Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- Right column: Actions and summary --}}
            <div class="col-lg-4">
                {{-- Actions --}}
                <div class="glass-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Thao tác</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-3">
                            {{-- Payment button --}}
                            @if(in_array($booking->TrangThai, ['DaDat', 'DaCheckIn']) && !$booking->thanhToan)
                            <a href="{{ route('user.payment.show', $booking->MaDatPhong) }}" 
                               class="btn btn-success btn-lg py-3 fw-bold">
                                <i class="fas fa-credit-card me-2"></i> Thanh toán ngay
                            </a>
                            @endif

                            {{-- Cancel button --}}
                            @if($booking->TrangThai == 'DaDat')
                            <form action="{{ route('user.bookings.cancel', $booking->MaDatPhong) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn đặt phòng này?')">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-lg py-3 w-100 fw-bold">
                                    <i class="fas fa-times me-2"></i> Hủy đặt phòng
                                </button>
                            </form>
                            @endif

                            <a href="{{ route('profile.show') }}" class="btn btn-outline-primary btn-lg py-3">
                                <i class="fas fa-arrow-left me-2"></i> Quay lại hồ sơ
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Price summary --}}
                <div class="glass-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Tổng quan thanh toán</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $soNgay = \Carbon\Carbon::parse($booking->NgayDen)->diffInDays(\Carbon\Carbon::parse($booking->NgayDi));
                            $tienPhong = ($booking->phong->Gia ?? 0) * $soNgay;
                            $tienDichVu = $booking->datDichVu->sum('TongTien');
                            $tongTien = $tienPhong + $tienDichVu;
                        @endphp

                        <div class="price-breakdown">
                            <div class="price-item d-flex justify-content-between mb-3 p-3 rounded">
                                <span><i class="fas fa-bed me-2 text-primary"></i>Phòng ({{ $soNgay }} ngày):</span>
                                <span class="fw-bold text-primary">{{ number_format($tienPhong, 0, ',', '.') }} VND</span>
                            </div>
                            
                            @if($tienDichVu > 0)
                            <div class="price-item d-flex justify-content-between mb-3 p-3 rounded">
                                <span><i class="fas fa-concierge-bell me-2 text-info"></i>Dịch vụ:</span>
                                <span class="fw-bold text-info">{{ number_format($tienDichVu, 0, ',', '.') }} VND</span>
                            </div>
                            @endif

                            <hr class="my-3">
                            
                            <div class="price-total d-flex justify-content-between fw-bold fs-5 p-3 rounded">
                                <span><i class="fas fa-calculator me-2"></i>Tổng cộng:</span>
                                <span class="text-success">{{ number_format($tongTien, 0, ',', '.') }} VND</span>
                            </div>

                            {{-- Paid amount --}}
                            @if($booking->thanhToan)
                            <div class="price-paid d-flex justify-content-between mt-3 p-3 rounded bg-success bg-opacity-10">
                                <span><i class="fas fa-check-circle me-2 text-success"></i>Đã thanh toán:</span>
                                <span class="text-info fw-bold">{{ number_format($booking->thanhToan->SoTien, 0, ',', '.') }} VND</span>
                            </div>

                            {{-- Remaining amount --}}
                            @if($booking->thanhToan->SoTien < $tongTien)
                            <div class="price-remaining d-flex justify-content-between mt-2 p-3 rounded bg-warning bg-opacity-10">
                                <span><i class="fas fa-clock me-2 text-warning"></i>Còn lại:</span>
                                <span class="text-warning fw-bold">{{ number_format($tongTien - $booking->thanhToan->SoTien, 0, ',', '.') }} VND</span>
                            </div>
                            @endif
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Status information --}}
                <div class="glass-card">
                    <div class="card-body">
                        <h6 class="mb-3 text-primary fw-bold"><i class="fas fa-stream me-2"></i>Trạng thái đặt phòng</h6>
                        <div class="status-timeline">
                            <div class="status-item @if($booking->TrangThai == 'DaDat' || $booking->TrangThai == 'DaCheckIn' || $booking->TrangThai == 'DaCheckOut') active @endif">
                                <div class="status-dot"></div>
                                <div class="status-content">
                                    <strong class="d-block">Đã đặt</strong>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($booking->NgayDat)->format('d/m/Y H:i') }}</small>
                                </div>
                            </div>
                            
                            <div class="status-item @if($booking->TrangThai == 'DaCheckIn' || $booking->TrangThai == 'DaCheckOut') active @endif">
                                <div class="status-dot"></div>
                                <div class="status-content">
                                    <strong class="d-block">Đã check-in</strong>
                                    @if($booking->TrangThai == 'DaCheckIn' || $booking->TrangThai == 'DaCheckOut')
                                    <small class="text-muted">Đã xác nhận</small>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="status-item @if($booking->TrangThai == 'DaCheckOut') active @endif">
                                <div class="status-dot"></div>
                                <div class="status-content">
                                    <strong class="d-block">Hoàn thành</strong>
                                    @if($booking->TrangThai == 'DaCheckOut')
                                    <small class="text-muted">Đã check-out</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection