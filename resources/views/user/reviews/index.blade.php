@extends('layouts.profile')

@section('title', 'Đánh giá của tôi - Hotel Manager')

@section('content')
<div class="reviews-container">
    <div class="container-fluid px-4 py-5">
        <div class="page-header text-center mb-5">
            <h1 class="display-4 fw-bold text-white mb-3">
                <i class="fas fa-star me-3"></i>Đánh giá của tôi
            </h1>
            <p class="lead text-white-50">Quản lý các đánh giá bạn đã viết</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                @if($reviews->count() > 0)
                    @foreach($reviews as $review)
                    <div class="glass-card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    {{-- Thông tin đánh giá --}}
                                    <div class="d-flex align-items-center mb-3">
                                        <h5 class="mb-0 me-3">{{ $review->phong->LoaiPhong ?? 'N/A' }}</h5>
                                        <div class="review-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star{{ $i <= $review->Diem ? '' : '-half-alt' }} text-warning"></i>
                                            @endfor
                                            <span class="ms-2 text-muted">({{ $review->Diem }}/5)</span>
                                        </div>
                                    </div>
                                    
                                    {{-- Nội dung đánh giá --}}
                                    <div class="review-content mb-3">
                                        <p class="mb-2"><strong>Đánh giá của bạn:</strong></p>
                                        <p class="mb-3 ps-3 border-start border-3 border-primary">{{ $review->NoiDung }}</p>
                                    </div>

                                    {{-- Phản hồi từ khách sạn --}}
                                    @if($review->NoiDungPhanHoi)
                                    <div class="hotel-reply mb-3 p-3 bg-light rounded">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-hotel text-success me-2"></i>
                                            <strong class="text-success">Phản hồi từ khách sạn</strong>
                                            <small class="text-muted ms-2">
                                                {{ \Carbon\Carbon::parse($review->NgayPhanHoi)->format('d/m/Y H:i') }}
                                            </small>
                                        </div>
                                        <p class="mb-0 ps-3 border-start border-3 border-success">{{ $review->NoiDungPhanHoi }}</p>
                                    </div>
                                    @else
                                    <div class="alert alert-info py-2">
                                        <small>
                                            <i class="fas fa-info-circle me-1"></i>
                                            Chưa có phản hồi từ khách sạn
                                        </small>
                                    </div>
                                    @endif

                                    {{-- Thông tin thời gian --}}
                                    <div class="text-muted small">
                                        <i class="fas fa-calendar me-1"></i>
                                        Đánh giá ngày: {{ \Carbon\Carbon::parse($review->NgayDanhGia)->format('d/m/Y H:i') }}
                                    </div>
                                </div>
                                <div class="col-md-4 text-end">
                                    <div class="btn-group-vertical w-100">
                                        <a href="{{ route('user.reviews.edit', $review->MaDanhGia) }}" 
                                           class="btn btn-outline-primary mb-2">
                                            <i class="fas fa-edit me-1"></i> Sửa đánh giá
                                        </a>
                                        <form action="{{ route('user.reviews.destroy', $review->MaDanhGia) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Bạn có chắc muốn xóa đánh giá này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger w-100">
                                                <i class="fas fa-trash me-1"></i> Xóa đánh giá
                                            </button>
                                        </form>
                                    </div>

                                    {{-- Thông tin đặt phòng --}}
                                    <div class="mt-3 p-3 bg-light rounded">
                                        <small class="text-muted d-block">
                                            <i class="fas fa-door-open me-1"></i>
                                            Phòng: {{ $review->phong->LoaiPhong ?? 'N/A' }}
                                        </small>
                                        <small class="text-muted d-block">
                                            <i class="fas fa-calendar me-1"></i>
                                            Ngày ở: {{ \Carbon\Carbon::parse($review->datPhong->NgayDen)->format('d/m/Y') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="glass-card text-center py-5">
                        <i class="fas fa-star fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Chưa có đánh giá nào</h4>
                        <p class="text-muted mb-4">Hãy đánh giá các phòng bạn đã sử dụng để giúp người khác có trải nghiệm tốt hơn.</p>
                        <a href="{{ route('user.bookings.current') }}" class="btn btn-primary">
                            <i class="fas fa-calendar-alt me-2"></i> Đến quản lý đặt phòng
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.review-stars {
    color: #f39c12;
    font-size: 1.1rem;
}
.glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 15px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}
.glass-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
}
.hotel-reply {
    background: linear-gradient(135deg, #f8fffe 0%, #f0fff4 100%);
    border-left: 4px solid #28a745;
}
</style>
@endpush