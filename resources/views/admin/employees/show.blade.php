@extends('layouts.admin')

@section('title', 'Chi tiết nhân viên')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-user me-2"></i>Chi tiết nhân viên</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.employees.index') }}">Nhân viên</a></li>
                <li class="breadcrumb-item active">Chi tiết</li>
            </ol>
        </nav>
    </div>

    <div class="admin-card">
        <div class="card-header">
            <h5 class="mb-0">Thông tin nhân viên</h5>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Mã nhân viên:</th>
                            <td>{{ $employee->MaTaiKhoan }}</td>
                        </tr>
                        <tr>
                            <th>Họ tên:</th>
                            <td>{{ $employee->HoTen }}</td>
                        </tr>
                        <tr>
                            <th>Tên đăng nhập:</th>
                            <td>{{ $employee->TenDangNhap }}</td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td>{{ $employee->Email }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Số điện thoại:</th>
                            <td>{{ $employee->SoDienThoai }}</td>
                        </tr>
                        <tr>
                            <th>Vai trò:</th>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $employee->VaiTro }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Ngày tạo:</th>
                            <td>{{ $employee->NgayTao ? $employee->NgayTao->format('d/m/Y H:i') : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Trạng thái:</th>
                            <td>
                                <span class="badge bg-success">Đang hoạt động</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('admin.employees.edit', $employee->MaTaiKhoan) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i> Sửa thông tin
                </a>
                <form action="{{ route('admin.employees.reset-password', $employee->MaTaiKhoan) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-secondary" 
                            onclick="return confirm('Đặt lại mật khẩu về 123456?')">
                        <i class="fas fa-key me-1"></i> Đặt lại mật khẩu
                    </button>
                </form>
                <form action="{{ route('admin.employees.destroy', $employee->MaTaiKhoan) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Xóa nhân viên này?')">
                        <i class="fas fa-trash me-1"></i> Xóa nhân viên
                    </button>
                </form>
                <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Quay lại
                </a>
            </div>
        </div>
    </div>
</div>
@endsection