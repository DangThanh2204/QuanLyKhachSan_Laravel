@extends('layouts.admin')

@section('title', 'Thêm khách hàng')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-user-plus me-2"></i>Thêm khách hàng</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.customers.index') }}">Khách hàng</a></li>
                <li class="breadcrumb-item active">Thêm mới</li>
            </ol>
        </nav>
    </div>

    <div class="admin-card">
        <div class="card-header">
            <h5 class="mb-0">Thông tin khách hàng</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.customers.store') }}" method="POST" id="customerForm">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="HoTen" class="form-label">Họ tên *</label>
                            <input type="text" class="form-control @error('HoTen') is-invalid @enderror" 
                                   id="HoTen" name="HoTen" value="{{ old('HoTen') }}" required>
                            @error('HoTen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="SoDienThoai" class="form-label">Số điện thoại *</label>
                            <input type="text" class="form-control @error('SoDienThoai') is-invalid @enderror" 
                                   id="SoDienThoai" name="SoDienThoai" value="{{ old('SoDienThoai') }}" required>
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
                                   id="Email" name="Email" value="{{ old('Email') }}">
                            @error('Email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="DiaChi" class="form-label">Địa chỉ</label>
                            <input type="text" class="form-control @error('DiaChi') is-invalid @enderror" 
                                   id="DiaChi" name="DiaChi" value="{{ old('DiaChi') }}">
                            @error('DiaChi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Phần tạo tài khoản -->
                <div class="form-group mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="create_account" name="create_account" value="1" {{ old('create_account') ? 'checked' : '' }}>
                        <label class="form-check-label" for="create_account">
                            Tạo tài khoản đăng nhập cho khách hàng
                        </label>
                    </div>
                </div>

                <div id="account_fields" style="display: {{ old('create_account') ? 'block' : 'none' }};">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="TenDangNhap" class="form-label">Tên đăng nhập *</label>
                                <input type="text" class="form-control @error('TenDangNhap') is-invalid @enderror" 
                                       id="TenDangNhap" name="TenDangNhap" value="{{ old('TenDangNhap') }}">
                                @error('TenDangNhap')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="MatKhau" class="form-label">Mật khẩu *</label>
                                <input type="password" class="form-control @error('MatKhau') is-invalid @enderror" 
                                       id="MatKhau" name="MatKhau">
                                @error('MatKhau')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Mật khẩu phải có ít nhất 6 ký tự</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary me-2">Hủy</a>
                    <button type="submit" class="btn btn-primary">Thêm khách hàng</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Hiển thị/ẩn phần tạo tài khoản
        $('#create_account').change(function() {
            if ($(this).is(':checked')) {
                $('#account_fields').slideDown();
                $('#TenDangNhap, #MatKhau').prop('required', true);
            } else {
                $('#account_fields').slideUp();
                $('#TenDangNhap, #MatKhau').prop('required', false);
            }
        });

        // Tự động tạo tên đăng nhập từ email
        $('#Email').blur(function() {
            if ($('#create_account').is(':checked') && !$('#TenDangNhap').val()) {
                var email = $(this).val();
                if (email) {
                    var username = email.split('@')[0];
                    $('#TenDangNhap').val(username);
                }
            }
        });
    });
</script>
@endpush