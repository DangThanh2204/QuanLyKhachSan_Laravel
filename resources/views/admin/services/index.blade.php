@extends('layouts.admin')

@section('title', 'Quản lý dịch vụ')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-concierge-bell me-2"></i>Quản lý dịch vụ</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item active">Dịch vụ</li>
            </ol>
        </nav>
    </div>

    <div class="admin-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-table me-1"></i>
                    Danh sách dịch vụ
                </div>
                <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Thêm dịch vụ
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <!-- Form tìm kiếm -->
            <form method="GET" action="{{ route('admin.services.index') }}" class="mb-4">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Tìm kiếm theo tên dịch vụ, mã dịch vụ..." 
                           name="search" value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover" id="servicesTable">
                    <thead>
                        <tr>
                            <th>Hình ảnh</th>
                            <th>Mã DV</th>
                            <th>Tên dịch vụ</th>
                            <th>Giá (VNĐ)</th>
                            <th>Trạng thái</th>
                            <th>Số lần sử dụng</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $service)
                        <tr>
                            <td>
                                @if($service->HinhAnh)
                                    <img src="{{ $service->getHinhAnhUrl() }}" alt="{{ $service->TenDichVu }}" 
                                         class="img-thumbnail" style="max-height: 50px;">
                                @else
                                    <span class="text-muted">Không có ảnh</span>
                                @endif
                            </td>
                            <td>{{ $service->MaDichVu }}</td>
                            <td>{{ $service->TenDichVu }}</td>
                            <td>{{ number_format($service->Gia) }}</td>
                            <td>
                                @if($service->TrangThai == 'KhaDung')
                                    <span class="badge bg-success">Khả dụng</span>
                                @else
                                    <span class="badge bg-danger">Không khả dụng</span>
                                @endif
                            </td>
                            <td>{{ $service->datDichVu->count() }}</td>
                            <td class='action-buttons'>
                                <a href="{{ route('admin.services.show', $service) }}" class='btn btn-sm btn-info'>
                                    <i class='fas fa-eye'></i> Xem
                                </a>
                                <a href="{{ route('admin.services.edit', $service) }}" class='btn btn-sm btn-warning'>
                                    <i class='fas fa-edit'></i> Sửa
                                </a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class='btn btn-sm btn-danger' onclick="return confirm('Bạn có chắc chắn muốn xóa dịch vụ này?')">
                                        <i class='fas fa-trash'></i> Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan='7' class='text-center'>Không có dữ liệu dịch vụ</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#servicesTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json'
            },
            pageLength: 5,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'Tất cả']],
            columnDefs: [
                { orderable: false, targets: [0, 6] } // Tắt sắp xếp cho cột hình ảnh và thao tác
            ],
            order: [[1, 'asc']] // Mặc định sắp xếp theo mã dịch vụ
        });
    });
</script>
@endpush