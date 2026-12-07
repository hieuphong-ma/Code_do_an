-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 07, 2026 lúc 11:06 PM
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
(1, 1, 14, 10, 0.00, 0.00),
(2, 2, 9, 15, 24000.00, 0.00),
(3, 3, 12, 17, 101000.00, 0.00),
(4, 4, 18, 14, 74000.00, 0.00),
(5, 5, 25, 16, 25000.00, 0.00),
(6, 6, 12, 14, 1000000.00, 5000000000.00),
(7, 7, 11, 19, 1500000.00, 2500000.00),
(8, 8, 13, 7, 1500000.00, 2000000.00),
(9, 9, 4, 14, 15000000.00, 20000000.00);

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
  MODIFY `MaChiTietDonHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  MODIFY `MaChiTietPhieuNhap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `chitietphieuxuat`
--
ALTER TABLE `chitietphieuxuat`
  MODIFY `MaChiTietPhieuXuat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  MODIFY `MaDanhGia` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  MODIFY `MaDanhMuc` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `MaDonHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
  MODIFY `MaLichSu` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT cho bảng `nhacungcap`
--
ALTER TABLE `nhacungcap`
  MODIFY `MaNhaCungCap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  MODIFY `MaNhanVien` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  MODIFY `MaPhieuNhap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `phieuxuat`
--
ALTER TABLE `phieuxuat`
  MODIFY `MaPhieuXuat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `MaSanPham` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  MODIFY `MaTaiKhoan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `thanhtoan`
--
ALTER TABLE `thanhtoan`
  MODIFY `MaThanhToan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
