

@section('title', 'Kết quả tìm kiếm phòng')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Kết quả tìm kiếm</h2>
            
            @if($rooms->count() > 0)
                <p>Tìm thấy {{ $rooms->count() }} phòng phù hợp</p>
                
                <div class="row">
                    @foreach($rooms as $room)
                    <div class="col-md-4 mb-4">
                        <div class="card room-card h-100">
                            <div class="room-image">
                                @if($room->AnhPhong)
                                    <img src="{{ asset('storage/' . $room->AnhPhong) }}" class="card-img-top" alt="{{ $room->LoaiPhong }}">
                                @else
                                    <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Image">
                                @endif
                                <div class="room-price">
                                    {{ number_format($room->Gia, 0, ',', '.') }}<small>đ/đêm</small>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $room->LoaiPhong }}</h5>
                                <p class="card-text">Trạng thái: {{ $room->TrangThai }}</p>
                                <p class="card-text">Giá: {{ number_format($room->Gia, 0, ',', '.') }} VNĐ/đêm</p>
                            {{--<a href="{{ route('rooms.book', ['room' => $room->MaPhong, 'checkin' => $checkin, 'checkout' => $checkout]) }}" class="btn btn-primary">Đặt phòng</a>--}}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">
                    Không tìm thấy phòng nào phù hợp với tiêu chí tìm kiếm của bạn.
                </div>
                <a href="{{ route('home') }}" class="btn btn-secondary">Quay lại trang chủ</a>
            @endif
        </div>
    </div>
</div>
