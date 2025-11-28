@extends('layouts.admin')

@section('title', 'Quản lý nhân viên')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-user-cog me-2"></i>Quản lý nhân viên</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item active">Nhân viên</li>
            </ol>
        </nav>
    </div>

    <div class="admin-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-table me-1"></i>
                    Danh sách nhân viên
                </div>
                <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Thêm nhân viên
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

            <div class="table-responsive">
                <table class="table table-hover" id="employeesTable">
                    <thead>
                        <tr>
                            <th>Mã NV</th>
                            <th>Họ tên</th>
                            <th>Tên đăng nhập</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $employee)
                        <tr>
                            <td>{{ $employee->MaTaiKhoan }}</td>
                            <td>{{ $employee->HoTen }}</td>
                            <td>{{ $employee->TenDangNhap }}</td>
                            <td>{{ $employee->Email }}</td>
                            <td>{{ $employee->SoDienThoai }}</td>
                            <td>{{ \Carbon\Carbon::parse($employee->NgayTao)->format('d/m/Y') }}</td>
                            <td class='action-buttons'>
                                <a href="{{ route('admin.employees.show', $employee->MaTaiKhoan) }}" 
                                   class='btn btn-sm btn-info'>
                                    <i class='fas fa-eye'></i> Xem
                                </a>
                                <a href="{{ route('admin.employees.edit', $employee->MaTaiKhoan) }}" 
                                   class='btn btn-sm btn-warning'>
                                    <i class='fas fa-edit'></i> Sửa
                                </a>
                                <form action="{{ route('admin.employees.reset-password', $employee->MaTaiKhoan) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class='btn btn-sm btn-secondary' 
                                            onclick="return confirm('Đặt lại mật khẩu về 123456?')">
                                        <i class='fas fa-key'></i> Đặt MK
                                    </button>
                                </form>
                                <form action="{{ route('admin.employees.destroy', $employee->MaTaiKhoan) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class='btn btn-sm btn-danger' 
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa nhân viên này?')">
                                        <i class='fas fa-trash'></i> Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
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
        $('#employeesTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json'
            },
            pageLength: 5,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'Tất cả']],
            columnDefs: [
                { orderable: false, targets: [6] } // Tắt sắp xếp cho cột thao tác
            ],
            order: [[0, 'asc']] // Mặc định sắp xếp theo mã nhân viên
        });
    });
</script>
@endpush