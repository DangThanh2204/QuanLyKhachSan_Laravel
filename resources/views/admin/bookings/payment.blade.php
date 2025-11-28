@extends('layouts.admin')

@section('title', 'Thanh toán đặt phòng')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Thanh toán đặt phòng: {{ $booking->MaDatPhong }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Quản lý đặt phòng</a></li>
                    <li class="breadcrumb-item active">Thanh toán</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">Thông tin đặt phòng</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <td><strong>Mã đặt phòng:</strong></td>
                        <td>{{ $booking->MaDatPhong }}</td>
                    </tr>
                    <tr>
                        <td><strong>Khách hàng:</strong></td>
                        <td>{{ $booking->khachHang->HoTen }}</td>
                    </tr>
                    <tr>
                        <td><strong>SĐT:</strong></td>
                        <td>{{ $booking->khachHang->SoDienThoai }}</td>
                    </tr>
                    <tr>
                        <td><strong>Phòng:</strong></td>
                        <td>{{ $booking->phong->MaPhong }} - {{ $booking->phong->LoaiPhong }}</td>
                    </tr>
                    <tr>
                        <td><strong>Ngày đến - đi:</strong></td>
                        <td>{{ date('d/m/Y', strtotime($booking->NgayDen)) }} - {{ date('d/m/Y', strtotime($booking->NgayDi)) }}</td>
                    </tr>
                    <tr>
                        <td><strong>Số đêm:</strong></td>
                        <td>{{ \Carbon\Carbon::parse($booking->NgayDen)->diffInDays($booking->NgayDi) }} đêm</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">Chi tiết dịch vụ</h5>
            </div>
            <div class="card-body">
                @if($booking->datDichVu->count() > 0)
				<table class="table table-sm">
					<thead>
						<tr>
							<th>Dịch vụ</th>
							<th>Số lượng</th>
							<th>Thành tiền</th>
						</tr>
					</thead>
					<tbody>
						@foreach($booking->datDichVu as $item)
						<tr>
							<td>{{ $item->dichVu->TenDichVu ?? 'N/A' }}</td>
							<td>{{ $item->SoLuong }}</td>
							<td>{{ number_format($item->TongTien) }} VNĐ</td>
						</tr>
						@endforeach
					</tbody>
				</table>
				@else
				<p class="text-muted">Không có dịch vụ nào</p>
				@endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">Thanh toán</h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6>Tổng tiền phòng: {{ number_format($booking->phong->Gia * \Carbon\Carbon::parse($booking->NgayDen)->diffInDays($booking->NgayDi)) }} VNĐ</h6>
                    <h6>Tổng tiền dịch vụ: {{ number_format($booking->dichVu->sum('TongTien')) }} VNĐ</h6>
                    <hr>
                    <h5 class="text-primary">Tổng cộng: {{ number_format($totalAmount) }} VNĐ</h5>
                </div>

                <form action="{{ route('admin.bookings.processPayment', $booking->MaDatPhong) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="SoTien" class="form-label">Số tiền thanh toán *</label>
                        <input type="number" class="form-control" id="SoTien" name="SoTien" 
                               value="{{ $totalAmount }}" min="0" max="{{ $totalAmount * 2 }}" required>
                        <small class="text-muted">Nhập số tiền khách hàng thanh toán</small>
                    </div>

                    <div class="mb-3">
                        <label for="PhuongThuc" class="form-label">Phương thức thanh toán *</label>
                        <select class="form-select" id="PhuongThuc" name="PhuongThuc" required>
                            <option value="">-- Chọn phương thức --</option>
                            <option value="TienMat">Tiền mặt</option>
                            <option value="The">Thẻ</option>
                            <option value="ViDienTu">Ví điện tử</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="GhiChu" class="form-label">Ghi chú</label>
                        <textarea class="form-control" id="GhiChu" name="GhiChu" rows="2"></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-credit-card"></i> Xác nhận thanh toán
                        </button>
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection