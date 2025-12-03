# Cách Bật Google Password Manager Lưu Mật Khẩu

## Vấn đề
Chrome không hiện popup "Save password" khi đăng nhập vào localhost.

## Giải pháp

### Bước 1: Kiểm tra Password Manager
1. Mở Chrome
2. Vào: `chrome://settings/passwords`
3. Kiểm tra:
   - ✓ **"Offer to save passwords"** phải được BẬT
   - ✓ **"Auto Sign-in"** nên được BẬT

### Bước 2: Xóa site khỏi danh sách "Never saved"
1. Vẫn ở trang `chrome://settings/passwords`
2. Kéo xuống phần **"Never saved"**
3. Nếu thấy `127.0.0.1` hoặc `localhost`, nhấn dấu X để xóa

### Bước 3: Reset Chrome settings cho localhost
1. Vào: `chrome://settings/content/all`
2. Tìm `127.0.0.1:8000`
3. Nhấn nút **"Reset permissions"**

### Bước 4: Test lại
1. **Đóng Chrome hoàn toàn** (tất cả cửa sổ)
2. **Mở Chrome mới**
3. Vào: http://127.0.0.1:8000
4. **Đăng xuất** (nếu đang đăng nhập)
5. **Đăng nhập lại**:
   - Email: test@test.com
   - Password: 123456
   - ✓ Tích "Remember me"
6. Nhấn "Sign In"

Chrome sẽ hỏi: **"Save password for 127.0.0.1?"**

---

## Nếu vẫn không được

### Cách 1: Dùng domain thay vì localhost
Thêm vào file `C:\Windows\System32\drivers\etc\hosts`:
```
127.0.0.1    myshop.local
```

Sau đó vào: `http://myshop.local:8000`

### Cách 2: Kiểm tra Chrome flags
1. Vào: `chrome://flags`
2. Tìm: `password`
3. Reset tất cả về "Default"

### Cách 3: Xóa Chrome cache
1. Ctrl + Shift + Delete
2. Chọn "All time"
3. Tích: Cookies, Cached images
4. Xóa
5. Khởi động lại Chrome

---

## Tài khoản test hiện có

- **Email:** test@test.com
- **Password:** 123456

- **Email:** thaivantai11d@gmail.com  
- **Tên:** taisiu
