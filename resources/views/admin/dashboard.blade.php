@extends('layouts.admin')

@section('title', 'Bảng điều khiển')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-tachometer-alt me-2"></i>Bảng điều khiển</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item active">Tổng quan</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="admin-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Tổng số phòng</p>
                            <h4 class="mb-0">{{ $totalRooms }}</h4>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary-subtle p-3 rounded-3">
                                <i class="fas fa-bed fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="admin-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Phòng trống</p>
                            <h4 class="mb-0">{{ $availableRooms }}</h4>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-success-subtle p-3 rounded-3">
                                <i class="fas fa-door-open fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="admin-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Đặt phòng hôm nay</p>
                            <h4 class="mb-0">{{ $todayBookings }}</h4>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-info-subtle p-3 rounded-3">
                                <i class="fas fa-calendar-check fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="admin-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Doanh thu tháng</p>
                            <h4 class="mb-0">{{ number_format($monthlyRevenue, 0, ',', '.') }}₫</h4>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-warning-subtle p-3 rounded-3">
                                <i class="fas fa-money-bill-wave fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="card-header">
                    <h5 class="mb-0">Đặt phòng mới nhất</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Mã đặt phòng</th>
                                    <th>Khách hàng</th>
                                    <th>Phòng</th>
                                    <th>Ngày đến</th>
                                    <th>Ngày đi</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentBookings as $booking)
                                <tr>
                                    <td>{{ $booking->MaDatPhong }}</td>
                                    <td>{{ $booking->khachHang->HoTen ?? 'N/A' }}</td>
                                    <td>{{ $booking->phong->MaPhong ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->NgayDen)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->NgayDi)->format('d/m/Y') }}</td>
                                    <td>
                                        @php
                                            $statusClass = [
                                                'DaDat' => 'bg-warning',
                                                'DaCheckIn' => 'bg-info',
                                                'DaCheckOut' => 'bg-success',
                                                'Huy' => 'bg-danger'
                                            ][$booking->TrangThai] ?? 'bg-secondary';
                                            
                                            $statusText = [
                                                'DaDat' => 'Đã đặt',
                                                'DaCheckIn' => 'Đã check-in',
                                                'DaCheckOut' => 'Đã check-out',
                                                'Huy' => 'Đã hủy'
                                            ][$booking->TrangThai] ?? $booking->TrangThai;
                                        @endphp
                                        <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                                    </td>
                                </tr>
                                @endforeach
                                @if($recentBookings->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center">Không có đặt phòng nào</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card">
                <div class="card-header">
                    <h5 class="mb-0">Tình trạng phòng</h5>
                </div>
                <div class="card-body">
                    <canvas id="roomStatusChart" width="100%" height="150"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var ctx = document.getElementById('roomStatusChart').getContext('2d');
        var roomStatusChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Trống', 'Đã đặt', 'Đang sử dụng', 'Bảo trì'],
                datasets: [{
                    data: [
                        {{ $roomStatusCounts['Trong'] ?? 0 }},
                        {{ $roomStatusCounts['DaDat'] ?? 0 }},
                        {{ $roomStatusCounts['DangSuDung'] ?? 0 }},
                        {{ $roomStatusCounts['BaoTri'] ?? 0 }}
                    ],
                    backgroundColor: [
                        '#2ecc71',
                        '#f39c12',
                        '#3498db',
                        '#e74c3c'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    });
</script>
@endpush