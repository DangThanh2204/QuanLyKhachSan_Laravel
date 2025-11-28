@extends('layouts.admin')

@section('title', 'Quản lý hóa đơn')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-file-invoice me-2"></i>Quản lý hóa đơn</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item active">Hóa đơn</li>
            </ol>
        </nav>
    </div>

    <div class="admin-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-table me-1"></i>
                    Danh sách hóa đơn
                </div>
                <a href="{{ route('admin.invoices.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Tạo hóa đơn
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

            <!-- Form tìm kiếm và lọc -->
            <form method="GET" action="{{ route('admin.invoices.index') }}" class="mb-4">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" class="form-control" placeholder="Tìm kiếm theo mã HD, tên KH, số ĐT..." 
                               name="search" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="date" class="form-control" name="start_date" 
                               value="{{ request('start_date') }}" placeholder="Từ ngày">
                    </div>
                    <div class="col-md-3">
                        <input type="date" class="form-control" name="end_date" 
                               value="{{ request('end_date') }}" placeholder="Đến ngày">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="fas fa-search"></i> Tìm
                        </button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover" id="invoicesTable">
                    <thead>
                        <tr>
                            <th>Mã HD</th>
                            <th>Khách hàng</th>
                            <th>Mã đặt phòng</th>
                            <th>Tổng tiền</th>
                            <th>Ngày xuất</th>
                            <th>Phương thức</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->MaHoaDon }}</td>
                            <td>{{ $invoice->khachHang->HoTen }}</td>
                            <td>{{ $invoice->thanhToan->datPhong->MaDatPhong }}</td>
                            <td>{{ number_format($invoice->TongTien) }} VNĐ</td>
                            <td>{{ date('d/m/Y', strtotime($invoice->NgayXuat)) }}</td>
                            <td>
                                @if($invoice->thanhToan->PhuongThuc == 'TienMat')
                                    <span class="badge bg-success">Tiền mặt</span>
                                @elseif($invoice->thanhToan->PhuongThuc == 'The')
                                    <span class="badge bg-info">Thẻ</span>
                                @else
                                    <span class="badge bg-warning">Ví điện tử</span>
                                @endif
                            </td>
                            <td class='action-buttons'>
                                <a href="{{ route('admin.invoices.show', $invoice) }}" class='btn btn-sm btn-info'>
                                    <i class='fas fa-eye'></i> Xem
                                </a>
                                <a href="{{ route('admin.invoices.print', $invoice) }}" class='btn btn-sm btn-secondary' target="_blank">
                                    <i class='fas fa-print'></i> In
                                </a>
                                <form action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class='btn btn-sm btn-danger' onclick="return confirm('Bạn có chắc chắn muốn xóa hóa đơn này?')">
                                        <i class='fas fa-trash'></i> Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan='7' class='text-center'>Không có dữ liệu hóa đơn</td>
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
        $('#invoicesTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json'
            },
            pageLength: 5,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'Tất cả']],
            columnDefs: [
                { orderable: false, targets: [6] } // Tắt sắp xếp cho cột thao tác
            ],
            order: [[4, 'desc']] // Mặc định sắp xếp theo ngày xuất (cột 4) mới nhất
        });
    });
</script>
@endpush