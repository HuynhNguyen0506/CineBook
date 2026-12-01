# CineBook - Laravel 12

Website mẫu quản lý và đặt vé xem phim bằng Laravel 12, PHP 8.2+, MySQL, Blade và Bootstrap 5.

## Chức năng hiện có
- Đăng ký, đăng nhập, đăng xuất; vai trò customer/admin.
- Danh sách phim, tìm theo tên và tag, trang chi tiết, liên kết trailer.
- Hiển thị suất chiếu, chọn nhiều ghế (tối đa 10), kiểm tra ghế đã đặt.
- Thanh toán giả lập, mã vé điện tử, in vé, lịch sử đặt vé.
- Đánh giá phim (yêu cầu có đơn vé đã thanh toán), admin duyệt/từ chối.
- Dashboard doanh thu, số lượng phim/rạp/suất chiếu/đơn vé.
- CRUD phim cho admin.

## Cài đặt trên Windows + XAMPP
1. Cài PHP 8.2+, Composer và MySQL (XAMPP).
2. Giải nén thư mục CineBook.
3. Mở CMD tại thư mục dự án và chạy:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
4. Tạo database MySQL tên `cinebook` (collation utf8mb4_unicode_ci).
5. Kiểm tra thông tin DB trong `.env` (mặc định root, mật khẩu trống).
6. Chạy:
   ```bash
   php artisan migrate --seed
   php artisan serve
   ```
7. Truy cập http://127.0.0.1:8000

## Tài khoản demo
- Admin: `admin@cinebook.test` / `Admin@12345`
- Khách hàng: `customer@cinebook.test` / `User@12345`
Đổi mật khẩu demo trước khi triển khai công khai.

## Lưu ý phạm vi
Đây là bộ mã nguồn nền tảng học tập, chưa phải hệ thống thương mại production. Thanh toán chỉ giả lập; mã QR trên vé là mã hiển thị minh họa, chưa tích hợp thư viện QR/quét vé. Chức năng CRUD rạp/phòng/ghế/suất chiếu/giá vé, thông báo nhắc trước 2 giờ và báo cáo nâng cao cần được bổ sung/kiểm thử thêm. Nhắc lịch hiện có lệnh console placeholder, chưa gửi thông báo thực tế. Nên bổ sung test tự động, chính sách hủy/hoàn vé, thời hạn giữ ghế và xử lý cạnh tranh đặt ghế trước khi dùng thật.

## Lệnh hữu ích
```bash
php artisan route:list
php artisan migrate:fresh --seed
php artisan optimize:clear
```
