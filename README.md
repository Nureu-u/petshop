# Pet Shop

Website bán thú cưng và sản phẩm (PHP thuần, MySQL, Session). Có thanh toán chuyển khoản QR (SePay), chatbot tư vấn (Gemini) và trang quản trị.

## Cài đặt (XAMPP)

1. Đặt thư mục project vào `C:\xampp\htdocs\petshop` (hoặc tên khác, nhớ sửa `base_url` ở bước 4).
2. Bật Apache và MySQL. Vào phpMyAdmin, chạy các file SQL **đúng thứ tự**:
   1. `database/schema.sql` (18 bảng, đã gồm bảng sinh mã `id_sequences`)
   2. `database/chatbot_tables.sql` (2 bảng chatbot)
   3. `database/seed.sql` (dữ liệu mẫu)
   4. `database/patch_tv4.sql` (bảng giao dịch thanh toán, cho phép COD và SEPAY)

   Kết quả: đủ **21 bảng**.
3. Copy `config/config.local.example.php` thành `config/config.local.php`.
4. Sửa `config/config.local.php`:
   - `db`: tài khoản database (XAMPP mặc định `root`, mật khẩu rỗng).
   - `base_url`: `'/petshop'` (trùng tên thư mục), web thật để `''`.
   - `mail`: email và Mật khẩu ứng dụng 16 ký tự (gửi email quên mật khẩu).
   - `gemini` → `api_key`: khóa Gemini (chatbot AI). Để trống thì chatbot chạy chế độ dự phòng.
   - `sepay` → `api_token`: token SePay (thanh toán QR, chuyển tiền thật).
   - `site_url`, `debug`: web thật đặt `debug => false`.

   > `config/config.local.php` chứa mật khẩu và khóa bí mật, **không commit lên GitHub** (đã nằm trong `.gitignore`).
5. Tạo tài khoản admin: `php database/create_admin.php admin@petshop.local "Quản trị viên" Matkhau123` (đổi mật khẩu sau khi đăng nhập).
6. Mở `http://localhost/petshop/`. Trang quản trị: `http://localhost/petshop/admin/login`.
7. Vào Admin → Chatbot tư vấn → bấm **Cập nhật tri thức** một lần để chatbot có thông tin thú cưng, sản phẩm.

## Đưa lên web thật

Hosting cần PHP 8+, MySQL, cho phép gọi ra ngoài (email, Gemini, SePay), thư mục `uploads/` ghi được; đặt `base_url`, `site_url`, `debug => false`; xóa `create_admin.php` sau khi dùng.

Làm lần lượt:

1. **Kiểm tra host**: PHP 8 trở lên, có MySQL/MariaDB, cho phép gọi ra ngoài (email, Gemini, SePay).
2. **Upload code** từ nhánh `master` lên thư mục web của host (thường là `htdocs` hoặc `public_html`). Không upload thư mục `.git`.
3. **Import database**: vào phpMyAdmin của host, tạo database rồi import đúng thứ tự `schema.sql`, `chatbot_tables.sql`, `seed.sql`, `patch_tv4.sql`. Nếu host không cho tạo database tên `petshop_db`, dùng tên host cấp (xóa lệnh `CREATE DATABASE` và các dòng `USE petshop_db;` trong `schema.sql`, `seed.sql`, `patch_tv4.sql`, rồi chọn sẵn database của host trước khi import).
4. **Tạo `config/config.local.php`** từ file mẫu `config.local.example.php` và điền:
   - `db`: host, tên database, user, mật khẩu do hosting cấp.
   - `base_url`: `''` nếu web ở gốc tên miền, hoặc `'/ten-thu-muc'` nếu ở thư mục con.
   - `site_url`: tên miền thật, có `https://`.
   - `debug`: `false`.
   - `mail`, `gemini`, `sepay`: khóa thật (chỉ gửi riêng cho người phụ trách, không đưa lên GitHub).
5. **Thư mục `uploads/`**: tạo `pets`, `products`, `posts`, cho quyền ghi (755 hoặc 775) và copy ảnh sản phẩm, thú cưng từ máy lên.
6. **Tạo admin**: nếu host có terminal thì chạy `create_admin.php` như bước 5 phần cài XAMPP. Nếu không có, tạo admin trên máy rồi export bảng `users` import lên host. Sau đó **xóa `database/create_admin.php`** khỏi host.
7. **Nạp chatbot**: đăng nhập Admin, vào Chatbot tư vấn, bấm **Cập nhật tri thức** một lần.
8. **Test**: đăng nhập admin, đặt thử một đơn, thử email quên mật khẩu. Xong xóa đơn và tài khoản thử.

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