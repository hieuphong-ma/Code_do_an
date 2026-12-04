# TechZone – Website bán laptop & phụ kiện (PHP + MySQL + Bootstrap 5)

## Cài đặt trên XAMPP
1. Chép thư mục `shop_laptop_phukien` vào `C:\xampp\htdocs\`.
2. Mở XAMPP, bật **Apache** và **MySQL**.
3. Vào http://localhost/phpmyadmin → tab **Import** → chọn file SQL của bạn (schema tạo DB `shop_laptop_phukien`) → Import.
   (Nếu muốn, lưu file đó vào `database/schema.sql`.)
4. Mở http://localhost/shop_laptop_phukien/install.php để tạo tài khoản + dữ liệu mẫu. **Xóa `install.php` sau khi chạy.**
5. Nếu đổi tên thư mục: sửa `BASE_URL` trong `config/app.php`. Nếu MySQL có mật khẩu: sửa `config/database.php`.

## Tài khoản mẫu
| Vai trò | Tên đăng nhập | Mật khẩu |
|---|---|---|
| Quản trị | admin | Admin@123 |
| Nhân viên | nhanvien01 | Staff@123 |
| Khách hàng | khach01 | Khach@123 |

## Phân quyền
- **Khách hàng**: xem/mua hàng, giỏ hàng, đặt hàng, theo dõi/hủy đơn, đánh giá (sau khi nhận hàng).
- **Nhân viên**: vào `/admin` – đơn hàng, sản phẩm, danh mục, kho, khách hàng, thống kê.
- **Quản trị**: tất cả như nhân viên + quản lý nhân viên và tài khoản.

## Ghi chú kỹ thuật
- PDO + prepared statements, `password_hash`, CSRF token, escape đầu ra, kiểm tra upload ảnh.
- Đặt hàng dùng transaction + `SELECT ... FOR UPDATE` để không bán quá tồn kho; hủy/trả hàng tự hoàn kho.
- Sản phẩm không xóa mà chuyển `AN` để giữ lịch sử đơn hàng.
- Bảng `KhuyenMai` / `ChiTietKhuyenMai` chưa có giao diện (có thể mở rộng).
