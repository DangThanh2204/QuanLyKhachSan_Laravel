<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\User\BookingController as UserBookingController;
use App\Http\Controllers\User\PaymentController as UserPaymentController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController; // THÊM DÒNG NÀY
use App\Http\Controllers\User\ReviewController as UserReviewController; // THÊM DÒNG NÀY
use App\Http\Controllers\BookingController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/rooms/search', [RoomController::class, 'search'])->name('rooms.search');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// Thêm route admin.dashboard
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard')->middleware('auth');

// Quản lý phòng - Admin/Staff
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/rooms', [RoomController::class, 'index'])->name('admin.rooms.index');
    Route::get('/admin/rooms/create', [RoomController::class, 'create'])->name('admin.rooms.create');
    Route::post('/admin/rooms', [RoomController::class, 'store'])->name('admin.rooms.store');
    Route::get('/admin/rooms/{room}/edit', [RoomController::class, 'edit'])->name('admin.rooms.edit');
    Route::put('/admin/rooms/{room}', [RoomController::class, 'update'])->name('admin.rooms.update');
    Route::delete('/admin/rooms/{room}', [RoomController::class, 'destroy'])->name('admin.rooms.destroy');
});

// Chỉ Admin mới vào được
Route::get('/admin', [AdminController::class, 'index'])->middleware('role:Admin')->name('admin.index');

// Cả Admin và Nhân viên đều vào được
Route::get('/room', [RoomController::class, 'index'])->middleware('role:Admin,NhanVien');

Route::get('/rooms/search', [RoomController::class, 'search'])->name('rooms.search');

// Profile routes
Route::prefix('profile')->name('profile.')->middleware('auth')->group(function () {
    Route::get('/', [ProfileController::class, 'show'])->name('show');
    Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
    Route::post('/update', [ProfileController::class, 'update'])->name('update');
    Route::post('/update-avatar', [ProfileController::class, 'updateAvatar'])->name('update-avatar');
    Route::post('/remove-avatar', [ProfileController::class, 'removeAvatar'])->name('remove-avatar');
    Route::get('/change-password', [ProfileController::class, 'showChangePasswordForm'])->name('change-password');
    Route::post('/change-password', [ProfileController::class, 'changePassword'])->name('change-password');
});

// Forgot password routes
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');

Route::get('/admin/bookings/search-customer', [BookingController::class, 'searchCustomer'])
     ->name('admin.bookings.searchCustomer')
     ->middleware('auth');

// Quản lý đặt phòng
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::resource('bookings', BookingController::class)->names('admin.bookings');
    Route::post('bookings/{booking}/checkin', [BookingController::class, 'checkin'])->name('admin.bookings.checkin');
    Route::post('bookings/{booking}/checkout', [BookingController::class, 'checkout'])->name('admin.bookings.checkout');
    Route::get('bookings/{booking}/payment', [BookingController::class, 'showPaymentForm'])->name('admin.bookings.payment');
    Route::post('bookings/{booking}/payment', [BookingController::class, 'processPayment'])->name('admin.bookings.processPayment');
    Route::get('bookings/{booking}/invoice', [BookingController::class, 'showInvoice'])->name('admin.bookings.showInvoice');
    Route::get('bookings/{booking}/invoice/print', [BookingController::class, 'printInvoice'])->name('admin.bookings.printInvoice');
    Route::get('admin/bookings/available-rooms', [BookingController::class, 'availableRooms'])->name('admin.bookings.availableRooms');
    Route::get('/search-customer', [BookingController::class, 'searchCustomer'])->name('admin.bookings.searchCustomer');
    Route::get('/search-service', [BookingController::class, 'searchService'])->name('admin.bookings.searchService');
    Route::get('/available-rooms', [BookingController::class, 'availableRooms'])->name('admin.bookings.availableRooms');
});

// Quản lý đánh giá - Admin
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('reviews', [AdminReviewController::class, 'index'])->name('admin.reviews.index');
    Route::get('reviews/{review}', [AdminReviewController::class, 'show'])->name('admin.reviews.show');
    Route::post('reviews/{review}/reply', [AdminReviewController::class, 'reply'])->name('admin.reviews.reply');
    Route::put('reviews/{review}/update-reply', [AdminReviewController::class, 'updateReply'])->name('admin.reviews.update-reply');
    Route::delete('reviews/{review}', [AdminReviewController::class, 'destroy'])->name('admin.reviews.destroy');
});

// Quản lý khách hàng
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::resource('customers', CustomerController::class)->names('admin.customers');
});

