@extends('layouts.admin')

@section('title', 'Thêm đặt phòng mới')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Thêm đặt phòng mới</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Quản lý đặt phòng</a></li>
                    <li class="breadcrumb-item active">Thêm mới</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="admin-card">
    <div class="card-body">
        <form id="bookingForm" action="{{ route('admin.bookings.store') }}" method="POST">
            @csrf
            
            <!-- Bước 1: Thông tin khách hàng -->
            <div class="admin-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Bước 1: Thông tin khách hàng</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 position-relative">
                                <label for="SoDienThoai" class="form-label">Số điện thoại *</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="SoDienThoai" name="SoDienThoai" 
                                           placeholder="Nhập số điện thoại" required autocomplete="off">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                </div>
                                <div id="customer-suggestions" class="list-group mt-1" style="display: none;"></div>
                                <div class="form-text">Nhập số điện thoại để tìm kiếm khách hàng có sẵn</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="HoTen" class="form-label">Họ tên *</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="HoTen" name="HoTen" required>
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="Email" class="form-label">Email</label>
                                <div class="input-group">
                                    <input type="email" class="form-control" id="Email" name="Email" placeholder="email@example.com">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="DiaChi" class="form-label">Địa chỉ</label>
                                <textarea class="form-control" id="DiaChi" name="DiaChi" rows="2" placeholder="Địa chỉ khách hàng"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bước 2: Chọn thời gian và phòng -->
            <div class="admin-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Bước 2: Chọn thời gian và phòng</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="NgayDen" class="form-label">Ngày đến *</label>
                                <div class="input-group">
                                    <input type="date" class="form-control" id="NgayDen" name="NgayDen" required>
                                    <span class="input-group-text"><i class="fas fa-calendar-day"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="NgayDi" class="form-label">Ngày đi *</label>
                                <div class="input-group">
                                    <input type="date" class="form-control" id="NgayDi" name="NgayDi" required>
                                    <span class="input-group-text"><i class="fas fa-calendar-week"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="summary-card">
                                <div class="summary-item">
                                    <span class="summary-label">Số đêm:</span>
                                    <span class="summary-value"><span id="soDem">0</span> đêm</span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label">Tiền phòng:</span>
                                    <span class="summary-value"><span id="tienPhong">0</span> VNĐ</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Chọn phòng *</label>
                        
                        <!-- Loading state -->
                        <div id="room-loading" class="text-center my-4" style="display: none;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Đang tải danh sách phòng...</p>
                        </div>
                        
                        <!-- Room list container -->
                        <div id="room-list-container" style="display: none;">
                            <div class="room-list-header d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Danh sách phòng trống (<span id="room-count">0</span> phòng)</h6>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="showRoomDetails">
                                    <label class="form-check-label" for="showRoomDetails">
                                        Hiển thị chi tiết
                                    </label>
                                </div>
                            </div>
                            
                            <div id="room-list" class="row g-3" style="max-height: 500px; overflow-y: auto; padding: 10px;">
                                <!-- Danh sách phòng sẽ được thêm vào đây -->
                            </div>
                        </div>
                        
                        <!-- Initial message -->
                        <div id="room-message">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>Vui lòng chọn ngày đến và ngày đi để hiển thị danh sách phòng trống
                            </div>
                        </div>
                        
                        <input type="hidden" id="MaPhong" name="MaPhong" required>
                        
                        <!-- Selected room info -->
                        <div id="selected-room-info" class="mt-3" style="display: none;">
                            <div class="alert alert-success d-flex align-items-center">
                                <i class="fas fa-check-circle me-2 fs-5"></i>
                                <div>
                                    <strong>Đã chọn phòng:</strong> 
                                    <span id="selected-room-details"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bước 3: Dịch vụ đi kèm -->
            <div class="admin-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-concierge-bell me-2"></i>Bước 3: Dịch vụ đi kèm</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="form-label mb-3">Danh sách dịch vụ có sẵn</label>
                        
                        <!-- Service search -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="position-relative">
                                    <input type="text" class="form-control" id="serviceSearch" 
                                           placeholder="Tìm kiếm dịch vụ...">
                                    <div class="position-absolute top-50 end-0 translate-middle-y me-3">
                                        <i class="fas fa-search text-muted"></i>
                                    </div>
                                </div>
                                <div id="service-suggestions" class="list-group mt-1" style="display: none;"></div>
                            </div>
                        </div>

                        <!-- Available services grid -->
                        <div id="available-services" class="row g-3">
                            @foreach($services as $service)
                            <div class="col-md-6 col-lg-4 service-item" data-service-id="{{ $service->MaDichVu }}" 
                                 data-service-name="{{ $service->TenDichVu }}" data-service-price="{{ $service->Gia }}">
                                <div class="card service-card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-0">{{ $service->TenDichVu }}</h6>
                                            <span class="badge bg-primary service-price">
                                                {{ number_format($service->Gia) }} VNĐ
                                            </span>
                                        </div>
                                        <p class="card-text text-muted small mb-3">Mã: {{ $service->MaDichVu }}</p>
                                        <button type="button" class="btn btn-outline-primary btn-sm w-100 add-service">
                                            <i class="fas fa-plus me-1"></i> Thêm dịch vụ
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Selected services table -->
                    <div class="mt-4">
                        <h6 class="mb-3">Dịch vụ đã chọn</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered" id="serviceTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="40%">Dịch vụ</th>
                                        <th width="15%">Đơn giá</th>
                                        <th width="15%">Số lượng</th>
                                        <th width="20%">Thành tiền</th>
                                        <th width="10%">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="selected-services">
                                    <tr id="no-services-message">
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="fas fa-concierge-bell fa-2x mb-2 d-block"></i>
                                            Chưa có dịch vụ nào được chọn
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Tổng tiền dịch vụ:</strong></td>
                                        <td><strong id="totalService">0 VNĐ</strong></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                                        <td><strong id="totalAmount" class="summary-total">0 VNĐ</strong></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 text-end">
                <button type="submit" class="btn btn-primary btn-lg" id="submit-btn">
                    <i class="fas fa-save me-2"></i> Đặt phòng
                </button>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-arrow-left me-2"></i> Quay lại
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let selectedRoom = null;
    let selectedServices = {};
    let roomSearchTimeout = null;
    let isLoadingRooms = false;
    let lastRequest = null;

    // ===================== 🔹 TÌM KHÁCH HÀNG 🔹 =====================
    let searchTimeout = null;
    $('#SoDienThoai').on('input', function() {
        let phone = $(this).val().trim();
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            if (phone.length >= 10) {
                searchCustomer(phone);
            } else {
                $('#customer-suggestions').empty().hide();
            }
        }, 400);
    });

    function searchCustomer(phone) {
        $.ajax({
            url: '{{ route("admin.bookings.searchCustomer") }}',
            data: { phone },
            beforeSend() {
                $('#customer-suggestions').html('<div class="list-group-item text-muted">Đang tìm kiếm...</div>').show();
            },
            success(res) {
                let s = $('#customer-suggestions').empty();
                if (res.success) {
                    $('#HoTen').val(res.customer.HoTen);
                    $('#Email').val(res.customer.Email || '');
                    $('#DiaChi').val(res.customer.DiaChi || '');
                    s.append(`<div class="list-group-item text-success"><i class="fas fa-check-circle me-2"></i>Đã tìm thấy khách hàng: ${res.customer.HoTen}</div>`).fadeIn(150);
                    setTimeout(() => s.fadeOut(200), 2000);
                } else {
                    s.append(`<a href="#" class="list-group-item list-group-item-action" data-action="create-new">
                        <i class="fas fa-plus-circle text-success me-2"></i>Tạo mới khách hàng ${phone}
                    </a>`).fadeIn(150);
                }
            },
            error() {
                $('#customer-suggestions').html('<div class="list-group-item text-danger">Lỗi khi tìm khách hàng</div>').show();
            }
        });
    }

    $(document).on('click', '#customer-suggestions a', function(e) {
        e.preventDefault();
        if ($(this).data('action') === 'create-new') {
            $('#HoTen').val('').focus();
            $('#Email').val('');
            $('#DiaChi').val('');
        }
        $('#customer-suggestions').hide();
    });

    // ===================== 🔹 LOAD PHÒNG 🔹 =====================
    $('#NgayDen, #NgayDi').on('change', function() {
        clearTimeout(roomSearchTimeout);
        roomSearchTimeout = setTimeout(() => {
            loadAvailableRooms();
            calculateRoomCost();
        }, 500);
    });

    function loadAvailableRooms() {
        let ngayDen = $('#NgayDen').val();
        let ngayDi = $('#NgayDi').val();
        if (!ngayDen || !ngayDi || ngayDi <= ngayDen) {
            $('#room-list-container').hide();
            $('#room-message').html(`<div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>Vui lòng chọn ngày hợp lệ
            </div>`).fadeIn(200);
            resetCalculations();
            return;
        }

        if (isLoadingRooms) return; // Chặn load trùng
        isLoadingRooms = true;
        $('#room-loading').fadeIn(150);
        $('#room-message').fadeOut(100);
        $('#room-list-container').fadeOut(100);

        // Ghi lại request mới nhất
        lastRequest = { ngayDen, ngayDi };

        $.ajax({
            url: '{{ route("admin.bookings.availableRooms") }}',
            data: { NgayDen: ngayDen, NgayDi: ngayDi },
            success(res) {
                if (lastRequest.ngayDen !== ngayDen || lastRequest.ngayDi !== ngayDi) return;
                $('#room-loading').fadeOut(150);
                isLoadingRooms = false;

                if (res.length > 0) {
                    renderRooms(res);
                } else {
                    $('#room-list-container').hide();
                    $('#room-message').html(`<div class="alert alert-danger">
                        <i class="fas fa-times-circle me-2"></i>Không có phòng trống
                    </div>`).fadeIn(200);
                    resetCalculations();
                }
            },
            error() {
                $('#room-loading').fadeOut(150);
                isLoadingRooms = false;
                $('#room-message').html(`<div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>Lỗi khi tải phòng
                </div>`).fadeIn(200);
            }
        });
    }

    function renderRooms(rooms) {
    let html = rooms.map(r => {
        const img = r.AnhPhong ? '{{ asset("storage/") }}/' + r.AnhPhong : '{{ asset("images/default-room.jpg") }}';
        return `
            <div class="col-md-6 col-lg-4">
                <div class="card room-card h-100" data-room-id="${r.MaPhong}" data-price="${r.Gia}" data-room-type="${r.LoaiPhong}">
                    <div class="position-relative">
                        <img src="${img}" class="room-image-card" onerror="this.src='{{ asset('images/default-room.jpg') }}'">
                        <span class="badge bg-success room-badge">Còn trống</span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title">${r.LoaiPhong}</h6>

                        <!-- Chi tiết phòng -->
                        <div class="room-details" style="display: none;">
                            <p class="card-text room-features mb-2 small">
                                <i class="fas fa-bed me-1"></i> ${r.SoGiuong || 'N/A'} giường • 
                                <i class="fas fa-user me-1"></i> ${r.SoNguoiToiDa || 'N/A'} người
                            </p>
                            <p class="card-text small text-muted mb-2">Mã phòng: ${r.MaPhong}</p>
                        </div>

                        <p class="card-text room-price mb-2 mt-auto">${Number(r.Gia).toLocaleString()} VNĐ/đêm</p>
                        <button type="button" class="btn btn-outline-primary select-room w-100 mt-auto">
                            <i class="fas fa-check me-1"></i>Chọn phòng
                        </button>
                    </div>
                </div>
            </div>`;
    }).join('');

    $('#room-list').hide().html(html).fadeIn(200);
    $('#room-count').text(rooms.length);
    $('#room-list-container').fadeIn(200);
    $('#room-message').hide();

    toggleRoomDetails(); // <== thêm dòng này để sync với checkbox
}

