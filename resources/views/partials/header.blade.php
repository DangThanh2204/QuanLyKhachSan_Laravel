<header class="site-header">
    {{-- Top Bar --}}
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="top-bar-left">
                    <div class="contact-info">
                        <span><i class="fas fa-phone"></i> +84 123 456 789</span>
                        <span><i class="fas fa-envelope"></i> info@hotelmanager.com</span>
                    </div>
                </div>
                <div class="top-bar-right">
					<div class="top-bar-actions">
						<div class="language-selector">
							<i class="fas fa-globe"></i>
							<select>
								<option value="vi">Tiếng Việt</option>
								<option value="en">English</option>
							</select>
						</div>
					</div>
				</div>
            </div>
        </div>
    </div>

    {{-- Main Navigation --}}
    @include('partials.navbar')
</header>