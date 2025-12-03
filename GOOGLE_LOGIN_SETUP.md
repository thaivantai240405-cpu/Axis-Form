# Hướng Dẫn Cấu Hình Đăng Nhập Google OAuth

## ✅ Đã hoàn thành:
1. ✓ Cài đặt Laravel Socialite
2. ✓ Tạo migration và cập nhật database
3. ✓ Tạo GoogleAuthController
4. ✓ Thêm routes cho Google OAuth
5. ✓ Thêm button "Continue with Google" vào login modal
6. ✓ Thiết kế button giống Google chính thức

## 🔧 Bước tiếp theo - Tạo Google OAuth Credentials:

### 1. Vào Google Cloud Console
Truy cập: https://console.cloud.google.com/

### 2. Tạo hoặc chọn Project
- Nhấn vào dropdown project ở góc trên
- Chọn "New Project" hoặc chọn project có sẵn
- Đặt tên: "Axis & Form Shop" (hoặc tên khác)

### 3. Bật Google+ API
- Vào menu "APIs & Services" → "Library"
- Tìm "Google+ API"
- Nhấn "Enable"

### 4. Tạo OAuth 2.0 Credentials
- Vào "APIs & Services" → "Credentials"
- Nhấn "Create Credentials" → "OAuth client ID"
- Chọn "Configure consent screen" (nếu chưa có)

### 5. Cấu hình OAuth Consent Screen
**User Type:** External (cho test) hoặc Internal (nếu có Google Workspace)

**App information:**
- App name: `Axis & Form Interior`
- User support email: `thaivantai17@gmail.com`
- Developer contact: `thaivantai17@gmail.com`

**Scopes:** Chỉ cần các scope mặc định:
- `.../auth/userinfo.email`
- `.../auth/userinfo.profile`
- `openid`

**Test users:** Thêm email của bạn để test

### 6. Tạo OAuth Client ID
Quay lại "Credentials" → "Create Credentials" → "OAuth client ID"

**Application type:** Web application

**Name:** `Axis & Form Web Client`

**Authorized JavaScript origins:**
```
http://localhost:8000
http://127.0.0.1:8000
```

**Authorized redirect URIs:**
```
http://127.0.0.1:8000/auth/google/callback
http://localhost:8000/auth/google/callback
```

### 7. Lấy Credentials
Sau khi tạo, bạn sẽ nhận được:
- **Client ID:** Chuỗi kết thúc bằng `.apps.googleusercontent.com`
- **Client Secret:** Chuỗi bí mật

### 8. Cập nhật file .env
Mở file `.env` và thay thế:

```env
GOOGLE_CLIENT_ID=your-actual-client-id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your-actual-client-secret
```

### 9. Clear config cache
Chạy lệnh:
```bash
php artisan config:clear
```

### 10. Test đăng nhập
1. Reload trang web: http://127.0.0.1:8000
2. Nhấn icon "Tài khoản"
3. Nhấn "Đăng nhập"
4. Nhấn button **"Continue with Google"**
5. Chọn tài khoản Google
6. Cho phép quyền truy cập
7. Sẽ được redirect về trang chủ và đăng nhập thành công!

## 🎨 Thiết kế Button
Button đã được thiết kế giống y hệt button Google chính thức:
- Logo Google 4 màu chính thức
- Font Google Sans
- Màu sắc và spacing chuẩn Google
- Hover effect mượt mà
- Responsive

## 🔒 Bảo mật
- Mật khẩu không bắt buộc cho user đăng nhập qua Google
- Google ID được lưu để nhận diện user
- Avatar được tự động lấy từ Google
- Email được verify tự động

## 📝 Lưu ý
- **Môi trường Development:** Chỉ dùng `http://localhost` hoặc `http://127.0.0.1`
- **Môi trường Production:** Phải thay bằng domain HTTPS thật
- **Test users:** Trong development mode, chỉ test users được thêm mới có thể đăng nhập
- **Publishing app:** Để public cho mọi người dùng, cần submit app để Google review

## 🚀 Khi Deploy Production
Cập nhật trong Google Cloud Console:
1. Thêm domain production vào "Authorized JavaScript origins"
2. Thêm callback URL production vào "Authorized redirect URIs"
3. Cập nhật .env production với credentials
4. Submit app để verify (nếu muốn public)

---

**Cần hỗ trợ?** Hãy làm theo từng bước và báo lỗi nếu có vấn đề!
