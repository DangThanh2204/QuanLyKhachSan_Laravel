@extends('layouts.admin')

@section('content')
<h2>Chi tiết đặt phòng</h2>
<p>Mã đặt phòng: {{ $booking->MaDatPhong }}</p>
<p>Khách hàng: {{ $booking->MaKhachHang }}</p>
<p>Phòng: {{ $booking->MaPhong }}</p>
<p>Ngày nhận: {{ $booking->NgayDen }}</p>
<p>Ngày trả: {{ $booking->NgayDi }}</p>
@endsection
