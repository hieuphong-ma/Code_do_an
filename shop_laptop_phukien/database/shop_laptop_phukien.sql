-- =====================================================================
--  CSDL: shop_laptop_phukien  (MySQL 8 / MariaDB 10.5+ - XAMPP)
--  Gồm: cấu trúc 19 bảng + dữ liệu mẫu (tài khoản, danh mục, sản phẩm,
--  nhà cung cấp). Import 1 lần trong phpMyAdmin.
-- =====================================================================
CREATE DATABASE IF NOT EXISTS shop_laptop_phukien
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE shop_laptop_phukien;
SET NAMES utf8mb4;

-- 1. TAI KHOAN
CREATE TABLE IF NOT EXISTS TaiKhoan (
    MaTaiKhoan BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    TenDangNhap VARCHAR(50) NOT NULL,
    Email VARCHAR(150) NOT NULL,
    MatKhau VARCHAR(255) NOT NULL,
    SoDienThoai VARCHAR(10) NULL,
    VaiTro ENUM('KHACH_HANG','NHAN_VIEN','QUAN_TRI') NOT NULL DEFAULT 'KHACH_HANG',
    TrangThai ENUM('HOAT_DONG','KHOA') NOT NULL DEFAULT 'HOAT_DONG',
    NgayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    NgayCapNhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_taikhoan_tendangnhap (TenDangNhap),
    UNIQUE KEY uq_taikhoan_email (Email),
    KEY idx_taikhoan_sodienthoai (SoDienThoai),
    KEY idx_taikhoan_vaitro_trangthai (VaiTro, TrangThai)
) ENGINE=InnoDB;

