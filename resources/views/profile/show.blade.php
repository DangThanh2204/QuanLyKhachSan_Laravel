@extends('layouts.profile')

@section('title', 'Hồ sơ cá nhân - Hotel Manager')

@section('content')
<!-- Floating background elements -->
<div class="floating-bg floating-bg-1"></div>
<div class="floating-bg floating-bg-2"></div>

<main class="profile-container">
    <div class="container-fluid px-4">
        {{-- Header --}}
        <div class="page-header">
            <h1><i class="fas fa-user me-2"></i>Hồ sơ cá nhân</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="breadcrumb-item active">Hồ sơ cá nhân</li>
                </ol>
            </nav>
        </div>

        <div class="row">
            {{-- Left column: Profile + Stats --}}
            <div class="col-lg-4">
                <div class="glass-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Thông tin tài khoản</h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="profile-avatar mb-4">
                            <div class="profile-avatar-wrapper">
                                @if($user->Avatar)
                                    <img src="{{ asset('storage/' . $user->Avatar) }}" alt="Avatar" class="avatar-img">
                                @else
                                    <div class="avatar-placeholder d-flex align-items-center justify-content-center">
                                        <i class="fas fa-user-circle"></i>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <h3 class="mb-2">{{ $user->TenDangNhap }}</h3>
                        <p class="text-muted mb-3">{{ $user->Email }}</p>
                        
                        {{-- Hiển thị thông tin khách hàng nếu có --}}
                        @if($user->VaiTro === 'KhachHang' && $khachHang)
                            <h5 class="mb-2">{{ $khachHang->HoTen ?? 'Chưa cập nhật' }}</h5>
                            <p class="text-muted mb-3">{{ $khachHang->SoDienThoai ?? 'Chưa cập nhật' }}</p>
                            
                            <div class="points-display mb-3">
                                <div class="points-badge">
                                    <i class="fas fa-star me-1"></i>
                                    {{ $diemTichLuy }} điểm
                                </div>
                            </div>
                        @endif
                        
                        <div class="d-grid gap-2 mb-4">
                            <span class="badge 
                                @if($user->VaiTro=='Admin') bg-danger
                                @elseif($user->VaiTro=='NhanVien') bg-info
                                @else bg-success @endif py-2">
                                {{ $user->VaiTro == 'Admin' ? 'Quản trị viên' : ($user->VaiTro=='NhanVien' ? 'Nhân viên' : 'Khách hàng') }}
                            </span>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-grid gap-2">
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">
                                <i class="fas fa-edit me-2"></i> Chỉnh sửa thông tin
                            </a>
                            <a href="{{ route('profile.change-password') }}" class="btn btn-outline-warning">
                                <i class="fas fa-key me-2"></i> Đổi mật khẩu
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Stats --}}
                <div class="glass-card">
                    <div class="card-header">
                        <h5 class="mb-0">Thống kê hoạt động</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 mb-4">
                                <div class="stats-card">
                                    <div class="stats-number">{{ $datPhong->count() }}</div>
                                    <div class="stats-label">Đơn đặt phòng</div>
                                </div>
                            </div>
                            <div class="col-6 mb-4">
                                <div class="stats-card">
                                    <div class="stats-number">{{ $soHoaDonDaThanhToan }}</div>
                                    <div class="stats-label">Hóa đơn đã TT</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stats-card">
                                    <div class="stats-number">{{ $diemTichLuy }}</div>
                                    <div class="stats-label">Điểm tích lũy</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stats-card">
                                    <div class="stats-number">{{ $datPhong->where('TrangThai', 'Huy')->count() }}</div>
                                    <div class="stats-label">Đã hủy</div>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Thông tin điểm tích lũy --}}
                        @if($user->VaiTro === 'KhachHang')
                        <div class="mt-3 p-3 bg-light rounded">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Quy đổi điểm: 100,000 VND = 1 điểm
                            </small>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Right column: Details + Booking history --}}
            <div class="col-lg-8">
                {{-- Details card --}}
                <div class="glass-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Thông tin chi tiết</h5>
                    </div>
                    <div class="card-body">
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Mã tài khoản</div>
                                <div class="info-value">{{ $user->MaTaiKhoan }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Tên đăng nhập</div>
                                <div class="info-value">{{ $user->TenDangNhap }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Email</div>
                                <div class="info-value">{{ $user->Email }}</div>
                            </div>
                        </div>
                        
                        {{-- Hiển thị thông tin khách hàng chi tiết --}}
                        @if($user->VaiTro === 'KhachHang' && $khachHang)
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Họ tên</div>
                                <div class="info-value">{{ $khachHang->HoTen ?? 'Chưa cập nhật' }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Số điện thoại</div>
                                <div class="info-value">{{ $khachHang->SoDienThoai ?? 'Chưa cập nhật' }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Địa chỉ</div>
                                <div class="info-value">{{ $khachHang->DiaChi ?? 'Chưa cập nhật' }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-id-badge"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Mã khách hàng</div>
                                <div class="info-value">{{ $khachHang->MaKhachHang }}</div>
                            </div>
                        </div>
                        @endif
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-user-tag"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Vai trò</div>
                                <div class="info-value">
                                    <span class="badge 
                                        @if($user->VaiTro=='Admin') bg-danger
                                        @elseif($user->VaiTro=='NhanVien') bg-info
                                        @else bg-success @endif">
                                        {{ $user->VaiTro == 'Admin' ? 'Quản trị viên' : ($user->VaiTro=='NhanVien' ? 'Nhân viên' : 'Khách hàng') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Hiển thị thông tin điểm tích lũy nếu là khách hàng --}}
                        @if($user->VaiTro === 'KhachHang' && $khachHang)
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Điểm tích lũy</div>
                                <div class="info-value">
                                    <span class="badge bg-warning text-dark">{{ $diemTichLuy }} điểm</span>
                                    <small class="text-muted ms-2">(Tự động tính từ hóa đơn đã thanh toán)</small>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Ngày tạo</div>
                                <div class="info-value">{{ $user->NgayTao->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Booking history --}}
                @if($user->VaiTro === 'KhachHang' && $datPhong->count() > 0)
                    <div class="glass-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Lịch sử đặt phòng</h5>
                            <span class="badge bg-primary">{{ $datPhong->count() }} đơn</span>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>Mã đặt phòng</th>
                                            <th>Phòng</th>
                                            <th>Ngày đặt</th>
                                            <th>Ngày đến</th>
                                            <th>Ngày đi</th>
                                            <th>Số ngày</th>
                                            <th>Trạng thái</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($datPhong as $don)
                                            @php
                                                $soNgay = \Carbon\Carbon::parse($don->NgayDen)->diffInDays(\Carbon\Carbon::parse($don->NgayDi));
                                            @endphp
                                            <tr>
                                                <td>
                                                    <strong>{{ $don->MaDatPhong }}</strong>
                                                </td>
                                                <td>
                                                    @if($don->phong)
                                                        <div>{{ $don->phong->LoaiPhong }}</div>
                                                        <small class="text-muted">Mã: {{ $don->MaPhong }}</small>
                                                    @else
                                                        <span class="text-danger">N/A</span>
                                                    @endif
                                                </td>
                                                <td>{{ $don->NgayDat->format('d/m/Y') }}</td>
                                                <td>{{ $don->NgayDen->format('d/m/Y') }}</td>
                                                <td>{{ $don->NgayDi->format('d/m/Y') }}</td>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $soNgay }} ngày</span>
                                                </td>
                                                <td>
                                                    @if($don->TrangThai == 'DaCheckOut')
                                                        <span class="badge bg-success">Hoàn thành</span>
                                                    @elseif($don->TrangThai == 'Huy')
                                                        <span class="badge bg-danger">Đã hủy</span>
                                                    @elseif($don->TrangThai == 'DaCheckIn')
                                                        <span class="badge bg-info">Đang sử dụng</span>
                                                    @elseif($don->TrangThai == 'DaDat')
                                                        <span class="badge bg-warning">Đã đặt</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ $don->TrangThai }}</span>
                                                    @endif
                                                </td>
                                               <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="{{ route('user.booking.show', $don->MaDatPhong) }}" 
                                                        class="btn btn-outline-primary" title="Xem chi tiết">
                                                            <i class="fas fa-eye"></i>
                                                        </a>

                                                        @if(in_array($don->TrangThai, ['DaDat', 'DaCheckIn']))
                                                            <a href="{{ route('user.payment.show', $don->MaDatPhong) }}" 
                                                            class="btn btn-outline-success" title="Thanh toán">
                                                                <i class="fas fa-credit-card"></i>
                                                            </a>
                                                        @endif

                                                        @if($don->TrangThai == 'DaCheckOut' && $don->hoaDon)
                                                            <a href="#" class="btn btn-outline-info" title="Xem hóa đơn">
                                                                <i class="fas fa-receipt"></i>
                                                            </a>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            {{-- Thống kê tổng quan --}}
                            <div class="row mt-4">
                                <div class="col-md-3 col-6">
                                    <div class="text-center p-3 bg-light rounded">
                                        <div class="h5 mb-1 text-primary">{{ $datPhong->where('TrangThai', 'DaCheckOut')->count() }}</div>
                                        <small class="text-muted">Đã hoàn thành</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="text-center p-3 bg-light rounded">
                                        <div class="h5 mb-1 text-warning">{{ $datPhong->where('TrangThai', 'DaDat')->count() }}</div>
                                        <small class="text-muted">Đã đặt</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="text-center p-3 bg-light rounded">
                                        <div class="h5 mb-1 text-info">{{ $datPhong->where('TrangThai', 'DaCheckIn')->count() }}</div>
                                        <small class="text-muted">Đang sử dụng</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="text-center p-3 bg-light rounded">
                                        <div class="h5 mb-1 text-danger">{{ $datPhong->where('TrangThai', 'Huy')->count() }}</div>
                                        <small class="text-muted">Đã hủy</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif($user->VaiTro === 'KhachHang' && $datPhong->count() === 0)
                    <div class="glass-card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-bed text-muted mb-3" style="font-size: 3rem;"></i>
                            <h5 class="text-muted">Chưa có lịch sử đặt phòng</h5>
                            <p class="text-muted">Bạn chưa có đơn đặt phòng nào. Hãy đặt phòng để trải nghiệm dịch vụ của chúng tôi!</p>
                            <a href="{{ route('home') }}" class="btn btn-primary mt-3">
                                <i class="fas fa-search me-2"></i> Tìm phòng ngay
                            </a>
                        </div>
                    </div>
                @elseif($user->VaiTro !== 'KhachHang')
                    <div class="glass-card mb-4">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-info-circle text-muted mb-3" style="font-size: 3rem;"></i>
                            <h5 class="text-muted">Tài khoản của bạn không có lịch sử đặt phòng</h5>
                            <p class="text-muted">Vai trò {{ $user->VaiTro == 'Admin' ? 'Quản trị viên' : 'Nhân viên' }} không áp dụng lịch sử đặt phòng cá nhân.</p>
                            <div class="mt-3">
                                <span class="badge bg-info me-2">Quản lý hệ thống</span>
                                <span class="badge bg-secondary">Hỗ trợ khách hàng</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>
@endsection