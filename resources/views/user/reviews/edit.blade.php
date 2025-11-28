@extends('layouts.profile')

@section('title', 'Chỉnh sửa đánh giá - Hotel Manager')

@section('content')
<div class="reviews-container">
    <div class="container-fluid px-4 py-5">
        <div class="page-header text-center mb-5">
            <h1 class="display-4 fw-bold text-white mb-3">
                <i class="fas fa-edit me-3"></i>Chỉnh sửa đánh giá
            </h1>
            <p class="lead text-white-50">Cập nhật đánh giá của bạn</p>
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
                                    <p class="mb-2"><strong>Phòng:</strong> {{ $review->phong->LoaiPhong ?? 'N/A' }}</p>
                                    <p class="mb-2"><strong>Mã đặt phòng:</strong> {{ $review->datPhong->MaDatPhong }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-2"><strong>Ngày đến:</strong> {{ \Carbon\Carbon::parse($review->datPhong->NgayDen)->format('d/m/Y') }}</p>
                                    <p class="mb-0"><strong>Ngày đi:</strong> {{ \Carbon\Carbon::parse($review->datPhong->NgayDi)->format('d/m/Y') }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Phản hồi từ khách sạn (nếu có) --}}
                        @if($review->NoiDungPhanHoi)
                        <div class="hotel-reply mb-4 p-4 bg-success bg-opacity-10 rounded">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-hotel fa-lg text-success me-2"></i>
                                <h5 class="text-success mb-0">Phản hồi từ khách sạn</h5>
                                <small class="text-muted ms-3">
                                    {{ \Carbon\Carbon::parse($review->NgayPhanHoi)->format('d/m/Y H:i') }}
                                </small>
                            </div>
                            <p class="mb-0 ps-4 border-start border-3 border-success">{{ $review->NoiDungPhanHoi }}</p>
                        </div>
                        @endif

                        <form action="{{ route('user.reviews.update', $review->MaDanhGia) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label class="form-label fw-bold">Điểm đánh giá:</label>
                                <div class="star-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <input type="radio" id="edit_star{{ $i }}" name="diem" value="{{ $i }}" 
                                               {{ old('diem', $review->Diem) == $i ? 'checked' : '' }}>
                                        <label for="edit_star{{ $i }}" class="star-label">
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
                                          placeholder="Hãy chia sẻ trải nghiệm của bạn..." 
                                          required>{{ old('noi_dung', $review->NoiDung) }}</textarea>
                                @error('noi_dung')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('user.reviews.index') }}" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-arrow-left me-1"></i> Quay lại
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Cập nhật đánh giá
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