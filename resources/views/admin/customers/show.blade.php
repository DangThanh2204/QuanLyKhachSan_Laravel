@extends('layouts.admin')

@section('title', 'Sửa thông tin khách hàng')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-edit me-2"></i>Sửa thông tin khách hàng</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.customers.index') }}">Khách hàng</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.customers.show', $customer) }}">{{ $customer->HoTen }}</a></li>
                <li class="breadcrumb-item active">Sửa thông tin</li>
            </ol>
        </nav>
    </div>

    <div class="admin-card">
        <div class="card-header">
            <h5 class="mb-0">Thông tin khách hàng</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.customers.update', $customer) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Mã khách hàng: <strong>{{ $customer->MaKhachHang }}</strong>
                            @if($customer->taiKhoan)
                            | Tài khoản: <strong>{{ $customer->taiKhoan->TenDangNhap }}</strong>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="HoTen" class="form-label">Họ tên *</label>
                            <input type="text" class="form-control @error('HoTen') is-invalid @enderror" 
                                   id="HoTen" name="HoTen" value="{{ old('HoTen', $customer->HoTen) }}" required>
                            @error('HoTen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="SoDienThoai" class="form-label">Số điện thoại *</label>
                            <input type="text" class="form-control @error('SoDienThoai') is-invalid @enderror" 
                                   id="SoDienThoai" name="SoDienThoai" value="{{ old('SoDienThoai', $customer->SoDienThoai) }}" required>
                            @error('SoDienThoai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="Email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('Email') is-invalid @enderror" 
                                   id="Email" name="Email" value="{{ old('Email', $customer->Email) }}">
                            @error('Email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="DiaChi" class="form-label">Địa chỉ</label>
                            <input type="text" class="form-control @error('DiaChi') is-invalid @enderror" 
                                   id="DiaChi" name="DiaChi" value="{{ old('DiaChi', $customer->DiaChi) }}">
                            @error('DiaChi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="DiemTichLuy" class="form-label">Điểm tích lũy *</label>
                            <input type="number" class="form-control @error('DiemTichLuy') is-invalid @enderror" 
                                   id="DiemTichLuy" name="DiemTichLuy" value="{{ old('DiemTichLuy', $customer->DiemTichLuy) }}" 
                                   min="0" required>
                            @error('DiemTichLuy')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Điểm tích lũy dùng để đổi ưu đãi và giảm giá</small>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-secondary me-2">
                        <i class="fas fa-times me-1"></i> Hủy
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection