@extends('layouts.auth')

@section('title', 'Thêm phòng mới - Hệ thống quản lý khách sạn')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Thêm phòng mới</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.rooms.index') }}">Quản lý phòng</a></li>
        <li class="breadcrumb-item active">Thêm phòng mới</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Thông tin phòng
        </div>
        <div class="card-body">
            {{-- thêm enctype để upload file --}}
            <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="MaPhong" class="form-label">Mã phòng <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('MaPhong') is-invalid @enderror" 
                               id="MaPhong" name="MaPhong" value="{{ old('MaPhong') }}" required>
                        @error('MaPhong')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="LoaiPhong" class="form-label">Loại phòng <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('LoaiPhong') is-invalid @enderror" 
                               id="LoaiPhong" name="LoaiPhong" value="{{ old('LoaiPhong') }}" required>
                        @error('LoaiPhong')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Gia" class="form-label">Giá (VND) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('Gia') is-invalid @enderror" 
                               id="Gia" name="Gia" value="{{ old('Gia') }}" min="0" required>
                        @error('Gia')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="TrangThai" class="form-label">Tình trạng <span class="text-danger">*</span></label>
                        <select class="form-select @error('TrangThai') is-invalid @enderror" 
                                id="TrangThai" name="TrangThai" required>
                            <option value="">-- Chọn tình trạng --</option>
                            <option value="Trong" {{ old('TrangThai') == 'Trong' ? 'selected' : '' }}>Trống</option>
                            <option value="DaDat" {{ old('TrangThai') == 'DaDat' ? 'selected' : '' }}>Đã đặt</option>
                            <option value="DangSuDung" {{ old('TrangThai') == 'DangSuDung' ? 'selected' : '' }}>Đang sử dụng</option>
                            <option value="BaoTri" {{ old('TrangThai') == 'BaoTri' ? 'selected' : '' }}>Bảo trì</option>
                        </select>
                        @error('TrangThai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- input upload ảnh --}}
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="AnhPhong" class="form-label">Ảnh phòng</label>
                        <input type="file" class="form-control @error('AnhPhong') is-invalid @enderror" 
                               id="AnhPhong" name="AnhPhong" accept="image/*">
                        @error('AnhPhong')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Quay lại
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Lưu phòng
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
