# MINI TRAVEL HUB – PHP thuần theo mô hình MVC

Website giới thiệu các địa điểm du lịch Ninh Bình, được thu nhỏ để học sinh THCS có thể đọc hiểu và tự chỉnh sửa.

## 1. Công nghệ

- PHP 8.1 trở lên (khuyến nghị PHP 8.2+).
- MySQL/MariaDB.
- Laragon (Apache + PHP + MySQL) hoặc môi trường PHP/MySQL tương đương.
- Bật các PHP extension: `pdo_mysql` và `mbstring` (thường có sẵn trong Laragon).
- HTML, CSS và JavaScript thuần.

Không cần Composer hay framework.

## 2. Các chức năng đã có

1. Xem danh sách địa điểm.
2. Xem chi tiết địa điểm và các bình luận.
3. Tìm kiếm theo tên/địa chỉ và lọc theo danh mục.
4. Đăng ký, đăng nhập, đăng xuất; mật khẩu được băm bằng `password_hash()` và kiểm tra bằng `password_verify()`.
5. Thành viên gửi bình luận và đánh giá từ 1 đến 5 sao.
6. Thành viên lưu/bỏ lưu địa điểm yêu thích và xem danh sách yêu thích.
7. Admin thêm, sửa, xóa địa điểm.

## 3. Cấu trúc thư mục MVC

```text
mini-travel-hub/
├── app/
│   ├── config/config.php          # Cấu hình kết nối MySQL
│   ├── core/
│   │   ├── BaseController.php     # Controller gốc: render, redirect, phân quyền
│   │   ├── Database.php           # Kết nối PDO tới MySQL
│   │   └── Router.php             # Nhận URL và gọi Controller tương ứng
│   ├── controllers/               # Home, Location, Auth, Comment, Favorite, Admin
│   ├── models/                    # User, Category, Location, Comment, Favorite
│   └── views/                     # Giao diện HTML/PHP
├── database/travelhub.sql         # Tạo 5 bảng và dữ liệu mẫu
├── public/
│   ├── assets/css/style.css
│   ├── assets/js/app.js
│   ├── assets/images/placeholder.svg
│   ├── .htaccess
│   └── index.php                  # Cổng vào duy nhất của ứng dụng
├── .htaccess
└── index.php                      # Chuyển người dùng tới /public/
```

**Cách nhớ MVC:**

- **Model:** làm việc với dữ liệu và câu lệnh SQL. Ví dụ `Location.php` lấy danh sách địa điểm.
- **View:** hiển thị giao diện. Ví dụ `app/views/location/index.php` hiển thị các thẻ địa điểm.
- **Controller:** nhận yêu cầu, gọi Model rồi chuyển dữ liệu sang View. Ví dụ `LocationController.php`.
- **Router:** đọc đường dẫn và quyết định Controller/hàm nào được chạy.

Ví dụ URL `/location/show/3`:

`Trình duyệt → public/index.php → Router → LocationController::show(3) → Location Model → MySQL → View location/show.php → Trình duyệt`.

## 4. Cài đặt bằng Laragon

1. Giải nén thư mục `mini-travel-hub` vào `C:\laragon\www\`.
2. Mở Laragon và bấm **Start All**.
3. Mở **Database** (HeidiSQL hoặc phpMyAdmin tùy máy), chọn chạy tệp `database/travelhub.sql`. Tệp SQL sẽ tự tạo cơ sở dữ liệu `mini_travel_hub` cùng 5 bảng và dữ liệu mẫu.
4. Mở `app/config/config.php`. Thiết lập thông tin MySQL nếu máy của bạn khác cấu hình mặc định:

   ```php
   const DB_HOST = '127.0.0.1';
   const DB_NAME = 'mini_travel_hub';
   const DB_USER = 'root';
   const DB_PASS = '';
   ```

5. Mở trình duyệt tại:

   `http://localhost/mini-travel-hub/`

   Nếu Laragon của bạn không tự bật rewrite, hãy kiểm tra Apache đã bật `mod_rewrite`. Có thể truy cập trực tiếp `http://localhost/mini-travel-hub/public/`.

