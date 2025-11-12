# 📖 HƯỚNG DẪN SỬ DỤNG HỆ THỐNG YÊU CẦU QUYỀN (ROLE REQUEST SYSTEM)

## 🎯 Tổng quan

Hệ thống cho phép người dùng yêu cầu nâng cấp tài khoản lên các vai trò cao hơn:
- **Seller** (Người bán) - Bán sản phẩm riêng
- **Partner** (Đối tác) - Hợp tác kinh doanh
- **Affiliate** (Cộng tác viên) - Tiếp thị liên kết

---

## 👤 HƯỚNG DẪN CHO NGƯỜI DÙNG

### 📝 Bước 1: Kiểm tra điều kiện
Trước khi gửi yêu cầu, tài khoản của bạn phải:
- ✅ Đã tồn tại **ít nhất 3 ngày**
- ✅ Không có yêu cầu nào đang chờ duyệt
- ✅ Không bị từ chối quá 3 lần (sẽ bị khóa tính năng)
- ✅ Đã qua **7 ngày** kể từ lần yêu cầu trước

### 🚀 Bước 2: Truy cập form yêu cầu

**Cách 1:** Vào trực tiếp URL
```
http://localhost:8000/role-request/create
```

**Cách 2:** Từ menu website
- Đăng nhập → Profile → "Yêu cầu nâng cấp tài khoản"

### 📋 Bước 3: Điền thông tin

#### **Thông tin chung (Bắt buộc cho tất cả vai trò)**

1. **Chọn vai trò muốn yêu cầu**
   - Seller: Để bán sản phẩm riêng
   - Partner: Hợp tác kinh doanh
   - Affiliate: Tiếp thị liên kết, hoa hồng

2. **Lý do yêu cầu** (Tối thiểu 50 ký tự)
   ```
   Ví dụ tốt:
   "Tôi có kinh nghiệm 5 năm trong lĩnh vực nội thất. 
   Hiện đang kinh doanh cửa hàng tại TP.HCM và muốn 
   mở rộng kênh bán hàng online qua nền tảng của quý công ty."
   
   ❌ Ví dụ xấu:
   "Tôi muốn bán hàng"
   ```

3. **Số điện thoại** (10-11 số)
   - Format: 0912345678 hoặc +84912345678
   - Phải là số thật để nhận OTP xác thực

4. **Upload ảnh CCCD/CMND** (Bắt buộc 2 ảnh)
   - **Mặt trước:** Chụp rõ ràng, đủ ánh sáng
   - **Mặt sau:** Chụp rõ ràng, đủ ánh sáng
   - Format: JPG, PNG, JPEG
   - Kích thước: Tối đa 2MB/ảnh
   
   ⚠️ **Lưu ý:**
   - Không chụp mờ, nhòe
   - Không che thông tin quan trọng
   - Không photoshop/chỉnh sửa

#### **Thông tin bổ sung (Chỉ cho Seller & Partner)**

5. **Tên doanh nghiệp** (Tối thiểu 3 ký tự)
   ```
   Ví dụ:
   - Công ty TNHH Nội Thất ABC
   - Cửa hàng Nội Thất XYZ
   - Xưởng Gỗ Minh Phát
   ```

6. **Mã số thuế** (10-14 ký tự)
   ```
   Ví dụ: 0123456789
   ```

7. **Upload Giấy phép kinh doanh** (PDF hoặc ảnh)
   - Giấy phép kinh doanh còn hiệu lực
   - Hoặc giấy đăng ký hộ kinh doanh
   - Format: PDF, JPG, PNG, JPEG
   - Kích thước: Tối đa 5MB

### ✅ Bước 4: Xác nhận OTP (Tự động)

Sau khi nhấn "Gửi yêu cầu":
1. Hệ thống gửi mã OTP về số điện thoại
2. Nhập mã OTP trong vòng 5 phút
3. Yêu cầu được tạo thành công

### 📊 Bước 5: Theo dõi trạng thái

**Xem danh sách yêu cầu của bạn:**
```
http://localhost:8000/my-requests
```

**Các trạng thái:**
- 🟡 **Chờ phê duyệt**: Admin đang xem xét
- ✅ **Đã phê duyệt**: Tài khoản đã được nâng cấp
- ❌ **Đã từ chối**: Xem lý do từ chối từ admin

---

## 👨‍💼 HƯỚNG DẪN CHO ADMIN

### 🔐 Bước 1: Truy cập trang quản lý

**URL:**
```
http://localhost:8000/admin/role-requests
```

**Hoặc:** Sidebar menu → "Yêu cầu Quyền" (có badge số lượng chờ duyệt)

### 📋 Bước 2: Xem danh sách yêu cầu

