# TechZone – Website bán laptop & phụ kiện (PHP + MySQL + Bootstrap 5)

## Cài đặt trên XAMPP
1. Chép thư mục `shop_laptop_phukien` vào `C:\xampp\htdocs\`.
2. Mở XAMPP, bật **Apache** và **MySQL**.
3. Vào http://localhost/phpmyadmin → tab **Import** → chọn `database/schema.sql` → Import (file tự tạo DB `shop_laptop_phukien`, chỉ có cấu trúc bảng, không có dữ liệu).
4. Mở http://localhost/shop_laptop_phukien/install.php để tạo tài khoản quản trị + danh mục mẫu. **Xóa `install.php` sau khi chạy.**
5. Nếu đổi tên thư mục: sửa `BASE_URL` trong `config/app.php`. Nếu MySQL có mật khẩu: sửa `config/database.php`.

## Tài khoản mẫu
| Vai trò | Tên đăng nhập | Mật khẩu |
|---|---|---|
| Quản trị | admin | Admin@123 |

Chỉ tài khoản `admin` được tạo sẵn. **Đổi mật khẩu ngay sau lần đăng nhập đầu tiên.** Nhân viên tạo tại Quản trị → Nhân viên; khách hàng tự đăng ký.
Quy tắc mật khẩu: tối thiểu 8 ký tự, có ít nhất 1 ký tự đặc biệt.

## Phân quyền
- **Khách hàng**: xem/mua hàng, giỏ hàng, đặt hàng, theo dõi/hủy đơn, đánh giá (sau khi nhận hàng).
- **Nhân viên**: vào `/admin` – đơn hàng, sản phẩm, danh mục, kho, khách hàng, thống kê.
- **Quản trị**: tất cả như nhân viên + quản lý nhân viên và tài khoản.

## Ghi chú kỹ thuật
- PDO + prepared statements, `password_hash`, CSRF token, escape đầu ra, kiểm tra upload ảnh.
- Đặt hàng dùng transaction + `SELECT ... FOR UPDATE` để không bán quá tồn kho; hủy/trả hàng tự hoàn kho.
- Sản phẩm không xóa mà chuyển `AN` để giữ lịch sử đơn hàng.
- Bảng `KhuyenMai` / `ChiTietKhuyenMai` chưa có giao diện (có thể mở rộng).
- Quên mật khẩu (email + SĐT) chỉ áp dụng cho khách hàng; nhân viên/quản trị nhờ quản trị viên đặt lại.
- Quyền và trạng thái tài khoản được đối chiếu lại với DB mỗi 60 giây: khóa/hạ quyền có hiệu lực gần như ngay.
- Khách chỉ tự hủy được đơn ở trạng thái *Chờ xác nhận*.
- Thư mục `assets/uploads` có `.htaccess` chặn chạy PHP; `logs/` bị chặn truy cập từ web.
- Khi đưa lên hosting thật: bật HTTPS (cookie phiên tự thêm cờ `secure`), đổi mật khẩu DB, xóa `install.php`.
