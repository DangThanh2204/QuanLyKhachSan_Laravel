<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <div class="logo-icon">
                <i class="fas fa-hotel"></i>
            </div>
            Hotel<span>Manager</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="fas fa-home me-1"></i> Trang chủ
                    </a>
                </li>
                
                {{-- Menu Phòng --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('rooms.all') ? 'active' : '' }}" 
                       href="{{ route('rooms.all') }}">
                        <i class="fas fa-bed me-1"></i> Phòng
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-concierge-bell me-1"></i> Dịch vụ
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-info-circle me-1"></i> Khác
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-building me-2"></i> Về chúng tôi</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-newspaper me-2"></i> Tin tức</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-images me-2"></i> Thư viện</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-phone me-1"></i> Liên hệ
                    </a>
                </li>

                {{-- Menu người dùng --}}
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i> {{ Auth::user()->HoTen }}
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.show') }}">
                                    <i class="fas fa-user me-2"></i> Hồ sơ
                                </a>
                            </li>

                            {{-- Trong dropdown menu user --}}
                            @if(Auth::user()->VaiTro === 'KhachHang')
                                <li><a class="dropdown-item" href="{{ route('user.booking.index') }}"><i class="fas fa-bed me-2"></i> Đặt phòng</a></li>
                                <li><a class="dropdown-item" href="{{ route('user.bookings.current') }}"><i class="fas fa-calendar-alt me-2"></i> Quản lý đặt phòng</a></li>
                                <li><a class="dropdown-item" href="{{ route('user.reviews.index') }}"><i class="fas fa-star me-2"></i> Đánh giá của tôi</a></li>
                            @endif

                            {{-- Nếu là Admin hoặc Nhân viên --}}
                            @if(Auth::user()->VaiTro === 'Admin' || Auth::user()->VaiTro === 'NhanVien')
                                <li><hr class="dropdown-divider"></li>
                                <li class="dropdown-header text-muted fw-bold">
                                    <i class="fas fa-cog me-1"></i> Quản lý
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i> Bảng điều khiển
                                    </a>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('admin.rooms.index') }}"><i class="fas fa-bed me-2"></i> Quản lý phòng</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.customers.index') }}"><i class="fas fa-users me-2"></i> Quản lý khách hàng</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.services.index') }}"><i class="fas fa-concierge-bell me-2"></i> Quản lý dịch vụ</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.bookings.index') }}"><i class="fas fa-receipt me-2"></i> Quản lý đặt phòng</a></li>
                                @if(Auth::user()->VaiTro === 'Admin')
                                    <li><a class="dropdown-item" href="{{ route('admin.employees.index') }}"><i class="fas fa-user-cog me-2"></i> Quản lý nhân viên</a></li>
                                @endif
                            @endif

                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-1"></i> Đăng nhập
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">
                            <i class="fas fa-user-plus me-1"></i> Đăng ký
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>