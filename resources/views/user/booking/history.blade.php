@extends('layouts.app')

@section('title', 'Lịch sử đặt phòng - Hotel Manager')

@section('content')
<div class="container py-4">
    <div class="page-header mb-4">
        <h1><i class="fas fa-history me-2"></i>Lịch sử đặt phòng</h1>
        <p class="text-muted">Quản lý và theo dõi các đặt phòng của bạn</p>
    </div>

    <!-- Đặt phòng hiện tại -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-bed me-2"></i>Đặt phòng hiện tại</h5>
        </div>
        <div class="card-body">
            @if($currentBookings->count() > 0)
                <div class="row">
                    @foreach($currentBookings as $booking)
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title">{{ $booking->phong->LoaiPhong }}</h6>
                                    <span class="badge bg-{{ $booking->TrangThai == 'DaDat' ? 'warning' : 'success' }}">
                                        {{ $booking->TrangThai == 'DaDat' ? 'Đã đặt' : 'Đang ở' }}
                                    </span>
                                </div>
                                <p class="card-text">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $booking->NgayDen }} → {{ $booking->NgayDi }}
                                    </small>
                                </p>
                                <p class="card-text">
                                    <strong>Giá:</strong> {{ number_format($booking->phong->Gia) }} VND/đêm
                                </p>
                                <div class="btn-group w-100">
                                    <a href="{{ route('user.booking.show', $booking->MaDatPhong) }}" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i> Chi tiết
                                    </a>
                                    @if($booking->TrangThai == 'DaDat')
                                    <form action="{{ route('user.bookings.cancel', $booking->MaDatPhong) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                onclick="return confirm('Bạn có chắc muốn hủy đặt phòng này?')">
                                            <i class="fas fa-times me-1"></i> Hủy
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted text-center">Chưa có đặt phòng nào.</p>
            @endif
        </div>
    </div>

    <!-- Đặt phòng trong quá khứ -->
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="fas fa-archive me-2"></i>Đặt phòng trong quá khứ</h5>
        </div>
        <div class="card-body">
            @if($pastBookings->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Phòng</th>
                                <th>Ngày đến</th>
                                <th>Ngày đi</th>
                                <th>Trạng thái</th>
                                <th>Đánh giá</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pastBookings as $booking)
                            <tr>
                                <td>{{ $booking->phong->LoaiPhong }}</td>
                                <td>{{ $booking->NgayDen }}</td>
                                <td>{{ $booking->NgayDi }}</td>
                                <td>
                                    <span class="badge bg-{{ $booking->TrangThai == 'DaCheckOut' ? 'success' : 'danger' }}">
                                        {{ $booking->TrangThai == 'DaCheckOut' ? 'Hoàn thành' : 'Đã hủy' }}
                                    </span>
                                </td>
                                <td>
                                    @if($booking->danhGia)
                                        <div class="star-rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= $booking->danhGia->Diem ? 'text-warning' : 'text-muted' }}"></i>
                                            @endfor
                                        </div>
                                    @elseif($booking->TrangThai == 'DaCheckOut')
                                        <a href="{{ route('user.reviews.create', $booking->MaDatPhong) }}" 
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-edit me-1"></i> Đánh giá
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('user.booking.show', $booking->MaDatPhong) }}" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center">Chưa có đặt phòng trong quá khứ.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.star-rating {
    color: #ffc107;
}
.card {
    transition: transform 0.2s;
}
.card:hover {
    transform: translateY(-2px);
}
</style>
@endpush