<?php
// FILE MẪU - TV3 làm theo:
//   1. Copy file này thành config/config.local.php (đổi tên, bỏ chữ .MAU)
//   2. Sửa các giá trị bên dưới cho đúng máy chủ thật
//   3. KHÔNG commit config.local.php lên GitHub (chứa mật khẩu/token). File này đã nằm trong .gitignore.
// Nếu config.local.php đã có sẵn: chỉ cần THÊM các mục còn thiếu (đặc biệt là 'mail' và 'site_url').
return [
    // --- Database (thông tin trên hosting) ---
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'petshop_db',
        'user' => 'root',
        'pass' => '',                    // mật khẩu database thật
    ],

    // --- Địa chỉ web ---
    'base_url' => '',                    // '' nếu web nằm ở thư mục gốc; '/petshop' nếu nằm trong thư mục con
    'site_url' => 'https://tenmiencuaban.com',   // địa chỉ web thật, KHÔNG có dấu "/" cuối. Dùng cho link trong email
    'debug'    => false,                 // web thật phải để false

    // --- THÊM MỤC NÀY: gửi email Quên mật khẩu ---
    'mail' => [
        'host'       => 'smtp.gmail.com',            // giữ nguyên
        'port'       => 587,                         // giữ nguyên
        'secure'     => 'tls',                       // giữ nguyên
        'username'   => 'GMAIL_GUI_THU@gmail.com',    // Gmail dùng để gửi thư (hỏi chủ Gmail)
        'password'   => '',                          // <-- ĐIỀN Mật khẩu ứng dụng 16 ký tự (xin chủ Gmail), vd 'abcd efgh ijkl mnop'. KHÔNG phải mật khẩu đăng nhập Gmail. Đổi mật khẩu Gmail sẽ làm mất mã này
        'from_email' => 'GMAIL_GUI_THU@gmail.com',    // giống username
        'from_name'  => 'PetShop',                   // tên khách thấy khi nhận thư
    ],

    // --- Chatbot AI (Google Gemini) ---
    // Lấy khóa miễn phí tại aistudio.google.com/apikey (đăng nhập Gmail -> Create API key).
    // Không có khóa thì chatbot vẫn chạy ở chế độ dự phòng (trả lời theo dữ liệu có sẵn, không dùng AI).
    'gemini' => [
        'api_key' => '',                 // dán khóa API Gemini vào đây. BÍ MẬT, không commit
        // 'chat_model'  => 'gemini-flash-latest',   // mặc định, không cần đổi
        // 'verify_ssl'  => false,       // chỉ bật khi test trên XAMPP Windows báo lỗi SSL
    ],

    // --- Thanh toán QR SePay (chuyển tiền thật) ---
    'sepay' => [
        'api_token' => '',               // SePay > Cấu hình công ty > API Access > Thêm API. BÍ MẬT
    ],
    // 'shipping_fee' => 30000,          // phí ship thật (khi test mới để 0)
    // 'order_hold_minutes' => 30,       // quá hạn chưa thanh toán thì tự hủy đơn
];
