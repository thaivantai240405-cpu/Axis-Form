# MySQL Root Access Fix Guide

## 🚨 VẤN ĐỀ
MySQL đang block tất cả kết nối từ localhost/127.0.0.1, kể cả phpMyAdmin không vào được!

## ✅ GIẢI PHÁP

### CÁCH 1: Sử dụng Ampps MySQL Admin

1. **Mở Ampps Control Panel**
   - Click double vào `D:\Ampps\Ampps.exe`

2. **Stop MySQL**
   - Click nút "Stop" ở MySQL

3. **Sửa file cấu hình MySQL**
   - Mở file: `D:\Ampps\mysql\data\my.ini`
   - Tìm dòng có `bind-address`
   - Thêm dòng này vào phần `[mysqld]`:
   ```ini
   skip-grant-tables
   ```

4. **Start MySQL lại**
   - Click "Start" ở MySQL trong Ampps

5. **Chạy script fix**
   ```bash
   php fix-mysql-permissions.php
   ```

6. **Xóa dòng `skip-grant-tables` ra khỏi my.ini**

7. **Restart MySQL một lần nữa**

---

### CÁCH 2: Reinstall MySQL trong Ampps

1. Stop MySQL trong Ampps
2. Backup database (nếu cần)
3. Xóa folder `D:\Ampps\mysql\data\mysql`
4. Start MySQL lại → Sẽ tạo lại user mặc định
5. Vào phpMyAdmin → Set password cho root

---

### CÁCH 3: Đổi sang XAMPP (Khuyên dùng!)

Ampps MySQL có vấn đề. Thử dùng XAMPP:
1. Download: https://www.apachefriends.org/download.html
2. Install XAMPP
3. Đổi `.env`:
   ```
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=interior_shop
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Import database vào XAMPP MySQL

---

## 🔧 KIỂM TRA

Sau khi fix xong, chạy:
```bash
php artisan db:show
```

Nếu thấy thông tin database → ✅ Thành công!

---

## 📞 NẾU VẪN BỊ LỖI

Báo cho tôi biết bạn đang ở bước nào để tôi hỗ trợ thêm!
