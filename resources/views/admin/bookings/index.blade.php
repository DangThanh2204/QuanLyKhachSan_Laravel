@extends('layouts.admin')

@section('title', 'Quản lý đặt phòng')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-receipt me-2"></i>Quản lý đặt phòng</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item active">Đặt phòng</li>
            </ol>
        </nav>
    </div>

    <div class="admin-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-table me-1"></i>
                    Danh sách đặt phòng
                </div>
                <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Thêm đặt phòng
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover" id="bookingsTable">
                    <thead>
                        <tr>
                            <th>Mã đặt</th>
                            <th>Khách hàng</th>
                            <th>Phòng</th>
                            <th>Ngày đến</th>
                            <th>Ngày đi</th>
                            <th>Số đêm</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                        <tr>
                            <td><strong>{{ $booking->MaDatPhong }}</strong></td>
                            <td>
                                <div>{{ $booking->khachHang->HoTen }}</div>
                                <small class="text-muted">{{ $booking->khachHang->SoDienThoai }}</small>
                            </td>
                            <td>
                                <div>{{ $booking->phong->MaPhong }}</div>
                                <small class="text-muted">{{ $booking->phong->LoaiPhong }}</small>
                            </td>
                            <td>{{ date('d/m/Y', strtotime($booking->NgayDen)) }}</td>
                            <td>{{ date('d/m/Y', strtotime($booking->NgayDi)) }}</td>
                            <td>
                                @php
                                    $soNgay = \Carbon\Carbon::parse($booking->NgayDen)->diffInDays($booking->NgayDi);
                                @endphp
                                {{ $soNgay }} đêm
                            </td>
                            <td>{{ number_format($booking->tinhTongTien()) }} VNĐ</td>
                            <td>
                                @php
                                    $badgeClass = [
                                        'DaDat' => 'bg-warning',
                                        'DaCheckIn' => 'bg-success',
                                        'DaCheckOut' => 'bg-secondary',
                                        'Huy' => 'bg-danger'
                                    ][$booking->TrangThai] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $booking->TrangThai }}</span>
                            </td>
                            <td class='action-buttons'>
                                <a href="{{ route('admin.bookings.edit', $booking->MaDatPhong) }}" 
                                   class='btn btn-sm btn-warning'>
                                    <i class='fas fa-edit'></i> Sửa
                                </a>
                                
                                @if($booking->TrangThai == 'DaDat')
                                <form action="{{ route('admin.bookings.checkin', $booking->MaDatPhong) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class='btn btn-sm btn-success'>
                                        <i class='fas fa-sign-in-alt'></i> Check-in
                                    </button>
                                </form>
                                @endif
                                
                                @if($booking->TrangThai == 'DaCheckIn' && $booking->thanhToan)
                                <form action="{{ route('admin.bookings.checkout', $booking->MaDatPhong) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class='btn btn-sm btn-info'>
                                        <i class='fas fa-sign-out-alt'></i> Check-out
                                    </button>
                                </form>
                                @endif
            
                                @if(in_array($booking->TrangThai, ['DaDat', 'DaCheckIn', 'DaThanhToan']))
                                <a href="{{ route('admin.bookings.payment', $booking->MaDatPhong) }}" 
                                   class='btn btn-sm btn-primary'>
                                    <i class='fas fa-money-bill-wave'></i> Thanh toán
                                </a>
                                @endif
                                
                                @if($booking->thanhToan && $booking->thanhToan->hoaDon)
                                <a href="{{ route('admin.bookings.showInvoice', $booking->MaDatPhong) }}" 
                                   class='btn btn-sm btn-secondary'>
                                    <i class='fas fa-receipt'></i> Hóa đơn
                                </a>
                                @endif

                                <form action="{{ route('admin.bookings.destroy', $booking->MaDatPhong) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class='btn btn-sm btn-danger' 
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa đặt phòng này?')">
                                        <i class='fas fa-trash'></i> Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#bookingsTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json'
            },
            pageLength: 5,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'Tất cả']],
            columnDefs: [
                { orderable: false, targets: [8] } // Tắt sắp xếp cho cột thao tác
            ],
            order: [[0, 'desc']] // Mặc định sắp xếp theo mã đặt phòng mới nhất
        });
    });
</script>
@endpush