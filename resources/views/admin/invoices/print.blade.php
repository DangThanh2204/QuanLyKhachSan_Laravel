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
            line-height: 1.4;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .hotel-name {
            font-size: 24px;
            font-weight: bold;
            color: #2c5aa0;
        }
        .invoice-title {
            font-size: 20px;
            margin: 10px 0;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-weight: bold;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f8f9fa;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
            .invoice-container { border: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <div class="hotel-name">KHÁCH SẠN LUXURY</div>
            <div>Địa chỉ: 123 Đường ABC, Quận 1, TP.HCM</div>
            <div>Điện thoại: (028) 1234 5678 - Email: info@luxuryhotel.com</div>
            <div class="invoice-title">HÓA ĐƠN THANH TOÁN</div>
            <div>Mã hóa đơn: <strong>{{ $invoice->MaHoaDon }}</strong></div>
        </div>

        <!-- Thông tin khách hàng và thanh toán -->
        <div class="row" style="display: flex; margin-bottom: 20px;">
            <div class="col" style="flex: 1;">
                <div class="section">
                    <div class="section-title">Thông tin khách hàng</div>
                    <div><strong>Mã KH:</strong> {{ $invoice->khachHang->MaKhachHang }}</div>
                    <div><strong>Họ tên:</strong> {{ $invoice->khachHang->HoTen }}</div>
                    <div><strong>Số ĐT:</strong> {{ $invoice->khachHang->SoDienThoai }}</div>
                    <div><strong>Email:</strong> {{ $invoice->khachHang->Email }}</div>
                </div>
            </div>
            <div class="col" style="flex: 1;">
                <div class="section">
                    <div class="section-title">Thông tin thanh toán</div>
                    <div><strong>Mã thanh toán:</strong> {{ $invoice->thanhToan->MaThanhToan }}</div>
                    <div><strong>Phương thức:</strong> 
                        @if($invoice->thanhToan->PhuongThuc == 'TienMat')
                            Tiền mặt
                        @elseif($invoice->thanhToan->PhuongThuc == 'The')
                            Thẻ
                        @else
                            Ví điện tử
                        @endif
                    </div>
                    <div><strong>Ngày thanh toán:</strong> {{ date('d/m/Y H:i', strtotime($invoice->thanhToan->NgayThanhToan)) }}</div>
                </div>
            </div>
        </div>

        <!-- Chi tiết đặt phòng -->
        <div class="section">
            <div class="section-title">Chi tiết đặt phòng</div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã đặt phòng</th>
                        <th>Phòng</th>
                        <th>Ngày đến</th>
                        <th>Ngày đi</th>
                        <th>Số ngày</th>
                        <th class="text-right">Giá phòng</th>
                        <th class="text-right">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $datPhong = $invoice->thanhToan->datPhong;
                        $soNgay = \Carbon\Carbon::parse($datPhong->NgayDen)->diffInDays($datPhong->NgayDi);
                        $tienPhong = $datPhong->phong->Gia * $soNgay;
                    @endphp
                    <tr>
                        <td>{{ $datPhong->MaDatPhong }}</td>
                        <td>{{ $datPhong->phong->TenPhong }} ({{ $datPhong->phong->MaPhong }})</td>
                        <td>{{ date('d/m/Y', strtotime($datPhong->NgayDen)) }}</td>
                        <td>{{ date('d/m/Y', strtotime($datPhong->NgayDi)) }}</td>
                        <td>{{ $soNgay }} ngày</td>
                        <td class="text-right">{{ number_format($datPhong->phong->Gia) }} VNĐ</td>
                        <td class="text-right">{{ number_format($tienPhong) }} VNĐ</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Dịch vụ sử dụng -->
        @if($datPhong->datDichVu->count() > 0)
        <div class="section">
            <div class="section-title">Dịch vụ sử dụng</div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Tên dịch vụ</th>
                        <th>Số lượng</th>
                        <th class="text-right">Đơn giá</th>
                        <th class="text-right">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($datPhong->datDichVu as $dichVu)
                    <tr>
                        <td>{{ $dichVu->dichVu->TenDichVu }}</td>
                        <td>{{ $dichVu->SoLuong }}</td>
                        <td class="text-right">{{ number_format($dichVu->dichVu->Gia) }} VNĐ</td>
                        <td class="text-right">{{ number_format($dichVu->TongTien) }} VNĐ</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Tổng hợp thanh toán -->
        <div class="total-section">
            <table style="width: 100%;">
                <tr>
                    <td><strong>Tiền phòng:</strong></td>
                    <td class="text-right">{{ number_format($tienPhong) }} VNĐ</td>
                </tr>
                <tr>
                    <td><strong>Tiền dịch vụ:</strong></td>
                    <td class="text-right">{{ number_format($datPhong->datDichVu->sum('TongTien')) }} VNĐ</td>
                </tr>
                <tr>
                    <td><strong>Tổng cộng:</strong></td>
                    <td class="text-right"><strong style="font-size: 18px;">{{ number_format($invoice->TongTien) }} VNĐ</strong></td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div style="margin-bottom: 40px;">
                <div>Ngày xuất hóa đơn: {{ date('d/m/Y', strtotime($invoice->NgayXuat)) }}</div>
            </div>
            <div style="display: flex; justify-content: space-around;">
                <div style="text-align: center;">
                    <div>Người lập hóa đơn</div>
                    <div style="margin-top: 50px; font-style: italic;">(Ký, ghi rõ họ tên)</div>
                </div>
                <div style="text-align: center;">
                    <div>Khách hàng</div>
                    <div style="margin-top: 50px; font-style: italic;">(Ký, ghi rõ họ tên)</div>
                </div>
            </div>
        </div>

        <!-- Nút in (chỉ hiển thị khi xem trên web) -->
        <div class="no-print" style="text-align: center; margin-top: 20px;">
            <button onclick="window.print()" class="btn btn-primary">In hóa đơn</button>
            <button onclick="window.close()" class="btn btn-secondary">Đóng</button>
        </div>
    </div>

    <script>
        // Tự động in khi trang load (tùy chọn)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>