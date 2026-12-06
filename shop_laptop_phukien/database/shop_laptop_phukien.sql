-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 06, 2026 lúc 03:00 PM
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
(1, 1, 14, 'Bộ bàn phím và chuột không dây Logitech MK295 SilentTouch', 'BP-LOGI-MK295', 1, 0.00),
(2, 2, 14, 'Bộ bàn phím và chuột không dây Logitech MK295 SilentTouch', 'BP-LOGI-MK295', 1, 0.00),
(3, 3, 14, 'Bộ bàn phím và chuột không dây Logitech MK295 SilentTouch', 'BP-LOGI-MK295', 1, 0.00);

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
  `ThanhTien` decimal(15,2) GENERATED ALWAYS AS (`SoLuong` * `DonGiaNhap`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chitietphieunhap`
--

INSERT INTO `chitietphieunhap` (`MaChiTietPhieuNhap`, `MaPhieuNhap`, `MaSanPham`, `SoLuong`, `DonGiaNhap`) VALUES
(1, 1, 14, 10, 0.00),
(2, 2, 9, 15, 24000.00),
(3, 3, 12, 17, 101000.00),
(4, 4, 18, 14, 74000.00),
(5, 5, 25, 16, 25000.00);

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
(1, 1, 14, 1, 'Xuất theo đơn hàng DH261206191448901');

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
(1, 'Laptop Gaming', 'Laptop hiệu năng cao cho game và đồ họa.', 'HIEN', '2026-12-06 16:06:56'),
(2, 'Laptop Văn phòng', 'Mỏng nhẹ, pin trâu, phù hợp học tập và làm việc.', 'HIEN', '2026-12-06 16:06:56'),
(3, 'Chuột', 'Chuột có dây, không dây, gaming.', 'HIEN', '2026-12-06 16:06:56'),
(4, 'Bàn phím', 'Bàn phím cơ và bàn phím văn phòng.', 'HIEN', '2026-12-06 16:06:56'),
(5, 'Tai nghe', 'Tai nghe chụp tai, in-ear, gaming.', 'HIEN', '2026-12-06 16:06:56'),
(6, 'Ổ cứng & Lưu trữ', 'SSD, HDD, thẻ nhớ, USB.', 'HIEN', '2026-12-06 16:06:56'),
(7, 'Balo & Túi', 'Balo, túi chống sốc cho laptop.', 'HIEN', '2026-12-06 16:06:56');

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
(1, 1, 1, 'DH261206162448668', 'NTD', '0336822435', 'Tokyo, Japan', NULL, 0.00, 0.00, 0.00, 0.00, 'DA_GIAO', '2026-12-06 16:24:48', '2026-12-06 16:25:25'),
(2, 1, 1, 'DH261206190710470', 'NTD', '0336822435', 'Shanghai, China', NULL, 0.00, 0.00, 0.00, 0.00, 'DA_GIAO', '2026-12-06 19:07:10', '2026-12-06 19:14:06'),
(3, 1, 1, 'DH261206191448901', 'NTD', '0336822435', 'Shanghai, China', NULL, 0.00, 0.00, 0.00, 0.00, 'DA_GIAO', '2026-12-06 19:14:48', '2026-12-06 19:18:09');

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
(1, 1, '2026-12-06 16:10:22', '2026-12-06 16:10:22');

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
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `khachhang`
--

INSERT INTO `khachhang` (`MaKhachHang`, `MaTaiKhoan`, `HoTen`, `NgaySinh`, `GioiTinh`, `DiaChi`, `GhiChu`, `NgayTao`) VALUES
(1, 2, 'NTD', NULL, NULL, NULL, NULL, '2026-12-06 16:10:22');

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
(1, 1, NULL, NULL, 'CHO_XAC_NHAN', 'Khách hàng đặt hàng', '2026-12-06 16:24:48'),
(2, 1, 1, 'CHO_XAC_NHAN', 'DA_XAC_NHAN', NULL, '2026-12-06 16:25:09'),
(3, 1, 1, 'DA_XAC_NHAN', 'DANG_GIAO', NULL, '2026-12-06 16:25:10'),
(4, 1, NULL, 'DANG_GIAO', 'DA_GIAO', 'Khách hàng xác nhận đã nhận hàng', '2026-12-06 16:25:25'),
(5, 2, NULL, NULL, 'CHO_XAC_NHAN', 'Khách hàng đặt hàng', '2026-12-06 19:07:10'),
(6, 2, 1, 'CHO_XAC_NHAN', 'DA_XAC_NHAN', NULL, '2026-12-06 19:07:18'),
(7, 2, 1, 'DA_XAC_NHAN', 'DANG_GIAO', NULL, '2026-12-06 19:13:50'),
(8, 2, NULL, 'DANG_GIAO', 'DA_GIAO', 'Khách hàng xác nhận đã nhận hàng', '2026-12-06 19:14:06'),
(9, 3, NULL, NULL, 'CHO_XAC_NHAN', 'Khách hàng đặt hàng', '2026-12-06 19:14:48'),
(10, 3, 1, 'CHO_XAC_NHAN', 'DA_XAC_NHAN', NULL, '2026-12-06 19:14:56'),
(11, 3, 1, 'DA_XAC_NHAN', 'DANG_GIAO', NULL, '2026-12-06 19:17:53'),
(12, 3, NULL, 'DANG_GIAO', 'DA_GIAO', 'Khách hàng xác nhận đã nhận hàng', '2026-12-06 19:18:09');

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
(1, 1, 'Quản Trị Viên', 'Quản trị hệ thống', '2026-12-06', NULL, 'DANG_LAM'),
(2, 3, 'nv1', 'NV kho', '2026-12-06', 'I', 'DANG_LAM');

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
  `TrangThai` enum('TAO_MOI','DA_XAC_NHAN','DA_HUY') NOT NULL DEFAULT 'TAO_MOI'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phieunhap`
--

INSERT INTO `phieunhap` (`MaPhieuNhap`, `MaNhaCungCap`, `MaNhanVien`, `MaPhieuNhapCode`, `NgayNhap`, `TongTienNhap`, `GhiChu`, `TrangThai`) VALUES
(1, 1, 1, 'PN261206161111622', '2026-12-06 16:11:11', 0.00, NULL, 'DA_XAC_NHAN'),
(2, 1, 2, 'PN261206201457565', '2026-12-06 20:14:57', 360000.00, NULL, 'TAO_MOI'),
(3, 1, 1, 'PN261206203141575', '2026-12-06 20:31:41', 1717000.00, NULL, 'DA_XAC_NHAN'),
(4, 1, 1, 'PN261206203336140', '2026-12-06 20:33:36', 1036000.00, NULL, 'TAO_MOI'),
(5, 1, 1, 'PN261206205654299', '2026-12-06 20:56:54', 400000.00, NULL, 'DA_XAC_NHAN');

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
(1, 1, 'PX261206191456796', 'BAN_HANG', '2026-12-06 19:14:56', 'Xuất hàng cho đơn hàng DH261206191448901', 'DA_XAC_NHAN', 3);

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
  `SoLuongTon` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `HinhAnh` varchar(500) DEFAULT NULL,
  `TrangThai` enum('HIEN','AN') NOT NULL DEFAULT 'HIEN' COMMENT 'AN la an khoi website, khong xoa ban ghi',
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp(),
  `NgayCapNhat` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sanpham`
--

INSERT INTO `sanpham` (`MaSanPham`, `MaDanhMuc`, `TenSanPham`, `MaSKU`, `MoTa`, `RAM`, `VGA`, `SSD`, `GiaNhap`, `GiaBan`, `SoLuongTon`, `HinhAnh`, `TrangThai`, `NgayTao`, `NgayCapNhat`) VALUES
(1, 1, 'Laptop Gaming ASUS ROG Strix G16 G614JV (Core i7-13650HX, RAM 16GB, SSD 512GB, RTX 4060 8GB)', 'LTG-ASUS-G614JV', 'ASUS ROG Strix G16 là chiếc laptop gaming dành cho game thủ muốn hiệu năng đỉnh cao trong thân hình 16 inch gọn gàng. Bộ đôi chip Intel Core i7 thế hệ 13 dòng HX và card đồ họa GeForce RTX 4060 cho phép chiến mượt các tựa game AAA ở thiết lập cao, đồng thời đủ sức xử lý dựng video, đồ họa 3D và livestream.\n\nĐẶC ĐIỂM NỔI BẬT\n• Hiệu năng mạnh mẽ: Core i7-13650HX 14 nhân 20 luồng, xung nhịp tối đa 4.9GHz, xử lý đa nhiệm nặng không hề chậm trễ.\n• Card đồ họa NVIDIA GeForce RTX 4060 8GB GDDR6, hỗ trợ Ray Tracing và DLSS 3 giúp tăng mạnh số khung hình.\n• Màn hình 16 inch tỷ lệ 16:10, tần số quét 165Hz, hình ảnh sắc nét và chuyển động mượt trong game bắn súng, đua xe.\n• Hệ thống tản nhiệt nhiều ống đồng cùng quạt kép giữ máy mát khi chơi game liên tục nhiều giờ.\n• Bàn phím có đèn nền RGB, hành trình phím rõ ràng, gõ và chơi đều thoải mái.\n• Pin 90Wh dung lượng lớn, sạc nhanh qua adapter công suất cao.\n\nTHÔNG SỐ KỸ THUẬT\n• CPU: Intel Core i7-13650HX (14 nhân, 20 luồng, tối đa 4.9GHz)\n• RAM: 16GB DDR5, có thể nâng cấp\n• Ổ cứng: SSD 512GB NVMe PCIe 4.0\n• Card đồ họa (VGA): NVIDIA GeForce RTX 4060 8GB GDDR6\n• Màn hình: 16 inch, độ phân giải 1920 x 1200, 165Hz\n• Kết nối: Wi-Fi 6E, Bluetooth 5.2, LAN 2.5G\n• Cổng giao tiếp: Thunderbolt 4, USB 3.2, HDMI 2.1, jack 3.5mm\n• Hệ điều hành: Windows 11 Home bản quyền\n• Trọng lượng: khoảng 2.5kg\n\nTRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 24 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(2, 1, 'Laptop Gaming Acer Nitro 5 Tiger AN515-58 (Core i5-12500H, RAM 16GB, SSD 512GB, RTX 3050 Ti 4GB)', 'LTG-ACER-AN51558', 'Acer Nitro 5 Tiger là lựa chọn gaming quốc dân nhờ mức giá dễ tiếp cận nhưng vẫn đủ mạnh để chơi hầu hết game online phổ biến ở mức đồ họa cao. Máy có thiết kế cứng cáp, bàn phím RGB bắt mắt và hệ tản nhiệt hiệu quả, phù hợp cho sinh viên vừa học vừa chơi.\n\nĐẶC ĐIỂM NỔI BẬT\n• Chip Intel Core i5-12500H 12 nhân 16 luồng, đa nhiệm tốt cho cả học tập, lập trình và giải trí.\n• Card đồ họa NVIDIA GeForce RTX 3050 Ti 4GB, chơi mượt Valorant, LMHT, CS2, GTA V ở độ phân giải Full HD.\n• Màn hình 15.6 inch Full HD IPS tần số quét 144Hz, màu sắc rõ nét, góc nhìn rộng.\n• Công nghệ tản nhiệt CoolBoost cùng 2 quạt giúp hạ nhiệt nhanh khi chơi game nặng.\n• Bàn phím RGB 4 vùng màu, phím số riêng tiện cho công việc.\n• Có 2 khe RAM và 2 khe SSD, dễ nâng cấp về sau.\n\nTHÔNG SỐ KỸ THUẬT\n• CPU: Intel Core i5-12500H (12 nhân, 16 luồng, tối đa 4.5GHz)\n• RAM: 16GB DDR4 3200MHz (nâng cấp tối đa 32GB)\n• Ổ cứng: SSD 512GB NVMe PCIe\n• Card đồ họa (VGA): NVIDIA GeForce RTX 3050 Ti 4GB GDDR6\n• Màn hình: 15.6 inch Full HD (1920 x 1080) IPS, 144Hz\n• Kết nối: Wi-Fi 6, Bluetooth 5.2, LAN Gigabit\n• Cổng giao tiếp: Thunderbolt 4, USB 3.2, HDMI 2.1, jack 3.5mm\n• Hệ điều hành: Windows 11 Home bản quyền\n• Trọng lượng: khoảng 2.5kg\n\nTRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 12 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(3, 1, 'Laptop Gaming MSI Katana 15 B13VFK (Core i7-13620H, RAM 16GB, SSD 512GB, RTX 4060 8GB)', 'LTG-MSI-KATANA15', 'MSI Katana 15 mang phong cách chiến binh với thiết kế góc cạnh, kết hợp sức mạnh của chip Intel Core i7 thế hệ 13 và card đồ họa RTX 4060. Đây là mẫu laptop gaming có hiệu năng trên giá thành rất tốt, đáp ứng cả nhu cầu chơi game lẫn sáng tạo nội dung.\n\nĐẶC ĐIỂM NỔI BẬT\n• Chip Intel Core i7-13620H 10 nhân 16 luồng, hiệu năng đơn nhân và đa nhân đều ấn tượng.\n• GeForce RTX 4060 8GB hỗ trợ DLSS 3, Ray Tracing, chiến tốt các game AAA mới ở Full HD.\n• Màn hình 15.6 inch Full HD 144Hz, hình ảnh mượt và ít bị xé hình.\n• Công nghệ tản nhiệt Cooler Boost 5 với nhiều ống đồng và quạt kép giúp máy hoạt động ổn định.\n• Bàn phím RGB 4 vùng, hành trình phím tốt cho game thủ.\n• Hỗ trợ nâng cấp RAM và SSD dễ dàng.\n\nTHÔNG SỐ KỸ THUẬT\n• CPU: Intel Core i7-13620H (10 nhân, 16 luồng, tối đa 4.9GHz)\n• RAM: 16GB DDR5 (2 khe, nâng cấp được)\n• Ổ cứng: SSD 512GB NVMe PCIe Gen4\n• Card đồ họa (VGA): NVIDIA GeForce RTX 4060 8GB GDDR6\n• Màn hình: 15.6 inch Full HD (1920 x 1080), 144Hz\n• Kết nối: Wi-Fi 6E, Bluetooth 5.3, LAN Gigabit\n• Cổng giao tiếp: USB-C, USB 3.2, HDMI 2.1, jack 3.5mm\n• Hệ điều hành: Windows 11 Home bản quyền\n• Trọng lượng: khoảng 2.25kg\n\nTRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 24 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(4, 1, 'Laptop Gaming Lenovo LOQ 15APH8 (Ryzen 7 7840HS, RAM 16GB, SSD 512GB, RTX 4050 6GB)', 'LTG-LENOVO-LOQ15', 'Lenovo LOQ 15APH8 là laptop gaming dùng chip AMD Ryzen 7 7840HS mạnh mẽ kết hợp card đồ họa RTX 4050. Máy có thiết kế tối giản, bàn phím rộng rãi và pin tốt hơn mặt bằng chung, phù hợp cả game thủ lẫn người làm đồ họa cần một chiếc máy cân bằng giữa hiệu năng và tính di động.\n\nĐẶC ĐIỂM NỔI BẬT\n• AMD Ryzen 7 7840HS 8 nhân 16 luồng, xung nhịp tối đa 5.1GHz, hiệu năng cao nhưng vẫn tiết kiệm điện.\n• GeForce RTX 4050 6GB GDDR6 hỗ trợ DLSS 3, đáp ứng tốt game Full HD và các tác vụ dựng phim cơ bản.\n• Màn hình 15.6 inch Full HD IPS 144Hz, phủ màu rộng cho hình ảnh sống động.\n• Hệ thống tản nhiệt LOQ giúp máy mát và êm khi chạy tác vụ nặng.\n• Bàn phím có đèn nền, bố cục đầy đủ phím số.\n\nTHÔNG SỐ KỸ THUẬT\n• CPU: AMD Ryzen 7 7840HS (8 nhân, 16 luồng, tối đa 5.1GHz)\n• RAM: 16GB DDR5\n• Ổ cứng: SSD 512GB NVMe PCIe\n• Card đồ họa (VGA): NVIDIA GeForce RTX 4050 6GB GDDR6\n• Màn hình: 15.6 inch Full HD (1920 x 1080) IPS, 144Hz\n• Kết nối: Wi-Fi 6, Bluetooth 5.1, LAN Gigabit\n• Cổng giao tiếp: USB-C, USB 3.2, HDMI 2.1, jack 3.5mm\n• Hệ điều hành: Windows 11 Home bản quyền\n• Trọng lượng: khoảng 2.4kg\n\nTRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 24 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(5, 2, 'Laptop Dell Inspiron 15 3530 (Core i5-1335U, RAM 16GB, SSD 512GB, Intel Iris Xe)', 'LTV-DELL-INS3530', 'Dell Inspiron 15 3530 là chiếc laptop văn phòng bền bỉ, đáp ứng trọn vẹn nhu cầu học tập, làm việc và giải trí hằng ngày. Chip Intel Core i5 thế hệ 13 tiết kiệm điện, RAM 16GB cho phép mở nhiều tab và ứng dụng cùng lúc mà không giật lag.\n\nĐẶC ĐIỂM NỔI BẬT\n• Intel Core i5-1335U 10 nhân 12 luồng, xử lý nhanh Word, Excel, PowerPoint và trình duyệt nhiều tab.\n• Màn hình 15.6 inch Full HD tần số quét 120Hz, hiển thị mượt khi cuộn trang và xem video.\n• RAM 16GB, SSD 512GB khởi động máy và mở ứng dụng chỉ trong vài giây.\n• Bàn phím đầy đủ phím số, hành trình êm, phù hợp nhập liệu nhiều.\n• Thiết kế chắc chắn, thương hiệu Dell được tin dùng trong môi trường doanh nghiệp.\n\nTHÔNG SỐ KỸ THUẬT\n• CPU: Intel Core i5-1335U (10 nhân, 12 luồng, tối đa 4.6GHz)\n• RAM: 16GB\n• Ổ cứng: SSD 512GB NVMe\n• Card đồ họa (VGA): Intel Iris Xe Graphics (tích hợp)\n• Màn hình: 15.6 inch Full HD (1920 x 1080), 120Hz, chống chói\n• Kết nối: Wi-Fi 6, Bluetooth 5.3\n• Cổng giao tiếp: USB-C, USB 3.2, HDMI, đầu đọc thẻ SD, jack 3.5mm\n• Hệ điều hành: Windows 11 Home bản quyền\n• Trọng lượng: khoảng 1.65kg\n\nTRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 12 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(6, 2, 'Laptop HP Pavilion 15-eg3 (Core i5-1335U, RAM 16GB, SSD 512GB, Intel Iris Xe)', 'LTV-HP-PAV15EG3', 'HP Pavilion 15 là dòng laptop dành cho người dùng yêu thích sự tinh tế: vỏ máy thanh lịch, viền màn hình mỏng, âm thanh được tinh chỉnh bởi Bang & Olufsen. Cấu hình Core i5 thế hệ 13 cùng RAM 16GB đáp ứng mượt mọi tác vụ văn phòng, học online và giải trí.\n\nĐẶC ĐIỂM NỔI BẬT\n• Intel Core i5-1335U hiệu năng cao, tiết kiệm điện, phù hợp làm việc cả ngày.\n• Màn hình 15.6 inch Full HD IPS viền mỏng, màu sắc trung thực, góc nhìn rộng.\n• Âm thanh Bang & Olufsen với 2 loa cho trải nghiệm xem phim và họp online rõ ràng.\n• Webcam HP True Vision cùng micro kép, hỗ trợ học và họp trực tuyến.\n• Thiết kế mỏng gọn, dễ bỏ vào balo mang đi học, đi làm.\n\nTHÔNG SỐ KỸ THUẬT\n• CPU: Intel Core i5-1335U (10 nhân, 12 luồng, tối đa 4.6GHz)\n• RAM: 16GB DDR4\n• Ổ cứng: SSD 512GB NVMe PCIe\n• Card đồ họa (VGA): Intel Iris Xe Graphics (tích hợp)\n• Màn hình: 15.6 inch Full HD (1920 x 1080) IPS\n• Kết nối: Wi-Fi 6, Bluetooth 5.3\n• Cổng giao tiếp: USB-C, USB-A, HDMI, jack 3.5mm\n• Hệ điều hành: Windows 11 Home bản quyền\n• Trọng lượng: khoảng 1.75kg\n\nTRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 12 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(7, 2, 'Laptop Lenovo IdeaPad Slim 5 14ABR8 (Ryzen 5 7530U, RAM 16GB, SSD 512GB, AMD Radeon Graphics)', 'LTV-LENOVO-SLIM5', 'Lenovo IdeaPad Slim 5 14 inch là chiếc ultrabook mỏng nhẹ dành cho sinh viên và dân văn phòng thường xuyên di chuyển. Chip AMD Ryzen 5 thế hệ 7000 mang lại hiệu năng tốt trên mỗi watt điện, giúp máy chạy mát và dùng được lâu hơn với một lần sạc.\n\nĐẶC ĐIỂM NỔI BẬT\n• AMD Ryzen 5 7530U 6 nhân 12 luồng, đa nhiệm mượt và tiết kiệm pin.\n• Thân máy nhẹ chỉ khoảng 1.46kg, thoải mái mang theo mỗi ngày.\n• Màn hình 14 inch tỷ lệ 16:10, độ phân giải WUXGA hiển thị nhiều nội dung hơn khi làm việc.\n• Bàn phím gõ êm, có đèn nền, bản lề mở rộng tiện sử dụng.\n• Pin dung lượng lớn, đáp ứng một ngày học tập và làm việc.\n\nTHÔNG SỐ KỸ THUẬT\n• CPU: AMD Ryzen 5 7530U (6 nhân, 12 luồng, tối đa 4.5GHz)\n• RAM: 16GB\n• Ổ cứng: SSD 512GB NVMe PCIe\n• Card đồ họa (VGA): AMD Radeon Graphics (tích hợp)\n• Màn hình: 14 inch WUXGA (1920 x 1200) IPS, 300 nits\n• Kết nối: Wi-Fi 6, Bluetooth 5.1\n• Cổng giao tiếp: USB-C, USB 3.2, HDMI, jack 3.5mm\n• Hệ điều hành: Windows 11 Home bản quyền\n• Trọng lượng: khoảng 1.46kg\n\nTRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 24 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(8, 2, 'Laptop Apple MacBook Air 13 inch M2 2022 (RAM 8GB, SSD 256GB)', 'LTV-APPLE-MBA-M2', 'MacBook Air M2 là chiếc laptop mỏng nhẹ cao cấp với thiết kế hoàn toàn mới, chip Apple M2 mạnh mẽ và màn hình Liquid Retina tuyệt đẹp. Máy không dùng quạt nên hoàn toàn yên tĩnh, pin dùng cả ngày dài, rất phù hợp cho học tập, làm việc sáng tạo và di chuyển thường xuyên.\n\nĐẶC ĐIỂM NỔI BẬT\n• Chip Apple M2 với CPU 8 nhân và GPU 8 nhân, xử lý mượt mà từ văn phòng tới chỉnh sửa ảnh, dựng video cơ bản.\n• Màn hình Liquid Retina 13.6 inch độ sáng 500 nits, dải màu P3, hiển thị sống động.\n• Thiết kế vỏ nhôm nguyên khối mỏng nhẹ, trọng lượng khoảng 1.24kg.\n• Pin cho thời gian xem video lên đến 18 giờ, sạc qua cổng MagSafe tiện lợi.\n• Webcam FaceTime HD 1080p, bốn loa với âm thanh không gian, bàn phím Magic Keyboard có đèn nền và Touch ID.\n\nTHÔNG SỐ KỸ THUẬT\n• Chip: Apple M2 (CPU 8 nhân, GPU 8 nhân)\n• RAM: 8GB bộ nhớ thống nhất\n• Ổ cứng: SSD 256GB\n• Màn hình: 13.6 inch Liquid Retina (2560 x 1664), 500 nits\n• Kết nối: Wi-Fi 6, Bluetooth 5.0\n• Cổng giao tiếp: 2 cổng Thunderbolt / USB 4, MagSafe 3, jack tai nghe 3.5mm\n• Hệ điều hành: macOS\n• Trọng lượng: khoảng 1.24kg\n\nTRONG HỘP GỒM: máy, adapter sạc USB-C, cáp sạc MagSafe, tài liệu hướng dẫn.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 12 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(9, 3, 'Chuột có dây Logitech G102 Lightsync Gen 2 (8000 DPI, RGB, 6 nút)', 'CH-LOGI-G102', 'Logitech G102 Lightsync là mẫu chuột gaming bán chạy bậc nhất nhờ mức giá hợp lý, cảm biến chính xác và thiết kế gọn nhẹ vừa tay. Hệ thống đèn RGB Lightsync cho phép tùy chỉnh hàng triệu màu theo phong cách riêng của bạn.\n\nĐẶC ĐIỂM NỔI BẬT\n• Cảm biến quang học 8.000 DPI cho độ chính xác cao khi di chuyển và ngắm bắn.\n• 6 nút lập trình được bằng phần mềm Logitech G HUB.\n• Đèn RGB Lightsync tùy chỉnh được 16.8 triệu màu, đồng bộ hiệu ứng.\n• Cơ chế căng nút cơ học giúp nhấn nhanh, phản hồi rõ ràng.\n• Trọng lượng chỉ khoảng 85g, cầm nhẹ, dễ thao tác kể cả khi chơi lâu.\n\nTHÔNG SỐ KỸ THUẬT\n• Kết nối: có dây USB, dài khoảng 2.1m\n• Cảm biến: quang học, tối đa 8.000 DPI\n• Tần số báo cáo: 1.000Hz\n• Số nút: 6 nút\n• Trọng lượng: khoảng 85g\n• Tương thích: Windows, macOS, ChromeOS\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 24 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(10, 3, 'Chuột không dây Logitech MX Master 3S (8000 DPI, Bluetooth, Logi Bolt)', 'CH-LOGI-MXM3S', 'Logitech MX Master 3S là chuột cao cấp dành cho người làm việc chuyên nghiệp, lập trình viên và designer. Thiết kế công thái học ôm tay, bánh xe cuộn điện từ MagSpeed siêu nhanh và nút bấm yên tĩnh giúp tăng năng suất cả ngày dài mà không mỏi tay.\n\nĐẶC ĐIỂM NỔI BẬT\n• Cảm biến Darkfield 8.000 DPI hoạt động chính xác trên mọi bề mặt, kể cả kính dày từ 4mm.\n• Bánh xe cuộn MagSpeed điện từ: cuộn nhanh, êm và chính xác từng nấc.\n• Nút bấm yên tĩnh giảm khoảng 90% tiếng click so với phiên bản trước.\n• Kết nối Bluetooth hoặc Logi Bolt, ghép đôi tối đa 3 thiết bị và chuyển đổi bằng một nút bấm.\n• Pin sạc qua USB-C, sạc đầy dùng đến khoảng 70 ngày; sạc nhanh 1 phút cho khoảng 3 giờ sử dụng.\n• Tùy chỉnh nút và thao tác cho từng ứng dụng bằng phần mềm Logi Options+.\n\nTHÔNG SỐ KỸ THUẬT\n• Kết nối: Bluetooth Low Energy, Logi Bolt\n• Cảm biến: Darkfield, 200 - 8.000 DPI\n• Số nút: 7 nút\n• Trọng lượng: khoảng 141g\n• Tương thích: Windows, macOS, Linux, ChromeOS, iPadOS\n\nTRONG HỘP GỒM: chuột, bộ thu Logi Bolt, cáp sạc USB-C, tài liệu hướng dẫn.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 12 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(11, 3, 'Chuột gaming có dây Razer DeathAdder V3 (30.000 DPI, 59g)', 'CH-RAZER-DAV3', 'Razer DeathAdder V3 kế thừa form dáng công thái học huyền thoại của dòng DeathAdder nhưng nhẹ hơn rất nhiều, chỉ khoảng 59g. Đây là lựa chọn lý tưởng cho game thủ eSports cần tốc độ, độ chính xác và cảm giác cầm thoải mái.\n\nĐẶC ĐIỂM NỔI BẬT\n• Cảm biến quang học Focus Pro 30K, độ phân giải tối đa 30.000 DPI.\n• Switch quang học Razer Gen-3 cho tốc độ phản hồi tức thì, độ bền cao.\n• Trọng lượng siêu nhẹ khoảng 59g, thao tác nhanh và ít mỏi tay.\n• Thiết kế công thái học dành cho tay phải, phù hợp kiểu cầm palm và claw.\n• Cáp Razer Speedflex mềm, ít vướng, giảm lực cản khi di chuột.\n• 5 nút lập trình được qua phần mềm Razer Synapse.\n\nTHÔNG SỐ KỸ THUẬT\n• Kết nối: có dây USB\n• Cảm biến: quang học Focus Pro 30K, tối đa 30.000 DPI\n• Tần số báo cáo: 1.000Hz\n• Số nút: 5 nút\n• Trọng lượng: khoảng 59g (không tính dây)\n• Tương thích: Windows, macOS\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 24 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(12, 4, 'Bàn phím cơ không dây Keychron K2 Pro (layout 75%, hot-swap, Bluetooth 5.1)', 'BP-KEYCHRON-K2PRO', 'Keychron K2 Pro là bàn phím cơ không dây layout 75% nhỏ gọn, hỗ trợ cả Windows và macOS. Khả năng thay switch không cần hàn (hot-swap) cùng phần mềm tùy biến QMK/VIA giúp bạn cá nhân hóa trải nghiệm gõ theo ý muốn.\n\nĐẶC ĐIỂM NỔI BẬT\n• Layout 75% gọn gàng nhưng vẫn giữ đủ hàng phím chức năng và phím mũi tên.\n• Hot-swap: thay switch 3 chân hoặc 5 chân dễ dàng, không cần dụng cụ hàn.\n• Hỗ trợ QMK/VIA để gán lại phím và tạo macro.\n• Kết nối Bluetooth 5.1 ghép đôi tối đa 3 thiết bị hoặc dùng cáp USB-C.\n• Pin dung lượng lớn, đèn nền có thể tắt để dùng được lâu hơn.\n• Tương thích cả Windows và macOS, kèm sẵn bộ keycap cho hai hệ điều hành.\n\nTHÔNG SỐ KỸ THUẬT\n• Layout: 75% (khoảng 84 phím)\n• Switch: Gateron G Pro (nhiều lựa chọn Red, Blue, Brown)\n• Kết nối: Bluetooth 5.1 / USB-C có dây\n• Đèn nền: LED RGB hoặc trắng tùy phiên bản\n• Khung máy: nhựa hoặc nhôm tùy phiên bản\n• Tương thích: Windows, macOS, Linux, Android, iOS\n\nTRONG HỘP GỒM: bàn phím, cáp USB-C, dụng cụ nhổ keycap và switch, keycap thay thế.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 12 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 101000.00, 0.00, 17, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 20:31:48'),
(13, 4, 'Bàn phím cơ không dây Akko 3068B Plus (65%, 3 chế độ kết nối, hot-swap)', 'BP-AKKO-3068BP', 'Akko 3068B Plus là bàn phím cơ layout 65% với 3 chế độ kết nối: Bluetooth 5.0, không dây 2.4GHz và cáp USB-C. Máy có thiết kế đẹp, âm gõ dễ chịu, hot-swap tiện lợi, rất hợp cho cả làm việc lẫn chơi game.\n\nĐẶC ĐIỂM NỔI BẬT\n• Layout 65% gọn gàng, đủ phím mũi tên và cụm phím điều hướng.\n• 3 chế độ kết nối: Bluetooth 5.0, USB 2.4GHz và có dây USB-C.\n• Hot-swap 5 chân, dễ thay switch để thử cảm giác gõ khác nhau.\n• Nhiều lựa chọn switch Akko cho cảm giác gõ êm, nhẹ hoặc rõ ràng tùy sở thích.\n• Keycap PBT bền, không bóng dầu sau thời gian dài sử dụng.\n• Pin dung lượng lớn dùng được nhiều ngày sau mỗi lần sạc.\n\nTHÔNG SỐ KỸ THUẬT\n• Layout: 65% (68 phím)\n• Kết nối: Bluetooth 5.0 / 2.4GHz / USB-C\n• Hot-swap: có (5 chân)\n• Keycap: PBT\n• Đèn nền: LED\n• Tương thích: Windows, macOS\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 12 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(14, 4, 'Bộ bàn phím và chuột không dây Logitech MK295 SilentTouch', 'BP-LOGI-MK295', 'Logitech MK295 là bộ bàn phím và chuột không dây yên tĩnh, dành cho góc làm việc tại nhà hay văn phòng cần sự yên lặng. Công nghệ SilentTouch giảm khoảng 90% tiếng ồn khi gõ và click mà vẫn giữ cảm giác bấm tự nhiên.\n\nĐẶC ĐIỂM NỔI BẬT\n• Công nghệ SilentTouch giảm tiếng ồn đáng kể, không làm phiền người xung quanh.\n• Kết nối không dây 2.4GHz ổn định qua một đầu thu USB duy nhất cho cả bàn phím và chuột.\n• Bàn phím đầy đủ cụm phím số, có phím tắt đa phương tiện.\n• Pin bền: bàn phím dùng được khoảng 36 tháng, chuột khoảng 18 tháng với một lần thay pin.\n• Chuột cảm biến quang học 1.000 DPI, thiết kế đối xứng cho cả người thuận tay trái và phải.\n\nTHÔNG SỐ KỸ THUẬT\n• Kết nối: không dây 2.4GHz, phạm vi khoảng 10m\n• Bàn phím: full-size, có phím số\n• Chuột: 3 nút, 1.000 DPI\n• Nguồn: pin AAA (đã kèm trong hộp)\n• Tương thích: Windows, macOS, ChromeOS\n\nTRONG HỘP GỒM: bàn phím, chuột, đầu thu USB, pin, tài liệu hướng dẫn.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 12 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 7, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 19:14:48'),
(15, 5, 'Tai nghe chống ồn không dây Sony WH-1000XM5', 'TN-SONY-XM5', 'Sony WH-1000XM5 là tai nghe chụp tai chống ồn hàng đầu, kết hợp chất âm chi tiết, thời lượng pin dài và thiết kế nhẹ êm tai. Với 8 micro và hai bộ xử lý, tai nghe loại bỏ tiếng ồn xung quanh hiệu quả, phù hợp khi đi máy bay, làm việc ở nơi ồn hay học tập cần tập trung.\n\nĐẶC ĐIỂM NỔI BẬT\n• Chống ồn chủ động với 8 micro và 2 bộ xử lý, tự động tối ưu theo môi trường xung quanh.\n• Chất âm cao cấp, hỗ trợ LDAC và chuẩn Hi-Res Audio cho âm thanh chi tiết, sâu và rõ.\n• Thời lượng pin tới khoảng 30 giờ khi bật chống ồn; sạc nhanh 3 phút dùng thêm khoảng 3 giờ.\n• 8 micro cùng công nghệ giảm ồn giọng nói cho cuộc gọi rõ ràng.\n• Kết nối đa điểm: dùng đồng thời với điện thoại và laptop.\n• Chức năng Speak-to-Chat tự tạm dừng nhạc khi bạn nói chuyện.\n• Thiết kế nhẹ khoảng 250g, đệm tai mềm, đeo cả ngày không đau tai.\n\nTHÔNG SỐ KỸ THUẬT\n• Kiểu tai nghe: chụp tai, không dây\n• Kết nối: Bluetooth 5.2, jack 3.5mm, USB-C để sạc\n• Chống ồn: chủ động (ANC)\n• Codec: SBC, AAC, LDAC\n• Trọng lượng: khoảng 250g\n\nTRONG HỘP GỒM: tai nghe, cáp sạc USB-C, cáp 3.5mm, hộp đựng, tài liệu hướng dẫn.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 12 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(16, 5, 'Tai nghe không dây Apple AirPods Pro 2 (USB-C)', 'TN-APPLE-APP2', 'AirPods Pro 2 mang đến chất âm sống động, khả năng chống ồn chủ động mạnh gấp đôi thế hệ đầu và kết nối liền mạch với hệ sinh thái Apple. Hộp sạc hỗ trợ cổng USB-C tiện lợi, kèm loa phát âm thanh giúp tìm máy dễ dàng.\n\nĐẶC ĐIỂM NỔI BẬT\n• Chip Apple H2 cho âm thanh chi tiết và chống ồn chủ động mạnh mẽ.\n• Chế độ Xuyên âm và Âm thanh thích ứng tự điều chỉnh theo môi trường.\n• Âm thanh không gian được cá nhân hóa với theo dõi chuyển động đầu.\n• Chống nước, bụi chuẩn IP54 cho cả tai nghe và hộp sạc.\n• Thời lượng pin khoảng 6 giờ (bật chống ồn), tổng cộng khoảng 30 giờ cùng hộp sạc.\n• Điều khiển cảm ứng trên thân tai nghe, vuốt để chỉnh âm lượng.\n\nTHÔNG SỐ KỸ THUẬT\n• Kiểu tai nghe: in-ear, không dây hoàn toàn\n• Chip: Apple H2\n• Kết nối: Bluetooth 5.3\n• Cổng sạc hộp: USB-C, hỗ trợ sạc không dây MagSafe và Apple Watch\n• Chống nước, bụi: IP54\n• Tương thích: iPhone, iPad, Mac và các thiết bị Bluetooth khác\n\nTRONG HỘP GỒM: tai nghe, hộp sạc, 4 cỡ đầu tai silicone (XS, S, M, L), cáp sạc USB-C.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 12 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(17, 5, 'Tai nghe gaming HyperX Cloud II (7.1 giả lập, mic rời chống ồn)', 'TN-HYPERX-CLOUD2', 'HyperX Cloud II là tai nghe gaming có thể được xem như tiêu chuẩn của phân khúc tầm trung nhờ độ bền cao và âm thanh rõ ràng. Khung nhôm chắc chắn cùng đệm tai mút nhớ mang lại cảm giác thoải mái ngay cả khi chơi liên tục nhiều giờ.\n\nĐẶC ĐIỂM NỔI BẬT\n• Driver 53mm cho âm thanh sống động, bass dày và định vị tiếng bước chân tốt.\n• Âm thanh vòm giả lập 7.1 qua card âm thanh USB đi kèm.\n• Micro rời, tích hợp khử ồn, thu giọng rõ ràng khi chơi game nhóm.\n• Khung nhôm bền chắc, đệm tai và headband bằng mút nhớ êm ái.\n• Kết nối 3.5mm dùng được cho PC, PS5, Xbox, điện thoại và máy tính bảng.\n\nTHÔNG SỐ KỸ THUẬT\n• Kiểu tai nghe: chụp tai kín, có dây\n• Driver: 53mm\n• Dải tần: khoảng 15Hz - 25kHz\n• Kết nối: jack 3.5mm / USB (kèm card âm thanh)\n• Trọng lượng: khoảng 320g\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 24 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(18, 6, 'Ổ cứng SSD Samsung 980 1TB M.2 NVMe PCIe 3.0', 'OC-SAMSUNG-980-1TB', 'Samsung 980 là ổ SSD NVMe giúp laptop và PC khởi động nhanh, mở ứng dụng và tải game chỉ trong vài giây. Đây là lựa chọn nâng cấp tiết kiệm và bền bỉ cho máy đang dùng ổ HDD hoặc SSD SATA cũ.\n\nĐẶC ĐIỂM NỔI BẬT\n• Tốc độ đọc tuần tự tối đa khoảng 3.500MB/s, ghi tối đa khoảng 3.000MB/s.\n• Chuẩn M.2 2280, giao tiếp NVMe PCIe 3.0 x4, tương thích hầu hết laptop và PC đời mới.\n• Công nghệ Intelligent TurboWrite duy trì tốc độ ghi ổn định khi sao chép dữ liệu lớn.\n• Độ bền cao, tổng dung lượng ghi tối đa khoảng 600TBW.\n• Tiết kiệm điện, chạy mát, phù hợp cho laptop.\n\nTHÔNG SỐ KỸ THUẬT\n• Dung lượng: 1TB\n• Chuẩn kết nối: M.2 2280, NVMe PCIe 3.0 x4\n• Tốc độ đọc / ghi: tối đa 3.500 / 3.000 MB/s\n• Độ bền: 600TBW\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 60 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(19, 6, 'Ổ cứng SSD WD Black SN770 1TB M.2 NVMe PCIe 4.0', 'OC-WD-SN770-1TB', 'WD_BLACK SN770 là SSD NVMe PCIe Gen4 hiệu năng cao dành cho game thủ và người dùng cần tốc độ. Ổ cho tốc độ đọc ghi rất nhanh trong khi vẫn giữ mức giá hợp lý, giúp rút ngắn thời gian tải game và mở ứng dụng nặng.\n\nĐẶC ĐIỂM NỔI BẬT\n• Tốc độ đọc tuần tự tối đa khoảng 5.150MB/s, ghi tối đa khoảng 4.900MB/s.\n• Chuẩn PCIe Gen4 x4 NVMe, hiệu năng gấp gần 1.5 lần SSD PCIe Gen3.\n• Công nghệ nCache 4.0 giữ tốc độ ghi ổn định khi làm việc với dữ liệu lớn.\n• Kích thước M.2 2280 mỏng nhẹ, phù hợp cả PC lẫn laptop gaming.\n• Độ bền khoảng 600TBW.\n\nTHÔNG SỐ KỸ THUẬT\n• Dung lượng: 1TB\n• Chuẩn kết nối: M.2 2280, NVMe PCIe Gen4 x4\n• Tốc độ đọc / ghi: tối đa 5.150 / 4.900 MB/s\n• Độ bền: 600TBW\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 60 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(20, 6, 'Ổ cứng di động SSD SanDisk Extreme Portable V2 1TB', 'OC-SANDISK-EXT-1TB', 'SanDisk Extreme Portable SSD V2 là ổ cứng di động tốc độ cao, nhỏ gọn vừa lòng bàn tay, dành cho người thường xuyên mang dữ liệu đi lại như nhiếp ảnh gia, người làm video và sinh viên. Ổ chống nước, chống bụi và chịu được va đập nên rất yên tâm khi mang theo mỗi ngày.\n\nĐẶC ĐIỂM NỔI BẬT\n• Tốc độ đọc tối đa khoảng 1.050MB/s, ghi tối đa khoảng 1.000MB/s qua USB 3.2 Gen 2.\n• Chuẩn chống nước và chống bụi IP55.\n• Chịu được rơi từ độ cao khoảng 2m.\n• Vỏ nhỏ gọn, có móc treo tiện lợi, nhẹ như một chiếc điện thoại.\n• Tương thích máy tính, điện thoại và máy ảnh có cổng USB-C.\n\nTHÔNG SỐ KỸ THUẬT\n• Dung lượng: 1TB\n• Giao tiếp: USB 3.2 Gen 2 (USB-C)\n• Tốc độ đọc / ghi: tối đa 1.050 / 1.000 MB/s\n• Chuẩn bảo vệ: IP55\n• Tương thích: Windows, macOS, Android\n\nTRONG HỘP GỒM: ổ cứng, cáp USB-C to C, cáp USB-C to A.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 36 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(21, 6, 'Ổ cứng di động HDD Seagate Portable 2TB USB 3.0', 'OC-SEAGATE-2TB', 'Seagate Portable 2TB là ổ cứng di động dung lượng lớn với thiết kế mỏng nhẹ, gọn trong túi áo. Chỉ cần cắm vào cổng USB là dùng ngay, phù hợp để sao lưu ảnh, video, tài liệu hoặc mang dữ liệu qua lại giữa nhiều máy tính.\n\nĐẶC ĐIỂM NỔI BẬT\n• Dung lượng 2TB, đủ lưu hàng trăm nghìn bức ảnh hoặc hàng trăm giờ video.\n• Cắm là chạy (plug and play), không cần cài đặt phần mềm hay dùng nguồn ngoài.\n• Tốc độ truyền tối đa khoảng 120MB/s qua USB 3.0.\n• Hỗ trợ phần mềm sao lưu Seagate Toolkit.\n• Thiết kế nhỏ gọn, dễ mang theo.\n\nTHÔNG SỐ KỸ THUẬT\n• Dung lượng: 2TB\n• Loại ổ: HDD 2.5 inch\n• Giao tiếp: USB 3.0 (tương thích ngược USB 2.0)\n• Tương thích: Windows, macOS (cần định dạng lại)\n\nTRONG HỘP GỒM: ổ cứng, cáp USB 3.0, tài liệu hướng dẫn.\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 24 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(22, 6, 'USB SanDisk Ultra Flair CZ73 64GB USB 3.0', 'OC-SANDISK-CZ73-64', 'SanDisk Ultra Flair là chiếc USB 3.0 với vỏ kim loại bền bỉ, tốc độ truyền cao hơn nhiều lần so với USB 2.0, thích hợp để lưu trữ và chuyển tài liệu, hình ảnh, video nhanh chóng giữa các thiết bị.\n\nĐẶC ĐIỂM NỔI BẬT\n• Giao tiếp USB 3.0, tốc độ đọc tối đa khoảng 150MB/s.\n• Dung lượng 64GB đủ cho tài liệu, hình ảnh và nhiều bộ phim.\n• Vỏ kim loại chắc chắn, gọn nhẹ, mang theo tiện lợi.\n• Hỗ trợ phần mềm bảo mật bằng mật khẩu SanDisk SecureAccess.\n\nTHÔNG SỐ KỸ THUẬT\n• Dung lượng: 64GB\n• Giao tiếp: USB 3.0 (tương thích ngược USB 2.0)\n• Tốc độ đọc: tối đa 150MB/s\n• Tương thích: Windows, macOS\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 60 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(23, 7, 'Balo laptop TechZone Urban 15.6 inch chống nước (24L)', 'BL-TZ-URBAN-24L', 'Balo TechZone Urban là người bạn đồng hành cho dân văn phòng và sinh viên, thiết kế tối giản, nhiều ngăn tiện dụng. Chất liệu vải chống thấm nước giúp bảo vệ laptop và đồ dùng khi gặp mưa nhỏ.\n\nĐẶC ĐIỂM NỔI BẬT\n• Dung tích khoảng 24 lít, đựng vừa laptop, sách vở, quần áo gọn nhẹ.\n• Ngăn laptop riêng có lớp lót mút chống sốc, chứa được laptop đến 15.6 inch.\n• Vải polyester chống thấm nước, bền và dễ lau chùi.\n• Cổng sạc USB bên ngoài, tiện kết nối sạc dự phòng đặt bên trong.\n• Quai đeo và lưng đệm êm, thoáng khí, giảm mỏi vai khi mang lâu.\n• Ngăn chống trộm phía sau lưng để đồ giá trị.\n\nTHÔNG SỐ KỸ THUẬT\n• Dung tích: khoảng 24 lít\n• Chất liệu: polyester chống thấm nước\n• Ngăn laptop: tối đa 15.6 inch\n• Màu sắc: đen / xám\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 6 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(24, 7, 'Túi chống sốc laptop TechZone Slim 14 inch', 'BL-TZ-SLIM-14', 'Túi chống sốc TechZone Slim ôm sát thân laptop, bảo vệ máy khỏi trầy xước và va đập nhẹ khi bỏ vào balo hay mang đi lại. Thiết kế mỏng, có ngăn phụ nhỏ cho sạc và phụ kiện.\n\nĐẶC ĐIỂM NỔI BẬT\n• Lớp lót chống sốc dày, bảo vệ toàn diện các cạnh và góc máy.\n• Chất liệu vải chống thấm nhẹ, bề mặt mịn, dễ vệ sinh.\n• Khóa kéo trơn tru, mở đóng dễ dàng.\n• Ngăn phụ phía trước đựng vừa sạc, chuột và cáp.\n• Mỏng nhẹ, dễ bỏ vào balo hoặc cầm tay.\n\nTHÔNG SỐ KỸ THUẬT\n• Kích thước: dùng cho laptop 14 inch\n• Chất liệu: vải chống thấm, lót mút chống sốc\n• Màu sắc: xám / xanh navy\n\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\n• Bảo hành chính hãng 6 tháng.\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 0.00, 0.00, 0, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(25, 7, 'Balo gaming TechZone Raptor 17.3 inch (30L, khung cứng)', 'BL-TZ-RAPTOR-30L', 'Balo TechZone Raptor được thiết kế riêng cho game thủ mang laptop gaming 17.3 inch cùng đầy đủ phụ kiện. Khung cứng bảo vệ máy khỏi va đập, ngăn riêng cho chuột, bàn phím, tai nghe và sạc giúp mọi thứ luôn gọn gàng.\r\n\r\nĐẶC ĐIỂM NỔI BẬT\r\n• Dung tích khoảng 30 lít, chứa vừa laptop gaming lớn và adapter sạc cỡ lớn.\r\n• Khung cứng và lớp lót mút dày chống sốc cho ngăn laptop.\r\n• Nhiều ngăn phụ riêng cho tai nghe, chuột, bàn phím và ổ cứng di động.\r\n• Vải chống thấm, kèm áo mưa trùm balo khi trời mưa lớn.\r\n• Dây đeo vai dày, đệm lưng thoáng khí, thoải mái khi di chuyển xa.\r\n• Dải phản quang giúp tăng an toàn khi di chuyển buổi tối.\r\n\r\nTHÔNG SỐ KỸ THUẬT\r\n• Dung tích: khoảng 30 lít\r\n• Chất liệu: polyester chống thấm, khung cứng\r\n• Ngăn laptop: tối đa 17.3 inch\r\n• Màu sắc: đen đỏ\r\n\r\nCHÍNH SÁCH BÁN HÀNG TẠI TECHZONE\r\n• Bảo hành chính hãng 6 tháng.\r\n• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.\r\n• Miễn phí vận chuyển cho đơn từ 5.000.000₫.\r\n• Hỗ trợ kỹ thuật: 1900 6868 - cskh@techzone.vn.', NULL, NULL, NULL, 25000.00, 79001.00, 16, NULL, 'HIEN', '2026-12-06 16:06:56', '2026-12-06 20:56:57');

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
(1, 'admin', 'admin@techzone.vn', '$2y$10$XLBledJZJEXMOalZPlq8A.Kpi31bplOmof05JrxVKl86JJLPyLdbq', '0900000001', 'QUAN_TRI', 'HOAT_DONG', '2026-12-06 16:06:56', '2026-12-06 16:06:56'),
(2, 'NTD', 'nguyentiendathg2002@gmail.com', '$2y$10$jM8nGYIjacUWeOZHAjBt5exRWoGgFFSDAd4Q8lyiGS2ZmCs//.kRe', '0336822435', 'KHACH_HANG', 'HOAT_DONG', '2026-12-06 16:10:22', '2026-12-06 16:10:22'),
(3, 'PDP', 'dathg2002@gmail.com', '$2y$10$BL50tp19CWlNmUeoE1wAB.Fknpcqh2eOSeHa3o6z.ltfCbdoUTdTK', '0336822477', 'NHAN_VIEN', 'HOAT_DONG', '2026-12-06 19:24:26', '2026-12-06 19:24:26');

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
(1, 1, 'COD', 0.00, NULL, 'THANH_CONG', '2026-12-06 16:25:25', '2026-12-06 16:24:48'),
(2, 2, 'COD', 0.00, NULL, 'THANH_CONG', '2026-12-06 19:14:06', '2026-12-06 19:07:10'),
(3, 3, 'COD', 0.00, NULL, 'THANH_CONG', '2026-12-06 19:18:09', '2026-12-06 19:14:48');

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
  MODIFY `MaChiTietDonHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  MODIFY `MaChiTietPhieuNhap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `chitietphieuxuat`
--
ALTER TABLE `chitietphieuxuat`
  MODIFY `MaChiTietPhieuXuat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  MODIFY `MaDanhGia` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  MODIFY `MaDanhMuc` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `MaDonHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `giohang`
--
ALTER TABLE `giohang`
  MODIFY `MaGioHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `MaKhachHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `khuyenmai`
--
ALTER TABLE `khuyenmai`
  MODIFY `MaKhuyenMai` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `lichsudonhang`
--
ALTER TABLE `lichsudonhang`
  MODIFY `MaLichSu` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `nhacungcap`
--
ALTER TABLE `nhacungcap`
  MODIFY `MaNhaCungCap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  MODIFY `MaNhanVien` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  MODIFY `MaPhieuNhap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `phieuxuat`
--
ALTER TABLE `phieuxuat`
  MODIFY `MaPhieuXuat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `MaSanPham` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  MODIFY `MaTaiKhoan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `thanhtoan`
--
ALTER TABLE `thanhtoan`
  MODIFY `MaThanhToan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD CONSTRAINT `fk_ctdonhang_donhang` FOREIGN KEY (`MaDonHang`) REFERENCES `donhang` (`MaDonHang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctdonhang_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `chitietgiohang`
--
ALTER TABLE `chitietgiohang`
  ADD CONSTRAINT `fk_ctgiohang_giohang` FOREIGN KEY (`MaGioHang`) REFERENCES `giohang` (`MaGioHang`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctgiohang_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `chitietkhuyenmai`
--
ALTER TABLE `chitietkhuyenmai`
  ADD CONSTRAINT `fk_ctkhuyenmai_khuyenmai` FOREIGN KEY (`MaKhuyenMai`) REFERENCES `khuyenmai` (`MaKhuyenMai`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctkhuyenmai_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  ADD CONSTRAINT `fk_ctphieunhap_phieunhap` FOREIGN KEY (`MaPhieuNhap`) REFERENCES `phieunhap` (`MaPhieuNhap`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctphieunhap_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `chitietphieuxuat`
--
ALTER TABLE `chitietphieuxuat`
  ADD CONSTRAINT `fk_ctphieuxuat_phieuxuat` FOREIGN KEY (`MaPhieuXuat`) REFERENCES `phieuxuat` (`MaPhieuXuat`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctphieuxuat_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  ADD CONSTRAINT `fk_danhgia_khachhang` FOREIGN KEY (`MaKhachHang`) REFERENCES `khachhang` (`MaKhachHang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_danhgia_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD CONSTRAINT `fk_donhang_khachhang` FOREIGN KEY (`MaKhachHang`) REFERENCES `khachhang` (`MaKhachHang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_donhang_nhanvien` FOREIGN KEY (`MaNhanVien`) REFERENCES `nhanvien` (`MaNhanVien`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `giohang`
--
ALTER TABLE `giohang`
  ADD CONSTRAINT `fk_giohang_khachhang` FOREIGN KEY (`MaKhachHang`) REFERENCES `khachhang` (`MaKhachHang`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  ADD CONSTRAINT `fk_khachhang_taikhoan` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `taikhoan` (`MaTaiKhoan`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `lichsudonhang`
--
ALTER TABLE `lichsudonhang`
  ADD CONSTRAINT `fk_lichsu_donhang` FOREIGN KEY (`MaDonHang`) REFERENCES `donhang` (`MaDonHang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lichsu_nhanvien` FOREIGN KEY (`MaNhanVien`) REFERENCES `nhanvien` (`MaNhanVien`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD CONSTRAINT `fk_nhanvien_taikhoan` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `taikhoan` (`MaTaiKhoan`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD CONSTRAINT `fk_phieunhap_nhacungcap` FOREIGN KEY (`MaNhaCungCap`) REFERENCES `nhacungcap` (`MaNhaCungCap`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_phieunhap_nhanvien` FOREIGN KEY (`MaNhanVien`) REFERENCES `nhanvien` (`MaNhanVien`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `phieuxuat`
--
ALTER TABLE `phieuxuat`
  ADD CONSTRAINT `fk_phieuxuat_nhanvien` FOREIGN KEY (`MaNhanVien`) REFERENCES `nhanvien` (`MaNhanVien`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD CONSTRAINT `fk_sanpham_danhmuc` FOREIGN KEY (`MaDanhMuc`) REFERENCES `danhmuc` (`MaDanhMuc`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `thanhtoan`
--
ALTER TABLE `thanhtoan`
  ADD CONSTRAINT `fk_thanhtoan_donhang` FOREIGN KEY (`MaDonHang`) REFERENCES `donhang` (`MaDonHang`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
