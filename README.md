# PTUDWVMNM – Hệ thống đặt sân thể thao trực tuyến

Đồ án môn Phát triển ứng dụng Web với mã nguồn mở. Laravel 12 + Breeze (Blade), MySQL.

## Cài đặt sau khi clone

Yêu cầu: PHP 8.2+, Composer, Node.js, MySQL/MariaDB (XAMPP), extension `zip` bật trong `php.ini`.

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
# Tạo database rỗng tên dat_san (utf8mb4_unicode_ci) trong phpMyAdmin
php artisan migrate --seed
php artisan serve
```

Chạy test: `php artisan test` (dùng SQLite trong bộ nhớ, không đụng database thật).

## Tài khoản mẫu (mật khẩu: `password`)

| Vai trò | Email |
|---|---|
| Admin | admin@datsan.test |
| Chủ sân | owner1@datsan.test, owner2@datsan.test |
| Khách hàng | customer@datsan.test |

## Phân công

| Người 1 – phía Khách hàng | Người 2 – Nền tảng + phía Quản lý |
|---|---|
| P3 Lịch trống + đặt sân chống trùng giờ | P1 Khởi tạo dự án |
| P5 Lịch sử, hủy đơn, tìm kiếm | P2 CSDL, model, seeder |
| P7 Đánh giá sân | P4 Phân quyền |
| P9 Thanh toán VNPay sandbox | P6 Chủ sân: CRUD cụm sân, sân con |
| P11 Dashboard + email | P8 Chủ sân: quản lý đơn |
| | P10 Admin |

Mỗi người làm trên nhánh riêng, `php artisan test` qua mới gộp vào `main`.
