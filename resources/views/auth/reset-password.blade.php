<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu - Hotel Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --primary-dark: #1a2530;
            --primary-light: #34495e;
            --secondary: #3498db;
            --secondary-dark: #2980b9;
            --secondary-light: #5dade2;
            --accent: #e74c3c;
            --accent-dark: #c0392b;
            --accent-light: #f1948a;
            --light: #ecf0f1;
            --light-gray: #f8f9fa;
            --dark: #2c3e50;
            --success: #2ecc71;
            --warning: #f39c12;
            --info: #17a2b8;
            
            --border-radius: 12px;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 15px 30px rgba(0, 0, 0, 0.15);
            --transition: all 0.3s ease;
        }

        .reset-password-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1564501049412-61c2a3083791?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            padding: 20px 0;
        }

        .reset-password-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .reset-password-header {
            background: linear-gradient(120deg, var(--primary), var(--primary-dark));
            padding: 2rem;
            text-align: center;
            color: white;
        }

        .reset-password-logo {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .reset-password-logo .logo-icon {
            background: var(--secondary);
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            transform: rotate(15deg);
        }

        .reset-password-logo span {
            color: var(--secondary);
        }

        .reset-password-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .reset-password-subtitle {
            opacity: 0.9;
            font-size: 1rem;
        }

        .reset-password-body {
            padding: 2.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-label {
            display: flex;
            align-items: center;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .form-label i {
            color: var(--secondary);
            margin-right: 0.5rem;
            width: 20px;
        }

        .form-control {
            padding: 0.8rem 1rem 0.8rem 2.5rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            transition: var(--transition);
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 38px;
            color: #777;
        }

        .btn-submit {
            background: linear-gradient(45deg, var(--success), #27ae60);
            border: none;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            transition: var(--transition);
            font-size: 1.1rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
        }

        .password-input-group {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
        }

        .password-strength {
            height: 5px;
            margin-top: 5px;
            border-radius: 3px;
            background: #eee;
            width: 100%;
        }
        
        .password-strength-bar {
            height: 100%;
            border-radius: 3px;
            transition: width 0.3s;
        }
        
        .form-text {
            font-size: 0.85rem;
            color: #6c757d;
        }

        @media (max-width: 768px) {
            .reset-password-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="reset-password-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="reset-password-card">
                        <div class="reset-password-header">
                            <div class="reset-password-logo">
                                <div class="logo-icon">
                                    <i class="fas fa-hotel"></i>
                                </div>
                                Hotel<span>Manager</span>
                            </div>
                            <h1 class="reset-password-title">Đặt Lại Mật Khẩu</h1>
                            <p class="reset-password-subtitle">Tạo mật khẩu mới cho tài khoản của bạn</p>
                        </div>
                        <div class="reset-password-body">
                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">
                                <input type="hidden" name="email" value="{{ $email }}">
                                
                                <div class="form-group">
                                    <label class="form-label" for="password">
                                        <i class="fas fa-lock"></i> Mật khẩu mới
                                    </label>
                                    <div class="position-relative password-input-group">
                                        <i class="fas fa-lock input-icon"></i>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                               id="password" name="password" required
                                               placeholder="Nhập mật khẩu mới">
                                        <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="password-strength mt-2">
                                        <div class="password-strength-bar" id="passwordStrengthBar"></div>
                                    </div>
                                    <small class="form-text" id="passwordStrengthText">Mật khẩu chưa được nhập</small>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label" for="password_confirmation">
                                        <i class="fas fa-lock"></i> Xác nhận mật khẩu
                                    </label>
                                    <div class="position-relative password-input-group">
                                        <i class="fas fa-lock input-icon"></i>
                                        <input type="password" class="form-control" 
                                               id="password_confirmation" name="password_confirmation" required
                                               placeholder="Xác nhận mật khẩu mới">
                                        <button type="button" class="toggle-password" onclick="togglePassword('password_confirmation')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-submit">
                                    <i class="fas fa-save me-2"></i> Đặt lại mật khẩu
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = input.parentNode.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }

        // Kiểm tra độ mạnh của mật khẩu
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrengthBar');
            const strengthText = document.getElementById('passwordStrengthText');
            
            let strength = 0;
            let tips = "";
            
            // Kiểm tra độ dài mật khẩu
            if (password.length < 6) {
                tips = "Mật khẩu quá ngắn";
            } else {
                strength += 20;
                
                // Kiểm tra chữ thường
                if (password.match(/[a-z]/)) {
                    strength += 20;
                } else {
                    tips = "Thêm chữ thường để tăng độ mạnh";
                }
                
                // Kiểm tra chữ hoa
                if (password.match(/[A-Z]/)) {
                    strength += 20;
                } else {
                    tips = "Thêm chữ hoa để tăng độ mạnh";
                }
                
                // Kiểm tra số
                if (password.match(/\d/)) {
                    strength += 20;
                } else {
                    tips = "Thêm số để tăng độ mạnh";
                }
                
                // Kiểm tra ký tự đặc biệt
                if (password.match(/[^a-zA-Z\d]/)) {
                    strength += 20;
                } else {
                    tips = "Thêm ký tự đặc biệt để tăng độ mạnh";
                }
            }
            
            // Cập nhật thanh độ mạnh
            strengthBar.style.width = strength + '%';
            
            // Đặt màu sắc dựa trên độ mạnh
            if (strength < 40) {
                strengthBar.style.backgroundColor = '#e74c3c';
                strengthText.textContent = tips || "Mật khẩu yếu";
                strengthText.style.color = '#e74c3c';
            } else if (strength < 80) {
                strengthBar.style.backgroundColor = '#f39c12';
                strengthText.textContent = "Mật khẩu trung bình";
                strengthText.style.color = '#f39c12';
            } else {
                strengthBar.style.backgroundColor = '#2ecc71';
                strengthText.textContent = "Mật khẩu mạnh";
                strengthText.style.color = '#2ecc71';
            }
            
            if (password.length === 0) {
                strengthBar.style.width = '0%';
                strengthText.textContent = "Mật khẩu chưa được nhập";
                strengthText.style.color = '#6c757d';
            }
        });
        
        // Kiểm tra xác nhận mật khẩu
        document.getElementById('password_confirmation').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (password !== confirmPassword) {
                this.setCustomValidity('Mật khẩu xác nhận không khớp');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>