**Giao diện hiển thị:**
```
┌─────────────────────────────────────────────────────────────┐
│ STT │ Người dùng │ Vai trò   │ Ngày gửi    │ Trạng thái    │
├─────────────────────────────────────────────────────────────┤
│ #1  │ Nguyễn A   │ Seller    │ 2025-11-05  │ 🟡 Chờ duyệt │
│ #2  │ Trần B     │ Partner   │ 2025-11-04  │ ✅ Đã duyệt  │
│ #3  │ Lê C       │ Affiliate │ 2025-11-03  │ ❌ Từ chối   │
└─────────────────────────────────────────────────────────────┘
```

**Filter:**
- Tất cả
- Chờ phê duyệt (Pending)
- Đã phê duyệt (Approved)
- Đã từ chối (Rejected)

**Sort:**
- Mới nhất trước (Recent first)
- Cũ nhất trước (Oldest first)

### 🔍 Bước 3: Xem chi tiết yêu cầu

Click vào bất kỳ yêu cầu nào để xem đầy đủ:

**Thông tin hiển thị:**
1. ✅ Thông tin người dùng
   - Họ tên
   - Email
   - Số điện thoại
   - Ngày tạo tài khoản
   - IP address gửi yêu cầu

2. ✅ Thông tin yêu cầu
   - Vai trò yêu cầu
   - Lý do chi tiết
   - Ngày gửi

3. ✅ Hình ảnh xác minh
   - CCCD mặt trước (click để phóng to)
   - CCCD mặt sau (click để phóng to)
   - Giấy phép kinh doanh (nếu có)

4. ✅ Thông tin doanh nghiệp (Seller/Partner)
   - Tên doanh nghiệp
   - Mã số thuế

5. ✅ Lịch sử (nếu đã xử lý)
   - Người phê duyệt/từ chối
   - Ngày xử lý
   - Ghi chú admin

### ✅ Bước 4: PHÊ DUYỆT yêu cầu

**Khi nào nên phê duyệt:**
- ✅ Thông tin đầy đủ, chính xác
- ✅ CCCD rõ ràng, hợp lệ
- ✅ Lý do hợp lý
- ✅ Giấy phép kinh doanh hợp lệ (Seller/Partner)
- ✅ Người dùng uy tín

**Cách phê duyệt:**
1. Xem kỹ tất cả thông tin
2. Kiểm tra ảnh CCCD và giấy phép
3. Nhấn nút **"✅ Phê duyệt"**
4. Xác nhận trong popup

**Sau khi phê duyệt:**
- ✅ Trạng thái → "Đã phê duyệt"
- ✅ User.role được cập nhật tự động
- ✅ Người dùng nhận được quyền mới ngay lập tức
- ✅ Lưu thông tin admin phê duyệt + thời gian

### ❌ Bước 5: TỪ CHỐI yêu cầu

**Khi nào nên từ chối:**
- ❌ Thông tin không đầy đủ
- ❌ CCCD mờ, không rõ, giả mạo
- ❌ Lý do không hợp lý
- ❌ Giấy phép kinh doanh không hợp lệ/hết hạn
- ❌ Phát hiện gian lận

**Cách từ chối:**
1. Xem kỹ lý do từ chối
2. Nhấn nút **"❌ Từ chối"**
3. **BẮT BUỘC** nhập lý do từ chối (tối thiểu 20 ký tự)
   ```
   Ví dụ lý do tốt:
   "Ảnh CCCD mặt sau không rõ ràng, không thể xác minh 
   thông tin. Vui lòng chụp lại với đủ ánh sáng và gửi 
   yêu cầu mới sau 7 ngày."
   
   "Giấy phép kinh doanh đã hết hạn từ ngày 01/01/2024. 
   Vui lòng gia hạn giấy phép và gửi lại yêu cầu."
   
   ❌ Ví dụ xấu:
   "Không đủ điều kiện"
   "Từ chối"
   ```
4. Nhấn **"Xác nhận từ chối"**

**Sau khi từ chối:**
- ❌ Trạng thái → "Đã từ chối"
- ❌ User.rejected_requests_count +1
- ❌ Người dùng có thể gửi lại sau 7 ngày
- ❌ **Nếu bị từ chối 3 lần:** Tài khoản bị khóa tính năng

### 🚫 Hệ thống Ban tự động

**Khi user bị từ chối ≥ 3 lần:**
- 🚫 Không thể gửi yêu cầu mới
- 🚫 Hiển thị: "Tài khoản đã bị từ chối quá nhiều lần"
- 📧 Phải liên hệ: support@interior.com

**Cách unban (thủ công):**
```sql
-- Vào database
UPDATE users 
SET rejected_requests_count = 0 
WHERE id = [USER_ID];
```

---

## 🛡️ HỆ THỐNG ANTI-SPAM

### 5 lớp bảo vệ tự động:

#### 1. **Tuổi tài khoản**
- ⏱️ Phải ≥ 3 ngày
- 📅 Tính từ ngày created_at

#### 2. **Cooldown period**
- ⏱️ 7 ngày giữa các lần request
- 📅 Tính từ last_role_request_at

