# 📧 Hướng dẫn cấu hình Email cho Laravel

## 🎯 Chọn phương thức phù hợp

### 1️⃣ **Gmail SMTP** (Khuyên dùng cho Production)
- ✅ Miễn phí
- ✅ Gửi email thật cho khách hàng
- ✅ 500 emails/ngày
- ⚠️ Cần App Password (16 ký tự)

👉 **Xem chi tiết:** `SETUP_EMAIL_GMAIL.md`

---

### 2️⃣ **Mailtrap** (Khuyên dùng cho Development)
- ✅ Miễn phí
- ✅ Email không gửi thật (an toàn khi test)
- ✅ Xem preview HTML/CSS của email
- ✅ Không lo spam

👉 **Xem chi tiết:** `SETUP_EMAIL_MAILTRAP.md`

---

## ⚡ Quick Start - Gmail SMTP

### Bước 1: Tạo App Password

1. Vào: https://myaccount.google.com/security
2. Bật "2-Step Verification"
3. Tìm "App passwords" → Tạo mới
4. Copy mật khẩu 16 ký tự (VD: `abcd efgh ijkl mnop`)

### Bước 2: Cập nhật .env

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=abcdefghijklmnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Axis & Form"
```

### Bước 3: Clear cache

```bash
php artisan config:clear
php artisan cache:clear
```

### Bước 4: Test

Vào website → Forgot Password → Nhập email → Kiểm tra hộp thư Gmail!

---

## 🧪 Quick Start - Mailtrap (Dev)

### Bước 1: Đăng ký Mailtrap

1. Vào: https://mailtrap.io/
2. Đăng ký miễn phí
3. Tạo Inbox → Copy SMTP credentials

### Bước 2: Cập nhật .env

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@axisandform.com
MAIL_FROM_NAME="Axis & Form"
```

### Bước 3: Clear cache

```bash
php artisan config:clear
php artisan cache:clear
```

### Bước 4: Test

Vào website → Forgot Password → Nhập email → Xem email trong Mailtrap Inbox!

---

## 📝 File đã chuẩn bị sẵn

✅ **Email Template**: `resources/views/emails/reset-password.blade.php`
- Design đẹp, responsive
- Nút CTA rõ ràng
- Link backup nếu nút không hoạt động
- Warning cho security

✅ **Controller đã update**: `app/Http/Controllers/AuthController.php`
- Gửi email thật với `Mail::send()`
- Xử lý lỗi gracefully
- Log để debug

✅ **Routes đã ready**: `/forgot-password`, `/reset-password`

---

## 🔍 Troubleshooting

### Lỗi: "Connection refused"
→ Kiểm tra `MAIL_HOST` và `MAIL_PORT`

### Lỗi: "Authentication failed"
→ Kiểm tra `MAIL_USERNAME` và `MAIL_PASSWORD`
→ Gmail: Đảm bảo dùng App Password (16 ký tự)

### Lỗi: "Could not instantiate mail function"
→ Chạy: `php artisan config:clear`

### Email không nhận được (Gmail)
→ Kiểm tra thư mục Spam
→ Kiểm tra quota (500 emails/ngày)

### Test nhanh config có đúng không

```bash
php artisan tinker
```

```php
Mail::raw('Test email', function($message) {
    $message->to('test@example.com')
            ->subject('Test');
});
```

Nếu không lỗi → Config đúng!

---

## 🎨 Tùy chỉnh Email Template

File: `resources/views/emails/reset-password.blade.php`

Bạn có thể thay đổi:
- Logo (line 44): `{{ asset('img/logoweb011.png') }}`
- Màu chủ đạo: `#5dade2` và `#3498db`
- Thông tin footer (email, hotline, địa chỉ)
- Social media links

---

## 📊 So sánh các phương thức

| Tính năng | Gmail | Mailtrap | Mailgun | SendGrid |
|-----------|-------|----------|---------|----------|
| Miễn phí | ✅ 500/ngày | ✅ 500/tháng | ❌ Trả phí | ✅ 100/ngày |
| Gửi thật | ✅ | ❌ (test) | ✅ | ✅ |
| Dễ setup | ⭐⭐⭐ | ⭐⭐⭐⭐⭐ | ⭐⭐ | ⭐⭐⭐ |
| Preview | ❌ | ✅ | ❌ | ❌ |
| Production | ✅ | ❌ | ✅ | ✅ |

---

## 🚀 Khuyến nghị

**Development**: Dùng **Mailtrap** (an toàn, có preview)
**Production**: Dùng **Gmail** (miễn phí) hoặc **SendGrid/Mailgun** (chuyên nghiệp)

---

## ✅ Checklist

- [ ] Chọn phương thức email (Gmail hoặc Mailtrap)
- [ ] Tạo credentials (App Password hoặc Mailtrap account)
- [ ] Cập nhật file `.env`
- [ ] Chạy `php artisan config:clear`
- [ ] Test gửi email qua Forgot Password
- [ ] Kiểm tra email đã nhận được
- [ ] Verify link reset password hoạt động
- [ ] Test đổi mật khẩu thành công

---

## 📞 Support

Nếu gặp vấn đề, check log:
```bash
tail -f storage/logs/laravel.log
```

Hoặc xem trong Mailtrap inbox để debug email không gửi được.
