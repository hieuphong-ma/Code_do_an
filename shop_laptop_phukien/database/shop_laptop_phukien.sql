-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2026 at 06:02 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shop_laptop_phukien`
--

-- --------------------------------------------------------

--
-- Table structure for table `chitietdonhang`
--

CREATE TABLE `chitietdonhang` (
  `MaChiTietDonHang` bigint(20) UNSIGNED NOT NULL,
  `MaDonHang` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `TenSanPhamLucDat` varchar(200) NOT NULL,
  `MaSKULucDat` varchar(60) NOT NULL,
  `SoLuong` int(10) UNSIGNED NOT NULL,
  `DonGia` decimal(15,2) NOT NULL COMMENT 'Gia ban tai thoi diem dat hang',
  `ThanhTien` decimal(15,2) GENERATED ALWAYS AS (`SoLuong` * `DonGia`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chitietgiohang`
--

CREATE TABLE `chitietgiohang` (
  `MaGioHang` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `SoLuong` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `NgayThem` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chitietgiohang`
--

INSERT INTO `chitietgiohang` (`MaGioHang`, `MaSanPham`, `SoLuong`, `NgayThem`) VALUES
(2, 51, 1, '2026-12-15 11:29:21');

-- --------------------------------------------------------

--
-- Table structure for table `chitietkhuyenmai`
--

CREATE TABLE `chitietkhuyenmai` (
  `MaKhuyenMai` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chitietphieunhap`
--

CREATE TABLE `chitietphieunhap` (
  `MaChiTietPhieuNhap` bigint(20) UNSIGNED NOT NULL,
  `MaPhieuNhap` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `SoLuong` int(10) UNSIGNED NOT NULL,
  `DonGiaNhap` decimal(15,2) NOT NULL,
  `DonGiaBan` decimal(15,2) NOT NULL DEFAULT 0.00,
  `ThanhTien` decimal(15,2) GENERATED ALWAYS AS (`SoLuong` * `DonGiaNhap`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chitietphieunhap`
--

INSERT INTO `chitietphieunhap` (`MaChiTietPhieuNhap`, `MaPhieuNhap`, `MaSanPham`, `SoLuong`, `DonGiaNhap`, `DonGiaBan`) VALUES
(1, 1, 14, 10, 0.00, 0.00),
(2, 2, 9, 15, 24000.00, 0.00),
(3, 3, 12, 17, 101000.00, 0.00),
(4, 4, 18, 14, 74000.00, 0.00),
(5, 5, 25, 16, 25000.00, 0.00),
(6, 6, 12, 14, 1000000.00, 5000000000.00),
(7, 7, 11, 19, 1500000.00, 2500000.00),
(8, 8, 13, 7, 1500000.00, 2000000.00),
(9, 9, 4, 14, 15000000.00, 20000000.00),
(10, 10, 27, 10, 15000000.00, 30000000.00),
(11, 11, 51, 6, 20000000.00, 40000000.00);

-- --------------------------------------------------------

--
-- Table structure for table `chitietphieuxuat`
--

CREATE TABLE `chitietphieuxuat` (
  `MaChiTietPhieuXuat` bigint(20) UNSIGNED NOT NULL,
  `MaPhieuXuat` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `SoLuong` int(10) UNSIGNED NOT NULL,
  `GhiChu` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `danhgia`
--

CREATE TABLE `danhgia` (
  `MaDanhGia` bigint(20) UNSIGNED NOT NULL,
  `MaKhachHang` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `SoSao` tinyint(3) UNSIGNED NOT NULL,
  `NoiDung` text DEFAULT NULL,
  `TrangThai` enum('CHO_DUYET','DA_DUYET','TU_CHOI') NOT NULL DEFAULT 'CHO_DUYET',
  `NgayDanhGia` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `danhmuc`
--

CREATE TABLE `danhmuc` (
  `MaDanhMuc` bigint(20) UNSIGNED NOT NULL,
  `TenDanhMuc` varchar(120) NOT NULL,
  `MoTa` text DEFAULT NULL,
  `TrangThai` enum('HIEN','AN') NOT NULL DEFAULT 'HIEN',
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danhmuc`
--

INSERT INTO `danhmuc` (`MaDanhMuc`, `TenDanhMuc`, `MoTa`, `TrangThai`, `NgayTao`) VALUES
(9, 'Laptop Gaming', 'Laptop hiệu năng cao cho game và đồ họa.', 'HIEN', '2026-12-08 05:30:02'),
(10, 'Laptop Văn phòng', 'Mỏng nhẹ, pin trâu, phù hợp học tập và làm việc.', 'HIEN', '2026-12-08 05:30:02'),
(11, 'Chuột', 'Chuột có dây, không dây, gaming.', 'HIEN', '2026-12-08 05:30:02'),
(12, 'Bàn phím', 'Bàn phím cơ và bàn phím văn phòng.', 'HIEN', '2026-12-08 05:30:02'),
(13, 'Tai nghe', 'Tai nghe chụp tai, in-ear, gaming.', 'HIEN', '2026-12-08 05:30:02'),
(14, 'Ổ cứng & Lưu trữ', 'SSD, HDD, thẻ nhớ, USB.', 'HIEN', '2026-12-08 05:30:02'),
(15, 'Balo & Túi', 'Balo, túi chống sốc cho laptop.', 'HIEN', '2026-12-08 05:30:02');

-- --------------------------------------------------------

--
-- Table structure for table `donhang`
--

CREATE TABLE `donhang` (
  `MaDonHang` bigint(20) UNSIGNED NOT NULL,
  `MaKhachHang` bigint(20) UNSIGNED NOT NULL,
  `MaNhanVien` bigint(20) UNSIGNED DEFAULT NULL,
  `MaDonHangCode` varchar(30) NOT NULL,
  `HoTenNguoiNhan` varchar(120) NOT NULL,
  `SoDienThoaiNhan` varchar(15) DEFAULT NULL,
  `DiaChiGiaoHang` varchar(255) NOT NULL,
  `GhiChu` text DEFAULT NULL,
  `TongTienHang` decimal(15,2) NOT NULL DEFAULT 0.00,
  `GiamGia` decimal(15,2) NOT NULL DEFAULT 0.00,
  `PhiVanChuyen` decimal(15,2) NOT NULL DEFAULT 0.00,
  `TongThanhToan` decimal(15,2) NOT NULL DEFAULT 0.00,
  `TrangThai` enum('CHO_XAC_NHAN','DA_XAC_NHAN','DANG_GIAO','DA_GIAO','DA_HUY','TRA_HANG') NOT NULL DEFAULT 'CHO_XAC_NHAN',
  `NgayDat` datetime NOT NULL DEFAULT current_timestamp(),
  `NgayCapNhat` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `giamgiasanpham`
--

CREATE TABLE `giamgiasanpham` (
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `ThuTu` tinyint(3) UNSIGNED NOT NULL COMMENT 'Thứ tự mốc (1 = chạy đầu tiên)',
  `PhanTram` decimal(5,2) NOT NULL COMMENT 'Phần trăm giảm của mốc',
  `SoNgay` smallint(5) UNSIGNED NOT NULL COMMENT 'Số ngày áp dụng mốc này'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `giamgiasanpham`
--

INSERT INTO `giamgiasanpham` (`MaSanPham`, `ThuTu`, `PhanTram`, `SoNgay`) VALUES
(51, 1, 30.00, 3);

-- --------------------------------------------------------

--
-- Table structure for table `giohang`
--

CREATE TABLE `giohang` (
  `MaGioHang` bigint(20) UNSIGNED NOT NULL,
  `MaKhachHang` bigint(20) UNSIGNED NOT NULL,
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp(),
  `NgayCapNhat` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `giohang`
--

INSERT INTO `giohang` (`MaGioHang`, `MaKhachHang`, `NgayTao`, `NgayCapNhat`) VALUES
(2, 2, '2026-12-09 22:08:01', '2026-12-09 22:08:01');

-- --------------------------------------------------------

--
-- Table structure for table `khachhang`
--

CREATE TABLE `khachhang` (
  `MaKhachHang` bigint(20) UNSIGNED NOT NULL,
  `MaTaiKhoan` bigint(20) UNSIGNED NOT NULL,
  `HoTen` varchar(120) NOT NULL,
  `NgaySinh` date DEFAULT NULL,
  `GioiTinh` enum('NAM','NU','KHAC') DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `GhiChu` text DEFAULT NULL,
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `khachhang`
--

INSERT INTO `khachhang` (`MaKhachHang`, `MaTaiKhoan`, `HoTen`, `NgaySinh`, `GioiTinh`, `DiaChi`, `GhiChu`, `NgayTao`) VALUES
(1, 2, 'NTD', NULL, NULL, NULL, NULL, '2026-12-06 16:10:22'),
(2, 6, 'phong', NULL, NULL, NULL, NULL, '2026-12-09 22:08:01');

-- --------------------------------------------------------

--
-- Table structure for table `khuyenmai`
--

CREATE TABLE `khuyenmai` (
  `MaKhuyenMai` bigint(20) UNSIGNED NOT NULL,
  `MaKhuyenMaiCode` varchar(40) NOT NULL,
  `TenKhuyenMai` varchar(180) NOT NULL,
  `MoTa` text DEFAULT NULL,
  `LoaiGiamGia` enum('PHAN_TRAM','SO_TIEN') NOT NULL,
  `GiaTriGiam` decimal(15,2) NOT NULL,
  `DonHangToiThieu` decimal(15,2) NOT NULL DEFAULT 0.00,
  `GiamToiDa` decimal(15,2) DEFAULT NULL,
  `NgayBatDau` datetime NOT NULL,
  `NgayKetThuc` datetime NOT NULL,
  `SoLuongSuDung` int(10) UNSIGNED DEFAULT NULL,
  `TrangThai` enum('HOAT_DONG','TAM_DUNG','HET_HAN') NOT NULL DEFAULT 'HOAT_DONG'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lichsudonhang`
--

CREATE TABLE `lichsudonhang` (
  `MaLichSu` bigint(20) UNSIGNED NOT NULL,
  `MaDonHang` bigint(20) UNSIGNED NOT NULL,
  `MaNhanVien` bigint(20) UNSIGNED DEFAULT NULL,
  `TrangThaiCu` varchar(30) DEFAULT NULL,
  `TrangThaiMoi` varchar(30) NOT NULL,
  `GhiChu` varchar(500) DEFAULT NULL,
  `ThoiGian` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nhacungcap`
--

CREATE TABLE `nhacungcap` (
  `MaNhaCungCap` bigint(20) UNSIGNED NOT NULL,
  `TenNhaCungCap` varchar(180) NOT NULL,
  `NguoiLienHe` varchar(120) DEFAULT NULL,
  `SoDienThoai` varchar(20) DEFAULT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `TrangThai` enum('HOAT_DONG','NGUNG_HOP_TAC') NOT NULL DEFAULT 'HOAT_DONG',
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nhacungcap`
--

INSERT INTO `nhacungcap` (`MaNhaCungCap`, `TenNhaCungCap`, `NguoiLienHe`, `SoDienThoai`, `Email`, `DiaChi`, `TrangThai`, `NgayTao`) VALUES
(1, 'Công ty Phân phối Digiworld', 'Phạm Minh', '0281234567', 'sales@digiworld.vn', 'TP. Hồ Chí Minh', 'HOAT_DONG', '2026-12-06 16:06:56');

-- --------------------------------------------------------

--
-- Table structure for table `nhanvien`
--

CREATE TABLE `nhanvien` (
  `MaNhanVien` bigint(20) UNSIGNED NOT NULL,
  `MaTaiKhoan` bigint(20) UNSIGNED NOT NULL,
  `HoTen` varchar(120) NOT NULL,
  `ChucVu` varchar(100) DEFAULT NULL,
  `NgayVaoLam` date DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `TrangThai` enum('DANG_LAM','NGHI_VIEC') NOT NULL DEFAULT 'DANG_LAM'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nhanvien`
--

INSERT INTO `nhanvien` (`MaNhanVien`, `MaTaiKhoan`, `HoTen`, `ChucVu`, `NgayVaoLam`, `DiaChi`, `TrangThai`) VALUES
(4, 5, 'Quản Trị Viên', 'Quản trị hệ thống', '2026-12-08', NULL, 'DANG_LAM');

-- --------------------------------------------------------

--
-- Table structure for table `phieunhap`
--

CREATE TABLE `phieunhap` (
  `MaPhieuNhap` bigint(20) UNSIGNED NOT NULL,
  `MaNhaCungCap` bigint(20) UNSIGNED NOT NULL,
  `MaNhanVien` bigint(20) UNSIGNED NOT NULL,
  `MaPhieuNhapCode` varchar(30) NOT NULL,
  `NgayNhap` datetime NOT NULL DEFAULT current_timestamp(),
  `TongTienNhap` decimal(15,2) NOT NULL DEFAULT 0.00,
  `GhiChu` text DEFAULT NULL,
  `TrangThai` enum('TAO_MOI','DA_XAC_NHAN','DA_HUY') NOT NULL DEFAULT 'TAO_MOI'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phieunhap`
--

INSERT INTO `phieunhap` (`MaPhieuNhap`, `MaNhaCungCap`, `MaNhanVien`, `MaPhieuNhapCode`, `NgayNhap`, `TongTienNhap`, `GhiChu`, `TrangThai`) VALUES
(10, 1, 4, 'PN261208053104726', '2026-12-08 05:31:04', 150000000.00, NULL, 'DA_XAC_NHAN'),
(11, 1, 4, 'PN261215112502788', '2026-12-15 11:25:02', 120000000.00, NULL, 'DA_XAC_NHAN');

-- --------------------------------------------------------

--
-- Table structure for table `phieuxuat`
--

CREATE TABLE `phieuxuat` (
  `MaPhieuXuat` bigint(20) UNSIGNED NOT NULL,
  `MaNhanVien` bigint(20) UNSIGNED NOT NULL,
  `MaPhieuXuatCode` varchar(30) NOT NULL,
  `LoaiXuat` enum('BAN_HANG','DIEU_CHUYEN','HU_HONG','KHAC') NOT NULL DEFAULT 'KHAC',
  `NgayXuat` datetime NOT NULL DEFAULT current_timestamp(),
  `LyDo` text DEFAULT NULL,
  `TrangThai` enum('TAO_MOI','DA_XAC_NHAN','DA_HUY') NOT NULL DEFAULT 'TAO_MOI',
  `MaDonHang` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sanpham`
--

CREATE TABLE `sanpham` (
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `MaDanhMuc` bigint(20) UNSIGNED NOT NULL,
  `TenSanPham` varchar(200) NOT NULL,
  `MaSKU` varchar(60) NOT NULL,
  `MoTa` text DEFAULT NULL,
  `RAM` varchar(50) DEFAULT NULL,
  `VGA` varchar(100) DEFAULT NULL,
  `SSD` varchar(50) DEFAULT NULL,
  `GiaNhap` decimal(15,2) NOT NULL DEFAULT 0.00,
  `GiaBan` decimal(15,2) NOT NULL,
  `GiamGiaBatDau` date DEFAULT NULL COMMENT 'Ngày bắt đầu mốc giảm giá đầu tiên',
  `SoLuongTon` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `HinhAnh` varchar(500) DEFAULT NULL,
  `TrangThai` enum('HIEN','AN') NOT NULL DEFAULT 'HIEN' COMMENT 'AN la an khoi website, khong xoa ban ghi',
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp(),
  `NgayCapNhat` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `GiamGia_NgayBatDau` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Table structure for table `taikhoan`
--

CREATE TABLE `taikhoan` (
  `MaTaiKhoan` bigint(20) UNSIGNED NOT NULL,
  `TenDangNhap` varchar(50) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `MatKhau` varchar(255) NOT NULL,
  `SoDienThoai` varchar(15) DEFAULT NULL,
  `VaiTro` enum('KHACH_HANG','NHAN_VIEN','QUAN_TRI') NOT NULL DEFAULT 'KHACH_HANG',
  `TrangThai` enum('HOAT_DONG','KHOA') NOT NULL DEFAULT 'HOAT_DONG',
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp(),
  `NgayCapNhat` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `taikhoan`
--

INSERT INTO `taikhoan` (`MaTaiKhoan`, `TenDangNhap`, `Email`, `MatKhau`, `SoDienThoai`, `VaiTro`, `TrangThai`, `NgayTao`, `NgayCapNhat`) VALUES
(5, 'admin', 'admin@techzone.vn', '$2y$12$ehxJCx7Buh8GodQGIEohSusTA17Q0Inb4Xctc5o9Mma.WMoOiUfJ6', '0900000001', 'QUAN_TRI', 'HOAT_DONG', '2026-12-08 05:30:02', '2026-12-08 05:30:02'),
(6, 'phong', 'bant63307@gmail.com', '$2y$12$uBRvbmpCMav.aE6UavGNfONuntUeGvxdEs.sslS8YG6DgEzPPlenm', '0919053569', 'KHACH_HANG', 'HOAT_DONG', '2026-12-09 22:08:01', '2026-12-09 22:08:01');

-- --------------------------------------------------------

--
-- Table structure for table `thanhtoan`
--

CREATE TABLE `thanhtoan` (
  `MaThanhToan` bigint(20) UNSIGNED NOT NULL,
  `MaDonHang` bigint(20) UNSIGNED NOT NULL,
  `PhuongThuc` enum('COD','CHUYEN_KHOAN','THE','VI_DIEN_TU') NOT NULL,
  `SoTien` decimal(15,2) NOT NULL,
  `MaGiaoDich` varchar(120) DEFAULT NULL,
  `TrangThai` enum('CHO_THANH_TOAN','THANH_CONG','THAT_BAI','HOAN_TIEN') NOT NULL DEFAULT 'CHO_THANH_TOAN',
  `NgayThanhToan` datetime DEFAULT NULL,
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD PRIMARY KEY (`MaChiTietDonHang`),
  ADD UNIQUE KEY `uq_ctdonhang_donhang_sanpham` (`MaDonHang`,`MaSanPham`),
  ADD KEY `idx_ctdonhang_sanpham` (`MaSanPham`);

--
-- Indexes for table `chitietgiohang`
--
ALTER TABLE `chitietgiohang`
  ADD PRIMARY KEY (`MaGioHang`,`MaSanPham`),
  ADD KEY `idx_ctgiohang_sanpham` (`MaSanPham`);

--
-- Indexes for table `chitietkhuyenmai`
--
ALTER TABLE `chitietkhuyenmai`
  ADD PRIMARY KEY (`MaKhuyenMai`,`MaSanPham`),
  ADD KEY `idx_ctkhuyenmai_sanpham` (`MaSanPham`);

--
-- Indexes for table `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  ADD PRIMARY KEY (`MaChiTietPhieuNhap`),
  ADD KEY `idx_ctphieunhap_phieunhap` (`MaPhieuNhap`),
  ADD KEY `idx_ctphieunhap_sanpham` (`MaSanPham`);

--
-- Indexes for table `chitietphieuxuat`
--
ALTER TABLE `chitietphieuxuat`
  ADD PRIMARY KEY (`MaChiTietPhieuXuat`),
  ADD KEY `idx_ctphieuxuat_phieuxuat` (`MaPhieuXuat`),
  ADD KEY `idx_ctphieuxuat_sanpham` (`MaSanPham`);

--
-- Indexes for table `danhgia`
--
ALTER TABLE `danhgia`
  ADD PRIMARY KEY (`MaDanhGia`),
  ADD UNIQUE KEY `uq_danhgia_khachhang_sanpham` (`MaKhachHang`,`MaSanPham`),
  ADD KEY `idx_danhgia_sanpham_trangthai` (`MaSanPham`,`TrangThai`),
  ADD KEY `idx_danhgia_khachhang` (`MaKhachHang`);

--
-- Indexes for table `danhmuc`
--
ALTER TABLE `danhmuc`
  ADD PRIMARY KEY (`MaDanhMuc`),
  ADD UNIQUE KEY `uq_danhmuc_ten` (`TenDanhMuc`),
  ADD KEY `idx_danhmuc_trangthai_ten` (`TrangThai`,`TenDanhMuc`);

--
-- Indexes for table `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`MaDonHang`),
  ADD UNIQUE KEY `uq_donhang_code` (`MaDonHangCode`),
  ADD KEY `idx_donhang_khachhang_ngay` (`MaKhachHang`,`NgayDat`),
  ADD KEY `idx_donhang_nhanvien_ngay` (`MaNhanVien`,`NgayDat`),
  ADD KEY `idx_donhang_trangthai_ngay` (`TrangThai`,`NgayDat`);

--
-- Indexes for table `giamgiasanpham`
--
ALTER TABLE `giamgiasanpham`
  ADD PRIMARY KEY (`MaSanPham`,`ThuTu`);

--
-- Indexes for table `giohang`
--
ALTER TABLE `giohang`
  ADD PRIMARY KEY (`MaGioHang`),
  ADD UNIQUE KEY `uq_giohang_khachhang` (`MaKhachHang`);

--
-- Indexes for table `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`MaKhachHang`),
  ADD UNIQUE KEY `uq_khachhang_taikhoan` (`MaTaiKhoan`),
  ADD KEY `idx_khachhang_hoten` (`HoTen`);

--
-- Indexes for table `khuyenmai`
--
ALTER TABLE `khuyenmai`
  ADD PRIMARY KEY (`MaKhuyenMai`),
  ADD UNIQUE KEY `uq_khuyenmai_code` (`MaKhuyenMaiCode`),
  ADD KEY `idx_khuyenmai_trangthai_thoigian` (`TrangThai`,`NgayBatDau`,`NgayKetThuc`);

--
-- Indexes for table `lichsudonhang`
--
ALTER TABLE `lichsudonhang`
  ADD PRIMARY KEY (`MaLichSu`),
  ADD KEY `idx_lichsu_donhang_thoigian` (`MaDonHang`,`ThoiGian`),
  ADD KEY `idx_lichsu_nhanvien` (`MaNhanVien`);

--
-- Indexes for table `nhacungcap`
--
ALTER TABLE `nhacungcap`
  ADD PRIMARY KEY (`MaNhaCungCap`),
  ADD KEY `idx_nhacungcap_ten` (`TenNhaCungCap`),
  ADD KEY `idx_nhacungcap_sdt` (`SoDienThoai`);

--
-- Indexes for table `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD PRIMARY KEY (`MaNhanVien`),
  ADD UNIQUE KEY `uq_nhanvien_taikhoan` (`MaTaiKhoan`),
  ADD KEY `idx_nhanvien_hoten` (`HoTen`),
  ADD KEY `idx_nhanvien_trangthai` (`TrangThai`);

--
-- Indexes for table `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD PRIMARY KEY (`MaPhieuNhap`),
  ADD UNIQUE KEY `uq_phieunhap_code` (`MaPhieuNhapCode`),
  ADD KEY `idx_phieunhap_nhacungcap_ngay` (`MaNhaCungCap`,`NgayNhap`),
  ADD KEY `idx_phieunhap_nhanvien_ngay` (`MaNhanVien`,`NgayNhap`);

--
-- Indexes for table `phieuxuat`
--
ALTER TABLE `phieuxuat`
  ADD PRIMARY KEY (`MaPhieuXuat`),
  ADD UNIQUE KEY `uq_phieuxuat_code` (`MaPhieuXuatCode`),
  ADD UNIQUE KEY `uq_phieuxuat_madonhang` (`MaDonHang`),
  ADD KEY `idx_phieuxuat_nhanvien_ngay` (`MaNhanVien`,`NgayXuat`),
  ADD KEY `idx_phieuxuat_loai_trangthai` (`LoaiXuat`,`TrangThai`);

--
-- Indexes for table `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`MaSanPham`),
  ADD UNIQUE KEY `uq_sanpham_sku` (`MaSKU`),
  ADD KEY `idx_sanpham_danhmuc_trangthai_ten` (`MaDanhMuc`,`TrangThai`,`TenSanPham`),
  ADD KEY `idx_sanpham_trangthai_ten` (`TrangThai`,`TenSanPham`),
  ADD KEY `idx_sanpham_giaban` (`GiaBan`),
  ADD KEY `idx_sanpham_tontai_trangthai` (`SoLuongTon`,`TrangThai`);
ALTER TABLE `sanpham` ADD FULLTEXT KEY `ft_sanpham_ten_mota` (`TenSanPham`,`MoTa`);

--
-- Indexes for table `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD PRIMARY KEY (`MaTaiKhoan`),
  ADD UNIQUE KEY `uq_taikhoan_tendangnhap` (`TenDangNhap`),
  ADD UNIQUE KEY `uq_taikhoan_email` (`Email`),
  ADD KEY `idx_taikhoan_sodienthoai` (`SoDienThoai`),
  ADD KEY `idx_taikhoan_vaitro_trangthai` (`VaiTro`,`TrangThai`);

--
-- Indexes for table `thanhtoan`
--
ALTER TABLE `thanhtoan`
  ADD PRIMARY KEY (`MaThanhToan`),
  ADD UNIQUE KEY `uq_thanhtoan_magiaodich` (`MaGiaoDich`),
  ADD KEY `idx_thanhtoan_donhang_trangthai` (`MaDonHang`,`TrangThai`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  MODIFY `MaChiTietDonHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  MODIFY `MaChiTietPhieuNhap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `chitietphieuxuat`
--
ALTER TABLE `chitietphieuxuat`
  MODIFY `MaChiTietPhieuXuat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `danhgia`
--
ALTER TABLE `danhgia`
  MODIFY `MaDanhGia` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `danhmuc`
--
ALTER TABLE `danhmuc`
  MODIFY `MaDanhMuc` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `donhang`
--
ALTER TABLE `donhang`
  MODIFY `MaDonHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `giohang`
--
ALTER TABLE `giohang`
  MODIFY `MaGioHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `MaKhachHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `khuyenmai`
--
ALTER TABLE `khuyenmai`
  MODIFY `MaKhuyenMai` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lichsudonhang`
--
ALTER TABLE `lichsudonhang`
  MODIFY `MaLichSu` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `nhacungcap`
--
ALTER TABLE `nhacungcap`
  MODIFY `MaNhaCungCap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `nhanvien`
--
ALTER TABLE `nhanvien`
  MODIFY `MaNhanVien` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `phieunhap`
--
ALTER TABLE `phieunhap`
  MODIFY `MaPhieuNhap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `phieuxuat`
--
ALTER TABLE `phieuxuat`
  MODIFY `MaPhieuXuat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `MaSanPham` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `taikhoan`
--
ALTER TABLE `taikhoan`
  MODIFY `MaTaiKhoan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `thanhtoan`
--
ALTER TABLE `thanhtoan`
  MODIFY `MaThanhToan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD CONSTRAINT `fk_ctdonhang_donhang` FOREIGN KEY (`MaDonHang`) REFERENCES `donhang` (`MaDonHang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctdonhang_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Constraints for table `chitietgiohang`
--
ALTER TABLE `chitietgiohang`
  ADD CONSTRAINT `fk_ctgiohang_giohang` FOREIGN KEY (`MaGioHang`) REFERENCES `giohang` (`MaGioHang`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctgiohang_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Constraints for table `chitietkhuyenmai`
--
ALTER TABLE `chitietkhuyenmai`
  ADD CONSTRAINT `fk_ctkhuyenmai_khuyenmai` FOREIGN KEY (`MaKhuyenMai`) REFERENCES `khuyenmai` (`MaKhuyenMai`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctkhuyenmai_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Constraints for table `giamgiasanpham`
--
ALTER TABLE `giamgiasanpham`
  ADD CONSTRAINT `fk_giamgia_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`MaSanPham`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
