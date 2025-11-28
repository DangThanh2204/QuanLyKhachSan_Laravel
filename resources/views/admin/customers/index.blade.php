@extends('layouts.admin')

@section('title', 'Quản lý khách hàng')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-users me-2"></i>Quản lý khách hàng</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item active">Khách hàng</li>
            </ol>
        </nav>
    </div>

    <div class="admin-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-table me-1"></i>
                    Danh sách khách hàng
                </div>
                <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Thêm khách hàng
                </a>
            </div>
        </div>

        <div class="card-body">
            {{-- Thông báo --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Form lọc và tìm kiếm --}}
            <form method="GET" action="{{ route('admin.customers.index') }}" class="mb-4">
                <div class="row">
                    <div class="col-md-8">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Tìm theo tên, số điện thoại, email, mã KH..." 
                                   name="search" value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="type" onchange="this.form.submit()">
                            <option value="">Tất cả khách hàng</option>
                            <option value="has_account" {{ request('type') == 'has_account' ? 'selected' : '' }}>Có tài khoản</option>
                            <option value="no_account" {{ request('type') == 'no_account' ? 'selected' : '' }}>Không có tài khoản</option>
                        </select>
                    </div>
                </div>
            </form>

            {{-- Bảng danh sách khách hàng --}}
            <div class="table-responsive">
                <table class="table table-hover" id="customersTable">
                    <thead>
                        <tr>
                            <th>Mã KH</th>
                            <th>Họ tên</th>
                            <th>Số điện thoại</th>
                            <th>Email</th>
                            <th>Tài khoản</th>
                            <th>Điểm tích lũy</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                        <tr>
                            <td><span class="badge bg-primary">{{ $customer->MaKhachHang }}</span></td>
                            <td>
                                <strong>{{ $customer->HoTen }}</strong>
                                @if($customer->datPhongs->count() > 0)
                                    <br><small class="text-muted">{{ $customer->datPhongs->count() }} đơn đặt phòng</small>
                                @endif
                            </td>
                            <td>{{ $customer->SoDienThoai }}</td>
                            <td>
                                {{ $customer->Email ?? 'N/A' }}
                                @if($customer->Email)
                                    <br><small class="text-muted">{{ $customer->taiKhoan ? 'Đã xác thực' : 'Chưa xác thực' }}</small>
                                @endif
                            </td>
                            <td>
                                @if($customer->taiKhoan)
                                    <span class="badge bg-success">
                                        <i class="fas fa-user-check me-1"></i>{{ $customer->taiKhoan->TenDangNhap }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">Không có TK</span>
                                @endif
                            </td>
                            <td><span class="badge bg-warning text-dark">{{ $customer->DiemTichLuy }} điểm</span></td>
                            <td>{{ $customer->created_at->format('d/m/Y') }}</td>
                            <td class='action-buttons'>
                                <a href="{{ route('admin.customers.show', $customer) }}" class='btn btn-sm btn-info' title="Xem chi tiết">
                                    <i class='fas fa-eye'></i>
                                </a>
                                <a href="{{ route('admin.customers.edit', $customer) }}" class='btn btn-sm btn-warning' title="Sửa">
                                    <i class='fas fa-edit'></i>
                                </a>
                                <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class='btn btn-sm btn-danger' 
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng {{ $customer->HoTen }}?')"
                                            title="Xóa">
                                        <i class='fas fa-trash'></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan='8' class='text-center py-4'>
                                <i class="fas fa-users fa-2x text-muted mb-3"></i>
                                <p class="text-muted">Không có dữ liệu khách hàng</p>
                                <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i> Thêm khách hàng đầu tiên
                                </a>
                            </td>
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
        $('#customersTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json'
            },
            pageLength: 5,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'Tất cả']],
            columnDefs: [
                { orderable: false, targets: [7] },
                { searchable: false, targets: [7] }
            ],
            order: [[6, 'desc']]
        });
    });
</script>
@endpush
