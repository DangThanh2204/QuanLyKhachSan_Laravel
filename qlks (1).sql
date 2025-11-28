-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 01, 2025 at 10:16 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `qlks`
--

-- --------------------------------------------------------

--
-- Table structure for table `danhgia`
--

CREATE TABLE `danhgia` (
  `MaDanhGia` varchar(20) NOT NULL,
  `MaKhachHang` varchar(20) DEFAULT NULL,
  `MaPhong` varchar(20) DEFAULT NULL,
  `MaDatPhong` varchar(20) DEFAULT NULL,
  `Diem` int(11) DEFAULT NULL CHECK (`Diem` between 1 and 5),
  `NoiDung` text DEFAULT NULL,
  `NgayDanhGia` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danhgia`
--

INSERT INTO `danhgia` (`MaDanhGia`, `MaKhachHang`, `MaPhong`, `MaDatPhong`, `Diem`, `NoiDung`, `NgayDanhGia`) VALUES
('DG001', 'KH001', 'P003', NULL, 5, 'Phòng sạch sẽ, thoải mái', '2025-10-01 16:19:48'),
('DG002', 'KH002', 'P005', NULL, 4, 'Dịch vụ tốt', '2025-10-01 16:19:48'),
('DG003', 'KH003', 'P009', NULL, 3, 'Ổn nhưng hơi ồn', '2025-10-01 16:19:48'),
('DG004', 'KH004', 'P007', NULL, 5, 'Rất tuyệt vời', '2025-10-01 16:19:48'),
('DG005', 'KH005', 'P002', NULL, 2, 'Đặt nhầm phòng', '2025-10-01 16:19:48'),
('DG006', 'KH006', 'P011', NULL, 4, 'Được so với giá tiền', '2025-10-01 16:19:48'),
('DG007', 'KH007', 'P004', NULL, 5, 'Tôi hài lòng', '2025-10-01 16:19:48'),
('DG008', 'KH008', 'P006', NULL, 4, 'Sạch sẽ', '2025-10-01 16:19:48'),
('DG009', 'KH009', 'P008', NULL, 5, 'Rất sang trọng', '2025-10-01 16:19:48'),
('DG010', 'KH010', 'P010', NULL, 3, 'Ổn', '2025-10-01 16:19:48'),
('DG011', 'KH011', 'P013', NULL, 4, 'Phòng ok', '2025-10-01 16:19:48'),
('DG012', 'KH012', 'P015', NULL, 5, 'Xuất sắc', '2025-10-01 16:19:48');

-- --------------------------------------------------------

--
-- Table structure for table `datdichvu`
--

CREATE TABLE `datdichvu` (
  `MaDatDichVu` varchar(50) NOT NULL,
  `MaDatPhong` varchar(20) DEFAULT NULL,
  `MaDichVu` varchar(20) DEFAULT NULL,
  `SoLuong` int(11) DEFAULT 1,
  `TongTien` decimal(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `datdichvu`
--

INSERT INTO `datdichvu` (`MaDatDichVu`, `MaDatPhong`, `MaDichVu`, `SoLuong`, `TongTien`) VALUES
('DDV1759943443DV001', 'DP1759943443', 'DV001', 2, 200000.00),
('DDV1759943501DV004', 'DP1759943501', 'DV004', 2, 400000.00),
('DDV1759994999DV001', 'DP1759994999', 'DV001', 1, 100000.00),
('DDV1759995198DV001', 'DP1759995096', 'DV001', 2, 200000.00),
('DDV1760427962DV001', 'DP1760427962', 'DV001', 1, 100000.00),
('DDV1760459585DV005979', 'DP1760427962', 'DV005', 1, 400000.00),
('DDV1760460045DV010957', 'DP1760427962', 'DV010', 1, 120000.00),
('DDV1760460050DV003344', 'DP1760427962', 'DV003', 1, 300000.00),
('DDV1760547582DV009447', 'DP1759943501', 'DV009', 1, 100000.00),
('DDV1760548446DV006820', 'DP1760427962', 'DV006', 1, 250000.00),
('DDV1760548455DV004880', 'DP1760427962', 'DV004', 1, 200000.00),
('DDV1760548470DV008285', 'DP1760427962', 'DV008', 1, 150000.00),
('DDV1760552200DV004735', 'DP1759994026', 'DV004', 1, 200000.00),
('DDV1760552451DV010534', 'DP1759994026', 'DV010', 1, 120000.00),
('DDV1760552785DV001665', 'DP1759994026', 'DV001', 1, 100000.00),
('DDV1760552785DV009843', 'DP1759994026', 'DV009', 1, 100000.00),
('DDV1760553075DV009208', 'DP1759994026', 'DV009', 1, 100000.00),
('DDV1760553075DV010757', 'DP1759994026', 'DV010', 1, 120000.00),
('DDV1760556353DV005184', 'DP1759994999', 'DV005', 1, 400000.00),
('DDV1760558167DV001638', 'DP1760428920', 'DV001', 1, 100000.00),
('DDV1760558183DV003467', 'DP1760428920', 'DV003', 3, 900000.00),
('DDV1760559976DV010599', 'DP1760428920', 'DV010', 1, 120000.00),
('DDV1760559982DV002526', 'DP1760428920', 'DV002', 1, 50000.00),
('DDV1760561131DV008587', 'DP1760428920', 'DV008', 1, 150000.00),
('DDV1760561705DV004787', 'DP1760428920', 'DV004', 1, 200000.00),
('DDV1760561954DV002354', 'DP1760428920', 'DV002', 1, 50000.00),
('DDV1762029104DV007544', 'DP1759943443', 'DV007', 1, 80000.00),
('DVU001', 'DP001', 'DV001', 2, 200000.00),
('DVU002', 'DP001', 'DV003', 1, 300000.00),
('DVU003', 'DP002', 'DV002', 3, 150000.00),
('DVU004', 'DP002', 'DV006', 2, 500000.00),
('DVU005', 'DP003', 'DV004', 1, 200000.00),
('DVU006', 'DP004', 'DV005', 1, 400000.00),
('DVU007', 'DP006', 'DV007', 2, 160000.00),
('DVU008', 'DP007', 'DV008', 1, 150000.00),
('DVU009', 'DP008', 'DV009', 2, 200000.00),
('DVU010', 'DP009', 'DV010', 3, 360000.00),
('DVU011', 'DP010', 'DV001', 1, 100000.00),
('DVU012', 'DP011', 'DV002', 2, 100000.00);

-- --------------------------------------------------------

--
-- Table structure for table `datphong`
--

CREATE TABLE `datphong` (
  `MaDatPhong` varchar(20) NOT NULL,
  `MaKhachHang` varchar(20) DEFAULT NULL,
  `MaPhong` varchar(20) DEFAULT NULL,
  `NgayDat` date NOT NULL,
  `NgayDen` date DEFAULT NULL,
  `NgayDi` date DEFAULT NULL,
  `TrangThai` enum('DaDat','DaCheckIn','DaCheckOut','Huy') DEFAULT 'DaDat',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `datphong`
--

INSERT INTO `datphong` (`MaDatPhong`, `MaKhachHang`, `MaPhong`, `NgayDat`, `NgayDen`, `NgayDi`, `TrangThai`, `created_at`, `updated_at`) VALUES
('DP001', 'KH001', 'P003', '2025-09-01', '2025-09-05', '2025-09-07', 'DaCheckOut', NULL, NULL),
('DP002', 'KH002', 'P005', '2025-09-02', '2025-09-04', '2025-09-06', 'DaCheckOut', NULL, NULL),
('DP003', 'KH003', 'P009', '2025-09-05', '2025-09-08', '2025-09-10', 'DaCheckOut', NULL, NULL),
('DP004', 'KH004', 'P007', '2025-09-06', '2025-09-09', '2025-09-12', 'DaCheckOut', NULL, NULL),
('DP005', 'KH005', 'P002', '2025-09-07', '2025-09-10', '2025-09-11', 'Huy', NULL, NULL),
('DP006', 'KH006', 'P011', '2025-09-08', '2025-09-12', '2025-09-14', 'DaCheckOut', NULL, NULL),
('DP007', 'KH007', 'P004', '2025-09-10', '2025-09-13', '2025-09-15', 'DaCheckOut', NULL, NULL),
('DP008', 'KH008', 'P006', '2025-09-12', '2025-09-14', '2025-09-16', 'DaCheckOut', NULL, NULL),
('DP009', 'KH009', 'P008', '2025-09-13', '2025-09-16', '2025-09-19', 'DaCheckOut', NULL, NULL),
('DP010', 'KH010', 'P010', '2025-09-15', '2025-09-18', '2025-09-20', 'DaCheckOut', NULL, NULL),
('DP011', 'KH011', 'P013', '2025-09-16', '2025-09-19', '2025-09-21', 'DaCheckOut', NULL, NULL),
('DP012', 'KH012', 'P015', '2025-09-18', '2025-09-20', '2025-09-23', 'DaCheckOut', NULL, NULL),
('DP1759943443', 'KH1759335619680', 'P001', '2025-10-08', '2025-10-08', '2025-10-09', 'DaCheckIn', NULL, NULL),
('DP1759943501', 'KH1759335619680', 'P001', '2025-10-08', '2025-10-16', '2025-10-17', 'DaCheckIn', NULL, NULL),
('DP1759994026', 'KH1759335619680', 'P002', '2025-10-09', '2025-10-08', '2025-10-18', 'DaDat', NULL, NULL),
('DP1759994999', 'KH1759335619680', 'P001', '2025-10-09', '2025-10-10', '2025-10-11', 'DaDat', NULL, NULL),
('DP1759995096', 'KH1759335619680', 'P006', '2025-10-09', '2025-10-09', '2025-10-10', 'DaCheckOut', NULL, NULL),
('DP1760427962', 'KH1759335619680', 'P008', '2025-10-14', '2025-10-14', '2025-10-15', 'Huy', NULL, NULL),
('DP1760428920', 'KH1759335619680', 'P007', '2025-10-14', '2025-10-15', '2025-10-16', 'DaDat', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `dichvu`
--

CREATE TABLE `dichvu` (
  `MaDichVu` varchar(20) NOT NULL,
  `TenDichVu` varchar(100) DEFAULT NULL,
  `Gia` decimal(12,2) NOT NULL,
  `TrangThai` varchar(50) NOT NULL DEFAULT 'KhaDung',
  `HinhAnh` varchar(255) DEFAULT NULL,
  `MoTa` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dichvu`
--

INSERT INTO `dichvu` (`MaDichVu`, `TenDichVu`, `Gia`, `TrangThai`, `HinhAnh`, `MoTa`) VALUES
('DV001', 'Ăn sáng', 100000.00, 'KhaDung', 'services/OS1kAAOS0p8x0bCE2m9tn99I4Fsme5Yp6ZUtm5Tj.jpg', NULL),
('DV002', 'Giặt ủi', 50000.00, 'KhaDung', NULL, NULL),
('DV003', 'Spa', 300000.00, 'KhaDung', NULL, NULL),
('DV004', 'Thuê xe', 200000.00, 'KhaDung', NULL, NULL),
('DV005', 'Đưa đón sân bay', 400000.00, 'KhaDung', NULL, NULL),
('DV006', 'Buffet tối', 250000.00, 'KhaDung', NULL, NULL),
('DV007', 'Dọn phòng', 80000.00, 'KhaDung', NULL, NULL),
('DV008', 'Mini bar', 150000.00, 'KhaDung', NULL, NULL),
('DV009', 'Gym', 100000.00, 'KhaDung', NULL, NULL),
('DV010', 'Bể bơi', 120000.00, 'KhaDung', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hoadon`
--

CREATE TABLE `hoadon` (
  `MaHoaDon` varchar(20) NOT NULL,
  `MaThanhToan` varchar(20) DEFAULT NULL,
  `MaKhachHang` varchar(20) DEFAULT NULL,
  `TongTien` decimal(12,2) DEFAULT NULL,
  `NgayXuat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hoadon`
--

INSERT INTO `hoadon` (`MaHoaDon`, `MaThanhToan`, `MaKhachHang`, `TongTien`, `NgayXuat`) VALUES
('HD001', 'TT001', 'KH001', 1000000.00, '2025-10-01 16:19:48'),
('HD002', 'TT002', 'KH002', 1700000.00, '2025-10-01 16:19:48'),
('HD003', 'TT003', 'KH003', 2700000.00, '2025-10-01 16:19:48'),
('HD004', 'TT004', 'KH004', 4000000.00, '2025-10-01 16:19:48'),
('HD005', 'TT005', 'KH006', 1460000.00, '2025-10-01 16:19:48'),
('HD006', 'TT006', 'KH007', 1960000.00, '2025-10-01 16:19:48'),
('HD007', 'TT007', 'KH008', 1400000.00, '2025-10-01 16:19:48'),
('HD008', 'TT008', 'KH009', 4260000.00, '2025-10-01 16:19:48'),
('HD009', 'TT009', 'KH010', 1300000.00, '2025-10-01 16:19:48'),
('HD010', 'TT010', 'KH011', 1360000.00, '2025-10-01 16:19:48'),
('HD011', 'TT011', 'KH012', 4600000.00, '2025-10-01 16:19:48'),
('HD012', 'TT012', 'KH005', 0.00, '2025-10-01 16:19:48'),
('HD1759997187', 'TT1759997187', 'KH1759335619680', 800000.00, '2025-10-09 01:06:27');

-- --------------------------------------------------------

--
-- Table structure for table `khachhang`
--

CREATE TABLE `khachhang` (
  `MaKhachHang` varchar(20) NOT NULL,
  `HoTen` varchar(100) NOT NULL,
  `SoDienThoai` varchar(20) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `DiemTichLuy` int(11) DEFAULT 0,
  `MaTaiKhoan` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `khachhang`
--

INSERT INTO `khachhang` (`MaKhachHang`, `HoTen`, `SoDienThoai`, `Email`, `DiaChi`, `DiemTichLuy`, `MaTaiKhoan`, `created_at`, `updated_at`) VALUES
('KH001', 'Nguyễn Minh Tuấn', '0912000001', 'kh1@mail.com', 'Hà Nội', 50, NULL, '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('KH002', 'Trần Thị Mai', '0912000002', 'kh2@mail.com', 'Hải Phòng', 20, NULL, '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('KH003', 'Lê Văn Hùng', '0912000003', 'kh3@mail.com', 'Đà Nẵng', 35, NULL, '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('KH004', 'Phạm Thị Hoa', '0912000004', 'kh4@mail.com', 'HCM', 60, NULL, '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('KH005', 'Hoàng Văn Khánh', '0912000005', 'kh5@mail.com', 'Cần Thơ', 15, NULL, '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('KH006', 'Bùi Thị Yến', '0912000006', 'kh6@mail.com', 'Quảng Ninh', 10, NULL, '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('KH007', 'Nguyễn Văn An', '0912000007', 'kh7@mail.com', 'Nam Định', 25, NULL, '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('KH008', 'Trần Thị Hạnh', '0912000008', 'kh8@mail.com', 'Thanh Hóa', 45, NULL, '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('KH009', 'Lê Văn Nam', '0912000009', 'kh9@mail.com', 'Nha Trang', 70, NULL, '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('KH010', 'Phạm Thị Trang', '0912000010', 'kh10@mail.com', 'Huế', 30, NULL, '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('KH011', 'Đỗ Văn Quân', '0912000011', 'kh11@mail.com', 'Bắc Ninh', 20, NULL, '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('KH012', 'Nguyễn Thị Loan', '0912000012', 'kh12@mail.com', 'Vũng Tàu', 40, NULL, '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('KH1759335619680', 'Nguyễn Văn A', '0388532699', 'dhthanh2004@gmail.com', NULL, 8, 'TK1759335619746', '2025-10-01 09:20:19', '2025-10-09 02:02:33'),
('KH1760082019245', 'Đặng Thành', '0388532698', 'dhthanh200413@gmail.com', NULL, 0, 'TK1760082019596', '2025-10-10 00:40:19', '2025-10-10 01:03:42');

-- --------------------------------------------------------

--
-- Table structure for table `lichsutaikhoan`
--

CREATE TABLE `lichsutaikhoan` (
  `MaLichSu` varchar(20) NOT NULL,
  `MaTaiKhoan` varchar(20) DEFAULT NULL,
  `HanhDong` varchar(255) DEFAULT NULL,
  `ThoiGian` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('dhthanh2004@gmail.com', '$2y$12$FZHJsz7JTKfOl7Ux8rSufelxWGDZ0L6CJr9v7m1MpI61WxWZJgnQK', '2025-10-10 08:53:43');

-- --------------------------------------------------------

--
-- Table structure for table `phong`
--

CREATE TABLE `phong` (
  `MaPhong` varchar(20) NOT NULL,
  `LoaiPhong` varchar(50) DEFAULT NULL,
  `Gia` decimal(12,2) NOT NULL,
  `TrangThai` enum('Trong','DaDat','DangSuDung','BaoTri') DEFAULT 'Trong',
  `AnhPhong` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phong`
--

INSERT INTO `phong` (`MaPhong`, `LoaiPhong`, `Gia`, `TrangThai`, `AnhPhong`, `created_at`, `updated_at`) VALUES
('P001', 'Standard', 400000.00, 'Trong', 'uploads/rooms/1759798764_room1.jpg', NULL, '2025-10-06 17:59:24'),
('P002', 'Standard', 400000.00, 'Trong', 'uploads/rooms/1759996571_room2.jpg', NULL, '2025-10-09 00:56:12'),
('P003', 'Standard', 450000.00, 'DaDat', 'uploads/rooms/1759996578_room1.jpg', NULL, '2025-10-09 00:56:18'),
('P004', 'Deluxe', 600000.00, 'Trong', 'uploads/rooms/1759996585_room3.jpg', NULL, '2025-10-09 00:56:25'),
('P005', 'Deluxe', 650000.00, 'DangSuDung', 'uploads/rooms/1759996591_room1.jpg', NULL, '2025-10-09 00:56:31'),
('P006', 'Deluxe', 600000.00, 'Trong', 'uploads/rooms/1759996601_room3.jpg', NULL, '2025-10-09 00:56:41'),
('P007', 'Suite', 1200000.00, 'DaDat', 'uploads/rooms/1759996609_room3.jpg', NULL, '2025-10-14 01:02:00'),
('P008', 'Suite', 1300000.00, 'Trong', 'uploads/rooms/1759996618_room3.jpg', NULL, '2025-10-15 10:22:58'),
('P009', 'Suite', 1250000.00, 'DaDat', 'uploads/rooms/1759996635_room1.jpg', NULL, '2025-10-09 00:57:15'),
('P010', 'Standard', 400000.00, 'Trong', 'anh10.jpg', NULL, NULL),
('P011', 'Deluxe', 650000.00, 'Trong', 'uploads/rooms/1759996625_room1.jpg', NULL, '2025-10-09 00:57:05'),
('P012', 'Suite', 1400000.00, 'BaoTri', 'uploads/rooms/1759996642_room3.jpg', NULL, '2025-10-09 00:57:22'),
('P013', 'Standard', 420000.00, 'Trong', 'anh13.jpg', NULL, NULL),
('P014', 'Deluxe', 620000.00, 'Trong', 'anh14.jpg', NULL, NULL),
('P015', 'Suite', 1500000.00, 'Trong', 'anh15.jpg', NULL, NULL),
('ưew', '11', 111.00, 'Trong', 'uploads/rooms/1759826331_room3.jpg', '2025-10-07 01:38:51', '2025-10-07 01:38:51');

-- --------------------------------------------------------

--
-- Table structure for table `taikhoan`
--

CREATE TABLE `taikhoan` (
  `MaTaiKhoan` varchar(20) NOT NULL,
  `TenDangNhap` varchar(50) NOT NULL,
  `MatKhau` varchar(255) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `HoTen` varchar(100) DEFAULT NULL,
  `SoDienThoai` varchar(20) DEFAULT NULL,
  `Avatar` varchar(255) DEFAULT NULL,
  `VaiTro` enum('Admin','NhanVien','KhachHang') NOT NULL DEFAULT 'KhachHang',
  `NgayTao` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `taikhoan`
--

INSERT INTO `taikhoan` (`MaTaiKhoan`, `TenDangNhap`, `MatKhau`, `Email`, `HoTen`, `SoDienThoai`, `Avatar`, `VaiTro`, `NgayTao`, `created_at`, `updated_at`) VALUES
('TK001', 'admin', '$2y$12$Mz8F76vLMC3alsvCNWagRusoBgtyNJ4gyATI.kx0ALsTgwodYpuZK', 'admin@qlks.com', 'Quản trị viên', '0900000000', 'uploads/avatars/avatar_TK001_1760150343.jpg', 'Admin', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-11 02:39:04'),
('TK002', 'nv1', '$2y$12$Mz8F76vLMC3alsvCNWagRusoBgtyNJ4gyATI.kx0ALsTgwodYpuZK', 'nv1@qlks.com', 'Nguyễn Văn A', '0901111111', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:20:55'),
('TK003', 'nv2', '123456', 'nv2@qlks.com', 'Trần Thị B', '0901111112', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK004', 'nv3', '123456', 'nv3@qlks.com', 'Lê Văn C', '0901111113', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK005', 'nv4', '123456', 'nv4@qlks.com', 'Phạm Thị D', '0901111114', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK006', 'nv5', '123456', 'nv5@qlks.com', 'Hoàng Văn E', '0901111115', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK007', 'nv6', '123456', 'nv6@qlks.com', 'Ngô Thị F', '0901111116', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK008', 'nv7', '123456', 'nv7@qlks.com', 'Bùi Văn G', '0901111117', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK009', 'nv8', '123456', 'nv8@qlks.com', 'Vũ Thị H', '0901111118', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK010', 'nv9', '123456', 'nv9@qlks.com', 'Đặng Văn I', '0901111119', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK011', 'nv10', '123456', 'nv10@qlks.com', 'Trịnh Thị J', '0901111120', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK012', 'nv11', '123456', 'nv11@qlks.com', 'Nguyễn Văn K', '0901111121', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK013', 'nv12', '123456', 'nv12@qlks.com', 'Trần Thị L', '0901111122', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK014', 'nv13', '123456', 'nv13@qlks.com', 'Lê Văn M', '0901111123', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK015', 'nv14', '123456', 'nv14@qlks.com', 'Phạm Thị N', '0901111124', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK016', 'nv15', '123456', 'nv15@qlks.com', 'Hoàng Văn O', '0901111125', NULL, 'NhanVien', '2025-10-01 16:19:48', '2025-10-01 16:19:48', '2025-10-01 16:19:48'),
('TK1759335619746', 'root', '$2y$12$Mz8F76vLMC3alsvCNWagRusoBgtyNJ4gyATI.kx0ALsTgwodYpuZK', 'dhthanh2004@gmail.com', 'Nguyễn Văn A', NULL, 'uploads/avatars/avatar_TK1759335619746_1761548922.jpg', 'KhachHang', '2025-10-01 16:20:19', '2025-10-01 16:20:19', '2025-10-27 07:08:42'),
('TK1760082019596', 'root1', '$2y$12$aP/3CJJiD6Tw57VkIB41luV3.XBUzVIQSF02LeyOms954dU.4ym0q', 'dhthanh200413@gmail.com', 'Đặng Thành', '0388532698', 'uploads/avatars/avatar_TK1760082019596_1760084620.jpg', 'KhachHang', '2025-10-10 07:40:19', '2025-10-10 07:40:19', '2025-10-10 08:23:40');

-- --------------------------------------------------------

--
-- Table structure for table `thanhtoan`
--

CREATE TABLE `thanhtoan` (
  `MaThanhToan` varchar(20) NOT NULL,
  `MaDatPhong` varchar(20) DEFAULT NULL,
  `SoTien` decimal(12,2) NOT NULL,
  `PhuongThuc` enum('TienMat','The','ViDienTu') NOT NULL,
  `NgayThanhToan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `thanhtoan`
--

INSERT INTO `thanhtoan` (`MaThanhToan`, `MaDatPhong`, `SoTien`, `PhuongThuc`, `NgayThanhToan`) VALUES
('TT001', 'DP001', 800000.00, 'TienMat', '2025-10-01 16:19:48'),
('TT002', 'DP002', 1200000.00, 'The', '2025-10-01 16:19:48'),
('TT003', 'DP003', 2500000.00, 'ViDienTu', '2025-10-01 16:19:48'),
('TT004', 'DP004', 3600000.00, 'TienMat', '2025-10-01 16:19:48'),
('TT005', 'DP006', 1300000.00, 'The', '2025-10-01 16:19:48'),
('TT006', 'DP007', 1800000.00, 'TienMat', '2025-10-01 16:19:48'),
('TT007', 'DP008', 1200000.00, 'The', '2025-10-01 16:19:48'),
('TT008', 'DP009', 3900000.00, 'TienMat', '2025-10-01 16:19:48'),
('TT009', 'DP010', 1200000.00, 'ViDienTu', '2025-10-01 16:19:48'),
('TT010', 'DP011', 1260000.00, 'The', '2025-10-01 16:19:48'),
('TT011', 'DP012', 4500000.00, 'TienMat', '2025-10-01 16:19:48'),
('TT012', 'DP005', 0.00, 'TienMat', '2025-10-01 16:19:48'),
('TT1759997187', 'DP1759995096', 800000.00, 'ViDienTu', '2025-10-09 01:06:27');

-- --------------------------------------------------------

--
-- Table structure for table `yeuthich`
--

CREATE TABLE `yeuthich` (
  `MaYeuThich` varchar(20) NOT NULL,
  `MaKhachHang` varchar(20) DEFAULT NULL,
  `MaPhong` varchar(20) DEFAULT NULL,
  `NgayThem` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `yeuthich`
--

INSERT INTO `yeuthich` (`MaYeuThich`, `MaKhachHang`, `MaPhong`, `NgayThem`) VALUES
('YT001', 'KH001', 'P007', '2025-10-01 16:19:48'),
('YT002', 'KH002', 'P005', '2025-10-01 16:19:48'),
('YT003', 'KH003', 'P004', '2025-10-01 16:19:48'),
('YT004', 'KH004', 'P006', '2025-10-01 16:19:48'),
('YT005', 'KH005', 'P003', '2025-10-01 16:19:48'),
('YT006', 'KH006', 'P002', '2025-10-01 16:19:48'),
('YT007', 'KH007', 'P008', '2025-10-01 16:19:48'),
('YT008', 'KH008', 'P009', '2025-10-01 16:19:48'),
('YT009', 'KH009', 'P015', '2025-10-01 16:19:48'),
('YT010', 'KH010', 'P013', '2025-10-01 16:19:48'),
('YT011', 'KH011', 'P010', '2025-10-01 16:19:48'),
('YT012', 'KH012', 'P012', '2025-10-01 16:19:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `danhgia`
--
ALTER TABLE `danhgia`
  ADD PRIMARY KEY (`MaDanhGia`),
  ADD KEY `MaKhachHang` (`MaKhachHang`),
  ADD KEY `MaPhong` (`MaPhong`),
  ADD KEY `fk_danhgia_datphong` (`MaDatPhong`);

--
-- Indexes for table `datdichvu`
--
ALTER TABLE `datdichvu`
  ADD PRIMARY KEY (`MaDatDichVu`),
  ADD KEY `MaDatPhong` (`MaDatPhong`),
  ADD KEY `MaDichVu` (`MaDichVu`);

--
-- Indexes for table `datphong`
--
ALTER TABLE `datphong`
  ADD PRIMARY KEY (`MaDatPhong`),
  ADD KEY `MaKhachHang` (`MaKhachHang`),
  ADD KEY `MaPhong` (`MaPhong`);

--
-- Indexes for table `dichvu`
--
ALTER TABLE `dichvu`
  ADD PRIMARY KEY (`MaDichVu`);

--
-- Indexes for table `hoadon`
--
ALTER TABLE `hoadon`
  ADD PRIMARY KEY (`MaHoaDon`),
  ADD KEY `MaThanhToan` (`MaThanhToan`),
  ADD KEY `MaKhachHang` (`MaKhachHang`);

--
-- Indexes for table `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`MaKhachHang`),
  ADD KEY `fk_khachhang_taikhoan` (`MaTaiKhoan`);

--
-- Indexes for table `lichsutaikhoan`
--
ALTER TABLE `lichsutaikhoan`
  ADD PRIMARY KEY (`MaLichSu`),
  ADD KEY `MaTaiKhoan` (`MaTaiKhoan`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `phong`
--
ALTER TABLE `phong`
  ADD PRIMARY KEY (`MaPhong`);

--
-- Indexes for table `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD PRIMARY KEY (`MaTaiKhoan`),
  ADD UNIQUE KEY `TenDangNhap` (`TenDangNhap`);

--
-- Indexes for table `thanhtoan`
--
ALTER TABLE `thanhtoan`
  ADD PRIMARY KEY (`MaThanhToan`),
  ADD KEY `MaDatPhong` (`MaDatPhong`);

--
-- Indexes for table `yeuthich`
--
ALTER TABLE `yeuthich`
  ADD PRIMARY KEY (`MaYeuThich`),
  ADD KEY `MaKhachHang` (`MaKhachHang`),
  ADD KEY `MaPhong` (`MaPhong`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `danhgia`
--
ALTER TABLE `danhgia`
  ADD CONSTRAINT `danhgia_ibfk_1` FOREIGN KEY (`MaKhachHang`) REFERENCES `khachhang` (`MaKhachHang`),
  ADD CONSTRAINT `danhgia_ibfk_2` FOREIGN KEY (`MaPhong`) REFERENCES `phong` (`MaPhong`),
  ADD CONSTRAINT `fk_danhgia_datphong` FOREIGN KEY (`MaDatPhong`) REFERENCES `datphong` (`MaDatPhong`) ON DELETE CASCADE;

--
-- Constraints for table `datdichvu`
--
ALTER TABLE `datdichvu`
  ADD CONSTRAINT `datdichvu_ibfk_1` FOREIGN KEY (`MaDatPhong`) REFERENCES `datphong` (`MaDatPhong`),
  ADD CONSTRAINT `datdichvu_ibfk_2` FOREIGN KEY (`MaDichVu`) REFERENCES `dichvu` (`MaDichVu`);

--
-- Constraints for table `datphong`
--
ALTER TABLE `datphong`
  ADD CONSTRAINT `datphong_ibfk_1` FOREIGN KEY (`MaKhachHang`) REFERENCES `khachhang` (`MaKhachHang`),
  ADD CONSTRAINT `datphong_ibfk_2` FOREIGN KEY (`MaPhong`) REFERENCES `phong` (`MaPhong`);

--
-- Constraints for table `hoadon`
--
ALTER TABLE `hoadon`
  ADD CONSTRAINT `hoadon_ibfk_1` FOREIGN KEY (`MaThanhToan`) REFERENCES `thanhtoan` (`MaThanhToan`),
  ADD CONSTRAINT `hoadon_ibfk_2` FOREIGN KEY (`MaKhachHang`) REFERENCES `khachhang` (`MaKhachHang`);

--
-- Constraints for table `khachhang`
--
ALTER TABLE `khachhang`
  ADD CONSTRAINT `fk_khachhang_taikhoan` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `taikhoan` (`MaTaiKhoan`);

--
-- Constraints for table `lichsutaikhoan`
--
ALTER TABLE `lichsutaikhoan`
  ADD CONSTRAINT `lichsutaikhoan_ibfk_1` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `taikhoan` (`MaTaiKhoan`);

--
-- Constraints for table `thanhtoan`
--
ALTER TABLE `thanhtoan`
  ADD CONSTRAINT `thanhtoan_ibfk_1` FOREIGN KEY (`MaDatPhong`) REFERENCES `datphong` (`MaDatPhong`);

--
-- Constraints for table `yeuthich`
--
ALTER TABLE `yeuthich`
  ADD CONSTRAINT `yeuthich_ibfk_1` FOREIGN KEY (`MaKhachHang`) REFERENCES `khachhang` (`MaKhachHang`),
  ADD CONSTRAINT `yeuthich_ibfk_2` FOREIGN KEY (`MaPhong`) REFERENCES `phong` (`MaPhong`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
