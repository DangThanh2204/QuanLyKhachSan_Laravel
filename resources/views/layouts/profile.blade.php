@extends('layouts.app')

@section('title', 'Hồ sơ cá nhân - Hotel Manager')
@vite(['resources/css/profile.css','resources/js/profile.js'])
@section('content')
@php
    $user = Auth::user(); // lấy user hiện tại
@endphp

<div class="page-header mb-4">
    <h1><i class="fas fa-user me-2"></i> Hồ sơ cá nhân</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item active">Hồ sơ cá nhân</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-4">
        {{-- Card thông tin --}}
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <i class="fas fa-user-circle fa-5x text-primary mb-3"></i>
                <h4>{{ $user?->TenDangNhap ?? 'Chưa có tên' }}</h4>
                <p class="text-muted">{{ $user?->Email ?? 'Chưa có email' }}</p>
                <span class="badge bg-info">{{ $user?->VaiTro ?? 'Chưa có vai trò' }}</span>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        {{-- Card chi tiết --}}
        <div class="card shadow-sm">
            <div class="card-header">Thông tin chi tiết</div>
            <div class="card-body">
                <p><strong>Mã tài khoản:</strong> {{ $user?->MaTaiKhoan ?? '-' }}</p>
                <p><strong>Email:</strong> {{ $user?->Email ?? '-' }}</p>
                <p><strong>Vai trò:</strong> {{ $user?->VaiTro ?? '-' }}</p>
                <p><strong>Ngày tạo:</strong> {{ $user?->NgayTao?->format('d/m/Y H:i') ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
