@extends('layouts.admin')

@section('title', 'Quản lý đánh giá')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-star me-2"></i>Quản lý đánh giá</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item active">Đánh giá</li>
            </ol>
        </nav>
    </div>

    <div class="admin-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-table me-1"></i>
                    Danh sách đánh giá
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.reviews.index', ['rating' => 5]) }}" class="btn btn-outline-warning btn-sm">
                        <i class="fas fa-star"></i> 5 sao
                    </a>
                    <a href="{{ route('admin.reviews.index', ['rating' => 1]) }}" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-star"></i> 1 sao
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <!-- Form tìm kiếm và lọc -->
            <form method="GET" action="{{ route('admin.reviews.index') }}" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control" placeholder="Tìm theo tên KH, nội dung, mã đánh giá..." 
                               name="search" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="rating">
                            <option value="">Tất cả điểm</option>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>
                                    {{ $i }} sao
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="status">
                            <option value="">Tất cả</option>
                            <option value="replied" {{ request('status') == 'replied' ? 'selected' : '' }}>Đã phản hồi</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chưa phản hồi</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Lọc
                        </button>
                    </div>
                </div>
            </form>

            <!-- Thống kê nhanh -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">{{ $reviews->total() }}</h5>
                            <p class="card-text">Tổng đánh giá</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">{{ $reviews->where('Diem', '>=', 4)->count() }}</h5>
                            <p class="card-text">Đánh giá tốt</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5 class="card-title">{{ $reviews->where('Diem', 3)->count() }}</h5>
                            <p class="card-text">Đánh giá trung bình</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h5 class="card-title">{{ $reviews->where('Diem', '<=', 2)->count() }}</h5>
                            <p class="card-text">Đánh giá kém</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover" id="reviewsTable">
                    <thead>
                        <tr>
                            <th>Mã DG</th>
                            <th>Khách hàng</th>
                            <th>Phòng</th>
                            <th>Điểm</th>
                            <th>Nội dung</th>
                            <th>Ngày đánh giá</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                        <tr>
                            <td>{{ $review->MaDanhGia }}</td>
                            <td>
                                <strong>{{ $review->khachHang->HoTen }}</strong><br>
                                <small class="text-muted">{{ $review->khachHang->SoDienThoai }}</small>
                            </td>
                            <td>{{ $review->phong->LoaiPhong }}</td>
                            <td>
                                <div class="star-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star{{ $i <= $review->Diem ? ' text-warning' : ' text-muted' }}"></i>
                                    @endfor
                                    <span class="badge bg-{{ $review->Diem >= 4 ? 'success' : ($review->Diem >= 3 ? 'warning' : 'danger') }}">
                                        {{ $review->Diem }}/5
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="review-content">
                                    {{ Str::limit($review->NoiDung, 100) }}
                                    @if($review->NoiDungPhanHoi)
                                        <div class="reply-content mt-2 p-2 bg-light rounded">
                                            <small><strong>Phản hồi:</strong> {{ Str::limit($review->NoiDungPhanHoi, 80) }}</small>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>{{ date('d/m/Y H:i', strtotime($review->NgayDanhGia)) }}</td>
                            <td>
                                @if($review->NoiDungPhanHoi)
                                    <span class="badge bg-success">Đã phản hồi</span>
                                @else
                                    <span class="badge bg-warning">Chưa phản hồi</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.reviews.show', $review) }}" class="btn btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if(!$review->NoiDungPhanHoi)
                                        <a href="{{ route('admin.reviews.show', $review) }}#reply-form" class="btn btn-warning">
                                            <i class="fas fa-reply"></i>
                                        </a>
                                    @endif
                                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Xóa đánh giá này?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-star fa-2x text-muted mb-3"></i>
                                <p class="text-muted">Không có đánh giá nào</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Phân trang -->
            <div class="d-flex justify-content-center">
                {{ $reviews->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.star-rating {
    display: flex;
    align-items: center;
    gap: 5px;
}
.review-content {
    max-width: 300px;
}
.reply-content {
    border-left: 3px solid #007bff;
}
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        $('#reviewsTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json'
            },
            pageLength: 10,
            ordering: true,
            order: [[5, 'desc']], // Sắp xếp theo ngày đánh giá mới nhất
            columnDefs: [
                { orderable: false, targets: [7] } // Tắt sắp xếp cột thao tác
            ]
        });
    });
</script>
@endpush