## 5. Tạo tài khoản Admin

Đầu tiên, đăng ký một tài khoản bình thường trên website. Sau đó mở công cụ quản lý MySQL và chạy câu lệnh dưới đây, thay email bằng email bạn vừa đăng ký:

```sql
USE mini_travel_hub;
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

Đăng xuất rồi đăng nhập lại. Tài khoản này sẽ thấy mục **Quản trị** trên thanh điều hướng.

> Không nên để tài khoản admin dùng mật khẩu dễ đoán. Chỉ cấp quyền admin cho tài khoản của nhóm dự án.

## 6. Đường dẫn chính

| Đường dẫn | Chức năng | Controller | Model chính | View |
|---|---|---|---|---|
| `/` | Trang chủ | `HomeController::index` | `Location`, `Category` | `home/index` |
| `/location` | Danh sách, tìm kiếm, lọc | `LocationController::index` | `Location`, `Category` | `location/index` |
| `/location/show/3` | Chi tiết địa điểm | `LocationController::show` | `Location`, `Comment`, `Favorite` | `location/show` |
| `/auth/register` | Đăng ký | `AuthController::register` | `User` | `auth/register` |
| `/auth/login` | Đăng nhập | `AuthController::login` | `User` | `auth/login` |
| `/favorite` | Danh sách yêu thích | `FavoriteController::index` | `Favorite` | `favorite/index` |
| `/admin/location` | Quản lý địa điểm | `AdminController::index` | `Location`, `Category` | `admin/index` |

Các thao tác ghi dữ liệu (đăng nhập, đăng ký, bình luận, yêu thích, quản trị) dùng phương thức POST và có kiểm tra CSRF.

## 7. Năm bảng dữ liệu

- `users`: tài khoản, email, mật khẩu đã băm và vai trò `user/admin`.
- `categories`: danh mục địa điểm.
- `locations`: thông tin địa điểm, liên kết với danh mục.
- `comments`: bình luận và đánh giá sao của thành viên.
- `favorite_locations`: quan hệ thành viên – địa điểm yêu thích.

Sơ đồ quan hệ cơ bản: `categories 1—N locations`; `users 1—N comments`; `locations 1—N comments`; `users N—N locations` thông qua `favorite_locations`.

## 8. Checklist kiểm thử gợi ý

- [ ] Mở trang chủ và xem được các địa điểm mẫu.
- [ ] Tìm từ khóa “Tràng An”; thử lọc theo danh mục.
- [ ] Mở trang chi tiết của một địa điểm.
- [ ] Đăng ký tài khoản mới và đăng nhập.
- [ ] Gửi bình luận, chọn số sao; kiểm tra bình luận xuất hiện.
- [ ] Bấm yêu thích hai lần: lần đầu lưu, lần sau bỏ lưu.
- [ ] Truy cập `/admin/location` bằng tài khoản thường: phải bị từ chối.
- [ ] Cấp quyền admin bằng SQL, đăng nhập lại, thử thêm/sửa/xóa địa điểm.

## 9. Lưu ý khi phát triển dự án

- Dữ liệu mẫu và phần mô tả là dữ liệu minh họa phục vụ học tập; hãy kiểm tra và bổ sung địa chỉ, ảnh, nội dung thực tế trước khi công bố website.
- Ảnh mặc định là hình minh họa trong thư mục `public/assets/images`. Có thể thay bằng ảnh do nhóm tự chụp hoặc ảnh có quyền sử dụng và cập nhật `image_url` của địa điểm.
- Đây là bản base code học tập. Trước khi đưa website lên Internet cần bổ sung HTTPS, cấu hình bí mật ngoài mã nguồn, giới hạn đăng nhập, sao lưu dữ liệu và rà soát bảo mật.
