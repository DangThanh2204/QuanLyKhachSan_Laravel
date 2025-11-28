@extends('layouts.auth')

@section('title', 'Đăng nhập - Hotel Manager')

@section('content')
<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6 col-xl-5">
                <div class="auth-card">
                    <div class="auth-header">
                        <div class="auth-logo">
                            <div class="logo-icon">
                                <i class="fas fa-hotel"></i>
                            </div>
                            Hotel<span>Manager</span>
                        </div>
                        <h1 class="auth-title">Đăng Nhập</h1>
                        <p class="auth-subtitle">Chào mừng trở lại! Vui lòng đăng nhập để tiếp tục</p>
                    </div>
                    
                    <div class="auth-body">
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="form-label" for="login">
                                    <i class="fas fa-user"></i> Email hoặc Tên Đăng Nhập
                                </label>
                                <div class="position-relative">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" class="form-control" id="login" name="login" placeholder="Nhập Email hoặc Tên Đăng Nhập" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="password">
                                    <i class="fas fa-lock"></i> Mật khẩu
                                </label>
                                <div class="position-relative">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Nhập mật khẩu" required>
                                </div>
                            </div>
                            
                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                            </div>
                            
                            <button type="submit" class="btn btn-auth mb-3">
                                <i class="fas fa-sign-in-alt me-2"></i> Đăng Nhập
                            </button>
                            
                            <div class="auth-divider">
                                <span>Hoặc đăng nhập với</span>
                            </div>
                            
                            <div class="social-auth">
                                <button type="button" class="btn btn-social btn-google">
                                    <i class="fab fa-google me-2"></i> Google
                                </button>
                                <button type="button" class="btn btn-social btn-facebook">
                                    <i class="fab fa-facebook-f me-2"></i> Facebook
                                </button>
                            </div>
                            
                            <div class="auth-links">
                                <a href="#"><i class="fas fa-key me-1"></i> Quên mật khẩu?</a> • 
                                <a href="{{ route('register') }}"><i class="fas fa-user-plus me-1"></i> Đăng ký tài khoản mới</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection