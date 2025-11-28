// Booking Show Page Interactions
document.addEventListener('DOMContentLoaded', function() {
    // Service selection functionality
    const serviceSelect = document.getElementById('dich_vu');
    const quantityInput = document.getElementById('so_luong');
    const previewDiv = document.getElementById('selectedServicesPreview');
    const servicesList = document.getElementById('servicesList');
    const totalPriceSpan = document.getElementById('totalServicePrice');
    const addServicesForm = document.getElementById('addServicesForm');
    
    // Initialize service selection
    function initServiceSelection() {
        if (!serviceSelect) return;
        
        updateServicesPreview();
        
        serviceSelect.addEventListener('change', updateServicesPreview);
        quantityInput.addEventListener('input', updateServicesPreview);
        
        // Add form submission handler
        if (addServicesForm) {
            addServicesForm.addEventListener('submit', handleFormSubmission);
        }
    }
    
    // Update services preview
    function updateServicesPreview() {
        const selectedOptions = Array.from(serviceSelect.selectedOptions);
        servicesList.innerHTML = '';
        let total = 0;
        
        if (selectedOptions.length > 0) {
            selectedOptions.forEach(option => {
                const serviceName = option.text.split(' - ')[0];
                const servicePrice = parseInt(option.getAttribute('data-price'));
                const quantity = parseInt(quantityInput.value) || 1;
                const subtotal = servicePrice * quantity;
                total += subtotal;
                
                const serviceItem = createServiceItem(serviceName, quantity, servicePrice, subtotal);
                servicesList.appendChild(serviceItem);
            });
            
            totalPriceSpan.textContent = formatCurrency(total);
            previewDiv.style.display = 'block';
            
            // Add animation
            previewDiv.style.animation = 'none';
            setTimeout(() => {
                previewDiv.style.animation = 'slideDown 0.5s ease-out';
            }, 10);
        } else {
            previewDiv.style.display = 'none';
        }
    }
    
    // Create service item element
    function createServiceItem(name, quantity, price, subtotal) {
        const serviceItem = document.createElement('div');
        serviceItem.className = 'service-item d-flex justify-content-between align-items-center mb-2';
        serviceItem.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-2 text-success"></i>
                <span class="fw-medium">${name}</span>
            </div>
            <div class="text-end">
                <small class="text-light">${quantity} × ${formatCurrency(price)}</small>
                <div class="fw-bold">${formatCurrency(subtotal)}</div>
            </div>
        `;
        
        // Add hover effect
        serviceItem.style.transition = 'all 0.3s ease';
        serviceItem.addEventListener('mouseenter', () => {
            serviceItem.style.transform = 'translateX(5px)';
            serviceItem.style.background = 'rgba(255, 255, 255, 0.3)';
        });
        serviceItem.addEventListener('mouseleave', () => {
            serviceItem.style.transform = 'translateX(0)';
            serviceItem.style.background = 'rgba(255, 255, 255, 0.2)';
        });
        
        return serviceItem;
    }
    
    // Format currency
    function formatCurrency(amount) {
        return new Intl.NumberFormat('vi-VN', {
            style: 'currency',
            currency: 'VND'
        }).format(amount);
    }
    
    // Handle form submission
    function handleFormSubmission(e) {
        const selectedOptions = Array.from(serviceSelect.selectedOptions);
        
        if (selectedOptions.length === 0) {
            e.preventDefault();
            showNotification('Vui lòng chọn ít nhất một dịch vụ!', 'warning');
            return;
        }
        
        // Show loading state
        const submitBtn = addServicesForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="loading-spinner me-2"></span>Đang thêm...';
        submitBtn.disabled = true;
        
        // Re-enable after 3 seconds if still processing
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 3000);
    }
    
    // Show notification
    function showNotification(message, type = 'info') {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.custom-notification');
        existingNotifications.forEach(notif => notif.remove());
        
        const notification = document.createElement('div');
        notification.className = `custom-notification alert alert-${type} alert-dismissible fade show`;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            border: none;
            border-radius: 10px;
        `;
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }
    
    // Add floating animation to service selection section
    function addFloatingAnimation() {
        const serviceSection = document.querySelector('.service-selection');
        if (serviceSection) {
            let floatDirection = 1;
            setInterval(() => {
                const currentTransform = serviceSection.style.transform || 'translateY(0px)';
                const newY = floatDirection * 5;
                serviceSection.style.transform = `translateY(${newY}px)`;
                floatDirection *= -1;
            }, 3000);
        }
    }
    
    // Initialize everything
    initServiceSelection();
    addFloatingAnimation();
    
    // Add intersection observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe all glass cards for scroll animations
    document.querySelectorAll('.glass-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease';
        observer.observe(card);
    });
});