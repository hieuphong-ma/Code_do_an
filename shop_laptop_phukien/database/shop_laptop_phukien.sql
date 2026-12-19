-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 19, 2026 lúc 03:41 AM
-- Phiên bản máy phục vụ: 10.11.19-MariaDB
-- Phiên bản PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `shop_laptop_phukien`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietdonhang`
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

--
-- Đang đổ dữ liệu cho bảng `chitietdonhang`
--

INSERT INTO `chitietdonhang` (`MaChiTietDonHang`, `MaDonHang`, `MaSanPham`, `TenSanPhamLucDat`, `MaSKULucDat`, `SoLuong`, `DonGia`) VALUES
(8, 8, 62, 'Bàn phím cơ AULA S75 Pro', 'BP-AULA-S75', 1, 600000.00),
(9, 9, 62, 'Bàn phím cơ AULA S75 Pro', 'BP-AULA-S75', 1, 600000.00),
(10, 10, 62, 'Bàn phím cơ AULA S75 Pro', 'BP-AULA-S75', 1, 600000.00),
(11, 11, 62, 'Bàn phím cơ AULA S75 Pro', 'BP-AULA-S75', 1, 600000.00),
(12, 12, 62, 'Bàn phím cơ AULA S75 Pro', 'BP-AULA-S75', 1, 600000.00),
(13, 13, 62, 'Bàn phím cơ AULA S75 Pro', 'BP-AULA-S75', 1, 600000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietgiohang`
--

