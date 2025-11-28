@extends('layouts.admin')

@section('title', 'Sửa thông tin nhân viên')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-edit me-2"></i>Sửa thông tin nhân viên</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.employees.index') }}">Nhân viên</a></li>
                <li class="breadcrumb-item active">Sửa thông tin</li>
            </ol>
        </nav>
    </div>

    <div class="admin-card">
        <div class="card-header">
            <h5 class="mb-0">Chỉnh sửa thông tin</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.employees.update', $employee->MaTaiKhoan) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="HoTen" class="form-label">Họ tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('HoTen') is-invalid @enderror" 
                                   id="HoTen" name="HoTen" value="{{ old('HoTen', $employee->HoTen) }}" required>
                            @error('HoTen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Tên đăng nhập</label>
                            <input type="text" class="form-control" value="{{ $employee->TenDangNhap }}" disabled>
                            <small class="text-muted">Không thể thay đổi tên đăng nhập</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('Email') is-invalid @enderror" 
                                   id="Email" name="Email" value="{{ old('Email', $employee->Email) }}" required>
                            @error('Email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="SoDienThoai" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('SoDienThoai') is-invalid @enderror" 
                                   id="SoDienThoai" name="SoDienThoai" value="{{ old('SoDienThoai', $employee->SoDienThoai) }}" required>
                            @error('SoDienThoai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Cập nhật
                    </button>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection