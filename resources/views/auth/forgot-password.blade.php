<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - Hotel Manager</title>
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

        .forgot-password-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1564501049412-61c2a3083791?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            padding: 20px 0;
        }

        .forgot-password-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .forgot-password-header {
            background: linear-gradient(120deg, var(--primary), var(--primary-dark));
            padding: 2rem;
            text-align: center;
            color: white;
        }

        .forgot-password-logo {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .forgot-password-logo .logo-icon {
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

        .forgot-password-logo span {
            color: var(--secondary);
        }

        .forgot-password-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .forgot-password-subtitle {
            opacity: 0.9;
            font-size: 1rem;
        }

        .forgot-password-body {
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
            background: linear-gradient(45deg, var(--secondary), var(--secondary-dark));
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
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        .forgot-password-links {
            text-align: center;
            margin-top: 1.5rem;
        }

        .forgot-password-links a {
            color: var(--secondary);
            text-decoration: none;
            transition: var(--transition);
        }

        .forgot-password-links a:hover {
            color: var(--secondary-dark);
            text-decoration: underline;
        }

        .success-message {
            background: linear-gradient(135deg, var(--success), #27ae60);
            color: white;
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 768px) {
            .forgot-password-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="forgot-password-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="forgot-password-card">
                        <div class="forgot-password-header">
                            <div class="forgot-password-logo">
                                <div class="logo-icon">
                                    <i class="fas fa-hotel"></i>
                                </div>
                                Hotel<span>Manager</span>
                            </div>
                            <h1 class="forgot-password-title">Quên Mật Khẩu</h1>
                            <p class="forgot-password-subtitle">Nhập email để nhận liên kết đặt lại mật khẩu</p>
                        </div>
                        <div class="forgot-password-body">
                            @if (session('status'))
                                <div class="success-message">
                                    <i class="fas fa-check-circle fa-2x mb-3"></i>
                                    <h5>Thành công!</h5>
                                    <p class="mb-0">{{ session('status') }}</p>
                                </div>
                            @endif
                            
                            <form method="POST" action="{{ route('password.email') }}">
                                @csrf
                                
                                <div class="form-group">
                                    <label class="form-label" for="email">
                                        <i class="fas fa-envelope"></i> Email
                                    </label>
                                    <div class="position-relative">
                                        <i class="fas fa-envelope input-icon"></i>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                               id="email" name="email" value="{{ old('email') }}" required
                                               placeholder="Nhập địa chỉ email của bạn">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-submit mb-3">
                                    <i class="fas fa-paper-plane me-2"></i> Gửi liên kết đặt lại
                                </button>
                                
                                <div class="forgot-password-links">
                                    <a href="{{ route('login') }}">
                                        <i class="fas fa-arrow-left me-1"></i> Quay lại đăng nhập
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>