@extends('layouts.app')

@section('title', 'Trang chủ - Hệ thống quản lý khách sạn')

@section('content')
{{-- Hero Banner với Search --}}
    <div class="hero-banner">
        <div class="hero-overlay">
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title">Khách sạn sang trọng cho trải nghiệm tuyệt vời</h1>
                    <p class="hero-subtitle">Tận hưởng dịch vụ đẳng cấp với hệ thống phòng hiện đại và tiện nghi</p>  
                </div>
            </div>
        </div>
    </div>
    {{-- Search Box Section --}}
    @include('home.partials.search-box')
	
    {{-- Rooms Section --}}
    @include('home.partials.rooms')

    {{-- Stats Section --}}
    @include('home.partials.stats')

    {{-- Services Section --}}
    @include('home.partials.services')

    {{-- Testimonials Section --}}
    @include('home.partials.testimonials')
@endsection