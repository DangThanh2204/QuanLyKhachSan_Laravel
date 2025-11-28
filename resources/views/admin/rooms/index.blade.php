@extends('layouts.admin')

@section('title', 'Quản lý phòng')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h1><i class="fas fa-bed me-2"></i>Quản lý phòng</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                <li class="breadcrumb-item active">Quản lý phòng</li>
            </ol>
        </nav>
    </div>

    <div class="admin-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-table me-1"></i>
                    Danh sách phòng
                </div>
                <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Thêm phòng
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
                <table class="table table-hover" id="roomsTable">
                    <thead>
                        <tr>
                            <th>Mã phòng</th>
                            <th>Loại phòng</th>
                            <th>Giá (VND)</th>
                            <th>Tình trạng</th>
                            <th>Ảnh phòng</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rooms as $room)
                        <tr>
                            <td>{{ $room->MaPhong }}</td>
                            <td>{{ $room->LoaiPhong }}</td>
                            <td>{{ number_format($room->Gia, 0, ',', '.') }}</td>
                            
                            <td>
                                @if($room->TrangThai == 'Trong')
                                    <span class='badge bg-success'>Trống</span>
                                @elseif($room->TrangThai == 'DaDat')
                                    <span class='badge bg-warning text-dark'>Đã đặt</span>
                                @elseif($room->TrangThai == 'DangSuDung')
                                    <span class='badge bg-info'>Đang sử dụng</span>
                                @else
                                    <span class='badge bg-danger'>Bảo trì</span>
                                @endif
                            </td>
                            
                            <td>
                                @if($room->AnhPhong)
                                    <img src="{{ Storage::disk('public')->exists($room->AnhPhong) ? asset('storage/' . $room->AnhPhong) : 'https://placehold.co/80x60/3498db/white?text=' . $room->MaPhong }}" 
                                         alt="Ảnh phòng" class="room-image">
                                @else
                                    <img src="https://placehold.co/80x60/3498db/white?text={{ $room->MaPhong }}" 
                                         alt="Ảnh phòng" class="room-image">
                                @endif
                            </td>
                            
                            <td class='action-buttons'>
                                <a href="{{ route('admin.rooms.edit', $room->MaPhong) }}" class='btn btn-sm btn-warning'>
                                    <i class='fas fa-edit'></i> Sửa
                                </a>
                                <form action="{{ route('admin.rooms.destroy', $room->MaPhong) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class='btn btn-sm btn-danger' onclick="return confirm('Bạn có chắc chắn muốn xóa phòng này?')">
                                        <i class='fas fa-trash'></i> Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan='6' class='text-center'>Không có dữ liệu phòng</td>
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
        $('#roomsTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json'
            },
            pageLength: 5,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'Tất cả']],
            columnDefs: [
                { orderable: false, targets: [4, 5] } // Tắt sắp xếp cho cột ảnh và thao tác
            ]
        });
    });
</script>
@endpush