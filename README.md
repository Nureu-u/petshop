# Pet Shop

Website bán thú cưng và sản phẩm (PHP thuần, MySQL, Session). Có thanh toán chuyển khoản QR (SePay), chatbot tư vấn (Gemini) và trang quản trị.

## Cài đặt (XAMPP)

1. Đặt thư mục project vào `C:\xampp\htdocs\petshop` (hoặc tên khác, nhớ sửa `base_url` ở bước 4).
2. Bật Apache và MySQL. Vào phpMyAdmin, chạy các file SQL **đúng thứ tự**:
   1. `database/schema.sql` (17 bảng chính)
   2. `database/patch_id_sequences.sql` (bảng sinh mã)
   3. `database/chatbot_tables.sql` (2 bảng chatbot)
   4. `database/seed.sql` (dữ liệu mẫu)
   5. `database/patch_tv4.sql` (bảng giao dịch thanh toán, cho phép COD và SEPAY)

   Kết quả: đủ **21 bảng**. (Hoặc import một lần file `database/IMPORT_TAT_CA.sql` nếu có.)
3. Copy `config/config.local.example.php` (hoặc `config/config.local.MAU.php`) thành `config/config.local.php`.
4. Sửa `config/config.local.php`:
   - `db`: tài khoản database (XAMPP mặc định `root`, mật khẩu rỗng).
   - `base_url`: `'/petshop'` (trùng tên thư mục), web thật để `''`.
   - `mail`: Gmail và Mật khẩu ứng dụng 16 ký tự (gửi email quên mật khẩu).
   - `gemini` → `api_key`: khóa Gemini (chatbot AI). Để trống thì chatbot chạy chế độ dự phòng.
   - `sepay` → `api_token`: token SePay (thanh toán QR, chuyển tiền thật).
   - `site_url`, `debug`: web thật đặt `debug => false`.

   > `config/config.local.php` chứa mật khẩu và khóa bí mật, **không commit lên GitHub** (đã nằm trong `.gitignore`).
5. Tạo tài khoản admin: `php database/create_admin.php admin@petshop.local "Quản trị viên" Matkhau123` (đổi mật khẩu sau khi đăng nhập).
6. Mở `http://localhost/petshop/`. Trang quản trị: `http://localhost/petshop/admin/login`.
7. Vào Admin → Chatbot tư vấn → bấm **Nạp lại dữ liệu** một lần để chatbot có thông tin thú cưng, sản phẩm.

## Đưa lên web thật

Xem mục **BƯỚC 4B** trong `HUONG_DAN_NGUOI_GOP.txt`: hosting cần PHP 8+, MySQL, cho phép gọi ra ngoài (Gmail, Gemini, SePay), thư mục `uploads/` ghi được; đặt `base_url`, `site_url`, `debug => false`; xóa `create_admin.php` sau khi dùng.

## Chức năng

- Khách: xem thú cưng và sản phẩm, giỏ hàng, mã giảm giá, đặt hàng (COD hoặc QR SePay), lịch sử đơn, hủy đơn, đánh giá, bài viết, chatbot, hồ sơ, quên mật khẩu qua email.
- Admin: tổng quan, quản lý thú cưng, sản phẩm, đơn hàng, mã giảm giá, người dùng, bài viết, đánh giá, chatbot, cài đặt.
- Trạng thái đơn: `PENDING_PAYMENT` → `CONFIRMED` → `SHIPPING` → `DELIVERED` (hoặc `CANCELLED`).

## API nội bộ cho các thành viên khác

- Kết nối DB: `Database::pdo()`
- Sinh ID: `IdGenerator::next(IdGenerator::ORDER)` (xem hằng số trong `core/IdGenerator.php`)
- Đăng nhập: `Auth::requireLogin()`, `Auth::requireAdmin()`, `Auth::id()`, `Auth::user()`
- Form POST: luôn có `<?= csrf_field() ?>` và gọi `csrf_verify()` / `require_post()`
- Thú cưng: `Pet::find()`, `Pet::isPurchasable()`, `Pet::markSold()`, `Pet::markAvailable()`
- Sản phẩm: `Product::find()`, `Product::isPurchasable($id,$qty)`, `Product::decreaseStock()`, `Product::increaseStock()`
- Gửi email: `Mailer::send($to, $subject, $html)`
- Giá và tồn kho luôn đọc lại từ DB ở backend, không tin dữ liệu từ trình duyệt.
- Thêm route mới: sửa mảng `$routes` trong `index.php`.