// Quản lý dịch vụ
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::resource('services', ServiceController::class)->names('admin.services');
});

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('invoices', [InvoiceController::class, 'index'])->name('admin.invoices.index');
    Route::get('invoices/create', [InvoiceController::class, 'create'])->name('admin.invoices.create');
    Route::post('invoices', [InvoiceController::class, 'store'])->name('admin.invoices.store');
    Route::get('invoices/{invoice}', [InvoiceController::class, 'show'])->name('admin.invoices.show');
    Route::get('invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('admin.invoices.print');
    Route::delete('invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('admin.invoices.destroy');
});

// Quản lý nhân viên - Chỉ Admin có quyền
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('employees', [EmployeeController::class, 'index'])->name('admin.employees.index');
    Route::get('employees/create', [EmployeeController::class, 'create'])->name('admin.employees.create');
    Route::post('employees', [EmployeeController::class, 'store'])->name('admin.employees.store');
    Route::get('employees/{id}', [EmployeeController::class, 'show'])->name('admin.employees.show');
    Route::get('employees/{id}/edit', [EmployeeController::class, 'edit'])->name('admin.employees.edit');
    Route::put('employees/{id}', [EmployeeController::class, 'update'])->name('admin.employees.update');
    Route::delete('employees/{id}', [EmployeeController::class, 'destroy'])->name('admin.employees.destroy');
    Route::post('employees/{id}/reset-password', [EmployeeController::class, 'resetPassword'])->name('admin.employees.reset-password');
});

// User Routes
Route::prefix('user')->name('user.')->middleware(['auth', 'role:KhachHang'])->group(function () {
    // Booking routes
    Route::get('/booking', [UserBookingController::class, 'index'])->name('booking.index');
    Route::get('/booking/search', [UserBookingController::class, 'searchRooms'])->name('booking.search');
    Route::get('/booking/create/{maPhong}', [UserBookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [UserBookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/confirmation/{maDatPhong}', [UserBookingController::class, 'confirmation'])->name('booking.confirmation');
    Route::get('/booking/{maDatPhong}', [UserBookingController::class, 'show'])->name('booking.show');
    
    // Thêm dịch vụ
    Route::post('/bookings/{maDatPhong}/add-services', [UserBookingController::class, 'addServices'])
        ->name('bookings.add-services');
    
    // Hủy đặt phòng
    Route::post('/bookings/{maDatPhong}/cancel', [UserBookingController::class, 'cancel'])
        ->name('bookings.cancel');

    // Payment routes
    Route::get('/payment/{maDatPhong}', [UserPaymentController::class, 'showPaymentForm'])->name('payment.show');
    Route::post('/payment/{maDatPhong}', [UserPaymentController::class, 'processPayment'])->name('payment.process');
    Route::get('/payment/success/{maHoaDon}', [UserPaymentController::class, 'paymentSuccess'])->name('payment.success');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/bookings/history', [UserBookingController::class, 'bookingHistory'])->name('bookings.history');
});

// Route xem tất cả phòng
Route::get('/rooms', [RoomController::class, 'all'])->name('rooms.all');

// Route xem chi tiết phòng
Route::get('/rooms/{maPhong}', [RoomController::class, 'show'])->name('rooms.show');

// Route đặt phòng từ trang chi tiết
Route::get('/booking/{maPhong}', [UserBookingController::class, 'createFromRoom'])
     ->name('booking.create.from-room')
     ->middleware('auth');

// User review routes
Route::prefix('user')->name('user.')->middleware(['auth', 'role:KhachHang'])->group(function () {
    Route::get('/reviews', [UserReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/create/{maDatPhong}', [UserReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews', [UserReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/{maDanhGia}/edit', [UserReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{maDanhGia}', [UserReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{maDanhGia}', [UserReviewController::class, 'destroy'])->name('reviews.destroy');
});

// Thêm các route mới
Route::prefix('user')->name('user.')->middleware(['auth', 'role:KhachHang'])->group(function () {
    // Quản lý đặt phòng hiện tại
    Route::get('/bookings/current', [UserBookingController::class, 'currentBookings'])->name('bookings.current');
    
    // Đánh giá (giữ lại để tránh trùng lặp)
    Route::get('/reviews', [UserReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/create/{maDatPhong}', [UserReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews', [UserReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/{maDanhGia}/edit', [UserReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{maDanhGia}', [UserReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{maDanhGia}', [UserReviewController::class, 'destroy'])->name('reviews.destroy');
});