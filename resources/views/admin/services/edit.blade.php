@extends('layouts.admin')

@section('title', 'Sửa thông tin dịch vụ')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-edit me-2"></i>Sửa thông tin dịch vụ</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Dịch vụ</a></li>
                <li class="breadcrumb-item active">Sửa thông tin</li>
            </ol>
        </nav>
    </div>

    <div class="admin-card">
        <div class="card-header">
            <h5 class="mb-0">Thông tin dịch vụ</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="TenDichVu" class="form-label">Tên dịch vụ *</label>
                            <input type="text" class="form-control @error('TenDichVu') is-invalid @enderror" 
                                   id="TenDichVu" name="TenDichVu" value="{{ old('TenDichVu', $service->TenDichVu) }}" required
                                   placeholder="Nhập tên dịch vụ">
                            @error('TenDichVu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="Gia" class="form-label">Giá (VNĐ) *</label>
                            <input type="number" class="form-control @error('Gia') is-invalid @enderror" 
                                   id="Gia" name="Gia" value="{{ old('Gia', $service->Gia) }}" required min="0" step="1000"
                                   placeholder="Nhập giá dịch vụ">
                            @error('Gia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="TrangThai" class="form-label">Trạng thái *</label>
                            <select class="form-control @error('TrangThai') is-invalid @enderror" 
                                    id="TrangThai" name="TrangThai" required>
                                <option value="">-- Chọn trạng thái --</option>
                                <option value="KhaDung" {{ old('TrangThai', $service->TrangThai) == 'KhaDung' ? 'selected' : '' }}>Khả dụng</option>
                                <option value="KhongKhaDung" {{ old('TrangThai', $service->TrangThai) == 'KhongKhaDung' ? 'selected' : '' }}>Không khả dụng</option>
                            </select>
                            @error('TrangThai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="HinhAnh" class="form-label">Hình ảnh</label>
                            <input type="file" class="form-control @error('HinhAnh') is-invalid @enderror" 
                                   id="HinhAnh" name="HinhAnh" accept="image/*">
                            <div class="form-text">Định dạng: JPEG, PNG, JPG, GIF. Tối đa 2MB.</div>
                            @if($service->HinhAnh)
                                <div class="mt-2">
                                    <img src="{{ $service->getHinhAnhUrl() }}" alt="Hình ảnh dịch vụ" class="img-thumbnail" style="max-height: 100px;">
                                    <div class="form-text">Ảnh hiện tại</div>
                                </div>
                            @endif
                            @error('HinhAnh')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="form-group mb-3">
                            <label for="MoTa" class="form-label">Mô tả</label>
                            <textarea class="form-control @error('MoTa') is-invalid @enderror" 
                                      id="MoTa" name="MoTa" rows="3" 
                                      placeholder="Nhập mô tả dịch vụ">{{ old('MoTa', $service->MoTa) }}</textarea>
                            @error('MoTa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.services.index') }}" class="btn btn-secondary me-2">Hủy</a>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection