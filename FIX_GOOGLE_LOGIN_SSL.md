# Fix Google Login SSL Error

## Lỗi hiện tại:
```
cURL error 60: SSL certificate problem: unable to get local issuer certificate
```

## Giải pháp:

### Cách 1: Cấu hình php.ini (Khuyến nghị)

1. Mở file php.ini tại: `D:\Ampps\php\php.ini`

2. Tìm dòng `;curl.cainfo =` (có dấu `;` ở đầu)

3. Sửa thành (bỏ dấu `;` và thêm đường dẫn):
```ini
curl.cainfo = "D:\laravel-app - Copy - Copy\cacert.pem"
```

4. Tìm dòng `;openssl.cafile=` (có dấu `;` ở đầu)

5. Sửa thành:
```ini
openssl.cafile="D:\laravel-app - Copy - Copy\cacert.pem"
```

6. **Lưu file php.ini**

7. **Restart Apache trong AMPPS**

8. **Thử đăng nhập Google lại**

### Cách 2: Tạm thời disable SSL verify (CHỈ dùng cho development)

File `app/Http/Controllers/GoogleAuthController.php` đã được cập nhật với `stateless()`.

---

## Test sau khi fix:

1. Restart Apache trong AMPPS
2. Vào http://127.0.0.1:8000
3. Đăng nhập → Continue with Google
4. Chọn tài khoản
5. Lần này sẽ thành công!

---

**Bạn đang dùng AMPPS nên cần restart Apache để áp dụng thay đổi php.ini**