#### 3. **Pending limit**
- 📊 Tối đa 1 request đang chờ duyệt
- 🔄 Phải đợi admin xử lý xong

#### 4. **Ban system**
- 🚫 Ban sau 3 lần bị reject
- 📧 Phải liên hệ support

#### 5. **IP limit**
- 🌐 Tối đa 3 requests/IP trong 7 ngày
- 🛡️ Chống spam từ nhiều tài khoản

---

## 📂 CẤU TRÚC FILE LƯU TRỮ

```
storage/app/public/
├── id-cards/
│   ├── {user_id}_{timestamp}_front.jpg
│   └── {user_id}_{timestamp}_back.jpg
└── business-licenses/
    └── {user_id}_{timestamp}_license.pdf
```

**Lưu ý:**
- File được đổi tên tự động để tránh trùng
- Quyền: 0755 (readable + writable)

---

## 🔗 ROUTES TỔNG HỢP

### User Routes:
```php
GET  /role-request/create     // Form tạo yêu cầu
POST /role-request/store      // Xử lý gửi yêu cầu  
GET  /my-requests             // Xem yêu cầu của tôi
```

### Admin Routes:
```php
GET  /admin/role-requests              // Danh sách tất cả
GET  /admin/role-requests/{id}         // Chi tiết 1 yêu cầu
POST /admin/role-requests/{id}/approve // Phê duyệt
POST /admin/role-requests/{id}/reject  // Từ chối
```

---

## 🐛 XỬ LÝ LỖI THƯỜNG GẶP

### ❌ "Tài khoản phải tồn tại ít nhất 3 ngày"
**Nguyên nhân:** Tài khoản mới tạo  
**Giải pháp:** Đợi 3 ngày hoặc admin sửa created_at

### ❌ "Bạn đã có yêu cầu đang chờ xử lý"
**Nguyên nhân:** Có request pending  
**Giải pháp:** Đợi admin xử lý xong

### ❌ "Vui lòng đợi 7 ngày kể từ lần yêu cầu trước"
**Nguyên nhân:** Cooldown chưa hết  
**Giải pháp:** Đợi đủ 7 ngày

### ❌ "Tài khoản đã bị từ chối quá nhiều lần"
**Nguyên nhân:** Bị reject ≥ 3 lần  
**Giải pháp:** Liên hệ support@interior.com

### ❌ "File upload quá lớn"
**Nguyên nhân:** File > 2MB (CCCD) hoặc > 5MB (License)  
**Giải pháp:** Nén ảnh hoặc chuyển sang định dạng JPG

### ❌ "Lý do phải có ít nhất 50 ký tự"
**Nguyên nhân:** Lý do quá ngắn  
**Giải pháp:** Viết chi tiết hơn về mục đích, kinh nghiệm

---

## 📊 DATABASE SCHEMA

### Bảng `role_requests`:
```sql
- id (PK)
- user_id (FK → users.id)
- requested_role ENUM('seller','partner','affiliate')
- reason TEXT
- phone VARCHAR(20)
- id_card_front_path VARCHAR(255)
- id_card_back_path VARCHAR(255)
- business_name VARCHAR(255) [nullable]
- tax_code VARCHAR(50) [nullable]
- business_license_path VARCHAR(255) [nullable]
- status ENUM('pending','approved','rejected')
- admin_note TEXT [nullable]
- reviewed_by INT [nullable, FK → users.id]
- reviewed_at TIMESTAMP [nullable]
- ip_address VARCHAR(45)
- created_at TIMESTAMP
- updated_at TIMESTAMP
```

### Bảng `users` (thêm mới):
```sql
- last_role_request_at TIMESTAMP [nullable]
- rejected_requests_count INT DEFAULT 0
- role ENUM('customer','admin','seller','partner','affiliate')
```

---

## 🧪 TESTING

### Test Script có sẵn:

1. **final-system-test.php** - Test toàn bộ hệ thống
```bash
php final-system-test.php
```

2. **test-role-request-system.php** - Test chi tiết từng component
```bash
php test-role-request-system.php
```

3. **create-test-request.php** - Tạo request test
```bash
php create-test-request.php
```

4. **test-admin-operations.php** - Test approve/reject
```bash
php test-admin-operations.php
```

---

## 📞 HỖ TRỢ

**Email:** support@interior.com  
**Hotline:** 1900-xxxx

---

## 📝 CHANGELOG

**Version 1.0.0** (2025-11-05)
- ✅ Release đầu tiên
- ✅ 3 vai trò: Seller, Partner, Affiliate
- ✅ 5 lớp anti-spam
- ✅ Upload CCCD + Business License
- ✅ Admin approve/reject
- ✅ Ban system sau 3 rejections
- ✅ IP tracking

---

**🎉 HỆ THỐNG SẴN SÀNG SỬ DỤNG!**
