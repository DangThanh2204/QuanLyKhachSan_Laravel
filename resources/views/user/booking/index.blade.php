@extends('layouts.app')

@section('title', 'Đặt phòng - Hotel Manager')

@section('content')
<div class="booking-container">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-bed me-2"></i>Đặt phòng</h1>
            <p>Tìm và đặt phòng phù hợp với nhu cầu của bạn</p>
        </div>

        <div class="search-section glass-card">
            <form action="{{ route('user.booking.search') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Ngày đến</label>
                        <input type="date" class="form-control" name="ngay_den" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Ngày đi</label>
                        <input type="date" class="form-control" name="ngay_di" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Loại phòng</label>
                        <select class="form-select" name="loai_phong">
                            <option value="">Tất cả</option>
                            <option value="Standard">Standard</option>
                            <option value="Deluxe">Deluxe</option>
                            <option value="Suite">Suite</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i>Tìm phòng
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="{{ asset('css/user/booking.css') }}" rel="stylesheet">
@endpush