CREATE TABLE `chitietgiohang` (
  `MaGioHang` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `SoLuong` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `NgayThem` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietkhuyenmai`
--

CREATE TABLE `chitietkhuyenmai` (
  `MaKhuyenMai` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietphieunhap`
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
-- Đang đổ dữ liệu cho bảng `chitietphieunhap`
--

INSERT INTO `chitietphieunhap` (`MaChiTietPhieuNhap`, `MaPhieuNhap`, `MaSanPham`, `SoLuong`, `DonGiaNhap`, `DonGiaBan`) VALUES
(17, 17, 62, 10, 500000.00, 700000.00),
(18, 18, 62, 15, 300000.00, 600000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietphieuxuat`
--

CREATE TABLE `chitietphieuxuat` (
  `MaChiTietPhieuXuat` bigint(20) UNSIGNED NOT NULL,
  `MaPhieuXuat` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `SoLuong` int(10) UNSIGNED NOT NULL,
  `GhiChu` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chitietphieuxuat`
--

INSERT INTO `chitietphieuxuat` (`MaChiTietPhieuXuat`, `MaPhieuXuat`, `MaSanPham`, `SoLuong`, `GhiChu`) VALUES
(5, 5, 62, 1, 'Xuất theo đơn hàng DH261217013655718'),
(6, 6, 62, 1, 'Xuất theo đơn hàng DH261217014342343'),
(7, 7, 62, 1, 'Xuất theo đơn hàng DH261217022246283'),
(8, 8, 62, 1, 'Xuất theo đơn hàng DH261217163726792'),
(9, 9, 62, 1, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danhgia`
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

--
-- Đang đổ dữ liệu cho bảng `danhgia`
--

INSERT INTO `danhgia` (`MaDanhGia`, `MaKhachHang`, `MaSanPham`, `SoSao`, `NoiDung`, `TrangThai`, `NgayDanhGia`) VALUES
(1, 4, 62, 5, 'ok', 'DA_DUYET', '2026-12-17 04:32:01');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danhmuc`
--

CREATE TABLE `danhmuc` (
  `MaDanhMuc` bigint(20) UNSIGNED NOT NULL,
  `TenDanhMuc` varchar(120) NOT NULL,
  `MoTa` text DEFAULT NULL,
  `TrangThai` enum('HIEN','AN') NOT NULL DEFAULT 'HIEN',
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danhmuc`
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
-- Cấu trúc bảng cho bảng `donhang`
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

--
-- Đang đổ dữ liệu cho bảng `donhang`
--

INSERT INTO `donhang` (`MaDonHang`, `MaKhachHang`, `MaNhanVien`, `MaDonHangCode`, `HoTenNguoiNhan`, `SoDienThoaiNhan`, `DiaChiGiaoHang`, `GhiChu`, `TongTienHang`, `GiamGia`, `PhiVanChuyen`, `TongThanhToan`, `TrangThai`, `NgayDat`, `NgayCapNhat`) VALUES
(8, 4, 7, 'DH261217013655718', 'NTD', '0336822435', 'Shanghai, China', NULL, 600000.00, 0.00, 30000.00, 630000.00, 'DA_GIAO', '2026-12-17 01:36:55', '2026-12-17 01:42:55'),
(9, 4, 8, 'DH261217014342343', 'NTD', '0336822435', 'Shanghai, China', NULL, 600000.00, 0.00, 30000.00, 630000.00, 'DA_XAC_NHAN', '2026-12-17 01:43:42', '2026-12-17 01:44:01'),
(10, 4, 7, 'DH261217022246283', 'NTD', '0336822435', 'Shanghai, China', NULL, 600000.00, 0.00, 30000.00, 630000.00, 'DA_HUY', '2026-12-17 02:22:46', '2026-12-17 03:39:14'),
(11, 4, 7, 'DH261217163726792', 'NTD', '0336822435', 'Tokyo, Japan', '3h cj', 600000.00, 0.00, 30000.00, 630000.00, 'DA_XAC_NHAN', '2026-12-17 16:37:26', '2026-12-19 08:26:40'),
(12, 4, NULL, 'DH261219082614396', 'NTD', '0336822435', 'Shanghai, China', NULL, 600000.00, 0.00, 30000.00, 630000.00, 'DA_HUY', '2026-12-19 08:26:14', '2026-12-19 08:26:22'),
(13, 4, NULL, 'DH261219082723250', 'NTD', '0336822435', 'Shanghai, China', NULL, 600000.00, 0.00, 30000.00, 630000.00, 'CHO_XAC_NHAN', '2026-12-19 08:27:23', '2026-12-19 08:27:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `giamgiasanpham`
--

CREATE TABLE `giamgiasanpham` (
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `ThuTu` tinyint(3) UNSIGNED NOT NULL COMMENT 'Thứ tự mốc (1 = chạy đầu tiên)',
  `PhanTram` decimal(5,2) NOT NULL COMMENT 'Phần trăm giảm của mốc',
  `SoNgay` smallint(5) UNSIGNED NOT NULL COMMENT 'Số ngày áp dụng mốc này'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `giohang`
--

CREATE TABLE `giohang` (
  `MaGioHang` bigint(20) UNSIGNED NOT NULL,
  `MaKhachHang` bigint(20) UNSIGNED NOT NULL,
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp(),
  `NgayCapNhat` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `giohang`
--

INSERT INTO `giohang` (`MaGioHang`, `MaKhachHang`, `NgayTao`, `NgayCapNhat`) VALUES
(4, 4, '2026-12-17 01:17:05', '2026-12-17 01:17:05');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khachhang`
--

CREATE TABLE `khachhang` (
  `MaKhachHang` bigint(20) UNSIGNED NOT NULL,
  `MaTaiKhoan` bigint(20) UNSIGNED NOT NULL,
  `HoTen` varchar(120) NOT NULL,
  `NgaySinh` date DEFAULT NULL,
  `GioiTinh` enum('NAM','NU','KHAC') DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `GhiChu` text DEFAULT NULL,
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp(),
  `Avatar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `khachhang`
--

INSERT INTO `khachhang` (`MaKhachHang`, `MaTaiKhoan`, `HoTen`, `NgaySinh`, `GioiTinh`, `DiaChi`, `GhiChu`, `NgayTao`, `Avatar`) VALUES
(4, 11, 'NTD', NULL, 'NAM', NULL, NULL, '2026-12-17 01:17:05', 'avatar_4_6bb9b77bad4b36f1.png');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khuyenmai`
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
-- Cấu trúc bảng cho bảng `lichsudonhang`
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

--
-- Đang đổ dữ liệu cho bảng `lichsudonhang`
--

INSERT INTO `lichsudonhang` (`MaLichSu`, `MaDonHang`, `MaNhanVien`, `TrangThaiCu`, `TrangThaiMoi`, `GhiChu`, `ThoiGian`) VALUES
(28, 8, NULL, NULL, 'CHO_XAC_NHAN', 'Khách hàng đặt hàng', '2026-12-17 01:36:55'),
(29, 8, 7, 'CHO_XAC_NHAN', 'DA_XAC_NHAN', NULL, '2026-12-17 01:42:16'),
(30, 8, 7, 'DA_XAC_NHAN', 'DANG_GIAO', NULL, '2026-12-17 01:42:21'),
(31, 8, NULL, 'DANG_GIAO', 'DA_GIAO', 'Khách hàng xác nhận đã nhận hàng', '2026-12-17 01:42:55'),
(32, 9, NULL, NULL, 'CHO_XAC_NHAN', 'Khách hàng đặt hàng', '2026-12-17 01:43:42'),
(33, 9, 8, 'CHO_XAC_NHAN', 'DA_XAC_NHAN', NULL, '2026-12-17 01:44:01'),
(34, 10, NULL, NULL, 'CHO_XAC_NHAN', 'Khách hàng đặt hàng', '2026-12-17 02:22:46'),
(35, 10, 7, 'CHO_XAC_NHAN', 'DA_XAC_NHAN', NULL, '2026-12-17 02:23:06'),
(36, 10, NULL, 'DA_XAC_NHAN', 'DA_HUY', 'Khách hàng hủy đơn', '2026-12-17 03:39:14'),
(37, 11, NULL, NULL, 'CHO_XAC_NHAN', 'Khách hàng đặt hàng', '2026-12-17 16:37:26'),
(38, 12, NULL, NULL, 'CHO_XAC_NHAN', 'Khách hàng đặt hàng', '2026-12-19 08:26:14'),
(39, 12, NULL, 'CHO_XAC_NHAN', 'DA_HUY', 'Khách hàng hủy đơn', '2026-12-19 08:26:22'),
(40, 11, 7, 'CHO_XAC_NHAN', 'DA_XAC_NHAN', NULL, '2026-12-19 08:26:40'),
(41, 13, NULL, NULL, 'CHO_XAC_NHAN', 'Khách hàng đặt hàng', '2026-12-19 08:27:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhacungcap`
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
-- Đang đổ dữ liệu cho bảng `nhacungcap`
--

INSERT INTO `nhacungcap` (`MaNhaCungCap`, `TenNhaCungCap`, `NguoiLienHe`, `SoDienThoai`, `Email`, `DiaChi`, `TrangThai`, `NgayTao`) VALUES
(1, 'Công ty Phân phối Digiworld', 'Phạm Minh', '0281234567', 'sales@digiworld.vn', 'TP. Hồ Chí Minh', 'HOAT_DONG', '2026-12-06 16:06:56');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhanvien`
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
-- Đang đổ dữ liệu cho bảng `nhanvien`
--

INSERT INTO `nhanvien` (`MaNhanVien`, `MaTaiKhoan`, `HoTen`, `ChucVu`, `NgayVaoLam`, `DiaChi`, `TrangThai`) VALUES
(4, 5, 'Quản Trị Viên', 'Quản trị hệ thống', '2026-12-08', NULL, 'DANG_LAM'),
(5, 7, 'Quản Trị Viên', 'Quản trị hệ thống', '2026-12-16', NULL, 'DANG_LAM'),
(6, 9, 'nv1', NULL, '2026-12-17', NULL, 'DANG_LAM'),
(7, 10, 'Quản Trị Viên', 'Quản trị hệ thống', '2026-12-17', NULL, 'DANG_LAM'),
(8, 12, 'nv1', 'NV kho', '2026-12-17', NULL, 'DANG_LAM');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieunhap`
--

CREATE TABLE `phieunhap` (
  `MaPhieuNhap` bigint(20) UNSIGNED NOT NULL,
  `MaNhaCungCap` bigint(20) UNSIGNED NOT NULL,
  `MaNhanVien` bigint(20) UNSIGNED NOT NULL,
  `MaPhieuNhapCode` varchar(30) NOT NULL,
  `NgayNhap` datetime NOT NULL DEFAULT current_timestamp(),
  `TongTienNhap` decimal(15,2) NOT NULL DEFAULT 0.00,
  `GhiChu` text DEFAULT NULL,
  `TrangThai` enum('TAO_MOI','DA_XAC_NHAN','DA_HUY') NOT NULL DEFAULT 'TAO_MOI',
  `MaNhanVienXacNhan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phieunhap`
--

INSERT INTO `phieunhap` (`MaPhieuNhap`, `MaNhaCungCap`, `MaNhanVien`, `MaPhieuNhapCode`, `NgayNhap`, `TongTienNhap`, `GhiChu`, `TrangThai`, `MaNhanVienXacNhan`) VALUES
(17, 1, 8, 'PN261217012055475', '2026-12-17 01:20:55', 5000000.00, NULL, 'DA_XAC_NHAN', 7),
(18, 1, 8, 'PN261217013208388', '2026-12-17 01:32:08', 4500000.00, NULL, 'DA_XAC_NHAN', 7);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieuxuat`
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

--
-- Đang đổ dữ liệu cho bảng `phieuxuat`
--

INSERT INTO `phieuxuat` (`MaPhieuXuat`, `MaNhanVien`, `MaPhieuXuatCode`, `LoaiXuat`, `NgayXuat`, `LyDo`, `TrangThai`, `MaDonHang`) VALUES
(5, 7, 'PX261217014216632', 'BAN_HANG', '2026-12-17 01:42:16', 'Xuất hàng cho đơn hàng DH261217013655718', 'DA_XAC_NHAN', 8),
(6, 8, 'PX261217014401138', 'BAN_HANG', '2026-12-17 01:44:01', 'Xuất hàng cho đơn hàng DH261217014342343', 'DA_XAC_NHAN', 9),
(7, 7, 'PX261217022306160', 'BAN_HANG', '2026-12-17 02:23:06', 'Xuất hàng cho đơn hàng DH261217022246283', 'DA_HUY', 10),
(8, 7, 'PX261219082640368', 'BAN_HANG', '2026-12-19 08:26:40', 'Xuất hàng cho đơn hàng DH261217163726792', 'DA_XAC_NHAN', 11),
(9, 7, 'PX261219084607227', 'DIEU_CHUYEN', '2026-12-19 08:46:07', 'tạo lại', 'DA_HUY', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sanpham`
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

--
-- Đang đổ dữ liệu cho bảng `sanpham`
--

INSERT INTO `sanpham` (`MaSanPham`, `MaDanhMuc`, `TenSanPham`, `MaSKU`, `MoTa`, `RAM`, `VGA`, `SSD`, `GiaNhap`, `GiaBan`, `GiamGiaBatDau`, `SoLuongTon`, `HinhAnh`, `TrangThai`, `NgayTao`, `NgayCapNhat`, `GiamGia_NgayBatDau`) VALUES
(53, 9, 'Laptop Acer Gaming Aspire 7 A715-59G-53RH', 'LTG-ACER-53RH', '1. Mô tả tổng quan sản phẩm\r\nLaptop Acer Gaming Aspire 7 A715-59G-53RH là mẫu laptop gaming hướng đến học sinh, sinh viên, nhân viên văn phòng và người dùng có nhu cầu giải trí, làm việc với hiệu năng cao. Sở hữu thiết kế mạnh mẽ, hiện đại cùng cấu hình ấn tượng, sản phẩm đáp ứng tốt các tác vụ học tập, lập trình, thiết kế đồ họa và chơi game.\r\n\r\nMáy được trang bị bộ vi xử lý Intel Core 5 210H kết hợp card đồ họa rời NVIDIA GeForce RTX 4050 6GB, mang đến khả năng xử lý đa nhiệm và đồ họa tốt. Bên cạnh đó, màn hình 15.6 inch Full HD với tần số quét 144Hz giúp hình ảnh hiển thị mượt mà, phù hợp với các tựa game yêu cầu tốc độ phản hồi cao.\r\n2. Thông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	Acer\r\nModel	A715-59G-53RH\r\nCPU	Intel Core 5 210H\r\nSố nhân / luồng	8 nhân / 12 luồng\r\nGPU	NVIDIA GeForce RTX 4050 6GB\r\nRAM	16GB DDR4\r\nỔ cứng	512GB SSD NVMe\r\nMàn hình	15.6 inch IPS\r\nĐộ phân giải	Full HD 1920 × 1080\r\nTần số quét	144Hz\r\nHệ điều hành	Windows 11 Home\r\nKết nối	Wi-Fi 6, Bluetooth 5.2\r\nBàn phím	RGB 15 màu\r\nPin	54.8Wh\r\nTrọng lượng	Khoảng 2.1kg\r\nMàu sắc	Đen Titanium\r\n\r\nAcer+2\r\n3. Những ưu điểm nổi bật\r\nHiệu năng mạnh mẽ với Intel Core 5 210H\r\n\r\nBộ vi xử lý Intel Core 5 210H với 8 nhân và 12 luồng, xung nhịp tối đa 4.8GHz, hỗ trợ xử lý nhiều tác vụ cùng lúc. Máy phù hợp cho lập trình, sử dụng phần mềm văn phòng, chỉnh sửa hình ảnh và làm việc đa nhiệm.\r\n\r\nCard đồ họa NVIDIA GeForce RTX 4050 6GB\r\n\r\nCard đồ họa RTX 4050 giúp tăng khả năng xử lý đồ họa, hỗ trợ các công nghệ đồ họa hiện đại và mang đến trải nghiệm chơi game tốt hơn. Đây cũng là lợi thế khi sử dụng các phần mềm thiết kế và dựng hình.\r\n\r\nMàn hình IPS 144Hz sắc nét\r\n\r\nMàn hình kích thước 15.6 inch, độ phân giải Full HD kết hợp tần số quét 144Hz mang lại hình ảnh rõ nét và chuyển động mượt mà. Tấm nền IPS hỗ trợ góc nhìn rộng, thuận tiện khi học tập, làm việc và giải trí.\r\n\r\nRAM 16GB và SSD 512GB tốc độ cao\r\n\r\nDung lượng RAM 16GB giúp máy vận hành ổn định khi mở nhiều ứng dụng. Ổ cứng SSD 512GB NVMe hỗ trợ khởi động Windows, mở phần mềm và truy xuất dữ liệu nhanh chóng.\r\n\r\nHệ thống tản nhiệt hai quạt\r\n\r\nAcer trang bị hệ thống tản nhiệt hai quạt giúp tăng khả năng lưu thông không khí, hỗ trợ duy trì hiệu suất khi máy hoạt động với cường độ cao.\r\n\r\nThiết kế hiện đại, bàn phím RGB\r\n\r\nSản phẩm có thiết kế màu đen mạnh mẽ, vỏ nhôm cao cấp và bàn phím RGB 15 màu, tạo điểm nhấn cho không gian học tập và làm việc.\r\n4. Đối tượng sử dụng phù hợp\r\n- Sinh viên ngành Công nghệ thông tin, lập trình và thiết kế.\r\n- Nhân viên văn phòng thường xuyên làm việc đa nhiệm.\r\n- Người dùng yêu thích chơi game PC.\r\n- Người làm thiết kế đồ họa, chỉnh sửa hình ảnh và video.\r\n- Người cần một chiếc laptop có cấu hình tốt để sử dụng lâu dài.', '16GB', 'RTX 4050', '512GB', 0.00, 0.00, NULL, 0, '7f04eedd2231d583.webp', 'HIEN', '2026-12-16 23:01:40', '2026-12-17 00:41:40', NULL),
(54, 9, 'ASUS TUF Gaming A15 FA507NUR', 'LTG-ASUS-FA507NUR', '1. Mô tả tổng quan sản phẩm\r\nASUS TUF Gaming A15 FA507NUR là mẫu laptop gaming được thiết kế dành cho người dùng yêu thích hiệu năng mạnh mẽ, độ bền cao và khả năng xử lý đa nhiệm. Sản phẩm sở hữu ngoại hình hiện đại với tông màu Mecha Gray cá tính, kết hợp cấu hình mạnh mẽ đáp ứng tốt nhu cầu học tập, làm việc, lập trình, thiết kế đồ họa và giải trí.\r\n\r\nMáy được trang bị bộ vi xử lý AMD Ryzen 7 7435HS với 8 nhân 16 luồng, kết hợp card đồ họa NVIDIA GeForce RTX 4050 6GB GDDR6. Đây là cấu hình phù hợp cho các tác vụ cần khả năng xử lý CPU và GPU tốt.\r\n\r\nĐặc biệt, màn hình 15.6 inch Full HD 144Hz mang đến trải nghiệm hình ảnh mượt mà, giúp người dùng tận hưởng tốt hơn khi chơi game và xem nội dung giải trí.\r\n2. Thông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	ASUS\r\nModel	TUF Gaming A15 FA507NUR\r\nCPU	AMD Ryzen 7 7435HS\r\nSố nhân / luồng	8 nhân / 16 luồng\r\nGPU	NVIDIA GeForce RTX 4050\r\nVRAM	6GB GDDR6\r\nRAM	16GB DDR5 4800MHz\r\nỔ cứng	512GB SSD NVMe PCIe 4.0\r\nMàn hình	15.6 inch IPS-level\r\nĐộ phân giải	Full HD 1920 × 1080\r\nTần số quét	144Hz\r\nHệ điều hành	Windows 11 Home (tùy phiên bản)\r\nKết nối	Wi-Fi 6, Bluetooth\r\nPin	90Wh\r\nTrọng lượng	Khoảng 2.2kg\r\nMàu sắc	Mecha Gray\r\n\r\nASUS Global+2\r\n3. Đặc điểm nổi bật\r\nBộ vi xử lý AMD Ryzen 7 7435HS mạnh mẽ\r\n\r\nCPU AMD Ryzen 7 7435HS với 8 nhân và 16 luồng, xung nhịp tối đa 4.5GHz, giúp máy xử lý hiệu quả nhiều tác vụ cùng lúc. Người dùng có thể sử dụng các phần mềm lập trình, văn phòng, chỉnh sửa hình ảnh và nhiều ứng dụng chuyên môn.\r\n\r\nCard đồ họa NVIDIA GeForce RTX 4050 6GB\r\n\r\nCard đồ họa RTX 4050 hỗ trợ công nghệ Ray Tracing và DLSS, cải thiện trải nghiệm đồ họa trong các tựa game tương thích. Ngoài ra, GPU còn hỗ trợ các công việc thiết kế, dựng hình và chỉnh sửa video.\r\n\r\nMàn hình 144Hz mượt mà\r\n\r\nMàn hình 15.6 inch Full HD với tần số quét 144Hz giúp hình ảnh chuyển động mượt mà, hạn chế hiện tượng xé hình khi chơi game. Tấm nền IPS-level cùng lớp phủ chống chói giúp thuận tiện khi sử dụng trong nhiều môi trường ánh sáng.\r\n\r\nRAM DDR5 và SSD PCIe 4.0\r\n\r\nBộ nhớ RAM 16GB DDR5 4800MHz hỗ trợ đa nhiệm tốt. Ổ cứng SSD 512GB PCIe 4.0 giúp tăng tốc độ khởi động máy, mở ứng dụng và truy xuất dữ liệu.\r\n\r\nThiết kế bền bỉ chuẩn gaming\r\n\r\nASUS TUF Gaming A15 sở hữu thiết kế mạnh mẽ, tông màu Mecha Gray hiện đại. Dòng TUF Gaming hướng đến độ bền và khả năng hoạt động ổn định trong quá trình sử dụng.\r\n\r\nPin dung lượng lớn 90Wh\r\n\r\nViên pin 90Wh cung cấp dung lượng tương đối lớn, hỗ trợ nhu cầu học tập và làm việc di động. Thời lượng thực tế phụ thuộc vào tác vụ và thiết lập sử dụng.\r\n4. Đối tượng sử dụng phù hợp\r\n- Sinh viên ngành Công nghệ thông tin.\r\n- Người học lập trình PHP, Java, Python và phát triển website.\r\n- Người yêu thích chơi game trên máy tính.\r\n- Người làm thiết kế đồ họa và chỉnh sửa video.\r\n- Nhân viên văn phòng cần máy tính có hiệu năng đa nhiệm tốt.', '16GB', 'RTX 4050', '512GB', 0.00, 0.00, NULL, 0, '85c49ca216bb76e7.jpg', 'HIEN', '2026-12-16 23:04:45', '2026-12-17 00:41:25', NULL),
(55, 10, 'ASUS Zenbook 14 OLED UX3405', 'LTV-ASUS-UX3405', 'ASUS Zenbook 14 OLED UX3405 là mẫu laptop văn phòng cao cấp sở hữu thiết kế mỏng nhẹ, sang trọng và hiện đại. Với trọng lượng chỉ khoảng 1,2kg, sản phẩm đặc biệt phù hợp với nhân viên văn phòng, sinh viên và doanh nhân thường xuyên di chuyển.\r\n\r\nMáy được trang bị bộ vi xử lý Intel Core Ultra thế hệ mới, tích hợp công nghệ AI, giúp tối ưu khả năng xử lý công việc, đa nhiệm và tiết kiệm năng lượng. Màn hình OLED 14 inch độ phân giải 3K mang đến chất lượng hình ảnh sắc nét, màu sắc sống động và độ tương phản cao.\r\n\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	ASUS\r\nModel	Zenbook 14 OLED UX3405\r\nCPU	Intel Core Ultra 5 225H\r\nGPU	Intel Arc Graphics\r\nRAM	16GB LPDDR5X\r\nỔ cứng	512GB SSD PCIe 4.0\r\nMàn hình	14 inch OLED\r\nĐộ phân giải	3K (2880 × 1800)\r\nTần số quét	120Hz\r\nHệ điều hành	Windows 11 Home\r\nKết nối	Wi-Fi 7, Bluetooth 5.4\r\nPin	75Wh\r\nTrọng lượng	Khoảng 1,2kg\r\nMàu sắc	Xanh lam trầm\r\nThông số tham khảo theo một cấu hình UX3405CA; dòng máy có nhiều phiên bản CPU, RAM và màn hình. \r\nChi tiết kĩ thuật+1\r\n\r\nĐặc điểm nổi bật\r\n- Thiết kế siêu mỏng nhẹ: Trọng lượng khoảng 1,2kg, thuận tiện mang theo khi đi học và đi làm.\r\n- Màn hình OLED 3K: Hiển thị hình ảnh sắc nét, màu sắc chân thực, phù hợp làm việc với hình ảnh.\r\n- Hiệu năng Intel Core Ultra: Xử lý tốt các tác vụ văn phòng, lập trình và đa nhiệm.\r\n- Hỗ trợ AI: Tích hợp NPU Intel AI Boost hỗ trợ các tác vụ AI tương thích.\r\n- Pin 75Wh: Hỗ trợ sử dụng di động trong ngày tùy theo mức độ sử dụng.\r\n- Kết nối hiện đại: Trang bị Thunderbolt 4, HDMI và Wi-Fi 7.\r\nĐối tượng sử dụng\r\n- Nhân viên văn phòng.\r\n- Sinh viên đại học, cao đẳng.\r\n- Doanh nhân thường xuyên di chuyển.\r\n- Người làm việc với tài liệu, bảng tính và thuyết trình.\r\n- Người cần laptop mỏng nhẹ, màn hình đẹp.', '16GB', 'Onboard', '512GB', 0.00, 0.00, NULL, 0, '99b5201da1ebf19b.jpg', 'HIEN', '2026-12-16 23:09:41', '2026-12-17 00:41:15', NULL),
(56, 10, 'ASUS Vivobook 15 X1504VA', 'LTV-ASUS-X1504VA', 'Mô tả tổng quan\r\n\r\nASUS Vivobook 15 X1504VA là dòng laptop văn phòng hướng đến người dùng cần một thiết bị có hiệu năng ổn định, thiết kế hiện đại và mức chi phí hợp lý.\r\n\r\nMáy sở hữu bộ vi xử lý Intel Core 5 120U, đáp ứng tốt các nhu cầu sử dụng hàng ngày như Microsoft Office, học trực tuyến, lập trình cơ bản, quản lý dữ liệu và giải trí.\r\n\r\nMàn hình 15.6 inch Full HD mang đến không gian hiển thị rộng rãi. Thiết kế bản lề mở 180 độ giúp người dùng linh hoạt hơn trong quá trình sử dụng.\r\n\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	ASUS\r\nModel	Vivobook 15 X1504VA\r\nCPU	Intel Core 5 120U\r\nGPU	Intel Graphics\r\nRAM	8GB DDR4\r\nỔ cứng	512GB SSD PCIe 4.0\r\nMàn hình	15.6 inch IPS\r\nĐộ phân giải	Full HD 1920 × 1080\r\nTần số quét	60Hz\r\nHệ điều hành	Windows 11 Home\r\nKết nối	Wi-Fi 6, Bluetooth 5.2\r\nPin	42Wh\r\nTrọng lượng	Khoảng 1,7kg\r\nMàu sắc	Bạc xám\r\nThông số tham khảo phiên bản X1504VA-BQ185W. \r\nChi tiết kĩ thuật+1\r\n\r\n\r\nĐặc điểm nổi bật\r\n- CPU Intel Core 5: Xử lý tốt công việc văn phòng và đa nhiệm cơ bản.\r\n- Màn hình 15.6 inch: Không gian làm việc rộng, thuận tiện khi sử dụng Excel và Word.\r\n- SSD 512GB: Tăng tốc độ khởi động máy và truy xuất dữ liệu.\r\n- Thiết kế bản lề 180 độ: Linh hoạt khi chia sẻ nội dung với người khác.\r\n- Nắp che webcam: Hỗ trợ bảo vệ quyền riêng tư.\r\n- Khả năng nâng cấp RAM: Có khe RAM SO-DIMM tùy cấu hình.\r\nĐối tượng sử dụng\r\n- Học sinh, sinh viên.\r\n- Nhân viên văn phòng.\r\n- Nhân viên kinh doanh.\r\n- Người làm kế toán, nhập liệu.\r\n- Người sử dụng máy tính cho công việc hàng ngày.', '8GB', 'Onboard', '512GB', 0.00, 0.00, NULL, 0, 'ce2554f53b8ff859.webp', 'HIEN', '2026-12-16 23:18:37', '2026-12-17 00:41:03', NULL),
(57, 10, 'ASUS Vivobook Go 15 E1504F', 'LTV-ASUS-E1504F', 'ASUS Vivobook Go 15 E1504F là mẫu laptop phổ thông có thiết kế trẻ trung, gọn gàng và hướng đến người dùng cần một thiết bị phục vụ học tập, làm việc văn phòng và giải trí hàng ngày.\r\n\r\nSản phẩm sử dụng bộ vi xử lý AMD Ryzen 5, kết hợp RAM LPDDR5 và ổ cứng SSD 512GB, mang đến khả năng vận hành phù hợp với các ứng dụng thông dụng.\r\n\r\nMàn hình 15.6 inch NanoEdge cung cấp không gian hiển thị rộng rãi. Thiết kế bản lề 180 độ giúp thuận tiện khi làm việc nhóm hoặc trình bày nội dung.\r\n\r\nThông số kỹ thuật tham khảo\r\nThành phần	Thông số\r\nThương hiệu	ASUS\r\nModel	Vivobook Go 15 E1504F\r\nCPU	AMD Ryzen 5\r\nGPU	AMD Radeon Graphics\r\nRAM	16GB LPDDR5\r\nỔ cứng	512GB SSD\r\nMàn hình	15.6 inch\r\nĐộ phân giải	Full HD 1920 × 1080\r\nHệ điều hành	Windows 11 Home\r\nKết nối	Wi-Fi, Bluetooth\r\nMàu sắc	Bạc xám\r\nLưu ý: Đây là cấu hình tham khảo theo dòng E1504F; cần đối chiếu mã CPU và dung lượng RAM của phiên bản nhập hàng thực tế. \r\nASUS Global+1\r\n\r\n\r\nĐặc điểm nổi bật\r\n- AMD Ryzen 5: Đáp ứng tốt nhu cầu học tập và làm việc văn phòng.\r\n- RAM LPDDR5: Hỗ trợ đa nhiệm và vận hành các ứng dụng hàng ngày.\r\n- SSD 512GB: Không gian lưu trữ tài liệu, hình ảnh và phần mềm.\r\n- Màn hình 15.6 inch: Thuận tiện làm việc với tài liệu và nội dung giải trí.\r\n- Thiết kế hiện đại: Kiểu dáng thanh lịch, phù hợp nhiều đối tượng người dùng.\r\n- Bản lề 180 độ: Hỗ trợ chia sẻ màn hình dễ dàng.\r\nĐối tượng sử dụng\r\n- Học sinh, sinh viên.\r\n- Người làm việc văn phòng cơ bản.\r\n- Nhân viên bán hàng, nhập liệu.\r\n- Người học trực tuyến.\r\n- Người cần laptop phục vụ các tác vụ hàng ngày.', '16GB', 'Onboard', '512GB', 0.00, 0.00, NULL, 0, '165748d5a8ba4343.webp', 'HIEN', '2026-12-16 23:21:17', '2026-12-17 00:38:45', NULL),
(58, 11, 'Chuột Gaming Logitech G102 LIGHTSYNC', 'CH-LOGI-G102', 'Mô tả tổng quan\r\nLogitech G102 LIGHTSYNC là mẫu chuột gaming có dây được nhiều người dùng lựa chọn nhờ thiết kế nhỏ gọn, hiệu năng ổn định và mức giá dễ tiếp cận. Sản phẩm sở hữu kiểu dáng đối xứng, phù hợp với nhiều kiểu cầm chuột khác nhau, đặc biệt là người dùng có bàn tay nhỏ và vừa.\r\n\r\nChuột được trang bị cảm biến chơi game với độ phân giải lên đến 8.000 DPI, giúp di chuyển con trỏ chính xác và linh hoạt. Công nghệ LIGHTSYNC RGB với khả năng tùy chỉnh hiệu ứng ánh sáng tạo điểm nhấn cho góc máy gaming.\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	Logitech\r\nModel	G102 LIGHTSYNC\r\nLoại chuột	Gaming có dây\r\nCảm biến	Optical Gaming Sensor\r\nDPI	200 – 8.000 DPI\r\nSố nút	6 nút có thể lập trình\r\nKết nối	USB có dây\r\nĐèn LED	LIGHTSYNC RGB\r\nTần số phản hồi	1.000Hz\r\nChiều dài dây	Khoảng 2,1m\r\nThiết kế	Đối xứng\r\nMàu sắc	Đen, trắng, xanh, tím\r\nĐặc điểm nổi bật\r\n- Cảm biến 8.000 DPI: Cho phép điều chỉnh tốc độ di chuyển phù hợp với nhiều nhu cầu sử dụng.\r\n- LIGHTSYNC RGB: Hệ thống đèn LED RGB có thể tùy chỉnh màu sắc và hiệu ứng.\r\n- 6 nút lập trình: Hỗ trợ thiết lập chức năng thông qua phần mềm Logitech G HUB.\r\n- Thiết kế đối xứng: Tạo cảm giác cầm nắm thoải mái và dễ làm quen.\r\n- Kết nối USB: Sử dụng đơn giản, không cần sạc pin hoặc thay pin.\r\n- Hiệu năng ổn định: Phù hợp chơi Valorant, CS2, League of Legends và các tựa game phổ biến.\r\nĐối tượng sử dụng\r\n- Game thủ FPS và MOBA.\r\n- Học sinh, sinh viên.\r\n- Người làm việc văn phòng.\r\n- Người cần chuột gaming có dây với mức giá hợp lý.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, '5f04063e806d7f09.jpg', 'HIEN', '2026-12-16 23:23:56', '2026-12-17 00:38:20', NULL),
(59, 11, 'Chuột Gaming ATK A9 Plus', 'CH-ATK-A9', 'Mô tả tổng quan\r\nATK A9 Plus là mẫu chuột gaming không dây hướng đến người dùng yêu thích thiết kế công thái học, trọng lượng nhẹ và khả năng di chuyển linh hoạt. Sản phẩm sở hữu kiểu dáng được thiết kế để ôm tay, hỗ trợ cảm giác cầm nắm thoải mái trong thời gian dài.\r\n\r\nChuột hướng đến trải nghiệm chơi game tốc độ cao, phù hợp với các tựa game FPS yêu cầu khả năng di chuyển và phản hồi nhanh. Thiết kế không dây giúp bàn làm việc gọn gàng, hạn chế vướng víu trong quá trình sử dụng.\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	ATK\r\nModel	A9 Plus\r\nLoại chuột	Gaming không dây\r\nCảm biến	Tùy phiên bản\r\nDPI	Tùy cấu hình\r\nKết nối	2.4GHz / Bluetooth (tùy phiên bản)\r\nSố nút	Tùy phiên bản\r\nThiết kế	Công thái học\r\nTrọng lượng	Tùy phiên bản\r\nPin	Pin sạc tích hợp\r\nMàu sắc	Tùy phiên bản\r\nĐặc điểm nổi bật\r\n- Thiết kế công thái học: Hình dáng ôm tay, hỗ trợ cảm giác cầm nắm thoải mái.\r\n- Kết nối không dây: Hạn chế dây cáp vướng víu trên bàn làm việc.\r\n- Tối ưu cho gaming: Hướng đến khả năng điều khiển nhanh và chính xác.\r\n- Thiết kế hiện đại: Phù hợp với các góc máy gaming và setup tối giản.\r\n- Tính linh hoạt: Có thể sử dụng cho cả chơi game và công việc hàng ngày.\r\nĐối tượng sử dụng\r\n- Game thủ FPS.\r\n- Người yêu thích chuột gaming không dây.\r\n- Người muốn setup góc máy gọn gàng.\r\n- Người cần chuột sử dụng cho cả học tập và giải trí.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, 'ae5c24e7cb5e8cf8.jpg', 'HIEN', '2026-12-16 23:24:58', '2026-12-17 00:37:51', NULL),
(60, 11, 'Chuột Gaming MCHOSE G3 V2', 'CH-MCHOSE-V2', 'Mô tả tổng quan\r\nMCHOSE G3 V2 là mẫu chuột gaming hướng đến người dùng cần một thiết bị có thiết kế nhỏ gọn, trọng lượng nhẹ và khả năng kết nối linh hoạt. Sản phẩm có kiểu dáng tối giản, phù hợp với nhiều không gian sử dụng từ bàn làm việc văn phòng đến góc máy gaming.\r\n\r\nThiết kế không dây giúp người dùng dễ dàng thao tác mà không bị giới hạn bởi chiều dài dây cáp. Đây là lựa chọn phù hợp cho người thường xuyên chơi game, học tập hoặc làm việc trên máy tính.\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	MCHOSE\r\nModel	G3 V2\r\nLoại chuột	Gaming\r\nCảm biến	Tùy phiên bản\r\nDPI	Tùy phiên bản\r\nKết nối	Tùy phiên bản\r\nSố nút	Tùy phiên bản\r\nThiết kế	Công thái học\r\nPin	Pin sạc tích hợp\r\nMàu sắc	Đen, trắng (tùy phiên bản)\r\nĐặc điểm nổi bật\r\n- Thiết kế gọn nhẹ: Thuận tiện khi sử dụng trong thời gian dài và mang theo.\r\n- Kiểu dáng hiện đại: Phù hợp với nhiều phong cách setup máy tính.\r\n- Kết nối linh hoạt: Hỗ trợ trải nghiệm sử dụng không dây tùy phiên bản.\r\n- Thao tác tiện lợi: Phù hợp cho các nhu cầu làm việc, học tập và chơi game.\r\n- Thiết kế tối giản: Dễ phối hợp với bàn phím và các phụ kiện gaming khác.\r\nĐối tượng sử dụng\r\n- Game thủ yêu thích chuột không dây.\r\n- Người thường xuyên chơi game FPS và MOBA.\r\n- Học sinh, sinh viên.\r\n- Nhân viên văn phòng.\r\n- Người thích setup góc máy tối giản.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, '808c51ba4df47929.jpg', 'HIEN', '2026-12-16 23:25:54', '2026-12-17 00:37:33', NULL),
(61, 12, 'Bàn phím cơ DareU EK75 Pro', 'BP-DAREU-EK75', 'Mô tả tổng quan\r\nDareU EK75 Pro là mẫu bàn phím cơ được thiết kế dành cho người dùng yêu thích sự nhỏ gọn, hiện đại và tiện lợi. Sản phẩm sở hữu layout 75%, giúp tiết kiệm không gian bàn làm việc nhưng vẫn giữ lại các phím chức năng cần thiết.\r\n\r\nBàn phím mang đến trải nghiệm gõ phím tốt cho cả học tập, làm việc và chơi game. Hệ thống đèn LED RGB tạo điểm nhấn nổi bật cho góc máy. Thiết kế hiện đại kết hợp nhiều tùy chọn switch giúp người dùng lựa chọn cảm giác gõ phù hợp với sở thích.\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	DareU\r\nModel	EK75 Pro\r\nLoại bàn phím	Bàn phím cơ\r\nLayout	75%\r\nSố phím	Tùy phiên bản\r\nKết nối	USB-C / không dây tùy phiên bản\r\nSwitch	DareU Mechanical Switch\r\nĐèn nền	RGB\r\nKeycap	Tùy phiên bản\r\nChất liệu	Nhựa\r\nTương thích	Windows, macOS\r\nMàu sắc	Tùy phiên bản\r\nĐặc điểm nổi bật\r\n- Layout 75% nhỏ gọn: Tiết kiệm diện tích nhưng vẫn giữ lại hàng phím chức năng và cụm phím điều hướng.\r\n- Switch cơ học: Mang lại cảm giác gõ rõ ràng, phù hợp với nhu cầu làm việc và giải trí.\r\n- LED RGB: Tạo hiệu ứng ánh sáng nổi bật cho góc máy gaming.\r\n- Kết nối linh hoạt: Tùy phiên bản có thể hỗ trợ kết nối có dây hoặc không dây.\r\n- Thiết kế hiện đại: Phù hợp với nhiều phong cách setup máy tính.\r\nĐối tượng sử dụng\r\n- Học sinh, sinh viên.\r\n- Nhân viên văn phòng.\r\n- Game thủ FPS và MOBA.\r\n- Người thích bàn phím cơ nhỏ gọn.\r\n- Người muốn nâng cấp góc máy gaming.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, '40290da4b3653132.jpg', 'HIEN', '2026-12-16 23:29:28', '2026-12-17 01:26:34', NULL),
(62, 12, 'Bàn phím cơ AULA S75 Pro', 'BP-AULA-S75', 'Mô tả tổng quan\r\nAULA S75 Pro là mẫu bàn phím cơ hướng đến người dùng yêu thích thiết kế hiện đại, âm thanh gõ phím đặc trưng và khả năng tùy chỉnh trải nghiệm sử dụng.\r\n\r\nSản phẩm nổi bật với layout 75% nhỏ gọn, kết hợp núm xoay điều chỉnh âm lượng tiện lợi. Thiết kế tổng thể mang phong cách gaming hiện đại, phù hợp với các góc máy cá nhân.\r\n\r\nBàn phím sử dụng cấu trúc hỗ trợ giảm chấn, giúp cải thiện cảm giác gõ và âm thanh khi thao tác. Hệ thống LED RGB tạo hiệu ứng ánh sáng bắt mắt, phù hợp cho cả chơi game lẫn làm việc.\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	AULA\r\nModel	S75 Pro\r\nLoại bàn phím	Bàn phím cơ\r\nLayout	75%\r\nKết nối	Tùy phiên bản\r\nSwitch	Mechanical Switch\r\nĐèn nền	RGB\r\nNúm xoay	Có\r\nKeycap	Tùy phiên bản\r\nCấu trúc	Hỗ trợ tiêu âm\r\nTương thích	Windows, macOS\r\nMàu sắc	Tùy phiên bản\r\nĐặc điểm nổi bật\r\n- Layout 75%: Giữ được các phím chức năng quan trọng nhưng vẫn tiết kiệm diện tích.\r\n- Núm xoay đa chức năng: Hỗ trợ điều chỉnh âm lượng nhanh chóng.\r\n- Cấu trúc giảm chấn: Hỗ trợ cải thiện âm thanh và cảm giác khi gõ.\r\n- LED RGB: Tăng tính thẩm mỹ cho góc máy.\r\n- Thiết kế hiện đại: Phù hợp với không gian gaming và văn phòng.\r\n- Trải nghiệm gõ linh hoạt: Đáp ứng nhu cầu nhập liệu, học tập và giải trí.\r\nĐối tượng sử dụng\r\n- Game thủ yêu thích bàn phím cơ.\r\n- Người làm việc văn phòng.\r\n- Người thường xuyên nhập liệu.\r\n- Người thích bàn phím có núm xoay.\r\n- Người yêu thích âm thanh gõ phím êm và chắc tay.', NULL, NULL, NULL, 300000.00, 600000.00, NULL, 11, '2e6348bf28a91e1c.jpg', 'HIEN', '2026-12-16 23:30:44', '2026-12-19 08:27:23', NULL),
(63, 12, 'Bàn phím gaming Wooting 60HE', 'BP-WOOTING-60HE', 'Mô tả tổng quan\r\nWooting 60HE là mẫu bàn phím gaming cao cấp nổi bật với công nghệ cảm biến Hall Effect, được thiết kế dành cho những game thủ yêu cầu tốc độ phản hồi và khả năng tùy chỉnh phím chính xác.\r\n\r\nKhác với bàn phím cơ truyền thống sử dụng tiếp điểm cơ học, Wooting 60HE sử dụng công nghệ từ tính để nhận diện hành trình phím. Nhờ đó, người dùng có thể tùy chỉnh điểm nhận phím (Actuation Point) theo sở thích và thiết lập tính năng Rapid Trigger.\r\n\r\nSản phẩm sở hữu layout 60% nhỏ gọn, giúp tối ưu diện tích bàn làm việc, đặc biệt phù hợp với game thủ FPS yêu thích không gian di chuột rộng.\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	Wooting\r\nModel	Wooting 60HE\r\nLoại bàn phím	Hall Effect Gaming Keyboard\r\nLayout	60%\r\nSố phím	60 phím\r\nCông nghệ switch	Hall Effect\r\nSwitch	Lekker Linear\r\nĐiểm nhận phím	Có thể tùy chỉnh\r\nRapid Trigger	Có\r\nTachyon Mode	Có\r\nKết nối	USB-C có dây\r\nĐèn nền	RGB\r\nPhần mềm	Wootility\r\nTương thích	Windows, macOS, Linux\r\nĐặc điểm nổi bật\r\n- Công nghệ Hall Effect: Sử dụng cảm biến từ tính để nhận diện hành trình phím.\r\n- Rapid Trigger: Cho phép phím kích hoạt và reset linh hoạt theo hành trình di chuyển.\r\n- Tùy chỉnh Actuation Point: Người dùng có thể điều chỉnh điểm nhận phím theo nhu cầu.\r\n- Tachyon Mode: Tối ưu khả năng xử lý tín hiệu bàn phím.\r\n- Layout 60%: Thiết kế nhỏ gọn, tiết kiệm không gian và tạo diện tích di chuột rộng.\r\n- Phần mềm Wootility: Hỗ trợ thiết lập cấu hình, hiệu ứng và chức năng phím.\r\n- LED RGB: Tạo hiệu ứng ánh sáng hiện đại cho góc máy gaming.\r\nĐối tượng sử dụng\r\n- Game thủ chuyên chơi FPS.\r\n- Người chơi Valorant và Counter-Strike 2.\r\n- Người yêu thích bàn phím công nghệ Hall Effect.\r\n- Người cần khả năng tùy chỉnh điểm nhận phím.\r\n- Người thích bàn phím gaming nhỏ gọn.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, 'a0b579b9924250c3.jpg', 'HIEN', '2026-12-16 23:31:43', '2026-12-17 01:26:48', NULL),
(64, 15, 'Balo laptop Lenovo Legion 17 inch', 'BL-LENOVO-LEGION-17', 'Mô tả tổng quan\r\n\r\nBalo Lenovo Legion là phụ kiện dành cho người dùng laptop gaming và laptop văn phòng có kích thước lớn. Sản phẩm sở hữu thiết kế mạnh mẽ, hiện đại với tông màu đen chủ đạo, phù hợp với phong cách gaming của dòng Lenovo Legion.\r\n\r\nBalo có không gian chứa rộng rãi, hỗ trợ đựng laptop, bàn phím, chuột, bộ sạc và các phụ kiện cá nhân. Ngăn chứa laptop có lớp đệm hỗ trợ hạn chế va chạm trong quá trình di chuyển.\r\n\r\nThông số kỹ thuật tham khảo\r\nThành phần	Thông số\r\nThương hiệu	Lenovo\r\nDòng sản phẩm	Legion Gaming Backpack\r\nLoại sản phẩm	Balo laptop\r\nKích thước laptop hỗ trợ	Tùy phiên bản, có bản 17 inch\r\nChất liệu	Vải tổng hợp\r\nNgăn laptop	Có đệm bảo vệ\r\nNgăn phụ kiện	Nhiều ngăn\r\nKiểu đeo	Hai quai\r\nMàu sắc	Đen\r\nĐặc điểm nổi bật\r\n- Thiết kế gaming mạnh mẽ, hiện đại.\r\n- Ngăn laptop có lớp đệm bảo vệ.\r\n- Không gian chứa rộng rãi cho sạc, chuột và phụ kiện.\r\n- Quai đeo hỗ trợ phân bổ trọng lượng.\r\n- Phù hợp với laptop gaming kích thước lớn.\r\nĐối tượng sử dụng\r\n- Game thủ sử dụng laptop gaming.\r\n- Sinh viên ngành công nghệ thông tin.\r\n- Người thường xuyên mang laptop đi học, đi làm.\r\n- Người cần mang theo nhiều phụ kiện máy tính.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, '4122696f8f3dce42.jpg', 'HIEN', '2026-12-16 23:34:52', '2026-12-17 00:36:54', NULL),
(65, 15, 'Balo laptop ASUS ROG BP1501', 'BL-ASUS-BP1501', 'Mô tả tổng quan\r\n\r\nASUS ROG BP1501 là mẫu balo mang phong cách Republic of Gamers, hướng đến người dùng yêu thích thiết kế gaming cá tính và khả năng lưu trữ tiện lợi.\r\n\r\nSản phẩm có kiểu dáng thể thao, màu đen chủ đạo cùng logo ROG nổi bật. Không gian bên trong được bố trí để chứa laptop và các vật dụng cá nhân, phù hợp với nhu cầu học tập, làm việc và giải trí.\r\n\r\nThông số kỹ thuật tham khảo\r\nThành phần	Thông số\r\nThương hiệu	ASUS\r\nDòng sản phẩm	ROG BP1501\r\nLoại sản phẩm	Balo gaming\r\nKích thước laptop	Tùy phiên bản\r\nChất liệu	Vải tổng hợp\r\nNgăn laptop	Có\r\nNgăn phụ kiện	Có\r\nKiểu đeo	Hai quai\r\nMàu sắc	Đen\r\nĐặc điểm nổi bật\r\n- Thiết kế gaming đặc trưng ASUS ROG.\r\n- Logo ROG tạo điểm nhấn cá tính.\r\n- Ngăn chứa laptop riêng biệt.\r\n- Có không gian đựng phụ kiện và đồ dùng cá nhân.\r\n- Phù hợp với người dùng laptop ASUS ROG và các dòng laptop khác có kích thước tương thích.\r\nĐối tượng sử dụng\r\n- Game thủ.\r\n- Sinh viên và nhân viên văn phòng.\r\n- Người yêu thích thương hiệu ASUS ROG.\r\n- Người cần balo đựng laptop và phụ kiện.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, '9e065c87637a31cf.jpg', 'HIEN', '2026-12-16 23:35:49', '2026-12-17 01:26:55', NULL),
(66, 15, 'Túi đựng bàn phím cơ và chuột Geekria 75%', 'BL-DUNG-VA-75', 'Mô tả tổng quan\r\n\r\nGeekria 75% Keyboard and Mouse Carrying Case là mẫu túi đựng phụ kiện được thiết kế dành cho người dùng bàn phím cơ layout 75% và chuột máy tính.\r\n\r\nSản phẩm có thiết kế dạng hộp bảo vệ với lớp vỏ cứng, hỗ trợ hạn chế va đập và trầy xước trong quá trình vận chuyển. Không gian bên trong được thiết kế để chứa bàn phím và chuột, giúp người dùng sắp xếp phụ kiện gọn gàng hơn.\r\n\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	Geekria\r\nLoại sản phẩm	Túi đựng bàn phím và chuột\r\nKích thước hỗ trợ	Bàn phím layout 75%\r\nChất liệu	Vỏ cứng bảo vệ\r\nNgăn chứa	Bàn phím và phụ kiện\r\nKiểu đóng	Khóa kéo\r\nMàu sắc	Đen\r\nĐặc điểm nổi bật\r\n- Vỏ cứng hỗ trợ bảo vệ bàn phím.\r\n- Có không gian đựng chuột và phụ kiện.\r\n- Thiết kế nhỏ gọn, thuận tiện mang theo.\r\n- Hạn chế bụi bẩn và trầy xước.\r\n- Phù hợp với một số mẫu bàn phím AULA S75 Pro và bàn phím layout tương thích.\r\nĐối tượng sử dụng\r\n- Người sở hữu bàn phím cơ 75%.\r\n- Game thủ thường xuyên di chuyển.\r\n- Người muốn bảo quản bàn phím và chuột.\r\n- Người thích mang theo gaming gear cá nhân.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, '576dd16308a4c628.jpg', 'HIEN', '2026-12-16 23:37:42', '2026-12-17 00:36:36', NULL),
(67, 15, 'Túi đựng bàn phím cơ 60% Wooting', 'BL-DUNG-WOOTING-60', 'Mô tả tổng quan\r\n\r\nTúi đựng bàn phím cơ 60% là phụ kiện dành cho người dùng sở hữu những mẫu bàn phím gaming nhỏ gọn như Wooting 60HE và các dòng bàn phím có kích thước tương đương.\r\n\r\nSản phẩm được thiết kế với kiểu dáng nhỏ gọn, giúp bảo quản bàn phím khi không sử dụng hoặc khi cần mang theo. Phần bên trong có lớp đệm hỗ trợ hạn chế trầy xước và tác động từ bên ngoài.\r\n\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nLoại sản phẩm	Túi đựng bàn phím\r\nKích thước hỗ trợ	Layout 60%\r\nChất liệu	Vải tổng hợp / vỏ cứng tùy mẫu\r\nLớp lót	Đệm bảo vệ\r\nKiểu đóng	Khóa kéo\r\nNgăn phụ kiện	Tùy mẫu\r\nMàu sắc	Đen\r\nĐặc điểm nổi bật\r\n- Thiết kế dành cho bàn phím 60%.\r\n- Kích thước nhỏ gọn, dễ mang theo.\r\n- Lớp đệm hỗ trợ bảo vệ keycap và thân bàn phím.\r\n- Hạn chế bụi bẩn và trầy xước.\r\n- Phù hợp với Wooting 60HE nếu đúng kích thước bên trong.\r\nĐối tượng sử dụng\r\n- Game thủ sử dụng Wooting 60HE.\r\n- Người dùng bàn phím cơ layout 60%.\r\n- Người thường xuyên mang bàn phím đi học hoặc đi làm.\r\n- Người muốn bảo quản bàn phím gaming.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, '6c7b9d354d9880cd.jpg', 'HIEN', '2026-12-16 23:39:34', '2026-12-17 01:27:02', NULL),
(68, 15, 'Túi đựng chuột gaming', 'BL-DUNG', 'Mô tả tổng quan\r\n\r\nTúi đựng chuột gaming là phụ kiện giúp bảo quản chuột máy tính khỏi bụi bẩn, trầy xước và các tác động bên ngoài trong quá trình sử dụng hoặc vận chuyển.\r\n\r\nSản phẩm có kích thước nhỏ gọn, dễ dàng cất trong balo hoặc túi xách. Phần bên trong được thiết kế để giữ chuột ổn định, hạn chế va chạm với các vật dụng khác.\r\n\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nLoại sản phẩm	Túi đựng chuột\r\nChất liệu	Vải tổng hợp / EVA tùy mẫu\r\nKiểu dáng	Hộp hoặc túi mềm\r\nKiểu đóng	Khóa kéo\r\nNgăn chứa	Chuột và phụ kiện nhỏ\r\nMàu sắc	Đen\r\nĐặc điểm nổi bật\r\n- Hỗ trợ bảo vệ chuột khỏi bụi bẩn.\r\n- Hạn chế trầy xước khi mang theo.\r\n- Thiết kế nhỏ gọn, dễ cất giữ.\r\n- Phù hợp với chuột gaming có dây và không dây tùy kích thước.\r\n- Có thể sử dụng để đựng Logitech G102, ATK A9 Plus và MCHOSE G3 V2 nếu vừa kích thước.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, 'c4b8a710c78c1808.jpg', 'HIEN', '2026-12-16 23:40:46', '2026-12-17 00:36:02', NULL),
(69, 14, 'HDD di động Seagate Expansion Portable 1TB', 'OC-SEAGATE-EXPANSION', 'Mô tả tổng quan\r\nSeagate Expansion Portable 1TB là ổ cứng di động được thiết kế dành cho người dùng cần lưu trữ và sao lưu dữ liệu cá nhân. Với kiểu dáng nhỏ gọn, màu đen hiện đại, sản phẩm dễ dàng mang theo khi đi học, đi làm hoặc công tác.\r\n\r\nỔ cứng có dung lượng 1TB, đáp ứng tốt nhu cầu lưu trữ tài liệu, hình ảnh, video, phim ảnh và các tệp dữ liệu cá nhân. Kết nối USB giúp người dùng dễ dàng sử dụng mà không cần nguồn điện riêng.\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	Seagate\r\nModel	Expansion Portable\r\nDung lượng	1TB\r\nLoại ổ cứng	HDD di động\r\nKích thước	2.5 inch\r\nGiao tiếp	USB 3.0\r\nNguồn điện	Qua cổng USB\r\nChất liệu	Vỏ nhựa\r\nMàu sắc	Đen\r\nĐặc điểm nổi bật\r\n- Dung lượng 1TB lưu trữ tài liệu và hình ảnh.\r\n- Thiết kế nhỏ gọn, dễ dàng mang theo.\r\n- Kết nối USB thuận tiện.\r\n- Không cần bộ nguồn điện riêng.\r\n- Phù hợp sao lưu dữ liệu cá nhân.\r\n- Tương thích với nhiều máy tính.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, 'de254c3ed054fb71.jpg', 'HIEN', '2026-12-16 23:43:23', '2026-12-17 00:35:53', NULL),
(70, 14, 'WD My Passport 2TB', 'OC-WD-MY', 'Mô tả tổng quan\r\nWD My Passport 2TB là ổ cứng di động được thiết kế dành cho người dùng có nhu cầu lưu trữ và sao lưu dữ liệu thường xuyên. Sản phẩm sở hữu kiểu dáng nhỏ gọn, hiện đại, dễ dàng mang theo trong balo hoặc túi laptop.\r\n\r\nVới dung lượng 2TB, người dùng có thể lưu trữ lượng lớn tài liệu, hình ảnh, video, phim ảnh và dữ liệu cá nhân. Sản phẩm hỗ trợ các tính năng bảo vệ dữ liệu bằng mật khẩu và mã hóa phần cứng AES 256-bit trên các phiên bản hỗ trợ.\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	Western Digital\r\nModel	My Passport\r\nDung lượng	2TB\r\nLoại ổ cứng	HDD di động\r\nKích thước	2.5 inch\r\nGiao tiếp	USB 3.2 Gen 1\r\nKết nối	USB\r\nNguồn điện	Qua cổng USB\r\nBảo mật	Mật khẩu, AES 256-bit\r\nMàu sắc	Đen, xanh, đỏ tùy phiên bản\r\nĐặc điểm nổi bật\r\n- Dung lượng 2TB lưu trữ dữ liệu lớn.\r\n- Thiết kế nhỏ gọn, dễ mang theo.\r\n- Hỗ trợ sao lưu dữ liệu cá nhân.\r\n- Tính năng bảo mật bằng mật khẩu trên phiên bản hỗ trợ.\r\n- Kết nối USB thuận tiện.\r\n- Phù hợp lưu trữ tài liệu, hình ảnh và video.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, '43c8fe1e3c7adeea.jpg', 'HIEN', '2026-12-16 23:44:48', '2026-12-17 00:35:39', NULL),
(71, 14, 'Toshiba Canvio Basics 2TB', 'OC-TOSHIBA-CANVIO', 'Mô tả tổng quan\r\nToshiba Canvio Basics 2TB là ổ cứng di động hướng đến người dùng cần giải pháp lưu trữ đơn giản, tiện lợi và tiết kiệm chi phí.\r\n\r\nSản phẩm có thiết kế tối giản với tông màu đen sang trọng, kích thước nhỏ gọn và khả năng kết nối trực tiếp qua cổng USB. Với dung lượng 2TB, ổ cứng đáp ứng tốt nhu cầu sao lưu dữ liệu, lưu trữ hình ảnh, video, tài liệu học tập và các tệp cá nhân.\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	Toshiba\r\nModel	Canvio Basics\r\nDung lượng	2TB\r\nLoại ổ cứng	HDD di động\r\nKích thước	2.5 inch\r\nGiao tiếp	USB 3.2 Gen 1\r\nTương thích	Windows, macOS sau khi định dạng phù hợp\r\nNguồn điện	Qua cổng USB\r\nThiết kế	Nhỏ gọn\r\nMàu sắc	Đen\r\nĐặc điểm nổi bật\r\n- Dung lượng lưu trữ 2TB.\r\n- Thiết kế tối giản, hiện đại.\r\n- Kết nối USB tiện lợi.\r\n- Không cần bộ nguồn điện riêng.\r\n- Dễ dàng mang theo khi di chuyển.\r\n- Phù hợp sao lưu dữ liệu cá nhân.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, '5e5e27d3f0573e59.jpg', 'HIEN', '2026-12-16 23:45:53', '2026-12-17 00:35:19', NULL),
(72, 14, 'Samsung Portable SSD T7 Shield 1TB', 'OC-SAMSUNG-T7', 'Mô tả tổng quan\r\nSamsung T7 Shield 1TB là ổ cứng SSD di động cao cấp dành cho người dùng cần tốc độ truyền tải dữ liệu nhanh và khả năng bảo vệ thiết bị tốt khi di chuyển.\r\n\r\nSản phẩm sở hữu thiết kế nhỏ gọn với lớp vỏ cao su chắc chắn, hỗ trợ chống bụi và nước theo tiêu chuẩn IP65. Nhờ công nghệ SSD hiện đại, thiết bị cho tốc độ đọc và ghi cao hơn đáng kể so với HDD di động truyền thống.\r\n\r\nVới dung lượng 1TB, Samsung T7 Shield phù hợp để lưu trữ tài liệu, hình ảnh, video chất lượng cao và dữ liệu phục vụ công việc.\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	Samsung\r\nModel	Portable SSD T7 Shield\r\nDung lượng	1TB\r\nLoại ổ cứng	SSD di động\r\nGiao tiếp	USB 3.2 Gen 2\r\nKết nối	USB-C\r\nTốc độ đọc	Lên đến 1.050 MB/s\r\nTốc độ ghi	Lên đến 1.000 MB/s\r\nChống bụi nước	IP65\r\nChống rơi	Lên đến 3 mét theo điều kiện thử nghiệm\r\nMàu sắc	Đen, xanh, be\r\nĐặc điểm nổi bật\r\n- Tốc độ đọc lên đến 1.050 MB/s.\r\n- Tốc độ ghi lên đến 1.000 MB/s.\r\n- Chuẩn chống bụi và nước IP65.\r\n- Lớp vỏ cao su hỗ trợ bảo vệ khi va chạm.\r\n- Thiết kế nhỏ gọn, trọng lượng khoảng 98g.\r\n- Kết nối USB-C tiện lợi.\r\n- Phù hợp lưu trữ video, hình ảnh và dữ liệu lớn.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, '4826e2f2dda8116a.jpg', 'HIEN', '2026-12-16 23:46:49', '2026-12-17 03:08:11', NULL),
(73, 14, 'Samsung Portable SSD T9 2TB', 'OC-SAMSUNG-T9', 'Mô tả tổng quan\r\nSamsung Portable SSD T9 2TB là ổ cứng SSD di động hiệu năng cao, hướng đến người dùng chuyên nghiệp cần truyền tải dữ liệu dung lượng lớn trong thời gian ngắn.\r\n\r\nSản phẩm có thiết kế hiện đại, nhỏ gọn với bề mặt vân chống trượt. Dung lượng 2TB mang đến không gian lưu trữ rộng rãi cho video độ phân giải cao, hình ảnh, dự án thiết kế và các tệp dữ liệu lớn.\r\n\r\nĐiểm nổi bật của Samsung T9 là chuẩn kết nối USB 3.2 Gen 2x2 với tốc độ đọc và ghi tuần tự lên đến 2.000 MB/s trên thiết bị tương thích.\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	Samsung\r\nModel	Portable SSD T9\r\nDung lượng	2TB\r\nLoại ổ cứng	SSD di động\r\nGiao tiếp	USB 3.2 Gen 2x2\r\nKết nối	USB-C\r\nTốc độ đọc	Lên đến 2.000 MB/s\r\nTốc độ ghi	Lên đến 2.000 MB/s\r\nMã hóa	AES 256-bit\r\nChống rơi	Lên đến 3 mét theo điều kiện thử nghiệm\r\nTrọng lượng	Khoảng 122g\r\nĐặc điểm nổi bật\r\n- Tốc độ đọc và ghi lên đến 2.000 MB/s.\r\n- Dung lượng 2TB rộng rãi.\r\n- Hỗ trợ mã hóa phần cứng AES 256-bit.\r\n- Thiết kế nhỏ gọn, bề mặt vân chống trượt.\r\n- Hỗ trợ chống rơi theo điều kiện thử nghiệm của hãng.\r\n- Phù hợp xử lý dữ liệu dung lượng lớn.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, '218592906db610ed.jpg', 'HIEN', '2026-12-16 23:47:40', '2026-12-17 03:08:12', NULL),
(74, 14, 'SanDisk Extreme Portable SSD 1TB', 'OC-SANDISK-EXTREME', 'Mô tả tổng quan\r\nSanDisk Extreme Portable SSD 1TB là ổ cứng SSD di động được thiết kế dành cho người dùng thường xuyên di chuyển và cần lưu trữ dữ liệu tốc độ cao.\r\n\r\nSản phẩm sở hữu kiểu dáng nhỏ gọn, lớp vỏ chắc chắn cùng phần móc tiện lợi giúp người dùng dễ dàng mang theo. Thiết bị hỗ trợ tốc độ đọc lên đến 1.050 MB/s và ghi lên đến 1.000 MB/s, phù hợp để sao lưu hình ảnh, video và dữ liệu công việc.\r\n\r\nNgoài ra, sản phẩm có khả năng chống bụi và nước theo tiêu chuẩn IP65, giúp tăng khả năng bảo vệ khi sử dụng trong nhiều môi trường khác nhau.\r\nThông số kỹ thuật\r\nThành phần	Thông số\r\nThương hiệu	SanDisk\r\nModel	Extreme Portable SSD\r\nDung lượng	1TB\r\nLoại ổ cứng	SSD di động\r\nGiao tiếp	USB 3.2 Gen 2\r\nKết nối	USB-C\r\nTốc độ đọc	Lên đến 1.050 MB/s\r\nTốc độ ghi	Lên đến 1.000 MB/s\r\nChống bụi nước	IP65\r\nBảo mật	Mã hóa AES 256-bit trên phiên bản hỗ trợ\r\nThiết kế	Nhỏ gọn, có móc treo\r\nMàu sắc	Đen\r\nĐặc điểm nổi bật\r\n- Tốc độ đọc lên đến 1.050 MB/s.\r\n- Tốc độ ghi lên đến 1.000 MB/s.\r\n- Chuẩn chống bụi và nước IP65.\r\n- Thiết kế nhỏ gọn, dễ mang theo.\r\n- Có móc treo tiện lợi.\r\n- Hỗ trợ mã hóa dữ liệu trên phiên bản tương thích.\r\n- Phù hợp lưu trữ hình ảnh và video dung lượng lớn.\r\nĐối tượng sử dụng\r\n- Nhiếp ảnh gia.\r\n- Người quay và chỉnh sửa video.\r\n- Sinh viên ngành thiết kế đồ họa.\r\n- Nhân viên văn phòng.\r\n- Người thường xuyên di chuyển và sao lưu dữ liệu.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, '93f7e63243beb83c.jpg', 'HIEN', '2026-12-16 23:48:34', '2026-12-17 03:08:12', NULL),
(75, 13, 'Tai nghe TANCHJIM Bunny', 'TN-TANCHJIM-BUNNY', '1. Mô tả tổng quan\r\nTANCHJIM Bunny là mẫu tai nghe in-ear có dây hướng đến người dùng yêu thích thiết kế nhỏ gọn, trẻ trung và chất âm phục vụ nhu cầu nghe nhạc hằng ngày.\r\n\r\nSản phẩm có kiểu dáng hiện đại, phần housing được thiết kế ôm tai, giúp người dùng đeo thoải mái trong quá trình nghe nhạc, xem phim, học tập hoặc giải trí. Thiết kế in-ear hỗ trợ cách âm thụ động, hạn chế một phần tiếng ồn từ môi trường xung quanh.\r\n\r\nTANCHJIM Bunny phù hợp với người dùng muốn sở hữu một chiếc tai nghe có dây gọn nhẹ, dễ sử dụng và thuận tiện mang theo khi di chuyển.\r\n2. Thông số kỹ thuật\r\nThành phần	Thông tin\r\nThương hiệu	TANCHJIM\r\nModel	Bunny\r\nLoại tai nghe	In-ear\r\nKiểu kết nối	Có dây\r\nThiết kế	Nhét tai\r\nDriver	Cần đối chiếu đúng phiên bản\r\nDải tần đáp ứng	Cần đối chiếu thông số nhà sản xuất\r\nTrở kháng	Cần đối chiếu đúng phiên bản\r\nMicrophone	Tùy phiên bản\r\nMàu sắc	Tùy phiên bản\r\nPhụ kiện	Tùy bộ sản phẩm\r\n3. Đặc điểm nổi bật\r\n- Thiết kế nhỏ gọn: Dễ dàng mang theo khi đi học, đi làm hoặc di chuyển.\r\n- Kiểu đeo in-ear: Housing ôm tai, hỗ trợ cách âm thụ động.\r\n- Kết nối có dây: Không cần sạc pin, thuận tiện khi sử dụng.\r\n- Phục vụ giải trí: Phù hợp nghe nhạc, xem phim và sử dụng hằng ngày.\r\n- Phong cách trẻ trung: Thiết kế phù hợp với người yêu thích tai nghe IEM.\r\n4. Đối tượng sử dụng\r\n- Học sinh, sinh viên cần tai nghe phục vụ học tập.\r\n- Người thường xuyên nghe nhạc và xem phim.\r\n- Người yêu thích tai nghe in-ear có dây.\r\n- Người muốn tìm một mẫu tai nghe nhỏ gọn để sử dụng hằng ngày.', NULL, NULL, NULL, 0.00, 0.00, NULL, 0, 'c18741172d3ed6ab.jpg', 'HIEN', '2026-12-16 23:49:46', '2026-12-17 03:08:12', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `taikhoan`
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
-- Đang đổ dữ liệu cho bảng `taikhoan`
--

INSERT INTO `taikhoan` (`MaTaiKhoan`, `TenDangNhap`, `Email`, `MatKhau`, `SoDienThoai`, `VaiTro`, `TrangThai`, `NgayTao`, `NgayCapNhat`) VALUES
(10, 'admin', 'admin@techzone.vn', '$2y$10$stbry0IuK2XQUOgvS8diN.1tAZQBCbI4a6C15yfD2IpKK.eRxSq2a', '0900000001', 'QUAN_TRI', 'HOAT_DONG', '2026-12-17 01:15:57', '2026-12-17 01:15:57'),
(11, 'NTD', 'nguyentiendathg2002@gmail.com', '$2y$10$ub3JS6UX.//qXZOPWGvo2.GBS3Yr9hLnOCodNfqO5pE2MTgSIPGZG', '0336822435', 'KHACH_HANG', 'HOAT_DONG', '2026-12-17 01:17:05', '2026-12-17 01:17:05'),
(12, 'PDP', 'ntiendathg2002@gmail.com', '$2y$10$wapGPV.sEAqVbuQxO6Wtlumav1bFcUN41PJUo8sZEG5mXZneGSzyC', '0336822466', 'NHAN_VIEN', 'HOAT_DONG', '2026-12-17 01:17:57', '2026-12-17 01:17:57');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thanhtoan`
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
-- Đang đổ dữ liệu cho bảng `thanhtoan`
--

INSERT INTO `thanhtoan` (`MaThanhToan`, `MaDonHang`, `PhuongThuc`, `SoTien`, `MaGiaoDich`, `TrangThai`, `NgayThanhToan`, `NgayTao`) VALUES
(8, 8, 'CHUYEN_KHOAN', 630000.00, NULL, 'THANH_CONG', '2026-12-17 01:42:55', '2026-12-17 01:36:55'),
(9, 9, 'CHUYEN_KHOAN', 630000.00, NULL, 'CHO_THANH_TOAN', NULL, '2026-12-17 01:43:42'),
(10, 10, 'COD', 630000.00, NULL, 'THAT_BAI', NULL, '2026-12-17 02:22:46'),
(11, 11, 'CHUYEN_KHOAN', 630000.00, NULL, 'CHO_THANH_TOAN', NULL, '2026-12-17 16:37:26'),
(12, 12, 'COD', 630000.00, NULL, 'THAT_BAI', NULL, '2026-12-19 08:26:14'),
(13, 13, 'CHUYEN_KHOAN', 630000.00, NULL, 'CHO_THANH_TOAN', NULL, '2026-12-19 08:27:23');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD PRIMARY KEY (`MaChiTietDonHang`),
  ADD UNIQUE KEY `uq_ctdonhang_donhang_sanpham` (`MaDonHang`,`MaSanPham`),
  ADD KEY `idx_ctdonhang_sanpham` (`MaSanPham`);

--
-- Chỉ mục cho bảng `chitietgiohang`
--
ALTER TABLE `chitietgiohang`
  ADD PRIMARY KEY (`MaGioHang`,`MaSanPham`),
  ADD KEY `idx_ctgiohang_sanpham` (`MaSanPham`);

--
-- Chỉ mục cho bảng `chitietkhuyenmai`
--
ALTER TABLE `chitietkhuyenmai`
  ADD PRIMARY KEY (`MaKhuyenMai`,`MaSanPham`),
  ADD KEY `idx_ctkhuyenmai_sanpham` (`MaSanPham`);

--
-- Chỉ mục cho bảng `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  ADD PRIMARY KEY (`MaChiTietPhieuNhap`),
  ADD KEY `idx_ctphieunhap_phieunhap` (`MaPhieuNhap`),
  ADD KEY `idx_ctphieunhap_sanpham` (`MaSanPham`);

--
-- Chỉ mục cho bảng `chitietphieuxuat`
--
ALTER TABLE `chitietphieuxuat`
  ADD PRIMARY KEY (`MaChiTietPhieuXuat`),
  ADD KEY `idx_ctphieuxuat_phieuxuat` (`MaPhieuXuat`),
  ADD KEY `idx_ctphieuxuat_sanpham` (`MaSanPham`);

--
-- Chỉ mục cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  ADD PRIMARY KEY (`MaDanhGia`),
  ADD UNIQUE KEY `uq_danhgia_khachhang_sanpham` (`MaKhachHang`,`MaSanPham`),
  ADD KEY `idx_danhgia_sanpham_trangthai` (`MaSanPham`,`TrangThai`),
  ADD KEY `idx_danhgia_khachhang` (`MaKhachHang`);

--
-- Chỉ mục cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  ADD PRIMARY KEY (`MaDanhMuc`),
  ADD UNIQUE KEY `uq_danhmuc_ten` (`TenDanhMuc`),
  ADD KEY `idx_danhmuc_trangthai_ten` (`TrangThai`,`TenDanhMuc`);

--
-- Chỉ mục cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`MaDonHang`),
  ADD UNIQUE KEY `uq_donhang_code` (`MaDonHangCode`),
  ADD KEY `idx_donhang_khachhang_ngay` (`MaKhachHang`,`NgayDat`),
  ADD KEY `idx_donhang_nhanvien_ngay` (`MaNhanVien`,`NgayDat`),
  ADD KEY `idx_donhang_trangthai_ngay` (`TrangThai`,`NgayDat`);

--
-- Chỉ mục cho bảng `giamgiasanpham`
--
ALTER TABLE `giamgiasanpham`
  ADD PRIMARY KEY (`MaSanPham`,`ThuTu`);

--
-- Chỉ mục cho bảng `giohang`
--
ALTER TABLE `giohang`
  ADD PRIMARY KEY (`MaGioHang`),
  ADD UNIQUE KEY `uq_giohang_khachhang` (`MaKhachHang`);

--
-- Chỉ mục cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`MaKhachHang`),
  ADD UNIQUE KEY `uq_khachhang_taikhoan` (`MaTaiKhoan`),
  ADD KEY `idx_khachhang_hoten` (`HoTen`);

--
-- Chỉ mục cho bảng `khuyenmai`
--
ALTER TABLE `khuyenmai`
  ADD PRIMARY KEY (`MaKhuyenMai`),
  ADD UNIQUE KEY `uq_khuyenmai_code` (`MaKhuyenMaiCode`),
  ADD KEY `idx_khuyenmai_trangthai_thoigian` (`TrangThai`,`NgayBatDau`,`NgayKetThuc`);

--
-- Chỉ mục cho bảng `lichsudonhang`
--
ALTER TABLE `lichsudonhang`
  ADD PRIMARY KEY (`MaLichSu`),
  ADD KEY `idx_lichsu_donhang_thoigian` (`MaDonHang`,`ThoiGian`),
  ADD KEY `idx_lichsu_nhanvien` (`MaNhanVien`);

--
-- Chỉ mục cho bảng `nhacungcap`
--
ALTER TABLE `nhacungcap`
  ADD PRIMARY KEY (`MaNhaCungCap`),
  ADD KEY `idx_nhacungcap_ten` (`TenNhaCungCap`),
  ADD KEY `idx_nhacungcap_sdt` (`SoDienThoai`);

--
-- Chỉ mục cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD PRIMARY KEY (`MaNhanVien`),
  ADD UNIQUE KEY `uq_nhanvien_taikhoan` (`MaTaiKhoan`),
  ADD KEY `idx_nhanvien_hoten` (`HoTen`),
  ADD KEY `idx_nhanvien_trangthai` (`TrangThai`);

--
-- Chỉ mục cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD PRIMARY KEY (`MaPhieuNhap`),
  ADD UNIQUE KEY `uq_phieunhap_code` (`MaPhieuNhapCode`),
  ADD KEY `idx_phieunhap_nhacungcap_ngay` (`MaNhaCungCap`,`NgayNhap`),
  ADD KEY `idx_phieunhap_nhanvien_ngay` (`MaNhanVien`,`NgayNhap`);

--
-- Chỉ mục cho bảng `phieuxuat`
--
ALTER TABLE `phieuxuat`
  ADD PRIMARY KEY (`MaPhieuXuat`),
  ADD UNIQUE KEY `uq_phieuxuat_code` (`MaPhieuXuatCode`),
  ADD UNIQUE KEY `uq_phieuxuat_madonhang` (`MaDonHang`),
  ADD KEY `idx_phieuxuat_nhanvien_ngay` (`MaNhanVien`,`NgayXuat`),
  ADD KEY `idx_phieuxuat_loai_trangthai` (`LoaiXuat`,`TrangThai`);

--
-- Chỉ mục cho bảng `sanpham`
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
-- Chỉ mục cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD PRIMARY KEY (`MaTaiKhoan`),
  ADD UNIQUE KEY `uq_taikhoan_tendangnhap` (`TenDangNhap`),
  ADD UNIQUE KEY `uq_taikhoan_email` (`Email`),
  ADD KEY `idx_taikhoan_sodienthoai` (`SoDienThoai`),
  ADD KEY `idx_taikhoan_vaitro_trangthai` (`VaiTro`,`TrangThai`);

--
-- Chỉ mục cho bảng `thanhtoan`
--
ALTER TABLE `thanhtoan`
  ADD PRIMARY KEY (`MaThanhToan`),
  ADD UNIQUE KEY `uq_thanhtoan_magiaodich` (`MaGiaoDich`),
  ADD KEY `idx_thanhtoan_donhang_trangthai` (`MaDonHang`,`TrangThai`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  MODIFY `MaChiTietDonHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  MODIFY `MaChiTietPhieuNhap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `chitietphieuxuat`
--
ALTER TABLE `chitietphieuxuat`
  MODIFY `MaChiTietPhieuXuat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  MODIFY `MaDanhGia` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  MODIFY `MaDanhMuc` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `MaDonHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `giohang`
--
ALTER TABLE `giohang`
  MODIFY `MaGioHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `MaKhachHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `khuyenmai`
--
ALTER TABLE `khuyenmai`
  MODIFY `MaKhuyenMai` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `lichsudonhang`
--
ALTER TABLE `lichsudonhang`
  MODIFY `MaLichSu` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT cho bảng `nhacungcap`
--
ALTER TABLE `nhacungcap`
  MODIFY `MaNhaCungCap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  MODIFY `MaNhanVien` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  MODIFY `MaPhieuNhap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `phieuxuat`
--
ALTER TABLE `phieuxuat`
  MODIFY `MaPhieuXuat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `MaSanPham` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  MODIFY `MaTaiKhoan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `thanhtoan`
--
ALTER TABLE `thanhtoan`
  MODIFY `MaThanhToan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD CONSTRAINT `fk_ctdonhang_donhang` FOREIGN KEY (`MaDonHang`) REFERENCES `donhang` (`MaDonHang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctdonhang_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`MaSanPham`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
