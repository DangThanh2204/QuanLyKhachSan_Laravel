@extends('layouts.profile')

@section('title', 'Đổi mật khẩu - Hệ thống quản lý khách sạn')

@section('content')
<!-- Floating background elements -->
<div class="floating-bg floating-bg-1"></div>
<div class="floating-bg floating-bg-2"></div>

<main class="change-password-container">
    <div class="container-fluid px-4">
        <div class="page-header">
            <h1><i class="fas fa-key me-2"></i>Đổi mật khẩu</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('profile.show') }}">Hồ sơ cá nhân</a></li>
                    <li class="breadcrumb-item active">Đổi mật khẩu</li>
                </ol>
            </nav>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-6">
                <div class="password-card glass-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-lock me-2"></i>Thay đổi mật khẩu</h5>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('profile.change-password') }}" method="POST" id="changePasswordForm">
                            @csrf
                            
                            <div class="row mb-4">
                                <div class="col-12">
                                    <label for="current_password" class="form-label">
                                        <i class="fas fa-lock me-2"></i>Mật khẩu hiện tại <span class="text-danger">*</span>
                                    </label>
                                    <div class="password-input-group">
                                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                               id="current_password" name="current_password" required
                                               placeholder="Nhập mật khẩu hiện tại">
                                        <button type="button" class="toggle-password" data-target="current_password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        @error('current_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label for="new_password" class="form-label">
                                        <i class="fas fa-key me-2"></i>Mật khẩu mới <span class="text-danger">*</span>
                                    </label>
                                    <div class="password-input-group">
                                        <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                                               id="new_password" name="new_password" required
                                               placeholder="Nhập mật khẩu mới">
                                        <button type="button" class="toggle-password" data-target="new_password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        @error('new_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Password Strength Meter -->
                                    <div class="password-strength">
                                        <div class="strength-meter">
                                            <div class="strength-fill" id="strengthFill"></div>
                                        </div>
                                        <div class="strength-text" id="strengthText">Độ mạnh mật khẩu</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="new_password_confirmation" class="form-label">
                                        <i class="fas fa-key me-2"></i>Xác nhận mật khẩu mới <span class="text-danger">*</span>
                                    </label>
                                    <div class="password-input-group">
                                        <input type="password" class="form-control" 
                                               id="new_password_confirmation" name="new_password_confirmation" required
                                               placeholder="Xác nhận mật khẩu mới">
                                        <button type="button" class="toggle-password" data-target="new_password_confirmation">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div id="passwordMatch" class="mt-2"></div>
                                </div>
                            </div>

                            <!-- Password Requirements -->
                            <div class="password-requirements">
                                <h6 class="mb-3"><i class="fas fa-list-check me-2"></i>Yêu cầu mật khẩu</h6>
                                <div class="requirement-item invalid" id="reqLength">
                                    <i class="fas fa-circle"></i>
                                    <span>Ít nhất 8 ký tự</span>
                                </div>
                                <div class="requirement-item invalid" id="reqUppercase">
                                    <i class="fas fa-circle"></i>
                                    <span>Chứa chữ hoa (A-Z)</span>
                                </div>
                                <div class="requirement-item invalid" id="reqLowercase">
                                    <i class="fas fa-circle"></i>
                                    <span>Chứa chữ thường (a-z)</span>
                                </div>
                                <div class="requirement-item invalid" id="reqNumber">
                                    <i class="fas fa-circle"></i>
                                    <span>Chứa số (0-9)</span>
                                </div>
                                <div class="requirement-item invalid" id="reqSpecial">
                                    <i class="fas fa-circle"></i>
                                    <span>Chứa ký tự đặc biệt (!@#$%^&*)</span>
                                </div>
                            </div>

                            <!-- Security Tips -->
                            <div class="security-tips">
                                <h6><i class="fas fa-shield-alt me-2"></i>Mẹo bảo mật</h6>
                                <ul>
                                    <li>Không sử dụng mật khẩu cũ đã từng sử dụng</li>
                                    <li>Kết hợp chữ, số và ký tự đặc biệt</li>
                                    <li>Tránh sử dụng thông tin cá nhân dễ đoán</li>
                                    <li>Đổi mật khẩu định kỳ 3-6 tháng</li>
                                </ul>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i> Quay lại
                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="fas fa-save me-2"></i> Đổi mật khẩu
                                </button>
                            </div>
                        </form>

                        <!-- Forgot Password Link -->
                        <div class="forgot-password-link">
                            <p class="text-muted mb-2">Quên mật khẩu?</p>
                            <a href="{{ route('password.request') }}" class="btn btn-outline-warning btn-sm">
                                <i class="fas fa-unlock-alt me-2"></i> Đặt lại mật khẩu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const passwordInput = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                icon.className = 'fas fa-eye';
            }
        });
    });

    // Password strength checker
    const newPassword = document.getElementById('new_password');
    const strengthFill = document.getElementById('strengthFill');
    const strengthText = document.getElementById('strengthText');
    const confirmPassword = document.getElementById('new_password_confirmation');
    const passwordMatch = document.getElementById('passwordMatch');
    const submitBtn = document.getElementById('submitBtn');

    // Requirement elements
    const reqLength = document.getElementById('reqLength');
    const reqUppercase = document.getElementById('reqUppercase');
    const reqLowercase = document.getElementById('reqLowercase');
    const reqNumber = document.getElementById('reqNumber');
    const reqSpecial = document.getElementById('reqSpecial');

    function checkPasswordStrength(password) {
        let strength = 0;
        let requirements = {
            length: false,
            uppercase: false,
            lowercase: false,
            number: false,
            special: false
        };

        // Length requirement
        if (password.length >= 8) {
            strength += 20;
            requirements.length = true;
        }

        // Uppercase requirement
        if (/[A-Z]/.test(password)) {
            strength += 20;
            requirements.uppercase = true;
        }

        // Lowercase requirement
        if (/[a-z]/.test(password)) {
            strength += 20;
            requirements.lowercase = true;
        }

        // Number requirement
        if (/[0-9]/.test(password)) {
            strength += 20;
            requirements.number = true;
        }

        // Special character requirement
        if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) {
            strength += 20;
            requirements.special = true;
        }

        return { strength, requirements };
    }

    function updateRequirementUI(requirements) {
        // Update requirement indicators
        reqLength.className = requirements.length ? 'requirement-item valid' : 'requirement-item invalid';
        reqUppercase.className = requirements.uppercase ? 'requirement-item valid' : 'requirement-item invalid';
        reqLowercase.className = requirements.lowercase ? 'requirement-item valid' : 'requirement-item invalid';
        reqNumber.className = requirements.number ? 'requirement-item valid' : 'requirement-item invalid';
        reqSpecial.className = requirements.special ? 'requirement-item valid' : 'requirement-item invalid';

        // Update icons
        reqLength.querySelector('i').className = requirements.length ? 'fas fa-check-circle' : 'fas fa-circle';
        reqUppercase.querySelector('i').className = requirements.uppercase ? 'fas fa-check-circle' : 'fas fa-circle';
        reqLowercase.querySelector('i').className = requirements.lowercase ? 'fas fa-check-circle' : 'fas fa-circle';
        reqNumber.querySelector('i').className = requirements.number ? 'fas fa-check-circle' : 'fas fa-circle';
        reqSpecial.querySelector('i').className = requirements.special ? 'fas fa-check-circle' : 'fas fa-circle';
    }

    function updateStrengthMeter(strength) {
        strengthFill.className = 'strength-fill';
        
        if (strength <= 40) {
            strengthFill.classList.add('weak');
            strengthText.textContent = 'Mật khẩu yếu';
            strengthText.style.color = 'var(--danger)';
        } else if (strength <= 80) {
            strengthFill.classList.add('fair');
            strengthText.textContent = 'Mật khẩu trung bình';
            strengthText.style.color = 'var(--warning)';
        } else {
            strengthFill.classList.add('strong');
            strengthText.textContent = 'Mật khẩu mạnh';
            strengthText.style.color = 'var(--success)';
        }
    }

    newPassword.addEventListener('input', function() {
        const password = this.value;
        const { strength, requirements } = checkPasswordStrength(password);
        
        updateStrengthMeter(strength);
        updateRequirementUI(requirements);
        checkPasswordMatch();
    });

    confirmPassword.addEventListener('input', checkPasswordMatch);

    function checkPasswordMatch() {
        const password = newPassword.value;
        const confirm = confirmPassword.value;
        
        if (confirm === '') {
            passwordMatch.innerHTML = '';
            return;
        }
        
        if (password === confirm) {
            passwordMatch.innerHTML = '<i class="fas fa-check-circle text-success me-1"></i> Mật khẩu khớp';
            passwordMatch.className = 'mt-2 text-success';
        } else {
            passwordMatch.innerHTML = '<i class="fas fa-times-circle text-danger me-1"></i> Mật khẩu không khớp';
            passwordMatch.className = 'mt-2 text-danger';
        }
    }

    // Form submission validation
    document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
        const password = newPassword.value;
        const confirm = confirmPassword.value;
        
        if (password !== confirm) {
            e.preventDefault();
            alert('Mật khẩu xác nhận không khớp!');
            return;
        }
        
        if (password.length < 6) {
            e.preventDefault();
            alert('Mật khẩu phải có ít nhất 6 ký tự!');
            return;
        }
    });
});
</script>
@endpush