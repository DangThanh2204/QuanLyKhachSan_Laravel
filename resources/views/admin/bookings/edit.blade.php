@extends('layouts.admin')

@section('title', 'Chỉnh sửa đặt phòng')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Chỉnh sửa đặt phòng: {{ $booking->MaDatPhong }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Quản lý đặt phòng</a></li>
                    <li class="breadcrumb-item active">Chỉnh sửa</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="admin-card">
    <div class="card-body">
        <form id="bookingForm" action="{{ route('admin.bookings.update', $booking->MaDatPhong) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <h5>Thông tin khách hàng</h5>

                    <div class="mb-3">
                        <label for="SoDienThoai" class="form-label">Số điện thoại *</label>
                        <input type="text" class="form-control" id="SoDienThoai" name="SoDienThoai" 
                               value="{{ $booking->khachHang->SoDienThoai }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="HoTen" class="form-label">Họ tên *</label>
                        <input type="text" class="form-control" id="HoTen" name="HoTen" 
                               value="{{ $booking->khachHang->HoTen }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="Email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="Email" name="Email" 
                               value="{{ $booking->khachHang->Email }}">
                    </div>

                    <div class="mb-3">
                        <label for="DiaChi" class="form-label">Địa chỉ</label>
                        <textarea class="form-control" id="DiaChi" name="DiaChi" rows="2">{{ $booking->khachHang->DiaChi }}</textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <h5>Thông tin đặt phòng</h5>

                    <div class="mb-3">
                        <label for="MaPhong" class="form-label">Chọn phòng *</label>
                        <select class="form-select" id="MaPhong" name="MaPhong" required>
                            <option value="">-- Chọn phòng --</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->MaPhong }}" data-price="{{ $room->Gia }}"
                                    {{ $booking->MaPhong == $room->MaPhong ? 'selected' : '' }}>
                                    {{ $room->MaPhong }} - {{ $room->LoaiPhong }} - {{ number_format($room->Gia) }} VNĐ/đêm
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="NgayDen" class="form-label">Ngày đến *</label>
                                <input type="date" class="form-control" id="NgayDen" name="NgayDen" 
                                       value="{{ \Carbon\Carbon::parse($booking->NgayDen)->format('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="NgayDi" class="form-label">Ngày đi *</label>
                                <input type="date" class="form-control" id="NgayDi" name="NgayDi" 
                                       value="{{ \Carbon\Carbon::parse($booking->NgayDi)->format('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Số đêm: <span id="soDem">0</span></label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tổng tiền phòng: <span id="tienPhong">0</span> VNĐ</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trạng thái: 
                            <span class="badge bg-{{ $booking->TrangThai == 'DaDat' ? 'warning' : ($booking->TrangThai == 'DaCheckIn' ? 'success' : 'secondary') }}">
                                {{ $booking->TrangThai }}
                            </span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <h5>Dịch vụ đi kèm</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Dịch vụ</th>
                                    <th>Đơn giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($services as $service)
								@php
									$bookedService = $booking->datDichVu->where('MaDichVu', $service->MaDichVu)->first();
									$quantity = $bookedService ? $bookedService->SoLuong : 0;
								@endphp
								<tr>
									<td>{{ $service->TenDichVu }}</td>
									<td>{{ number_format($service->Gia) }} VNĐ</td>
									<td>
										<input type="number" name="dich_vu[{{ $service->MaDichVu }}]" 
											   class="form-control service-quantity" value="{{ $quantity }}" min="0" 
											   data-price="{{ $service->Gia }}">
									</td>
									<td class="service-total">
										{{ $quantity * $service->Gia ? number_format($quantity * $service->Gia) . ' VNĐ' : '0 VNĐ' }}
									</td>
								</tr>
								@endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Tổng tiền dịch vụ:</strong></td>
                                    <td><strong id="totalService">0 VNĐ</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                                    <td><strong id="totalAmount">0 VNĐ</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Cập nhật
                </button>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Tính toán số đêm và tiền phòng
    function calculateRoomCost() {
        var ngayDen = new Date($('#NgayDen').val());
        var ngayDi = new Date($('#NgayDi').val());
        
        if ($('#NgayDen').val() && $('#NgayDi').val() && ngayDi > ngayDen) {
            var soDem = Math.ceil((ngayDi - ngayDen) / (1000 * 60 * 60 * 24));
            var giaPhong = $('#MaPhong option:selected').data('price') || 0;
            var tienPhong = soDem * giaPhong;
            
            $('#soDem').text(soDem);
            $('#tienPhong').text(tienPhong.toLocaleString());
            calculateTotal();
        } else {
            $('#soDem').text('0');
            $('#tienPhong').text('0');
            calculateTotal();
        }
    }

    // Tính toán tiền dịch vụ
    function calculateServiceCost() {
        var totalService = 0;
        
        $('.service-quantity').each(function() {
            var quantity = parseInt($(this).val()) || 0;
            var price = parseFloat($(this).data('price'));
            var total = quantity * price;
            
            $(this).closest('tr').find('.service-total').text(total.toLocaleString() + ' VNĐ');
            totalService += total;
        });
        
        $('#totalService').text(totalService.toLocaleString() + ' VNĐ');
        return totalService;
    }

    // Tính tổng tiền
    function calculateTotal() {
        var tienPhong = parseFloat($('#tienPhong').text().replace(/,/g, '')) || 0;
        var tienDichVu = calculateServiceCost();
        var tongTien = tienPhong + tienDichVu;
        
        $('#totalAmount').text(tongTien.toLocaleString() + ' VNĐ');
    }

    // Gọi hàm tính toán khi có thay đổi
    $('#NgayDen, #NgayDi').change(calculateRoomCost);
    $('#MaPhong').change(calculateRoomCost);
    $('.service-quantity').on('input', calculateTotal);

    // Tính toán ban đầu
    calculateRoomCost();
    calculateTotal();
});
</script>
@endpush
