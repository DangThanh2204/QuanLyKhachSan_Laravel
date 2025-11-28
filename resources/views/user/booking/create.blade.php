@extends('layouts.app')

@section('title', 'Đặt phòng - Hotel Manager')

@section('content')
<div class="booking-container">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-calendar-plus me-2"></i>Đặt phòng</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('user.booking.index') }}">Đặt phòng</a></li>
                    <li class="breadcrumb-item active">Đặt phòng</li>
                </ol>
            </nav>
        </div>

        <div class="booking-steps mb-4">
            <div class="step active">
                <div class="step-number">1</div>
                <div class="step-label">Chọn phòng</div>
            </div>
            <div class="step active">
                <div class="step-number">2</div>
                <div class="step-label">Thông tin đặt phòng</div>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-label">Xác nhận</div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="glass-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Thông tin đặt phòng</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('user.booking.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="ma_phong" value="{{ $phong->MaPhong }}">
                            <input type="hidden" name="ngay_den" value="{{ $ngayDen }}">
                            <input type="hidden" name="ngay_di" value="{{ $ngayDi }}">

                            <div class="room-summary mb-4 p-3 bg-light rounded">
                                <div class="row">
                                    <div class="col-md-3">
                                        @if($phong->AnhPhong)
                                            <img src="{{ asset('storage/' . $phong->AnhPhong) }}" alt="{{ $phong->LoaiPhong }}" class="img-fluid rounded">
                                        @else
                                            <div class="no-image text-center py-3 bg-white rounded">
                                                <i class="fas fa-bed fa-2x text-muted"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-9">
                                        <h5>{{ $phong->LoaiPhong }}</h5>
                                        <p class="mb-1"><strong>Mã phòng:</strong> {{ $phong->MaPhong }}</p>
                                        <p class="mb-1"><strong>Ngày đến:</strong> {{ \Carbon\Carbon::parse($ngayDen)->format('d/m/Y') }}</p>
                                        <p class="mb-1"><strong>Ngày đi:</strong> {{ \Carbon\Carbon::parse($ngayDi)->format('d/m/Y') }}</p>
                                        <p class="mb-0"><strong>Số đêm:</strong> 
                                            {{ \Carbon\Carbon::parse($ngayDen)->diffInDays(\Carbon\Carbon::parse($ngayDi)) }} đêm
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h6 class="mb-3">Dịch vụ bổ sung (tùy chọn)</h6>
                                <div class="row">
                                    @foreach($dichVu as $dv)
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="dich_vu[]" value="{{ $dv->MaDichVu }}" id="dv{{ $dv->MaDichVu }}">
                                                <label class="form-check-label" for="dv{{ $dv->MaDichVu }}">
                                                    {{ $dv->TenDichVu }} - {{ number_format($dv->Gia, 0, ',', '.') }} VND
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="booking-summary">
                                <h6 class="mb-3">Tóm tắt chi phí</h6>
                                @php
                                    $soNgay = \Carbon\Carbon::parse($ngayDen)->diffInDays(\Carbon\Carbon::parse($ngayDi));
                                    $tienPhong = $phong->Gia * $soNgay;
                                @endphp
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Phòng ({{ $soNgay }} đêm × {{ number_format($phong->Gia, 0, ',', '.') }} VND):</span>
                                    <strong>{{ number_format($tienPhong, 0, ',', '.') }} VND</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Dịch vụ:</span>
                                    <strong>0 VND</strong>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between mb-3">
                                    <span><strong>Tổng cộng:</strong></span>
                                    <strong class="text-primary">{{ number_format($tienPhong, 0, ',', '.') }} VND</strong>
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" required id="agreeTerms">
                                <label class="form-check-label" for="agreeTerms">
                                    Tôi đồng ý với <a href="#" class="text-primary">điều khoản và điều kiện</a> đặt phòng
                                </label>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-check me-2"></i>Xác nhận đặt phòng
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="glass-card">
                    <div class="card-header">
                        <h5 class="mb-0">Thông tin của bạn</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $user = Auth::user();
                            $khachHang = App\Models\KhachHang::where('MaTaiKhoan', $user->MaTaiKhoan)->first();
                        @endphp
                        <div class="info-item">
                            <strong>Họ tên:</strong> {{ $khachHang->HoTen ?? 'Chưa cập nhật' }}
                        </div>
                        <div class="info-item">
                            <strong>Email:</strong> {{ $user->Email }}
                        </div>
                        <div class="info-item">
                            <strong>Số điện thoại:</strong> {{ $khachHang->SoDienThoai ?? 'Chưa cập nhật' }}
                        </div>
                        <div class="info-item">
                            <strong>Điểm tích lũy:</strong> 
                            <span class="badge bg-warning text-dark">{{ $khachHang->DiemTichLuy ?? 0 }} điểm</span>
                        </div>
                        
                        @if(!$khachHang || !$khachHang->SoDienThoai)
                            <div class="alert alert-warning mt-3">
                                <small>
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    Vui lòng cập nhật đầy đủ thông tin cá nhân để hoàn tất đặt phòng.
                                    <a href="{{ route('profile.edit') }}" class="alert-link">Cập nhật ngay</a>
                                </small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="{{ asset('css/user/booking.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tính toán tổng tiền khi chọn dịch vụ
        const checkboxes = document.querySelectorAll('input[name="dich_vu[]"]');
        const tienDichVuElement = document.querySelector('.booking-summary strong:nth-child(2)');
        const tongTienElement = document.querySelector('.text-primary');
        
        const tienPhong = {{ $tienPhong }};
        
        function updateTotal() {
            let tienDichVu = 0;
            checkboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    // Lấy giá từ label (có thể cải tiến bằng data attribute)
                    const label = checkbox.nextElementSibling.textContent;
                    const price = parseInt(label.match(/(\d+,?)+\d+/)[0].replace(/,/g, ''));
                    tienDichVu += price;
                }
            });
            
            tienDichVuElement.textContent = tienDichVu.toLocaleString('vi-VN') + ' VND';
            const tongTien = tienPhong + tienDichVu;
            tongTienElement.textContent = tongTien.toLocaleString('vi-VN') + ' VND';
        }
        
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateTotal);
        });
    });
</script>
@endpush