-- 2. KHACH HANG
CREATE TABLE IF NOT EXISTS KhachHang (
    MaKhachHang BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaTaiKhoan BIGINT UNSIGNED NOT NULL,
    HoTen VARCHAR(120) NOT NULL,
    NgaySinh DATE NULL,
    GioiTinh ENUM('NAM','NU','KHAC') NULL,
    DiaChi VARCHAR(255) NULL,
    GhiChu TEXT NULL,
    NgayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_khachhang_taikhoan (MaTaiKhoan),
    KEY idx_khachhang_hoten (HoTen),
    CONSTRAINT fk_khachhang_taikhoan
      FOREIGN KEY (MaTaiKhoan) REFERENCES TaiKhoan(MaTaiKhoan)
      ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 3. NHAN VIEN
CREATE TABLE IF NOT EXISTS NhanVien (
    MaNhanVien BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaTaiKhoan BIGINT UNSIGNED NOT NULL,
    HoTen VARCHAR(120) NOT NULL,
    ChucVu VARCHAR(100) NULL,
    NgayVaoLam DATE NULL,
    DiaChi VARCHAR(255) NULL,
    TrangThai ENUM('DANG_LAM','NGHI_VIEC') NOT NULL DEFAULT 'DANG_LAM',
    UNIQUE KEY uq_nhanvien_taikhoan (MaTaiKhoan),
    KEY idx_nhanvien_hoten (HoTen),
    KEY idx_nhanvien_trangthai (TrangThai),
    CONSTRAINT fk_nhanvien_taikhoan
      FOREIGN KEY (MaTaiKhoan) REFERENCES TaiKhoan(MaTaiKhoan)
      ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 4. DANH MUC
CREATE TABLE IF NOT EXISTS DanhMuc (
    MaDanhMuc BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    TenDanhMuc VARCHAR(120) NOT NULL,
    MoTa TEXT NULL,
    TrangThai ENUM('HIEN','AN') NOT NULL DEFAULT 'HIEN',
    NgayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_danhmuc_ten (TenDanhMuc),
    KEY idx_danhmuc_trangthai_ten (TrangThai, TenDanhMuc)
) ENGINE=InnoDB;

-- 5. SAN PHAM
CREATE TABLE IF NOT EXISTS SanPham (
    MaSanPham BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaDanhMuc BIGINT UNSIGNED NOT NULL,
    TenSanPham VARCHAR(200) NOT NULL,
    MaSKU VARCHAR(60) NOT NULL,
    MoTa TEXT NULL,
    GiaNhap DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    GiaBan DECIMAL(15,2) NOT NULL,
    SoLuongTon INT UNSIGNED NOT NULL DEFAULT 0,
    HinhAnh VARCHAR(500) NULL,
    TrangThai ENUM('HIEN','AN') NOT NULL DEFAULT 'HIEN'
      COMMENT 'AN la an khoi website, khong xoa ban ghi',
    NgayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    NgayCapNhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_sanpham_sku (MaSKU),
    KEY idx_sanpham_danhmuc_trangthai_ten (MaDanhMuc, TrangThai, TenSanPham),
    KEY idx_sanpham_trangthai_ten (TrangThai, TenSanPham),
    KEY idx_sanpham_giaban (GiaBan),
    KEY idx_sanpham_tontai_trangthai (SoLuongTon, TrangThai),
    FULLTEXT KEY ft_sanpham_ten_mota (TenSanPham, MoTa),
    CONSTRAINT fk_sanpham_danhmuc
      FOREIGN KEY (MaDanhMuc) REFERENCES DanhMuc(MaDanhMuc)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_sanpham_gianhap CHECK (GiaNhap >= 0),
    CONSTRAINT chk_sanpham_giaban CHECK (GiaBan >= 0)
) ENGINE=InnoDB;

-- 6. GIO HANG
CREATE TABLE IF NOT EXISTS GioHang (
    MaGioHang BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaKhachHang BIGINT UNSIGNED NOT NULL,
    NgayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    NgayCapNhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_giohang_khachhang (MaKhachHang),
    CONSTRAINT fk_giohang_khachhang
      FOREIGN KEY (MaKhachHang) REFERENCES KhachHang(MaKhachHang)
      ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 7. CHI TIET GIO HANG
CREATE TABLE IF NOT EXISTS ChiTietGioHang (
    MaGioHang BIGINT UNSIGNED NOT NULL,
    MaSanPham BIGINT UNSIGNED NOT NULL,
    SoLuong INT UNSIGNED NOT NULL DEFAULT 1,
    NgayThem DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (MaGioHang, MaSanPham),
    KEY idx_ctgiohang_sanpham (MaSanPham),
    CONSTRAINT fk_ctgiohang_giohang
      FOREIGN KEY (MaGioHang) REFERENCES GioHang(MaGioHang)
      ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_ctgiohang_sanpham
      FOREIGN KEY (MaSanPham) REFERENCES SanPham(MaSanPham)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_ctgiohang_soluong CHECK (SoLuong > 0)
) ENGINE=InnoDB;

-- 8. DON HANG
CREATE TABLE IF NOT EXISTS DonHang (
    MaDonHang BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaKhachHang BIGINT UNSIGNED NOT NULL,
    MaNhanVien BIGINT UNSIGNED NULL,
    MaDonHangCode VARCHAR(30) NOT NULL,
    HoTenNguoiNhan VARCHAR(120) NOT NULL,
    SoDienThoaiNhan VARCHAR(20) NOT NULL,
    DiaChiGiaoHang VARCHAR(255) NOT NULL,
    GhiChu TEXT NULL,
    TongTienHang DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    GiamGia DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    PhiVanChuyen DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    TongThanhToan DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    TrangThai ENUM('CHO_XAC_NHAN','DA_XAC_NHAN','DANG_GIAO','DA_GIAO','DA_HUY','TRA_HANG')
      NOT NULL DEFAULT 'CHO_XAC_NHAN',
    NgayDat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    NgayCapNhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_donhang_code (MaDonHangCode),
    KEY idx_donhang_khachhang_ngay (MaKhachHang, NgayDat),
    KEY idx_donhang_nhanvien_ngay (MaNhanVien, NgayDat),
    KEY idx_donhang_trangthai_ngay (TrangThai, NgayDat),
    CONSTRAINT fk_donhang_khachhang
      FOREIGN KEY (MaKhachHang) REFERENCES KhachHang(MaKhachHang)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_donhang_nhanvien
      FOREIGN KEY (MaNhanVien) REFERENCES NhanVien(MaNhanVien)
      ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT chk_donhang_tien CHECK (
      TongTienHang >= 0 AND GiamGia >= 0 AND PhiVanChuyen >= 0 AND TongThanhToan >= 0
    )
) ENGINE=InnoDB;

-- 9. CHI TIET DON HANG
CREATE TABLE IF NOT EXISTS ChiTietDonHang (
    MaChiTietDonHang BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaDonHang BIGINT UNSIGNED NOT NULL,
    MaSanPham BIGINT UNSIGNED NOT NULL,
    TenSanPhamLucDat VARCHAR(200) NOT NULL,
    MaSKULucDat VARCHAR(60) NOT NULL,
    SoLuong INT UNSIGNED NOT NULL,
    DonGia DECIMAL(15,2) NOT NULL COMMENT 'Gia ban tai thoi diem dat hang',
    ThanhTien DECIMAL(15,2) GENERATED ALWAYS AS (SoLuong * DonGia) STORED,
    UNIQUE KEY uq_ctdonhang_donhang_sanpham (MaDonHang, MaSanPham),
    KEY idx_ctdonhang_sanpham (MaSanPham),
    CONSTRAINT fk_ctdonhang_donhang
      FOREIGN KEY (MaDonHang) REFERENCES DonHang(MaDonHang)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_ctdonhang_sanpham
      FOREIGN KEY (MaSanPham) REFERENCES SanPham(MaSanPham)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_ctdonhang_soluong CHECK (SoLuong > 0),
    CONSTRAINT chk_ctdonhang_dongia CHECK (DonGia >= 0)
) ENGINE=InnoDB;

-- 10. THANH TOAN
CREATE TABLE IF NOT EXISTS ThanhToan (
    MaThanhToan BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaDonHang BIGINT UNSIGNED NOT NULL,
    PhuongThuc ENUM('COD','CHUYEN_KHOAN','THE','VI_DIEN_TU') NOT NULL,
    SoTien DECIMAL(15,2) NOT NULL,
    MaGiaoDich VARCHAR(120) NULL,
    TrangThai ENUM('CHO_THANH_TOAN','THANH_CONG','THAT_BAI','HOAN_TIEN')
      NOT NULL DEFAULT 'CHO_THANH_TOAN',
    NgayThanhToan DATETIME NULL,
    NgayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_thanhtoan_magiaodich (MaGiaoDich),
    KEY idx_thanhtoan_donhang_trangthai (MaDonHang, TrangThai),
    CONSTRAINT fk_thanhtoan_donhang
      FOREIGN KEY (MaDonHang) REFERENCES DonHang(MaDonHang)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_thanhtoan_sotien CHECK (SoTien >= 0)
) ENGINE=InnoDB;

-- 11. LICH SU DON HANG
CREATE TABLE IF NOT EXISTS LichSuDonHang (
    MaLichSu BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaDonHang BIGINT UNSIGNED NOT NULL,
    MaNhanVien BIGINT UNSIGNED NULL,
    TrangThaiCu VARCHAR(30) NULL,
    TrangThaiMoi VARCHAR(30) NOT NULL,
    GhiChu VARCHAR(500) NULL,
    ThoiGian DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_lichsu_donhang_thoigian (MaDonHang, ThoiGian),
    KEY idx_lichsu_nhanvien (MaNhanVien),
    CONSTRAINT fk_lichsu_donhang
      FOREIGN KEY (MaDonHang) REFERENCES DonHang(MaDonHang)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_lichsu_nhanvien
      FOREIGN KEY (MaNhanVien) REFERENCES NhanVien(MaNhanVien)
      ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- 12. KHUYEN MAI
CREATE TABLE IF NOT EXISTS KhuyenMai (
    MaKhuyenMai BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaKhuyenMaiCode VARCHAR(40) NOT NULL,
    TenKhuyenMai VARCHAR(180) NOT NULL,
    MoTa TEXT NULL,
    LoaiGiamGia ENUM('PHAN_TRAM','SO_TIEN') NOT NULL,
    GiaTriGiam DECIMAL(15,2) NOT NULL,
    DonHangToiThieu DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    GiamToiDa DECIMAL(15,2) NULL,
    NgayBatDau DATETIME NOT NULL,
    NgayKetThuc DATETIME NOT NULL,
    SoLuongSuDung INT UNSIGNED NULL,
    TrangThai ENUM('HOAT_DONG','TAM_DUNG','HET_HAN') NOT NULL DEFAULT 'HOAT_DONG',
    UNIQUE KEY uq_khuyenmai_code (MaKhuyenMaiCode),
    KEY idx_khuyenmai_trangthai_thoigian (TrangThai, NgayBatDau, NgayKetThuc),
    CONSTRAINT chk_khuyenmai_giatri CHECK (GiaTriGiam > 0),
    CONSTRAINT chk_khuyenmai_donhang CHECK (DonHangToiThieu >= 0),
    CONSTRAINT chk_khuyenmai_thoigian CHECK (NgayKetThuc > NgayBatDau)
) ENGINE=InnoDB;

-- 13. CHI TIET KHUYEN MAI (gan khuyen mai voi san pham)
CREATE TABLE IF NOT EXISTS ChiTietKhuyenMai (
    MaKhuyenMai BIGINT UNSIGNED NOT NULL,
    MaSanPham BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (MaKhuyenMai, MaSanPham),
    KEY idx_ctkhuyenmai_sanpham (MaSanPham),
    CONSTRAINT fk_ctkhuyenmai_khuyenmai
      FOREIGN KEY (MaKhuyenMai) REFERENCES KhuyenMai(MaKhuyenMai)
      ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_ctkhuyenmai_sanpham
      FOREIGN KEY (MaSanPham) REFERENCES SanPham(MaSanPham)
      ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 14. NHA CUNG CAP
CREATE TABLE IF NOT EXISTS NhaCungCap (
    MaNhaCungCap BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    TenNhaCungCap VARCHAR(180) NOT NULL,
    NguoiLienHe VARCHAR(120) NULL,
    SoDienThoai VARCHAR(20) NULL,
    Email VARCHAR(150) NULL,
    DiaChi VARCHAR(255) NULL,
    TrangThai ENUM('HOAT_DONG','NGUNG_HOP_TAC') NOT NULL DEFAULT 'HOAT_DONG',
    NgayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_nhacungcap_ten (TenNhaCungCap),
    KEY idx_nhacungcap_sdt (SoDienThoai)
) ENGINE=InnoDB;

-- 15. PHIEU NHAP
CREATE TABLE IF NOT EXISTS PhieuNhap (
    MaPhieuNhap BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaNhaCungCap BIGINT UNSIGNED NOT NULL,
    MaNhanVien BIGINT UNSIGNED NOT NULL,
    MaPhieuNhapCode VARCHAR(30) NOT NULL,
    NgayNhap DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    TongTienNhap DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    GhiChu TEXT NULL,
    TrangThai ENUM('TAO_MOI','DA_XAC_NHAN','DA_HUY') NOT NULL DEFAULT 'TAO_MOI',
    UNIQUE KEY uq_phieunhap_code (MaPhieuNhapCode),
    KEY idx_phieunhap_nhacungcap_ngay (MaNhaCungCap, NgayNhap),
    KEY idx_phieunhap_nhanvien_ngay (MaNhanVien, NgayNhap),
    CONSTRAINT fk_phieunhap_nhacungcap
      FOREIGN KEY (MaNhaCungCap) REFERENCES NhaCungCap(MaNhaCungCap)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_phieunhap_nhanvien
      FOREIGN KEY (MaNhanVien) REFERENCES NhanVien(MaNhanVien)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_phieunhap_tongtien CHECK (TongTienNhap >= 0)
) ENGINE=InnoDB;

-- 16. CHI TIET PHIEU NHAP
CREATE TABLE IF NOT EXISTS ChiTietPhieuNhap (
    MaChiTietPhieuNhap BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaPhieuNhap BIGINT UNSIGNED NOT NULL,
    MaSanPham BIGINT UNSIGNED NOT NULL,
    SoLuong INT UNSIGNED NOT NULL,
    DonGiaNhap DECIMAL(15,2) NOT NULL,
    ThanhTien DECIMAL(15,2) GENERATED ALWAYS AS (SoLuong * DonGiaNhap) STORED,
    KEY idx_ctphieunhap_phieunhap (MaPhieuNhap),
    KEY idx_ctphieunhap_sanpham (MaSanPham),
    CONSTRAINT fk_ctphieunhap_phieunhap
      FOREIGN KEY (MaPhieuNhap) REFERENCES PhieuNhap(MaPhieuNhap)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_ctphieunhap_sanpham
      FOREIGN KEY (MaSanPham) REFERENCES SanPham(MaSanPham)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_ctphieunhap_soluong CHECK (SoLuong > 0),
    CONSTRAINT chk_ctphieunhap_dongia CHECK (DonGiaNhap >= 0)
) ENGINE=InnoDB;

-- 17. PHIEU XUAT
CREATE TABLE IF NOT EXISTS PhieuXuat (
    MaPhieuXuat BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaNhanVien BIGINT UNSIGNED NOT NULL,
    MaPhieuXuatCode VARCHAR(30) NOT NULL,
    LoaiXuat ENUM('BAN_HANG','DIEU_CHUYEN','HU_HONG','KHAC') NOT NULL DEFAULT 'KHAC',
    NgayXuat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    LyDo TEXT NULL,
    TrangThai ENUM('TAO_MOI','DA_XAC_NHAN','DA_HUY') NOT NULL DEFAULT 'TAO_MOI',
    UNIQUE KEY uq_phieuxuat_code (MaPhieuXuatCode),
    KEY idx_phieuxuat_nhanvien_ngay (MaNhanVien, NgayXuat),
    KEY idx_phieuxuat_loai_trangthai (LoaiXuat, TrangThai),
    CONSTRAINT fk_phieuxuat_nhanvien
      FOREIGN KEY (MaNhanVien) REFERENCES NhanVien(MaNhanVien)
      ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 18. CHI TIET PHIEU XUAT
CREATE TABLE IF NOT EXISTS ChiTietPhieuXuat (
    MaChiTietPhieuXuat BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaPhieuXuat BIGINT UNSIGNED NOT NULL,
    MaSanPham BIGINT UNSIGNED NOT NULL,
    SoLuong INT UNSIGNED NOT NULL,
    GhiChu VARCHAR(255) NULL,
    KEY idx_ctphieuxuat_phieuxuat (MaPhieuXuat),
    KEY idx_ctphieuxuat_sanpham (MaSanPham),
    CONSTRAINT fk_ctphieuxuat_phieuxuat
      FOREIGN KEY (MaPhieuXuat) REFERENCES PhieuXuat(MaPhieuXuat)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_ctphieuxuat_sanpham
      FOREIGN KEY (MaSanPham) REFERENCES SanPham(MaSanPham)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_ctphieuxuat_soluong CHECK (SoLuong > 0)
) ENGINE=InnoDB;

-- 19. DANH GIA
CREATE TABLE IF NOT EXISTS DanhGia (
    MaDanhGia BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaKhachHang BIGINT UNSIGNED NOT NULL,
    MaSanPham BIGINT UNSIGNED NOT NULL,
    SoSao TINYINT UNSIGNED NOT NULL,
    NoiDung TEXT NULL,
    TrangThai ENUM('CHO_DUYET','DA_DUYET','TU_CHOI') NOT NULL DEFAULT 'CHO_DUYET',
    NgayDanhGia DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_danhgia_khachhang_sanpham (MaKhachHang, MaSanPham),
    KEY idx_danhgia_sanpham_trangthai (MaSanPham, TrangThai),
    KEY idx_danhgia_khachhang (MaKhachHang),
    CONSTRAINT fk_danhgia_khachhang
      FOREIGN KEY (MaKhachHang) REFERENCES KhachHang(MaKhachHang)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_danhgia_sanpham
      FOREIGN KEY (MaSanPham) REFERENCES SanPham(MaSanPham)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_danhgia_sosao CHECK (SoSao BETWEEN 1 AND 5)
) ENGINE=InnoDB;

-- =====================================================================
--  DỮ LIỆU MẪU
--  Tài khoản:  admin / Admin@123   nhanvien01 / Staff@123   khach01 / Khach@123
-- =====================================================================
INSERT INTO TaiKhoan (TenDangNhap, Email, MatKhau, SoDienThoai, VaiTro) VALUES
('admin',      'admin@techzone.vn', '$2y$10$v6H/fFV2Mn9dwb7JleGC0uUmgxKuZPbKiSnC5VIZOtPdBxcH9pHoO', '0900000001', 'QUAN_TRI'),


INSERT INTO NhanVien (MaTaiKhoan, HoTen, ChucVu, NgayVaoLam, DiaChi) VALUES
(1, 'Quản Trị Viên',    'Quản trị hệ thống',  CURDATE(), 'Hà Nội'),
(2, 'Nguyễn Văn Nhân',  'Nhân viên bán hàng', CURDATE(), 'Hà Nội');

INSERT INTO KhachHang (MaTaiKhoan, HoTen, DiaChi) VALUES

INSERT INTO GioHang (MaKhachHang) VALUES (1);

INSERT INTO DanhMuc (TenDanhMuc, MoTa) VALUES
('Laptop Gaming',     'Laptop hiệu năng cao cho game và đồ họa.'),
('Laptop Văn phòng',  'Mỏng nhẹ, pin trâu, phù hợp học tập và làm việc.'),
('Chuột',             'Chuột có dây, không dây, gaming.'),
('Bàn phím',          'Bàn phím cơ và bàn phím văn phòng.'),
('Tai nghe',          'Tai nghe chụp tai, in-ear, gaming.'),
('Ổ cứng & Lưu trữ',  'SSD, HDD, thẻ nhớ, USB.'),
('Balo & Túi',        'Balo, túi chống sốc cho laptop.');

INSERT INTO SanPham (MaDanhMuc, TenSanPham, MaSKU, MoTa, GiaNhap, GiaBan, SoLuongTon) VALUES
(1, 'ASUS TUF Gaming F15 FX507ZC4 i5-12500H/16GB/512GB/RTX 3050', 'LT-ASUS-F15', 'CPU: Intel Core i5-12500H\nRAM: 16GB DDR4\nỔ cứng: 512GB NVMe SSD\nVGA: RTX 3050 4GB\nMàn hình: 15.6" FHD 144Hz\nBảo hành: 24 tháng', 19500000, 22990000, 8),
(1, 'Lenovo LOQ 15IAX9 i5-12450HX/16GB/512GB/RTX 4050', 'LT-LEN-LOQ15', 'CPU: Intel Core i5-12450HX\nRAM: 16GB DDR5\nỔ cứng: 512GB SSD\nVGA: RTX 4050 6GB\nMàn hình: 15.6" FHD 144Hz\nBảo hành: 24 tháng', 22000000, 25490000, 5),
(1, 'MSI Katana 15 B13VEK i7-13620H/16GB/1TB/RTX 4050', 'LT-MSI-KAT15', 'CPU: Intel Core i7-13620H\nRAM: 16GB\nỔ cứng: 1TB SSD\nVGA: RTX 4050 6GB\nMàn hình: 15.6" FHD 144Hz\nBảo hành: 24 tháng', 29000000, 32990000, 3),
(2, 'Dell Inspiron 15 3520 i5-1235U/8GB/512GB', 'LT-DELL-I3520', 'CPU: Intel Core i5-1235U\nRAM: 8GB\nỔ cứng: 512GB SSD\nMàn hình: 15.6" FHD 120Hz\nTrọng lượng: 1.9kg\nBảo hành: 12 tháng', 13200000, 15490000, 12),
(2, 'HP 15s-fq5229TU i3-1215U/8GB/256GB', 'LT-HP-15S', 'CPU: Intel Core i3-1215U\nRAM: 8GB\nỔ cứng: 256GB SSD\nMàn hình: 15.6" FHD\nBảo hành: 12 tháng', 9200000, 10990000, 15),
(2, 'Acer Aspire 5 A515-58P i5-1335U/16GB/512GB', 'LT-ACER-A515', 'CPU: Intel Core i5-1335U\nRAM: 16GB\nỔ cứng: 512GB SSD\nMàn hình: 15.6" FHD IPS\nBảo hành: 12 tháng', 14500000, 16990000, 7),
(3, 'Logitech G102 Lightsync RGB', 'CH-LOGI-G102', 'Cảm biến 8.000 DPI, LED RGB 16,8 triệu màu, 6 nút lập trình.\nBảo hành 24 tháng.', 270000, 390000, 40),
(3, 'Logitech MX Master 3S không dây', 'CH-LOGI-MX3S', 'Cảm biến 8.000 DPI, cuộn siêu nhanh MagSpeed, kết nối Bluetooth/Bolt.\nBảo hành 12 tháng.', 1800000, 2290000, 10),
(4, 'Keychron K2 V2 Bluetooth switch Gateron', 'BP-KEY-K2V2', 'Layout 75%, kết nối Bluetooth 5.1 + USB-C, hot-swap, pin 4000mAh.\nBảo hành 12 tháng.', 1450000, 1890000, 14),
(5, 'Sony WH-CH520 Bluetooth', 'TN-SONY-CH520', 'Pin 50 giờ, kết nối đa điểm, micro đàm thoại.\nBảo hành 12 tháng.', 950000, 1290000, 20),
(6, 'SSD Samsung 980 NVMe 500GB', 'SSD-SAM-980-500', 'Chuẩn M.2 NVMe PCIe 3.0, đọc 3.100MB/s, ghi 2.600MB/s.\nBảo hành 36 tháng.', 880000, 1190000, 25),
(7, 'Balo laptop chống sốc 15.6 inch', 'BL-CHONGSOC-156', 'Ngăn chống sốc, chất liệu chống nước, nhiều ngăn phụ.\nPhù hợp laptop đến 15.6 inch.', 260000, 450000, 3);

INSERT INTO NhaCungCap (TenNhaCungCap, NguoiLienHe, SoDienThoai, Email, DiaChi) VALUES
('Công ty Phân phối Digiworld', 'Phạm Minh', '0281234567', 'sales@digiworld.vn', 'TP. Hồ Chí Minh');
