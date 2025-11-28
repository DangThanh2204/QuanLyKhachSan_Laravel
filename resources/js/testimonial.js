document.addEventListener('DOMContentLoaded', function() {
    const indicators = document.querySelectorAll('.testimonial-indicator');
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
            indicators.forEach(ind => ind.classList.remove('active'));
            indicator.classList.add('active');
            // Bạn có thể thêm logic để slide testimonial tương ứng ở đây
        });
    });
});