// Hàm bật/tắt chi tiết phòng
function toggleRoomDetails() {
    if ($('#showRoomDetails').is(':checked')) {
        $('.room-details').slideDown(150);
    } else {
        $('.room-details').slideUp(150);
    }
}

// Gắn sự kiện cho checkbox
$('#showRoomDetails').on('change', toggleRoomDetails);


    // ===================== 🔹 CHỌN PHÒNG 🔹 =====================
    $(document).on('click', '.select-room', function() {
        $('.room-card').removeClass('selected border-primary');
        let card = $(this).closest('.room-card');
        card.addClass('selected border-primary');
        selectedRoom = {
            id: card.data('room-id'),
            price: card.data('price'),
            type: card.data('room-type')
        };
        $('#MaPhong').val(selectedRoom.id);
        $('#selected-room-details').text(`${selectedRoom.type} - ${selectedRoom.id} - ${Number(selectedRoom.price).toLocaleString()} VNĐ/đêm`);
        $('#selected-room-info').fadeIn(200);
        calculateRoomCost();
    });

    // ===================== 🔹 TÍNH TIỀN PHÒNG 🔹 =====================
    function calculateRoomCost() {
        let ngayDen = new Date($('#NgayDen').val());
        let ngayDi = new Date($('#NgayDi').val());
        if (selectedRoom && ngayDi > ngayDen) {
            let soDem = Math.ceil((ngayDi - ngayDen) / (1000 * 60 * 60 * 24));
            let tienPhong = soDem * selectedRoom.price;
            $('#soDem').text(soDem);
            $('#tienPhong').text(tienPhong.toLocaleString());
            calculateTotal();
        } else {
            $('#soDem').text('0');
            $('#tienPhong').text('0');
            calculateTotal();
        }
    }

    function resetCalculations() {
        selectedRoom = null;
        $('#MaPhong').val('');
        $('#selected-room-info').fadeOut(150);
        $('#soDem').text('0');
        $('#tienPhong').text('0');
        calculateTotal();
    }

    // ===================== 🔹 DỊCH VỤ 🔹 =====================
    $(document).on('click', '.add-service', function() {
        let item = $(this).closest('.service-item');
        let id = item.data('service-id');
        let name = item.data('service-name');
        let price = item.data('service-price');

        if (!selectedServices[id]) {
            selectedServices[id] = { name, price, quantity: 1 };
            updateServiceTable();
            $(this).text('Đã thêm').addClass('btn-success').prop('disabled', true);
        }
    });

    $(document).on('click', '.remove-service', function() {
        let id = $(this).closest('tr').data('service-id');
        delete selectedServices[id];
        updateServiceTable();
        $(`.service-item[data-service-id="${id}"] .add-service`)
            .removeClass('btn-success')
            .addClass('btn-outline-primary')
            .text('Thêm dịch vụ')
            .prop('disabled', false);
    });

    function updateServiceTable() {
        let tbody = $('#selected-services').empty();
        let totalService = 0;
        Object.entries(selectedServices).forEach(([id, s]) => {
            let total = s.price * s.quantity;
            totalService += total;
            tbody.append(`
                <tr data-service-id="${id}">
                    <td>${s.name}</td>
                    <td>${Number(s.price).toLocaleString()} VNĐ</td>
                    <td><input type="number" class="form-control form-control-sm service-quantity" value="${s.quantity}" min="1" max="99"></td>
                    <td class="service-total">${total.toLocaleString()} VNĐ</td>
                    <td><button type="button" class="btn btn-sm btn-danger remove-service"><i class="fas fa-trash"></i></button></td>
                </tr>
            `);
        });

        if (Object.keys(selectedServices).length === 0) {
            tbody.append(`<tr><td colspan="5" class="text-center text-muted py-4">
                <i class="fas fa-concierge-bell fa-2x mb-2 d-block"></i>Chưa có dịch vụ nào
            </td></tr>`);
        }

        calculateTotal();
    }

    $(document).on('input', '.service-quantity', function() {
        let id = $(this).closest('tr').data('service-id');
        let q = Math.max(1, Math.min(99, parseInt($(this).val()) || 1));
        selectedServices[id].quantity = q;
        updateServiceTable();
    });

    function calculateTotal() {
        let totalService = Object.values(selectedServices)
            .reduce((sum, s) => sum + s.price * s.quantity, 0);
        let tienPhong = parseFloat($('#tienPhong').text().replace(/,/g, '')) || 0;
        $('#totalService').text(totalService.toLocaleString() + ' VNĐ');
        $('#totalAmount').text((tienPhong + totalService).toLocaleString() + ' VNĐ');
    }

    // ===================== 🔹 KHỞI TẠO 🔹 =====================
    $('#NgayDen').val(new Date().toISOString().split('T')[0]);
    let tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    $('#NgayDi').val(tomorrow.toISOString().split('T')[0]);

    // Load phòng 1 lần duy nhất ban đầu
    loadAvailableRooms();
});
</script>
@endpush
