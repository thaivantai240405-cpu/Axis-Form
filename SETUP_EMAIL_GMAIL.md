# Cấu hình Gmail SMTP cho Laravel

## Bước 1: Tạo App Password trên Google Account

1. Đăng nhập Gmail → Vào https://myaccount.google.com/security
2. Bật "2-Step Verification" (Xác minh 2 bước) nếu chưa bật
3. Tìm "App passwords" (Mật khẩu ứng dụng)
4. Chọn "Mail" và "Windows Computer"
5. Click "Generate" → Copy mật khẩu 16 ký tự (VD: abcd efgh ijkl mnop)

## Bước 2: Cập nhật file .env

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password-16-chars
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Axis & Form"
```

**Thay thế:**
- `your-email@gmail.com` → Email Gmail của bạn
- `your-app-password-16-chars` → Mật khẩu app password 16 ký tự (KHÔNG phải mật khẩu Gmail thường)

## Bước 3: Clear cache và test

```bash
php artisan config:clear
php artisan cache:clear
```

## Lưu ý quan trọng ⚠️

- ✅ PHẢI sử dụng App Password (16 ký tự), KHÔNG dùng mật khẩu Gmail thường
- ✅ PHẢI bật 2-Step Verification trước
- ✅ Giới hạn: 500 emails/ngày (Gmail miễn phí)
- ✅ Port 587 (TLS) hoặc Port 465 (SSL)

## Nếu gặp lỗi "Less secure app"

→ Sử dụng App Password là cách đúng và an toàn nhất!
