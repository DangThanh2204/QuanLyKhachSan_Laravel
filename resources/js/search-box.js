document.addEventListener('DOMContentLoaded', function () {
    const searchForm = document.querySelector('.search-form');
    const searchContainer = document.querySelector('.search-box-container');
    const searchBox = document.querySelector('.search-box');
    const resultsBox = document.querySelector('#search-results');

    searchForm.addEventListener('submit', function (e) {
        e.preventDefault(); // không load lại trang

        const formData = new FormData(searchForm);
        const params = new URLSearchParams(formData);

        fetch(searchForm.action + '?' + params.toString(), {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Có lỗi xảy ra khi tìm phòng.');
                }
                return response.text();
            })
            .then(html => {
                // Thêm class expanded để mở rộng giao diện
                searchContainer.classList.add('expanded');
                searchBox.classList.add('expanded');

                // Hiển thị kết quả trả về từ Laravel
                resultsBox.innerHTML = html;

                // Cuộn xuống kết quả
                searchContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
            })
            .catch(error => {
                resultsBox.innerHTML =
                    '<p class="text-danger">Có lỗi xảy ra khi tìm phòng.</p>';
                console.error(error);
            });
    });
});
