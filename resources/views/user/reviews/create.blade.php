@extends('layouts.profile')

@section('title', 'Viết đánh giá - Hotel Manager')

@section('content')
<div class="reviews-container">
    <div class="container-fluid px-4 py-5">
        <div class="page-header text-center mb-5">
            <h1 class="display-4 fw-bold text-white mb-3">
                <i class="fas fa-star me-3"></i>Viết đánh giá
            </h1>
            <p class="lead text-white-50">Chia sẻ trải nghiệm của bạn về khách sạn</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="glass-card">
                    <div class="card-body p-4">
                        {{-- Thông tin đặt phòng --}}
                        <div class="booking-info mb-4 p-3 bg-light rounded">
                            <h6 class="mb-3">Thông tin đặt phòng:</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-2"><strong>Phòng:</strong> {{ $datPhong->phong->LoaiPhong ?? 'N/A' }}</p>
                                    <p class="mb-2"><strong>Mã đặt phòng:</strong> {{ $datPhong->MaDatPhong }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-2"><strong>Ngày đến:</strong> {{ \Carbon\Carbon::parse($datPhong->NgayDen)->format('d/m/Y') }}</p>
                                    <p class="mb-0"><strong>Ngày đi:</strong> {{ \Carbon\Carbon::parse($datPhong->NgayDi)->format('d/m/Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('user.reviews.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="ma_dat_phong" value="{{ $datPhong->MaDatPhong }}">

                            <div class="mb-4">
                                <label class="form-label fw-bold">Điểm đánh giá:</label>
                                <div class="star-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <input type="radio" id="star{{ $i }}" name="diem" value="{{ $i }}" 
                                               {{ old('diem') == $i ? 'checked' : '' }}>
                                        <label for="star{{ $i }}" class="star-label">
                                            <i class="fas fa-star"></i>
                                        </label>
                                    @endfor
                                </div>
                                @error('diem')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="noi_dung" class="form-label fw-bold">Nội dung đánh giá:</label>
                                <textarea class="form-control" id="noi_dung" name="noi_dung" rows="6" 
                                          placeholder="Hãy chia sẻ trải nghiệm của bạn về phòng, dịch vụ, nhân viên..." 
                                          required>{{ old('noi_dung') }}</textarea>
                                @error('noi_dung')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Đánh giá của bạn sẽ được khách sạn xem xét và có thể nhận được phản hồi.
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('user.bookings.current') }}" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-arrow-left me-1"></i> Quay lại
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-1"></i> Gửi đánh giá
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.star-rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-start;
}
.star-rating input {
    display: none;
}
.star-label {
    font-size: 2rem;
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s;
    margin-right: 5px;
}
.star-rating input:checked ~ .star-label,
.star-label:hover,
.star-label:hover ~ .star-label {
    color: #ffc107;
}
.glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 15px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}
</style>
@endpush