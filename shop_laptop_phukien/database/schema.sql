-- TechZone: schema sạch cho XAMPP / MariaDB 10.4+ / MySQL 8
-- Tên bảng viết PascalCase để khớp code (an toàn trên Linux, nơi tên bảng phân biệt hoa thường).
-- Không chứa dữ liệu: chạy install.php để tạo tài khoản admin + dữ liệu mẫu.
SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE DATABASE IF NOT EXISTS `shop_laptop_phukien` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `shop_laptop_phukien`;

-- ----
--
-- Cấu trúc bảng cho bảng `ChiTietDonHang`
--

CREATE TABLE `ChiTietDonHang` (
  `MaChiTietDonHang` bigint(20) UNSIGNED NOT NULL,
  `MaDonHang` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `TenSanPhamLucDat` varchar(200) NOT NULL,
  `MaSKULucDat` varchar(60) NOT NULL,
  `SoLuong` int(10) UNSIGNED NOT NULL,
  `DonGia` decimal(15,2) NOT NULL COMMENT 'Gia ban tai thoi diem dat hang',
  `ThanhTien` decimal(15,2) GENERATED ALWAYS AS (`SoLuong` * `DonGia`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `ChiTietGioHang`
--

CREATE TABLE `ChiTietGioHang` (
  `MaGioHang` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `SoLuong` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `NgayThem` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `ChiTietKhuyenMai`
--

CREATE TABLE `ChiTietKhuyenMai` (
  `MaKhuyenMai` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `ChiTietPhieuNhap`
--

CREATE TABLE `ChiTietPhieuNhap` (
  `MaChiTietPhieuNhap` bigint(20) UNSIGNED NOT NULL,
  `MaPhieuNhap` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `SoLuong` int(10) UNSIGNED NOT NULL,
  `DonGiaNhap` decimal(15,2) NOT NULL,
  `ThanhTien` decimal(15,2) GENERATED ALWAYS AS (`SoLuong` * `DonGiaNhap`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `ChiTietPhieuXuat`
--

CREATE TABLE `ChiTietPhieuXuat` (
  `MaChiTietPhieuXuat` bigint(20) UNSIGNED NOT NULL,
  `MaPhieuXuat` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `SoLuong` int(10) UNSIGNED NOT NULL,
  `GhiChu` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `DanhGia`
--

CREATE TABLE `DanhGia` (
  `MaDanhGia` bigint(20) UNSIGNED NOT NULL,
  `MaKhachHang` bigint(20) UNSIGNED NOT NULL,
  `MaSanPham` bigint(20) UNSIGNED NOT NULL,
  `SoSao` tinyint(3) UNSIGNED NOT NULL,
  `NoiDung` text DEFAULT NULL,
  `TrangThai` enum('CHO_DUYET','DA_DUYET','TU_CHOI') NOT NULL DEFAULT 'CHO_DUYET',
  `NgayDanhGia` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `DanhMuc`
--

CREATE TABLE `DanhMuc` (
  `MaDanhMuc` bigint(20) UNSIGNED NOT NULL,
  `TenDanhMuc` varchar(120) NOT NULL,
  `MoTa` text DEFAULT NULL,
  `TrangThai` enum('HIEN','AN') NOT NULL DEFAULT 'HIEN',
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `DonHang`
--

CREATE TABLE `DonHang` (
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
-- Cấu trúc bảng cho bảng `GioHang`
--

CREATE TABLE `GioHang` (
  `MaGioHang` bigint(20) UNSIGNED NOT NULL,
  `MaKhachHang` bigint(20) UNSIGNED NOT NULL,
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp(),
  `NgayCapNhat` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `KhachHang`
--

CREATE TABLE `KhachHang` (
  `MaKhachHang` bigint(20) UNSIGNED NOT NULL,
  `MaTaiKhoan` bigint(20) UNSIGNED NOT NULL,
  `HoTen` varchar(120) NOT NULL,
  `NgaySinh` date DEFAULT NULL,
  `GioiTinh` enum('NAM','NU','KHAC') DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `GhiChu` text DEFAULT NULL,
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `KhuyenMai`
--

CREATE TABLE `KhuyenMai` (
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

-- ----
--
-- Cấu trúc bảng cho bảng `LichSuDonHang`
--

CREATE TABLE `LichSuDonHang` (
  `MaLichSu` bigint(20) UNSIGNED NOT NULL,
  `MaDonHang` bigint(20) UNSIGNED NOT NULL,
  `MaNhanVien` bigint(20) UNSIGNED DEFAULT NULL,
  `TrangThaiCu` varchar(30) DEFAULT NULL,
  `TrangThaiMoi` varchar(30) NOT NULL,
  `GhiChu` varchar(500) DEFAULT NULL,
  `ThoiGian` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `NhaCungCap`
--

CREATE TABLE `NhaCungCap` (
  `MaNhaCungCap` bigint(20) UNSIGNED NOT NULL,
  `TenNhaCungCap` varchar(180) NOT NULL,
  `NguoiLienHe` varchar(120) DEFAULT NULL,
  `SoDienThoai` varchar(20) DEFAULT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `TrangThai` enum('HOAT_DONG','NGUNG_HOP_TAC') NOT NULL DEFAULT 'HOAT_DONG',
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `NhanVien`
--

CREATE TABLE `NhanVien` (
  `MaNhanVien` bigint(20) UNSIGNED NOT NULL,
  `MaTaiKhoan` bigint(20) UNSIGNED NOT NULL,
  `HoTen` varchar(120) NOT NULL,
  `ChucVu` varchar(100) DEFAULT NULL,
  `NgayVaoLam` date DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `TrangThai` enum('DANG_LAM','NGHI_VIEC') NOT NULL DEFAULT 'DANG_LAM'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `PhieuNhap`
--

CREATE TABLE `PhieuNhap` (
  `MaPhieuNhap` bigint(20) UNSIGNED NOT NULL,
  `MaNhaCungCap` bigint(20) UNSIGNED NOT NULL,
  `MaNhanVien` bigint(20) UNSIGNED NOT NULL,
  `MaPhieuNhapCode` varchar(30) NOT NULL,
  `NgayNhap` datetime NOT NULL DEFAULT current_timestamp(),
  `TongTienNhap` decimal(15,2) NOT NULL DEFAULT 0.00,
  `GhiChu` text DEFAULT NULL,
  `TrangThai` enum('TAO_MOI','DA_XAC_NHAN','DA_HUY') NOT NULL DEFAULT 'TAO_MOI'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `PhieuXuat`
--

CREATE TABLE `PhieuXuat` (
  `MaPhieuXuat` bigint(20) UNSIGNED NOT NULL,
  `MaNhanVien` bigint(20) UNSIGNED NOT NULL,
  `MaPhieuXuatCode` varchar(30) NOT NULL,
  `LoaiXuat` enum('BAN_HANG','DIEU_CHUYEN','HU_HONG','KHAC') NOT NULL DEFAULT 'KHAC',
  `NgayXuat` datetime NOT NULL DEFAULT current_timestamp(),
  `LyDo` text DEFAULT NULL,
  `TrangThai` enum('TAO_MOI','DA_XAC_NHAN','DA_HUY') NOT NULL DEFAULT 'TAO_MOI'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----
--
-- Cấu trúc bảng cho bảng `SanPham`
--

CREATE TABLE `SanPham` (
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

-- ----
--
-- Cấu trúc bảng cho bảng `TaiKhoan`
--

CREATE TABLE `TaiKhoan` (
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

-- ----
--
-- Cấu trúc bảng cho bảng `ThanhToan`
--

CREATE TABLE `ThanhToan` (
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
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `ChiTietDonHang`
--
ALTER TABLE `ChiTietDonHang`
  ADD PRIMARY KEY (`MaChiTietDonHang`),
  ADD UNIQUE KEY `uq_ctdonhang_donhang_sanpham` (`MaDonHang`,`MaSanPham`),
  ADD KEY `idx_ctdonhang_sanpham` (`MaSanPham`);

--
-- Chỉ mục cho bảng `ChiTietGioHang`
--
ALTER TABLE `ChiTietGioHang`
  ADD PRIMARY KEY (`MaGioHang`,`MaSanPham`),
  ADD KEY `idx_ctgiohang_sanpham` (`MaSanPham`);

--
-- Chỉ mục cho bảng `ChiTietKhuyenMai`
--
ALTER TABLE `ChiTietKhuyenMai`
  ADD PRIMARY KEY (`MaKhuyenMai`,`MaSanPham`),
  ADD KEY `idx_ctkhuyenmai_sanpham` (`MaSanPham`);

--
-- Chỉ mục cho bảng `ChiTietPhieuNhap`
--
ALTER TABLE `ChiTietPhieuNhap`
  ADD PRIMARY KEY (`MaChiTietPhieuNhap`),
  ADD KEY `idx_ctphieunhap_phieunhap` (`MaPhieuNhap`),
  ADD KEY `idx_ctphieunhap_sanpham` (`MaSanPham`);

--
-- Chỉ mục cho bảng `ChiTietPhieuXuat`
--
ALTER TABLE `ChiTietPhieuXuat`
  ADD PRIMARY KEY (`MaChiTietPhieuXuat`),
  ADD KEY `idx_ctphieuxuat_phieuxuat` (`MaPhieuXuat`),
  ADD KEY `idx_ctphieuxuat_sanpham` (`MaSanPham`);

--
-- Chỉ mục cho bảng `DanhGia`
--
ALTER TABLE `DanhGia`
  ADD PRIMARY KEY (`MaDanhGia`),
  ADD UNIQUE KEY `uq_danhgia_khachhang_sanpham` (`MaKhachHang`,`MaSanPham`),
  ADD KEY `idx_danhgia_sanpham_trangthai` (`MaSanPham`,`TrangThai`),
  ADD KEY `idx_danhgia_khachhang` (`MaKhachHang`);

--
-- Chỉ mục cho bảng `DanhMuc`
--
ALTER TABLE `DanhMuc`
  ADD PRIMARY KEY (`MaDanhMuc`),
  ADD UNIQUE KEY `uq_danhmuc_ten` (`TenDanhMuc`),
  ADD KEY `idx_danhmuc_trangthai_ten` (`TrangThai`,`TenDanhMuc`);

--
-- Chỉ mục cho bảng `DonHang`
--
ALTER TABLE `DonHang`
  ADD PRIMARY KEY (`MaDonHang`),
  ADD UNIQUE KEY `uq_donhang_code` (`MaDonHangCode`),
  ADD KEY `idx_donhang_khachhang_ngay` (`MaKhachHang`,`NgayDat`),
  ADD KEY `idx_donhang_nhanvien_ngay` (`MaNhanVien`,`NgayDat`),
  ADD KEY `idx_donhang_trangthai_ngay` (`TrangThai`,`NgayDat`);

--
-- Chỉ mục cho bảng `GioHang`
--
ALTER TABLE `GioHang`
  ADD PRIMARY KEY (`MaGioHang`),
  ADD UNIQUE KEY `uq_giohang_khachhang` (`MaKhachHang`);

--
-- Chỉ mục cho bảng `KhachHang`
--
ALTER TABLE `KhachHang`
  ADD PRIMARY KEY (`MaKhachHang`),
  ADD UNIQUE KEY `uq_khachhang_taikhoan` (`MaTaiKhoan`),
  ADD KEY `idx_khachhang_hoten` (`HoTen`);

--
-- Chỉ mục cho bảng `KhuyenMai`
--
ALTER TABLE `KhuyenMai`
  ADD PRIMARY KEY (`MaKhuyenMai`),
  ADD UNIQUE KEY `uq_khuyenmai_code` (`MaKhuyenMaiCode`),
  ADD KEY `idx_khuyenmai_trangthai_thoigian` (`TrangThai`,`NgayBatDau`,`NgayKetThuc`);

--
-- Chỉ mục cho bảng `LichSuDonHang`
--
ALTER TABLE `LichSuDonHang`
  ADD PRIMARY KEY (`MaLichSu`),
  ADD KEY `idx_lichsu_donhang_thoigian` (`MaDonHang`,`ThoiGian`),
  ADD KEY `idx_lichsu_nhanvien` (`MaNhanVien`);

--
-- Chỉ mục cho bảng `NhaCungCap`
--
ALTER TABLE `NhaCungCap`
  ADD PRIMARY KEY (`MaNhaCungCap`),
  ADD KEY `idx_nhacungcap_ten` (`TenNhaCungCap`),
  ADD KEY `idx_nhacungcap_sdt` (`SoDienThoai`);

--
-- Chỉ mục cho bảng `NhanVien`
--
ALTER TABLE `NhanVien`
  ADD PRIMARY KEY (`MaNhanVien`),
  ADD UNIQUE KEY `uq_nhanvien_taikhoan` (`MaTaiKhoan`),
  ADD KEY `idx_nhanvien_hoten` (`HoTen`),
  ADD KEY `idx_nhanvien_trangthai` (`TrangThai`);

--
-- Chỉ mục cho bảng `PhieuNhap`
--
ALTER TABLE `PhieuNhap`
  ADD PRIMARY KEY (`MaPhieuNhap`),
  ADD UNIQUE KEY `uq_phieunhap_code` (`MaPhieuNhapCode`),
  ADD KEY `idx_phieunhap_nhacungcap_ngay` (`MaNhaCungCap`,`NgayNhap`),
  ADD KEY `idx_phieunhap_nhanvien_ngay` (`MaNhanVien`,`NgayNhap`);

--
-- Chỉ mục cho bảng `PhieuXuat`
--
ALTER TABLE `PhieuXuat`
  ADD PRIMARY KEY (`MaPhieuXuat`),
  ADD UNIQUE KEY `uq_phieuxuat_code` (`MaPhieuXuatCode`),
  ADD KEY `idx_phieuxuat_nhanvien_ngay` (`MaNhanVien`,`NgayXuat`),
  ADD KEY `idx_phieuxuat_loai_trangthai` (`LoaiXuat`,`TrangThai`);

--
-- Chỉ mục cho bảng `SanPham`
--
ALTER TABLE `SanPham`
  ADD PRIMARY KEY (`MaSanPham`),
  ADD UNIQUE KEY `uq_sanpham_sku` (`MaSKU`),
  ADD KEY `idx_sanpham_danhmuc_trangthai_ten` (`MaDanhMuc`,`TrangThai`,`TenSanPham`),
  ADD KEY `idx_sanpham_trangthai_ten` (`TrangThai`,`TenSanPham`),
  ADD KEY `idx_sanpham_giaban` (`GiaBan`),
  ADD KEY `idx_sanpham_tontai_trangthai` (`SoLuongTon`,`TrangThai`);
ALTER TABLE `SanPham` ADD FULLTEXT KEY `ft_sanpham_ten_mota` (`TenSanPham`,`MoTa`);

--
-- Chỉ mục cho bảng `TaiKhoan`
--
ALTER TABLE `TaiKhoan`
  ADD PRIMARY KEY (`MaTaiKhoan`),
  ADD UNIQUE KEY `uq_taikhoan_tendangnhap` (`TenDangNhap`),
  ADD UNIQUE KEY `uq_taikhoan_email` (`Email`),
  ADD KEY `idx_taikhoan_sodienthoai` (`SoDienThoai`),
  ADD KEY `idx_taikhoan_vaitro_trangthai` (`VaiTro`,`TrangThai`);

--
-- Chỉ mục cho bảng `ThanhToan`
--
ALTER TABLE `ThanhToan`
  ADD PRIMARY KEY (`MaThanhToan`),
  ADD UNIQUE KEY `uq_thanhtoan_magiaodich` (`MaGiaoDich`),
  ADD KEY `idx_thanhtoan_donhang_trangthai` (`MaDonHang`,`TrangThai`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `ChiTietDonHang`
--
ALTER TABLE `ChiTietDonHang`
  MODIFY `MaChiTietDonHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `ChiTietPhieuNhap`
--
ALTER TABLE `ChiTietPhieuNhap`
  MODIFY `MaChiTietPhieuNhap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `ChiTietPhieuXuat`
--
ALTER TABLE `ChiTietPhieuXuat`
  MODIFY `MaChiTietPhieuXuat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `DanhGia`
--
ALTER TABLE `DanhGia`
  MODIFY `MaDanhGia` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `DanhMuc`
--
ALTER TABLE `DanhMuc`
  MODIFY `MaDanhMuc` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `DonHang`
--
ALTER TABLE `DonHang`
  MODIFY `MaDonHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `GioHang`
--
ALTER TABLE `GioHang`
  MODIFY `MaGioHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `KhachHang`
--
ALTER TABLE `KhachHang`
  MODIFY `MaKhachHang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `KhuyenMai`
--
ALTER TABLE `KhuyenMai`
  MODIFY `MaKhuyenMai` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `LichSuDonHang`
--
ALTER TABLE `LichSuDonHang`
  MODIFY `MaLichSu` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `NhaCungCap`
--
ALTER TABLE `NhaCungCap`
  MODIFY `MaNhaCungCap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `NhanVien`
--
ALTER TABLE `NhanVien`
  MODIFY `MaNhanVien` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `PhieuNhap`
--
ALTER TABLE `PhieuNhap`
  MODIFY `MaPhieuNhap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `PhieuXuat`
--
ALTER TABLE `PhieuXuat`
  MODIFY `MaPhieuXuat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `SanPham`
--
ALTER TABLE `SanPham`
  MODIFY `MaSanPham` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `TaiKhoan`
--
ALTER TABLE `TaiKhoan`
  MODIFY `MaTaiKhoan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `ThanhToan`
--
ALTER TABLE `ThanhToan`
  MODIFY `MaThanhToan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `ChiTietDonHang`
--
ALTER TABLE `ChiTietDonHang`
  ADD CONSTRAINT `fk_ctdonhang_donhang` FOREIGN KEY (`MaDonHang`) REFERENCES `DonHang` (`MaDonHang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctdonhang_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `SanPham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `ChiTietGioHang`
--
ALTER TABLE `ChiTietGioHang`
  ADD CONSTRAINT `fk_ctgiohang_giohang` FOREIGN KEY (`MaGioHang`) REFERENCES `GioHang` (`MaGioHang`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctgiohang_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `SanPham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `ChiTietKhuyenMai`
--
ALTER TABLE `ChiTietKhuyenMai`
  ADD CONSTRAINT `fk_ctkhuyenmai_khuyenmai` FOREIGN KEY (`MaKhuyenMai`) REFERENCES `KhuyenMai` (`MaKhuyenMai`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctkhuyenmai_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `SanPham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `ChiTietPhieuNhap`
--
ALTER TABLE `ChiTietPhieuNhap`
  ADD CONSTRAINT `fk_ctphieunhap_phieunhap` FOREIGN KEY (`MaPhieuNhap`) REFERENCES `PhieuNhap` (`MaPhieuNhap`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctphieunhap_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `SanPham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `ChiTietPhieuXuat`
--
ALTER TABLE `ChiTietPhieuXuat`
  ADD CONSTRAINT `fk_ctphieuxuat_phieuxuat` FOREIGN KEY (`MaPhieuXuat`) REFERENCES `PhieuXuat` (`MaPhieuXuat`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctphieuxuat_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `SanPham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `DanhGia`
--
ALTER TABLE `DanhGia`
  ADD CONSTRAINT `fk_danhgia_khachhang` FOREIGN KEY (`MaKhachHang`) REFERENCES `KhachHang` (`MaKhachHang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_danhgia_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `SanPham` (`MaSanPham`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `DonHang`
--
ALTER TABLE `DonHang`
  ADD CONSTRAINT `fk_donhang_khachhang` FOREIGN KEY (`MaKhachHang`) REFERENCES `KhachHang` (`MaKhachHang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_donhang_nhanvien` FOREIGN KEY (`MaNhanVien`) REFERENCES `NhanVien` (`MaNhanVien`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `GioHang`
--
ALTER TABLE `GioHang`
  ADD CONSTRAINT `fk_giohang_khachhang` FOREIGN KEY (`MaKhachHang`) REFERENCES `KhachHang` (`MaKhachHang`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `KhachHang`
--
ALTER TABLE `KhachHang`
  ADD CONSTRAINT `fk_khachhang_taikhoan` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `TaiKhoan` (`MaTaiKhoan`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `LichSuDonHang`
--
ALTER TABLE `LichSuDonHang`
  ADD CONSTRAINT `fk_lichsu_donhang` FOREIGN KEY (`MaDonHang`) REFERENCES `DonHang` (`MaDonHang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lichsu_nhanvien` FOREIGN KEY (`MaNhanVien`) REFERENCES `NhanVien` (`MaNhanVien`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `NhanVien`
--
ALTER TABLE `NhanVien`
  ADD CONSTRAINT `fk_nhanvien_taikhoan` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `TaiKhoan` (`MaTaiKhoan`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `PhieuNhap`
--
ALTER TABLE `PhieuNhap`
  ADD CONSTRAINT `fk_phieunhap_nhacungcap` FOREIGN KEY (`MaNhaCungCap`) REFERENCES `NhaCungCap` (`MaNhaCungCap`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_phieunhap_nhanvien` FOREIGN KEY (`MaNhanVien`) REFERENCES `NhanVien` (`MaNhanVien`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `PhieuXuat`
--
ALTER TABLE `PhieuXuat`
  ADD CONSTRAINT `fk_phieuxuat_nhanvien` FOREIGN KEY (`MaNhanVien`) REFERENCES `NhanVien` (`MaNhanVien`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `SanPham`
--
ALTER TABLE `SanPham`
  ADD CONSTRAINT `fk_sanpham_danhmuc` FOREIGN KEY (`MaDanhMuc`) REFERENCES `DanhMuc` (`MaDanhMuc`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `ThanhToan`
--
ALTER TABLE `ThanhToan`
  ADD CONSTRAINT `fk_thanhtoan_donhang` FOREIGN KEY (`MaDonHang`) REFERENCES `DonHang` (`MaDonHang`) ON UPDATE CASCADE;
--
