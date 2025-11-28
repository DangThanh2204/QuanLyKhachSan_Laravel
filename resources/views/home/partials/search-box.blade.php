<div class="search-box-container">
    <div class="container">
        <div class="search-box">
            <div class="search-header text-center">
                <h3 class="search-title">Tìm Phòng Phù Hợp</h3>
                <p class="search-subtitle">Đặt phòng với giá tốt nhất và nhiều ưu đãi đặc biệt</p>
            </div>
            
            <form action="{{ route('rooms.search') }}" method="GET" class="search-form">
                <div class="search-fields">
                    <div class="search-field">
                        <div class="field-container">
                            <label for="checkin"><i class="fas fa-calendar-alt"></i> Nhận phòng</label>
                            <input type="date" id="checkin" name="checkin" class="form-control" required min="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    
                    <div class="search-field">
                        <div class="field-container">
                            <label for="checkout"><i class="fas fa-calendar-alt"></i> Trả phòng</label>
                            <input type="date" id="checkout" name="checkout" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="search-field">
                        <div class="field-container">
                            <label for="guests"><i class="fas fa-user"></i> Số khách</label>
                            <select id="guests" name="guests" class="form-select">
                                <option value="">Chọn số khách</option>
                                <option value="1">1 người</option>
                                <option value="2">2 người</option>
                                <option value="3">3 người</option>
                                <option value="4">4 người</option>
                                <option value="5">5+ người</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="search-field">
                        <div class="field-container">
                            <label for="room-type"><i class="fas fa-bed"></i> Loại phòng</label>
                            <select id="room-type" name="room_type" class="form-select">
                                <option value="">Tất cả loại phòng</option>
                                <option value="Standard">Phòng Standard</option>
                                <option value="Deluxe">Phòng Deluxe</option>
                                <option value="Suite">Phòng Suite</option>
                                <option value="Family">Phòng Gia Đình</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="search-button-container">
                    <button type="submit" class="btn-search">
                        <i class="fas fa-search"></i> Tìm phòng ngay
                    </button>
                </div>
            </form>
			<div id="search-results" class="mt-4"></div>
            
            <div class="search-features">
                <div class="feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Giá tốt nhất đảm bảo</span>
                </div>
                <div class="feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Miễn phí hủy phòng</span>
                </div>
                <div class="feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Ưu đãi đặc biệt</span>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchForm = document.querySelector('.search-form');
    const resultsBox = document.querySelector('#search-results');

    searchForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(searchForm);
        const params = new URLSearchParams(formData);

        fetch(searchForm.action + '?' + params.toString(), {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Có lỗi xảy ra khi tìm phòng.');
                }
                return response.text();
            })
            .then(html => {
                resultsBox.innerHTML = html;
                resultsBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
            })
            .catch(error => {
                resultsBox.innerHTML =
                    '<div class="alert alert-danger">Có lỗi xảy ra khi tìm phòng.</div>';
                console.error(error);
            });
    });
});

</script>