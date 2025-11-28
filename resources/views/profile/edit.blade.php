@extends('layouts.profile')

@section('title', 'Chỉnh sửa hồ sơ - Hotel Manager')

@section('content')
<!-- Floating background elements -->
<div class="floating-bg floating-bg-1"></div>
<div class="floating-bg floating-bg-2"></div>

<main class="profile-container">
    <div class="container-fluid px-4">
        {{-- Header --}}
        <div class="page-header">
            <h1><i class="fas fa-user-edit me-2"></i>Chỉnh sửa hồ sơ</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('profile.show') }}">Hồ sơ cá nhân</a></li>
                    <li class="breadcrumb-item active">Chỉnh sửa hồ sơ</li>
                </ol>
            </nav>
        </div>

        <div class="row">
            {{-- Left column: Avatar Upload --}}
            <div class="col-lg-4">
                <div class="glass-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-camera me-2"></i>Ảnh đại diện</h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="avatar-section">
                            <div class="avatar-preview mb-4">
                                @if($user->Avatar)
                                    <img src="{{ asset('storage/' . $user->Avatar) }}" alt="Avatar" 
                                         class="avatar-img rounded-circle shadow-lg" id="avatarPreview">
                                @else
                                    <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center shadow-lg">
                                        <i class="fas fa-user fa-3x text-light"></i>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="avatar-actions">
                                <form action="{{ route('profile.update-avatar') }}" method="POST" 
                                      enctype="multipart/form-data" id="avatarForm">
                                    @csrf
                                    <input type="file" class="form-control d-none" id="avatarInput" 
                                           name="avatar" accept="image/*">
                                    
                                    <button type="button" class="btn btn-primary btn-sm mb-2 w-100" 
                                            onclick="document.getElementById('avatarInput').click()">
                                        <i class="fas fa-upload me-2"></i>Chọn ảnh mới
                                    </button>
                                </form>
                                
                                @if($user->Avatar)
                                <form action="{{ route('profile.remove-avatar') }}" method="POST" class="d-inline w-100">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100" 
                                            onclick="return confirm('Bạn có chắc muốn xóa ảnh đại diện?')">
                                        <i class="fas fa-trash me-2"></i>Xóa ảnh
                                    </button>
                                </form>
                                @endif
                            </div>
                            
                            <div class="avatar-info mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Ảnh JPG, PNG, GIF, WebP<br>Kích thước tối đa: 2MB
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Quick Stats --}}
                <div class="glass-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Thông tin nhanh</h5>
                    </div>
                    <div class="card-body">
                        <div class="quick-stats">
                            <div class="stat-item d-flex justify-content-between align-items-center mb-3">
                                <span class="stat-label">Mã tài khoản:</span>
                                <span class="stat-value badge bg-dark">{{ $user->MaTaiKhoan }}</span>
                            </div>
                            <div class="stat-item d-flex justify-content-between align-items-center mb-3">
                                <span class="stat-label">Vai trò:</span>
                                <span class="stat-value badge 
                                    @if($user->VaiTro=='Admin') bg-danger
                                    @elseif($user->VaiTro=='NhanVien') bg-info
                                    @else bg-success @endif">
                                    {{ $user->VaiTro == 'Admin' ? 'Quản trị viên' : ($user->VaiTro=='NhanVien' ? 'Nhân viên' : 'Khách hàng') }}
                                </span>
                            </div>
                            <div class="stat-item d-flex justify-content-between align-items-center">
                                <span class="stat-label">Ngày tạo:</span>
                                <span class="stat-value text-muted">{{ $user->NgayTao->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right column: Profile Form --}}
            <div class="col-lg-8">
                <div class="glass-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-user-cog me-2"></i>Thông tin cá nhân</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="TenDangNhap" class="form-label">
                                        <i class="fas fa-user-circle me-1 text-primary"></i>Tên đăng nhập <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('TenDangNhap') is-invalid @enderror" 
                                           id="TenDangNhap" name="TenDangNhap" 
                                           value="{{ old('TenDangNhap', $user->TenDangNhap) }}" required>
                                    @error('TenDangNhap')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="Email" class="form-label">
                                        <i class="fas fa-envelope me-1 text-primary"></i>Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control @error('Email') is-invalid @enderror" 
                                           id="Email" name="Email" 
                                           value="{{ old('Email', $user->Email) }}" required>
                                    @error('Email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="HoTen" class="form-label">
                                        <i class="fas fa-user me-1 text-primary"></i>Họ và tên
                                    </label>
                                    <input type="text" class="form-control @error('HoTen') is-invalid @enderror" 
                                           id="HoTen" name="HoTen" 
                                           value="{{ old('HoTen', $user->HoTen) }}"
                                           placeholder="Nhập họ và tên đầy đủ">
                                    @error('HoTen')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="SoDienThoai" class="form-label">
                                        <i class="fas fa-phone me-1 text-primary"></i>Số điện thoại
                                    </label>
                                    <input type="text" class="form-control @error('SoDienThoai') is-invalid @enderror" 
                                           id="SoDienThoai" name="SoDienThoai" 
                                           value="{{ old('SoDienThoai', $user->SoDienThoai) }}"
                                           placeholder="Nhập số điện thoại">
                                    @error('SoDienThoai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            @if($user->VaiTro === 'KhachHang' && $khachHang)
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="DiaChi" class="form-label">
                                        <i class="fas fa-map-marker-alt me-1 text-primary"></i>Địa chỉ
                                    </label>
                                    <textarea class="form-control @error('DiaChi') is-invalid @enderror" 
                                              id="DiaChi" name="DiaChi" rows="3"
                                              placeholder="Nhập địa chỉ của bạn">{{ old('DiaChi', $khachHang->DiaChi) }}</textarea>
                                    @error('DiaChi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            @endif
                            
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">
                                            <i class="fas fa-arrow-left me-2"></i>Quay lại
                                        </a>
                                        <div>
                                            <a href="{{ route('profile.change-password') }}" class="btn btn-outline-warning me-2">
                                                <i class="fas fa-key me-2"></i>Đổi mật khẩu
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save me-2"></i>Cập nhật thông tin
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
.avatar-section {
    position: relative;
}

.avatar-preview {
    width: 200px;
    height: 200px;
    margin: 0 auto;
    border: 4px solid #fff;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    border-radius: 50%;
    overflow: hidden;
    transition: all 0.3s ease;
}

.avatar-preview:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 35px rgba(0,0,0,0.2);
}

.avatar-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: 4px solid #fff;
}

.avatar-actions .btn {
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.avatar-actions .btn:hover {
    transform: translateY(-2px);
}

.quick-stats .stat-item {
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(0,0,0,0.1);
}

.quick-stats .stat-item:last-child {
    border-bottom: none;
}

.stat-label {
    font-weight: 600;
    color: #2c3e50;
}

.stat-value {
    font-weight: 600;
}

.form-label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.form-control {
    border-radius: 8px;
    padding: 0.75rem 1rem;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #4e73df;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
    transform: translateY(-2px);
}

.btn {
    border-radius: 8px;
    font-weight: 600;
    padding: 0.75rem 1.5rem;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
}

.btn-outline-secondary {
    border: 2px solid #6c757d;
    color: #6c757d;
}

.btn-outline-secondary:hover {
    background: #6c757d;
    border-color: #6c757d;
    color: #fff;
}

.btn-outline-warning {
    border: 2px solid #f6c23e;
    color: #f6c23e;
}

.btn-outline-warning:hover {
    background: #f6c23e;
    border-color: #f6c23e;
    color: #fff;
}

.btn-outline-danger {
    border: 2px solid #e74a3b;
    color: #e74a3b;
}

.btn-outline-danger:hover {
    background: #e74a3b;
    border-color: #e74a3b;
    color: #fff;
}
</style>

<script>
// Xử lý preview avatar khi chọn file
document.getElementById('avatarInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Kiểm tra kích thước file
        if (file.size > 2 * 1024 * 1024) {
            alert('Kích thước ảnh không được vượt quá 2MB');
            this.value = '';
            return;
        }

        // Kiểm tra loại file
        const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!validTypes.includes(file.type)) {
            alert('Chỉ chấp nhận file ảnh JPG, PNG, GIF hoặc WebP');
            this.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            // Tạo hoặc cập nhật preview
            let preview = document.getElementById('avatarPreview');
            if (!preview) {
                // Nếu chưa có preview, tạo mới
                const avatarPreview = document.querySelector('.avatar-preview');
                avatarPreview.innerHTML = `<img src="${e.target.result}" alt="Avatar" class="avatar-img rounded-circle" id="avatarPreview">`;
            } else {
                preview.src = e.target.result;
            }
            
            // Hiển thị thông báo và tự động submit
            showNotification('Đang cập nhật ảnh đại diện...', 'info');
            setTimeout(() => {
                document.getElementById('avatarForm').submit();
            }, 500);
        }
        reader.readAsDataURL(file);
    }
});

// Hiển thị thông báo
function showNotification(message, type = 'info') {
    // Tạo thông báo tạm thời
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(notification);
    
    // Tự động xóa sau 3 giây
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Thêm hiệu ứng loading cho form
document.querySelector('form').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    if (submitBtn) {
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang cập nhật...';
        submitBtn.disabled = true;
    }
});
</script>

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    showNotification('{{ session('success') }}', 'success');
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    showNotification('{{ session('error') }}', 'danger');
});
</script>
@endif
@endsection