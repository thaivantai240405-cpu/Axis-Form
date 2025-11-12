# 🚀 HƯỚNG DẪN DEPLOY LÊN GITHUB

## Bước 1: Cài đặt Git (Nếu chưa có)

1. Tải Git từ: https://git-scm.com/download/win
2. Chạy file cài đặt
3. Chọn các tùy chọn mặc định
4. Sau khi cài xong, **ĐÓNG VÀ MỞ LẠI** VS Code

## Bước 2: Tạo Repository trên GitHub

1. Đăng nhập vào https://github.com
2. Click nút **"+"** ở góc trên bên phải → chọn **"New repository"**
3. Điền thông tin:
   - Repository name: `laravel-ecommerce` (hoặc tên bạn muốn)
   - Description: "Laravel E-commerce Project"
   - Chọn **Public** hoặc **Private**
   - ⚠️ **KHÔNG CHỌN** "Add a README file"
   - ⚠️ **KHÔNG CHỌN** "Add .gitignore"
4. Click **"Create repository"**
5. **Copy URL** của repository (dạng: `https://github.com/username/laravel-ecommerce.git`)

## Bước 3: Chạy các lệnh sau trong Terminal

Mở Terminal trong VS Code và chạy từng lệnh:

### 3.1. Cấu hình Git (Chỉ chạy 1 lần đầu tiên)
```bash
git config --global user.name "Tên của bạn"
git config --global user.email "email@example.com"
```

### 3.2. Khởi tạo Git repository
```bash
cd "d:\laravel-app - Copy - Copy"
git init
```

### 3.3. Add tất cả files
```bash
git add .
```

### 3.4. Tạo commit đầu tiên
```bash
git commit -m "Initial commit - Laravel E-commerce Project"
```

### 3.5. Đổi tên branch sang main
```bash
git branch -M main
```

### 3.6. Kết nối với GitHub repository
⚠️ **THAY ĐỔI URL** bên dưới bằng URL repository của bạn!
```bash
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git
```

Ví dụ:
```bash
git remote add origin https://github.com/john/laravel-ecommerce.git
```

### 3.7. Push code lên GitHub
```bash
git push -u origin main
```

Nếu yêu cầu đăng nhập:
- Username: username GitHub của bạn
- Password: **Personal Access Token** (không phải mật khẩu)

## Bước 4: Tạo Personal Access Token (Nếu cần)

Nếu GitHub yêu cầu password và bị lỗi:

1. Vào https://github.com/settings/tokens
2. Click **"Generate new token"** → **"Generate new token (classic)"**
3. Đặt tên: "Laravel Project"
4. Chọn scope: **repo** (tất cả các checkbox trong repo)
5. Click **"Generate token"**
6. **COPY token** ngay (chỉ hiện 1 lần)
7. Dùng token này làm password khi push

## ✅ Kiểm tra

Sau khi push thành công:
1. Vào https://github.com/YOUR_USERNAME/YOUR_REPO
2. Bạn sẽ thấy tất cả code đã được upload

## 🔄 Cập nhật code sau này

Khi có thay đổi, chạy:
```bash
git add .
git commit -m "Mô tả thay đổi"
git push
```

## ❓ Gặp lỗi?

### Lỗi: "git is not recognized"
→ Git chưa được cài đặt hoặc chưa restart VS Code

### Lỗi: "fatal: not a git repository"
→ Chưa chạy `git init`

### Lỗi: "remote origin already exists"
→ Chạy: `git remote remove origin` rồi chạy lại lệnh add remote

### Lỗi khi push: "Authentication failed"
→ Cần tạo Personal Access Token (xem Bước 4)

---

**Chúc bạn thành công! 🎉**
