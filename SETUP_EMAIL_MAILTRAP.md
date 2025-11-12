# Cấu hình Mailtrap cho Laravel (Dev/Testing Environment)

## Mailtrap là gì?
- Dịch vụ email testing MIỄN PHÍ
- Email không được gửi thật → Chỉ hiển thị trong inbox ảo
- Lý tưởng cho development và testing
- Không cần lo spam hoặc gửi nhầm email

## Bước 1: Đăng ký Mailtrap

1. Truy cập: https://mailtrap.io/
2. Đăng ký tài khoản miễn phí (có thể dùng Google/GitHub login)
3. Vào "Email Testing" → "Inboxes" → Chọn inbox (hoặc tạo mới)

## Bước 2: Copy thông tin SMTP

Trong inbox, chọn tab "SMTP Settings" → "Integrations" → Chọn "Laravel 9+"

Bạn sẽ thấy thông tin như:

```
Host: sandbox.smtp.mailtrap.io
Port: 2525
Username: abc123def456
Password: xyz789uvw123
```

## Bước 3: Cập nhật file .env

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

**Thay thế:**
- `your-mailtrap-username` → Username từ Mailtrap
- `your-mailtrap-password` → Password từ Mailtrap

## Bước 4: Clear cache và test

```bash
php artisan config:clear
php artisan cache:clear
```

## Ưu điểm Mailtrap ✅

- ✅ Miễn phí hoàn toàn (500 emails/tháng)
- ✅ Không gửi email thật → An toàn khi test
- ✅ Xem HTML preview của email
- ✅ Test spam score
- ✅ Check HTML/CSS của email
- ✅ Không cần lo bị block IP

## Khi nào nên dùng Mailtrap?

- 🔧 Development/Testing environment
- 🧪 Test giao diện email
- 🛡️ Tránh gửi nhầm email cho user thật

## Khi nào chuyển sang Gmail/SMTP thật?

- 🚀 Production (website thật)
- 📧 Cần gửi email cho khách hàng thật
