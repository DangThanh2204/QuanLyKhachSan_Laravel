@extends('layouts.admin')

@section('title', 'Chi tiết đánh giá - ' . $review->MaDanhGia)

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-star me-2"></i>Chi tiết đánh giá</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.reviews.index') }}">Đánh giá</a></li>
                <li class="breadcrumb-item active">{{ $review->MaDanhGia }}</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="admin-card">
                <div class="card-header">
                    <h5 class="mb-0">Thông tin đánh giá</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Thông tin khách hàng</h6>
                            <p><strong>Họ tên:</strong> {{ $review->khachHang->HoTen }}</p>
                            <p><strong>Số điện thoại:</strong> {{ $review->khachHang->SoDienThoai }}</p>
                            <p><strong>Email:</strong> {{ $review->khachHang->Email }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Thông tin đặt phòng</h6>
                            <p><strong>Mã đặt phòng:</strong> {{ $review->datPhong->MaDatPhong }}</p>
                            <p><strong>Phòng:</strong> {{ $review->phong->LoaiPhong }}</p>
                            <p><strong>Ngày ở:</strong> {{ $review->datPhong->NgayDen }} - {{ $review->datPhong->NgayDi }}</p>
                        </div>
                    </div>

                    <div class="review-detail mb-4 p-4 bg-light rounded">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="star-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star fa-2x{{ $i <= $review->Diem ? ' text-warning' : ' text-muted' }}"></i>
                                @endfor
                                <span class="ms-2 h5">Điểm: {{ $review->Diem }}/5</span>
                            </div>
                            <span class="text-muted">{{ date('d/m/Y H:i', strtotime($review->NgayDanhGia)) }}</span>
                        </div>
                        <div class="review-content">
                            <p class="mb-0">{{ $review->NoiDung }}</p>
                        </div>
                    </div>

                    @if($review->NoiDungPhanHoi)
                    <div class="reply-detail p-4 bg-success bg-opacity-10 rounded">
                        <h6 class="text-success">
                            <i class="fas fa-reply me-2"></i>Phản hồi của khách sạn
                            <small class="text-muted ms-2">{{ date('d/m/Y H:i', strtotime($review->NgayPhanHoi)) }}</small>
                        </h6>
                        <p class="mb-0 mt-2">{{ $review->NoiDungPhanHoi }}</p>
                        
                        <!-- Form chỉnh sửa phản hồi -->
                        <div class="mt-3">
                            <button class="btn btn-sm btn-outline-primary" onclick="toggleEditForm()">
                                <i class="fas fa-edit me-1"></i>Chỉnh sửa phản hồi
                            </button>
                            
                            <form id="editReplyForm" action="{{ route('admin.reviews.update-reply', $review) }}" method="POST" class="mt-3" style="display: none;">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <textarea class="form-control" name="noi_dung_phan_hoi" rows="4" required>{{ $review->NoiDungPhanHoi }}</textarea>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm">Cập nhật</button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="toggleEditForm()">Hủy</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Form phản hồi -->
            @if(!$review->NoiDungPhanHoi)
            <div class="admin-card" id="reply-form">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-reply me-2"></i>Phản hồi đánh giá</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.reviews.reply', $review) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nội dung phản hồi:</label>
                            <textarea class="form-control" name="noi_dung_phan_hoi" rows="6" 
                                      placeholder="Viết phản hồi của khách sạn..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i>Gửi phản hồi
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <!-- Thông tin thống kê -->
            <div class="admin-card mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Thống kê</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tổng đánh giá của KH:</span>
                        <strong>{{ $review->khachHang->danhGia->count() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Điểm trung bình:</span>
                        <strong>{{ number_format($review->khachHang->danhGia->avg('Diem'), 1) }}/5</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Trạng thái:</span>
                        @if($review->NoiDungPhanHoi)
                            <span class="badge bg-success">Đã phản hồi</span>
                        @else
                            <span class="badge bg-warning">Chưa phản hồi</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleEditForm() {
    const form = document.getElementById('editReplyForm');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}
</script>
@endpush