<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản lý khách sạn')</title>
    
    <!-- Bootstrap + Font Awesome -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

	<!-- DataTables CSS -->
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

	<!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

	<!-- CSS riêng admin -->
	@vite('resources/css/admin.css')

    
    
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <h3>Hotel Manager</h3>
            <p>Quản lý khách sạn</p>
        </div>

        <ul class="list-unstyled components">
            <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Bảng điều khiển
                </a>
            </li>
            <li class="{{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}">
                <a href="{{ route('admin.rooms.index') }}">
                    <i class="fas fa-bed"></i> Quản lý phòng
                </a>
            </li>
            <li class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
				<a href="{{ route('admin.customers.index') }}">
                    <i class="fas fa-users"></i> Quản lý khách hàng
                </a>
            </li>
            <li class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
				<a href="{{ route('admin.services.index') }}">
					<i class="fas fa-concierge-bell"></i> Quản lý dịch vụ
				</a>
			</li>
            <li class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
				<a href="{{ route('admin.bookings.index') }}">
					<i class="fas fa-receipt"></i> Quản lý đặt phòng
				</a>
			</li>
            <li class="{{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
				<a href="{{ route('admin.invoices.index') }}">
					<i class="fas fa-money-bill-wave"></i> Quản lý hóa đơn
				</a>
			</li>
            @if(Auth::check() && Auth::user()->VaiTro === 'Admin')
            <li class="{{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
				<a href="{{ route('admin.employees.index') }}">
					<i class="fas fa-user-cog"></i> Quản lý nhân viên
				</a>
			</li>
            <li>
                <a href="#">
                    <i class="fas fa-chart-bar"></i> Báo cáo thống kê
                </a>
            </li>
            <!-- Trong file layouts/admin.blade.php -->
            <li class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <a href="{{ route('admin.reviews.index') }}">
                    <i class="fas fa-star"></i> Quản lý đánh giá
                </a>
            </li>
            @endif
            <li>
                <a href="{{ route('home') }}">
                    <i class="fas fa-arrow-left"></i> Về trang chủ
                </a>
            </li>
        </ul>
    </nav>

    <!-- Content -->
    <div id="content">
        

        <!-- Main content -->
        <div class="main-content">
            @yield('content')
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Toggle sidebar
        $(document).ready(function () {
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>