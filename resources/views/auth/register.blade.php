@extends('layouts.auth')

@section('title', 'Đăng ký - Hotel Manager')

@section('styles')
<style>
    /* Additional styles specific to register page */
    .password-hints {
        background: var(--light-gray);
        border-radius: 8px;
        padding: 1rem;
        margin-top: 0.5rem;
        font-size: 0.85rem;
    }
    
    .password-hints ul {
        margin-bottom: 0;
        padding-left: 1rem;
    }
    
    .password-hints li {
        margin-bottom: 0.3rem;
    }
    
    .password-hints .valid {
        color: var(--success);
    }
    
    .password-hints .invalid {
        color: var(--accent);
    }
</style>
@endsection

@section('content')
<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="auth-card">
                    <div class="auth-header">
                        <div class="auth-logo">
                            <div class="logo-icon">
                                <i class="fas fa-hotel"></i>
                            </div>
                            Hotel<span>Manager</span>
                        </div>
                        <h1 class="auth-title">Đăng Ký Tài Khoản</h1>
                        <p class="auth-subtitle">Tạo tài khoản mới để bắt đầu trải nghiệm</p>
                    </div>
                    
                    <div class="auth-body">
                        <form action="{{ route('register.post') }}" method="POST" id="registerForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label required-field" for="fullname">
                                            <i class="fas fa-user"></i> Họ và tên
                                        </label>
                                        <div class="position-relative">
                                            <i class="fas fa-user input-icon"></i>
                                            <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Nhập họ và tên đầy đủ" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label required-field" for="phone">
                                            <i class="fas fa-phone"></i> Số điện thoại
                                        </label>
                                        <div class="position-relative">
                                            <i class="fas fa-phone input-icon"></i>
                                            <input type="tel" class="form-control" id="phone" name="phone" placeholder="Nhập số điện thoại" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label required-field" for="email">
                                    <i class="fas fa-envelope"></i> Email
                                </label>
                                <div class="position-relative">
                                    <i class="fas fa-envelope input-icon"></i>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Nhập địa chỉ email" required>
                                </div>
                                <small class="form-text">Email sẽ được dùng để khôi phục mật khẩu</small>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="address">
                                    <i class="fas fa-map-marker-alt"></i> Địa chỉ
                                </label>
                                <div class="position-relative">
                                    <i class="fas fa-map-marker-alt input-icon"></i>
                                    <input type="text" class="form-control" id="address" name="address" placeholder="Nhập địa chỉ (không bắt buộc)">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label required-field" for="username">
                                    <i class="fas fa-user-circle"></i> Tên đăng nhập
                                </label>
                                <div class="position-relative">
                                    <i class="fas fa-user-circle input-icon"></i>
                                    <input type="text" class="form-control" id="username" name="username" placeholder="Chọn tên đăng nhập" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label required-field" for="password">
                                    <i class="fas fa-lock"></i> Mật khẩu
                                </label>
                                <div class="position-relative">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Tạo mật khẩu mạnh" required>
                                </div>
                                <div class="password-strength mt-2">
                                    <div class="password-strength-bar" id="passwordStrengthBar"></div>
                                </div>
                                <small class="form-text" id="passwordStrengthText">Mật khẩu chưa được nhập</small>
                                
                                <div class="password-hints mt-2">
                                    <strong>Gợi ý mật khẩu mạnh:</strong>
                                    <ul>
                                        <li id="lengthHint" class="invalid">Ít nhất 8 ký tự</li>
                                        <li id="lowercaseHint" class="invalid">Chứa chữ thường</li>
                                        <li id="uppercaseHint" class="invalid">Chứa chữ hoa</li>
                                        <li id="numberHint" class="invalid">Chứa số</li>
                                        <li id="specialHint" class="invalid">Chứa ký tự đặc biệt</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label required-field" for="password_confirmation">
                                    <i class="fas fa-lock"></i> Xác nhận mật khẩu
                                </label>
                                <div class="position-relative">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Nhập lại mật khẩu" required>
                                </div>
                            </div>
                            
                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" id="agreeTerms" name="agreeTerms" required>
                                <label class="form-check-label required-field" for="agreeTerms">Tôi đồng ý với <a href="#" class="text-decoration-none">điều khoản dịch vụ</a></label>
                            </div>
                            
                            <button type="submit" class="btn btn-auth btn-register mb-3">
                                <i class="fas fa-user-plus me-2"></i> Đăng Ký
                            </button>
                            
                            <div class="auth-links">
                                <p>Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập ngay</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Enhanced password strength checker
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const strengthBar = document.getElementById('passwordStrengthBar');
        const strengthText = document.getElementById('passwordStrengthText');
        
        // Password requirement checks
        const hasMinLength = password.length >= 8;
        const hasLowercase = /[a-z]/.test(password);
        const hasUppercase = /[A-Z]/.test(password);
        const hasNumber = /\d/.test(password);
        const hasSpecial = /[^a-zA-Z\d]/.test(password);
        
        // Update hints
        document.getElementById('lengthHint').className = hasMinLength ? 'valid' : 'invalid';
        document.getElementById('lowercaseHint').className = hasLowercase ? 'valid' : 'invalid';
        document.getElementById('uppercaseHint').className = hasUppercase ? 'valid' : 'invalid';
        document.getElementById('numberHint').className = hasNumber ? 'valid' : 'invalid';
        document.getElementById('specialHint').className = hasSpecial ? 'valid' : 'invalid';
        
        // Calculate strength score
        let strength = 0;
        if (hasMinLength) strength += 20;
        if (hasLowercase) strength += 20;
        if (hasUppercase) strength += 20;
        if (hasNumber) strength += 20;
        if (hasSpecial) strength += 20;
        
        // Update strength bar
        strengthBar.style.width = strength + '%';
        
        // Set colors and text based on strength
        if (strength < 40) {
            strengthBar.style.background = 'linear-gradient(135deg, #e74c3c, #c0392b)';
            strengthText.textContent = "Mật khẩu yếu";
            strengthText.style.color = '#e74c3c';
        } else if (strength < 80) {
            strengthBar.style.background = 'linear-gradient(135deg, #f39c12, #e67e22)';
            strengthText.textContent = "Mật khẩu trung bình";
            strengthText.style.color = '#f39c12';
        } else {
            strengthBar.style.background = 'linear-gradient(135deg, #2ecc71, #27ae60)';
            strengthText.textContent = "Mật khẩu mạnh";
            strengthText.style.color = '#2ecc71';
        }
        
        if (password.length === 0) {
            strengthBar.style.width = '0%';
            strengthText.textContent = "Mật khẩu chưa được nhập";
            strengthText.style.color = '#6c757d';
        }
    });
    
    // Password confirmation check
    document.getElementById('password_confirmation').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirmPassword = this.value;
        
        if (confirmPassword && password !== confirmPassword) {
            this.setCustomValidity('Mật khẩu xác nhận không khớp');
            this.style.borderColor = '#e74c3c';
        } else {
            this.setCustomValidity('');
            this.style.borderColor = password ? '#2ecc71' : '#e9ecef';
        }
    });
    
    // Form submission validation
    document.getElementById('registerForm').addEventListener('submit', function(event) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password_confirmation').value;
        
        if (password !== confirmPassword) {
            event.preventDefault();
            alert('Mật khẩu xác nhận không khớp. Vui lòng kiểm tra lại.');
            return false;
        }
        
        // Add loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Đang xử lý...';
        submitBtn.disabled = true;
    });
</script>
@endsection