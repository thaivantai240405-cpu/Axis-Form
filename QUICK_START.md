# ⚡ QUICK START - HỆ THỐNG YÊU CẦU QUYỀN

## 🚀 DÀNH CHO NGƯỜI DÙNG

### Bước 1: Vào form yêu cầu
```
http://localhost:8000/role-request/create
```

### Bước 2: Điền thông tin
1. Chọn vai trò: **Seller** / **Partner** / **Affiliate**
2. Nhập lý do (≥50 ký tự)
3. Nhập SĐT (10-11 số)
4. Upload CCCD 2 mặt (JPG/PNG, max 2MB)
5. *Nếu Seller/Partner:*
   - Tên doanh nghiệp
   - Mã số thuế
   - Giấy phép KD (PDF/JPG, max 5MB)

### Bước 3: Gửi và đợi OTP
- Nhập mã OTP từ SMS
- Yêu cầu được tạo thành công

### Bước 4: Theo dõi
```
http://localhost:8000/my-requests
```

---

## 👨‍💼 DÀNH CHO ADMIN

### Bước 1: Vào trang quản lý
```
http://localhost:8000/admin/role-requests
```
*Hoặc click "Yêu cầu Quyền" trên sidebar*

### Bước 2: Xem chi tiết
- Click vào yêu cầu bất kỳ
- Kiểm tra thông tin, ảnh CCCD, giấy phép

### Bước 3: Xử lý

**✅ PHÊ DUYỆT:**
- Nhấn "Phê duyệt"
- Xác nhận
- ➜ User tự động nhận vai trò mới

**❌ TỪ CHỐI:**
- Nhấn "Từ chối"
- Nhập lý do (≥20 ký tự) - **BẮT BUỘC**
- Xác nhận
- ➜ User có thể gửi lại sau 7 ngày
- ⚠️ **Từ chối 3 lần = Ban vĩnh viễn**

---

## 🛡️ ANTI-SPAM TỰ ĐỘNG

Hệ thống tự động chặn nếu:
- ❌ Tài khoản < 3 ngày tuổi
- ❌ Đã gửi request trong 7 ngày qua
- ❌ Có request đang chờ duyệt
- ❌ Bị từ chối ≥ 3 lần (ban)
- ❌ IP gửi > 3 requests trong 7 ngày

---

## 📝 QUY TẮC QUAN TRỌNG

### Cho người dùng:
1. Ảnh CCCD phải **RÕ RÀNG**, không mờ/nhòe
2. Lý do phải **CHI TIẾT**, tối thiểu 50 ký tự
3. Giấy phép KD phải **CÒN HẠN**
4. Chỉ được gửi **1 REQUEST** trong 7 ngày
5. **3 LẦN BỊ TỪ CHỐI** = Khóa tính năng

### Cho admin:
1. **BẮT BUỘC** nhập lý do khi từ chối (≥20 ký tự)
2. Kiểm tra kỹ ảnh CCCD và giấy phép
3. Từ chối nếu phát hiện giả mạo
4. Lưu ý: **Approve = Gán role tự động**, không thể hoàn tác

---

## 🎯 3 VAI TRÒ

| Vai trò | Quyền lợi | Yêu cầu thêm |
|---------|-----------|--------------|
| **Seller** | Bán sản phẩm riêng | Giấy phép KD + MST |
| **Partner** | Hợp tác kinh doanh | Giấy phép KD + MST |
| **Affiliate** | Tiếp thị liên kết | Không |

---

## ⚠️ LỖI THƯỜNG GẶP

| Lỗi | Giải pháp |
|-----|-----------|
| "Tài khoản phải ≥3 ngày" | Đợi 3 ngày |
| "Đã có request chờ duyệt" | Đợi admin xử lý |
| "Đợi 7 ngày" | Cooldown chưa hết |
| "Bị từ chối quá nhiều" | Email support@interior.com |
| "File quá lớn" | Nén ảnh < 2MB |
| "Lý do quá ngắn" | Viết ≥50 ký tự |

---

## 🧪 TEST NHANH

```bash
# Test toàn bộ hệ thống
php final-system-test.php

# Tạo request test
php create-test-request.php

# Test admin operations
php test-admin-operations.php
```

Tất cả phải **24/24 PASSED** ✅

---

## 🔗 LINKS NHANH

**User:**
- Form: http://localhost:8000/role-request/create
- My requests: http://localhost:8000/my-requests

**Admin:**
- Dashboard: http://localhost:8000/admin/role-requests

**Support:**
- Email: support@interior.com

---

**📚 Chi tiết đầy đủ:** Xem `ROLE_REQUEST_USER_GUIDE.md`
