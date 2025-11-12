# ⚡ HƯỚNG DẪN CẬP NHẬT EMAIL GMAIL - NHANH

## ✅ Đã làm xong:
- [x] Cấu hình template Gmail đã được thêm vào file .env

## 🔧 Bạn cần làm tiếp:

### 1. LẤY THÔNG TIN GMAIL CỦA BẠN:

Mở file: `.env` (đã mở sẵn)

Tìm dòng này và thay thế:

```env
MAIL_USERNAME=your-email@gmail.com       👈 Thay bằng email Gmail của bạn
MAIL_PASSWORD=your-app-password-16-chars 👈 Thay bằng App Password 16 ký tự
MAIL_FROM_ADDRESS=your-email@gmail.com   👈 Thay bằng email Gmail của bạn
```

### 2. VÍ DỤ HOÀN CHỈNH:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=nguyenvana@gmail.com
MAIL_PASSWORD=abcdefghijklmnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=nguyenvana@gmail.com
MAIL_FROM_NAME="Axis & Form"
```

### 3. LƯU Ý QUAN TRỌNG:

⚠️ **App Password:**
- KHÔNG phải là mật khẩu Gmail thường
- PHẢI là mật khẩu 16 ký tự được tạo từ Google Security
- Bỏ hết dấu cách khi copy vào .env
- VD: `abcd efgh ijkl mnop` → Ghi là: `abcdefghijklmnop`

⚠️ **Nếu chưa có App Password:**
1. Vào: https://myaccount.google.com/security
2. Bật "2-Step Verification" (bắt buộc)
3. Tìm "App passwords" → Tạo mới
4. Chọn Mail + Windows Computer
5. Copy password 16 ký tự

---

## 🚀 SAU KHI CẬP NHẬT XONG:

### Bước 1: Clear cache Laravel
```bash
php artisan config:clear
php artisan cache:clear
```

### Bước 2: Test ngay
```bash
php test-email.php
```

Hoặc test trên website:
1. Vào trang chủ
2. Click "Đăng nhập"
3. Click "Forgot password?"
4. Nhập email Gmail của bạn
5. Kiểm tra hộp thư!

---

## 🎯 Checklist cuối cùng:

- [ ] Đã thay `your-email@gmail.com` bằng email thật
- [ ] Đã thay `your-app-password-16-chars` bằng App Password
- [ ] Đã bỏ hết dấu cách trong App Password
- [ ] Đã chạy `php artisan config:clear`
- [ ] Đã test với `php test-email.php`
- [ ] Email đã nhận được! 🎉

---

## ❌ Nếu gặp lỗi:

### "Authentication failed"
→ App Password sai hoặc có dấu cách
→ Tạo lại App Password mới

### "Connection refused"
→ Check internet connection
→ Firewall có chặn port 587 không?

### Email không nhận được
→ Kiểm tra thư mục Spam
→ Đợi 1-2 phút (đôi khi delay)
→ Check log: `tail -f storage/logs/laravel.log`

---

## 📞 Cần hỗ trợ?

Xem file: `SETUP_EMAIL_GMAIL.md` để có hướng dẫn chi tiết hơn!
