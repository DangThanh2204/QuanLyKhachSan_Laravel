@extends('layouts.admin')

@section('title', 'Chi tiết dịch vụ')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-info-circle me-2"></i>Chi tiết dịch vụ</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Dịch vụ</a></li>
                <li class="breadcrumb-item active">Chi tiết</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="admin-card">
                <div class="card-header">
                    <h5 class="mb-0">Thông tin dịch vụ</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th>Hình ảnh:</th>
                            <td>
                                @if($service->HinhAnh)
                                    <img src="{{ $service->getHinhAnhUrl() }}" alt="{{ $service->TenDichVu }}" 
                                         class="img-thumbnail" style="max-height: 150px;">
                                @else
                                    <span class="text-muted">Không có ảnh</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Mã DV:</th>
                            <td>{{ $service->MaDichVu }}</td>
                        </tr>
                        <tr>
                            <th>Tên dịch vụ:</th>
                            <td>{{ $service->TenDichVu }}</td>
                        </tr>
                        <tr>
                            <th>Giá:</th>
                            <td>{{ number_format($service->Gia) }} VNĐ</td>
                        </tr>
                        <tr>
                            <th>Trạng thái:</th>
                            <td>
                                @if($service->TrangThai == 'KhaDung')
                                    <span class="badge bg-success">Khả dụng</span>
                                @else
                                    <span class="badge bg-danger">Không khả dụng</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Mô tả:</th>
                            <td>{{ $service->MoTa ?? 'Không có mô tả' }}</td>
                        </tr>
                        <tr>
                            <th>Số lần sử dụng:</th>
                            <td>{{ $service->datDichVu->count() }}</td>
                        </tr>
                    </table>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-warning btn-sm me-2">
                            <i class="fas fa-edit me-1"></i> Sửa
                        </a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" 
                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa dịch vụ này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash me-1"></i> Xóa
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="admin-card">
                <div class="card-header">
                    <h5 class="mb-0">Lịch sử sử dụng dịch vụ</h5>
                </div>
                <div class="card-body">
                    @if($service->datDichVu->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Mã đặt phòng</th>
                                    <th>Khách hàng</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                    <th>Ngày sử dụng</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($service->datDichVu as $bookingService)
                                <tr>
                                    <td>{{ $bookingService->MaDatPhong }}</td>
                                    <td>{{ $bookingService->datPhong->khachHang->HoTen ?? 'N/A' }}</td>
                                    <td>{{ $bookingService->SoLuong }}</td>
                                    <td>{{ number_format($bookingService->TongTien) }} VNĐ</td>
                                    <td>{{ $bookingService->datPhong->NgayDat ?? 'N/A' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-muted">Chưa có lịch sử sử dụng dịch vụ.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection