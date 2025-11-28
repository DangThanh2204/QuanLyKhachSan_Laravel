<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa đơn #{{ $invoice->MaHoaDon }}</title>
    <style>
        body { 
            font-family: 'DejaVu Sans', sans-serif; 
            font-size: 14px;
            color: #000;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header { 
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { 
            padding: 8px; 
            border: 1px solid #ddd;
        }
        .table-dark th { background-color: #333; color: white; }
        .table-secondary { background-color: #f8f9fa; }
        .text-primary { color: #007bff; }
        .text-success { color: #28a745; }
        .text-danger { color: #dc3545; }
        .text-info { color: #17a2b8; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mt-4 { margin-top: 1.5rem; }
        .mt-5 { margin-top: 3rem; }
        .qrcode { 
            width: 100px; 
            height: 100px; 
            margin: 10px auto; 
            border: 1px solid #ddd;
            padding: 5px;
        }
    </style>
</head>
<body onload="window.print()">
    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <div class="row">
                <div class="col-6">
                    <h3>KHÁCH SẠN HOTEL MANAGER</h3>
                    <p>123 Đường ABC, Quận 1, TP.HCM</p>
                    <p>Điện thoại: 028 1234 5678</p>
                </div>
                <div class="col-6 text-end">
                    <h2 class="text-primary">HÓA ĐƠN THANH TOÁN</h2>
                    <p><strong>Mã hóa đơn:</strong> {{ $invoice->MaHoaDon }}</p>
                    <p><strong>Ngày xuất:</strong> {{ date('d/m/Y H:i', strtotime($invoice->NgayXuat)) }}</p>
                </div>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="row mb-4">
            <div class="col-6">
                <h5>Thông tin khách hàng</h5>
                <p><strong>Họ tên:</strong> {{ $booking->khachHang->HoTen }}</p>
                <p><strong>SĐT:</strong> {{ $booking->khachHang->SoDienThoai }}</p>
            </div>
            <div class="col-6">
                <h5>Thông tin đặt phòng</h5>
                <p><strong>Mã đặt:</strong> {{ $booking->MaDatPhong }}</p>
                <p><strong>Phòng:</strong> {{ $booking->phong->MaPhong }}</p>
            </div>
        </div>

        <!-- Invoice Details -->
        <table class="table">
            <thead class="table-dark">
                <tr>
                    <th>STT</th>
                    <th>Dịch vụ</th>
                    <th>Đơn giá</th>
                    <th>SL</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @php $stt = 1; $total = 0; @endphp
                
                <!-- Phòng -->
                <tr>
                    <td>{{ $stt++ }}</td>
                    <td>Phòng {{ $booking->phong->MaPhong }}</td>
                    <td>{{ number_format($booking->phong->Gia) }} VNĐ</td>
                    <td>{{ \Carbon\Carbon::parse($booking->NgayDen)->diffInDays($booking->NgayDi) }} đêm</td>
                    <td>{{ number_format($booking->phong->Gia * \Carbon\Carbon::parse($booking->NgayDen)->diffInDays($booking->NgayDi)) }} VNĐ</td>
                </tr>
                @php $total += $booking->phong->Gia * \Carbon\Carbon::parse($booking->NgayDen)->diffInDays($booking->NgayDi); @endphp

                <!-- Dịch vụ -->
                @foreach($booking->datDichVu as $service)
                <tr>
                    <td>{{ $stt++ }}</td>
                    <td>{{ $service->dichVu->TenDichVu }}</td>
                    <td>{{ number_format($service->dichVu->Gia) }} VNĐ</td>
                    <td>{{ $service->SoLuong }}</td>
                    <td>{{ number_format($service->TongTien) }} VNĐ</td>
                </tr>
                @php $total += $service->TongTien; @endphp
                @endforeach
            </tbody>
            <tfoot class="table-secondary">
                <tr>
                    <td colspan="4" class="text-end"><strong>Tổng cộng:</strong></td>
                    <td><strong>{{ number_format($total) }} VNĐ</strong></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end"><strong>Đã thanh toán:</strong></td>
                    <td><strong class="text-success">{{ number_format($invoice->TongTien) }} VNĐ</strong></td>
                </tr>
                @if($invoice->TongTien < $total)
                <tr>
                    <td colspan="4" class="text-end"><strong>Còn nợ:</strong></td>
                    <td><strong class="text-danger">{{ number_format($total - $invoice->TongTien) }} VNĐ</strong></td>
                </tr>
                @elseif($invoice->TongTien > $total)
                <tr>
                    <td colspan="4" class="text-end"><strong>Tiền thừa:</strong></td>
                    <td><strong class="text-info">{{ number_format($invoice->TongTien - $total) }} VNĐ</strong></td>
                </tr>
                @endif
            </tfoot>
        </table>

        <!-- Footer -->
        <div class="row mt-5">
            <div class="col-6">
                <p><strong>Phương thức:</strong> 
                    {{ $booking->thanhToan->PhuongThuc == 'TienMat' ? 'Tiền mặt' : 
                      ($booking->thanhToan->PhuongThuc == 'The' ? 'Thẻ' : 'Ví điện tử') }}
                </p>
                
                @if($booking->thanhToan->PhuongThuc == 'ViDienTu')
                <div class="mt-2">
                    <strong>QR Code thanh toán:</strong>
                    <div class="qrcode">
                        <!-- QR code sẽ được tạo bằng JavaScript -->
                        <div id="qrcode"></div>
                    </div>
                </div>
                @endif
            </div>
            <div class="col-6 text-end">
                <p><strong>Nhân viên thu ngân</strong></p>
                <p class="mt-4">(Ký và ghi rõ họ tên)</p>
            </div>
        </div>

        <div class="text-center mt-4">
            <p><em>Cảm ơn quý khách!</em></p>
        </div>
    </div>

    @if($booking->thanhToan->PhuongThuc == 'ViDienTu')
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <script>
        const paymentInfo = {
            maHoaDon: '{{ $invoice->MaHoaDon }}',
            soTien: {{ $invoice->TongTien }},
            ngayTao: '{{ $invoice->NgayXuat }}',
            khachHang: '{{ $booking->khachHang->HoTen }}'
        };
        
        const qrData = JSON.stringify(paymentInfo);
        
        QRCode.toCanvas(document.getElementById('qrcode'), qrData, {
            width: 90,
            height: 90,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    </script>
    @endif
</body>
</html>