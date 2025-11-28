@extends('layouts.admin')

@section('title', 'Tạo hóa đơn')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-file-invoice-dollar me-2"></i>Tạo hóa đơn</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.invoices.index') }}">Hóa đơn</a></li>
                <li class="breadcrumb-item active">Tạo mới</li>
            </ol>
        </nav>
    </div>

    <div class="admin-card">
        <div class="card-header">
            <h5 class="mb-0">Thông tin hóa đơn</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.invoices.store') }}" method="POST">
                @csrf

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="MaDatPhong" class="form-label">Chọn đặt phòng *</label>
                            <select class="form-control @error('MaDatPhong') is-invalid @enderror" 
                                    id="MaDatPhong" name="MaDatPhong" required>
                                <option value="">-- Chọn đặt phòng --</option>
                                @foreach($bookings as $booking)
                                    <option value="{{ $booking->MaDatPhong }}" 
                                        {{ $selectedBooking && $selectedBooking->MaDatPhong == $booking->MaDatPhong ? 'selected' : '' }}>
                                        {{ $booking->MaDatPhong }} - {{ $booking->khachHang->HoTen }} - 
                                        {{ $booking->phong->MaPhong }} ({{ date('d/m/Y', strtotime($booking->NgayDen)) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('MaDatPhong')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="PhuongThuc" class="form-label">Phương thức thanh toán *</label>
                            <select class="form-control @error('PhuongThuc') is-invalid @enderror" 
                                    id="PhuongThuc" name="PhuongThuc" required>
                                <option value="">-- Chọn phương thức --</option>
                                <option value="TienMat" {{ old('PhuongThuc') == 'TienMat' ? 'selected' : '' }}>Tiền mặt</option>
                                <option value="The" {{ old('PhuongThuc') == 'The' ? 'selected' : '' }}>Thẻ</option>
                                <option value="ViDienTu" {{ old('PhuongThuc') == 'ViDienTu' ? 'selected' : '' }}>Ví điện tử</option>
                            </select>
                            @error('PhuongThuc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                @if($selectedBooking)
                <div class="admin-card bg-light">
                    <div class="card-header">
                        <h6 class="mb-0">Chi tiết đặt phòng</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Khách hàng:</strong> {{ $selectedBooking->khachHang->HoTen }}</p>
                                <p><strong>Số điện thoại:</strong> {{ $selectedBooking->khachHang->SoDienThoai }}</p>
                                <p><strong>Phòng:</strong> {{ $selectedBooking->phong->MaPhong }} - {{ $selectedBooking->phong->LoaiPhong }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Ngày đến:</strong> {{ date('d/m/Y', strtotime($selectedBooking->NgayDen)) }}</p>
                                <p><strong>Ngày đi:</strong> {{ date('d/m/Y', strtotime($selectedBooking->NgayDi)) }}</p>
                                <p><strong>Số ngày:</strong> 
                                    {{ \Carbon\Carbon::parse($selectedBooking->NgayDen)->diffInDays($selectedBooking->NgayDi) }} ngày
                                </p>
                            </div>
                        </div>

                        <h6 class="mt-3">Dịch vụ sử dụng:</h6>
                        <ul>
                            @foreach($selectedBooking->dichVu as $dv)
                                <li>{{ $dv->dichVu->TenDichVu }} - {{ number_format($dv->TongTien) }} VNĐ</li>
                            @endforeach
                        </ul>

                        @php
                            $soNgay = \Carbon\Carbon::parse($selectedBooking->NgayDen)->diffInDays($selectedBooking->NgayDi);
                            $tienPhong = $selectedBooking->phong->Gia * $soNgay;
                            $tienDichVu = $selectedBooking->dichVu->sum('TongTien');
                            $tongTien = $tienPhong + $tienDichVu;
                        @endphp

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p><strong>Tiền phòng:</strong> {{ number_format($tienPhong) }} VNĐ</p>
                                <p><strong>Tiền dịch vụ:</strong> {{ number_format($tienDichVu) }} VNĐ</p>
                            </div>
                            <div class="col-md-6">
                                <p class="h5 text-primary"><strong>Tổng tiền: {{ number_format($tongTien) }} VNĐ</strong></p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary me-2">Hủy</a>
                    <button type="submit" class="btn btn-primary" {{ !$selectedBooking ? 'disabled' : '' }}>Tạo hóa đơn</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('MaDatPhong').addEventListener('change', function() {
    if (this.value) {
        window.location.href = '{{ route("admin.invoices.create") }}?booking_id=' + this.value;
    }
});
</script>
@endsection