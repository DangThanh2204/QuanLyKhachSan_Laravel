document.addEventListener('DOMContentLoaded', function() {
    const navbar = document.querySelector('.navbar');
    const navLinks = document.querySelectorAll('.nav-link');
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    
    // Lưu vị trí ban đầu của navbar
    const navbarOffsetTop = navbar.offsetTop;
    
    // Biến để kiểm soát requestAnimationFrame
    let ticking = false;
    
    // Hàm xử lý scroll với hiệu ứng mượt mà
    function onScroll() {
        const scrollY = window.scrollY;
        
        // Navbar thu nhỏ và thay đổi màu nền
        if (scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
        
        // Navbar dính top với hiệu ứng mượt mà
        if (scrollY >= navbarOffsetTop) {
            navbar.style.position = 'fixed';
            navbar.style.top = '0';
            navbar.style.width = '100%';
            navbar.style.zIndex = '999';
            navbar.style.animation = 'navbarSlideDown 0.5s ease';
        } else {
            navbar.style.position = 'relative';
            navbar.style.animation = 'none';
        }
        
        ticking = false;
    }
    
    // Sử dụng requestAnimationFrame để tối ưu hiệu suất
    window.addEventListener('scroll', function() {
        if (!ticking) {
            requestAnimationFrame(onScroll);
            ticking = true;
        }
    });
    
    // ===== NÂNG CẤP HIỆU ỨNG NAV LINK =====
    
    // Hiệu ứng hover cho nav links
    navLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
        
        // Hiệu ứng click
        link.addEventListener('click', function() {
            // Thêm hiệu ứng active tạm thời
            this.style.background = 'rgba(52, 152, 219, 0.3)';
            setTimeout(() => {
                if (!this.classList.contains('active')) {
                    this.style.background = '';
                }
            }, 300);
        });
    });
    
    // Hiệu ứng cho dropdown
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('show.bs.dropdown', function() {
            this.style.background = 'rgba(52, 152, 219, 0.25)';
        });
        
        toggle.addEventListener('hide.bs.dropdown', function() {
            if (!this.classList.contains('active')) {
                this.style.background = '';
            }
        });
    });
    
    // Hiệu ứng loading khi chuyển trang (simulate)
    navLinks.forEach(link => {
        if (link.getAttribute('href') && !link.getAttribute('href').startsWith('#')) {
            link.addEventListener('click', function(e) {
                if (!this.classList.contains('dropdown-toggle')) {
                    navbar.classList.add('loading');
                    setTimeout(() => {
                        navbar.classList.remove('loading');
                    }, 1000);
                }
            });
        }
    });
    
    // Thêm animation keyframes
    const style = document.createElement('style');
    style.textContent = `
        @keyframes navbarSlideDown {
            0% {
                transform: translateY(-100%);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        /* Hiệu ứng ripple cho nav links */
        .nav-link {
            position: relative;
            overflow: hidden;
        }
        
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        }
        
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
    
    // Thêm hiệu ứng ripple khi click nav links
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
});