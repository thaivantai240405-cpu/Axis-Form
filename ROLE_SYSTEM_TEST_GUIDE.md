# 📋 HƯỚNG DẪN TEST HỆ THỐNG PHÂN QUYỀN

## 🔐 TÀI KHOẢN TEST

### 1. ADMIN (Quản trị viên cao nhất)
- **Email:** admin@interior.com
- **Password:** admin123
- **Quyền hạn:**
  - ✅ Admin Dashboard
  - ✅ Quản lý đơn hàng (xem, sửa, xóa tất cả)
  - ✅ Quản lý sản phẩm (CRUD đầy đủ)
  - ✅ Quản lý nhân viên (tạo, sửa, xóa staff/manager)
  - ✅ Quản lý tồn kho
  - ✅ Quản lý reviews
  - ✅ Quản lý mã giảm giá
- **Badge:** 🔴 ADMIN (màu đỏ)

### 2. MANAGER (Quản lý)
- **Email:** longgay@gmail.com
- **Password:** (mật khẩu hiện tại của bạn)
- **Quyền hạn:**
  - ✅ Tài khoản của tôi
  - ✅ Quản lý đơn hàng
  - ✅ Quản lý sản phẩm
  - ✅ Quản lý tồn kho
  - ✅ Danh sách yêu thích
  - ❌ KHÔNG có: Admin Dashboard, Quản lý nhân viên
- **Badge:** 🟣 MANAGER (màu tím)

### 3. STAFF (Nhân viên)
- **Email:** staff@interior.com
- **Password:** staff123
- **Quyền hạn:**
  - ✅ Tài khoản của tôi
  - ✅ Quản lý đơn hàng (xem, cập nhật trạng thái)
  - ✅ Danh sách yêu thích
  - ❌ KHÔNG có: Quản lý sản phẩm, Quản lý tồn kho, Quản lý nhân viên
- **Badge:** 🔵 STAFF (màu xanh dương)

### 4. CUSTOMER (Khách hàng)
- **Email:** (bất kỳ customer nào)
- **Password:** (password của customer)
- **Quyền hạn:**
  - ✅ Tài khoản của tôi
  - ✅ Đơn hàng của tôi (chỉ xem đơn của mình)
  - ✅ Nâng cấp tài khoản (role request)
  - ✅ Yêu cầu của tôi
  - ✅ Danh sách yêu thích
- **Badge:** Không có

---

## 🧪 CÁCH TEST

### Bước 1: Test Badge Hiển Thị
1. Login với từng loại tài khoản
2. Click vào **avatar** góc phải
3. Kiểm tra:
   - Admin → Thấy badge đỏ "ADMIN"
   - Manager → Thấy badge tím "MANAGER"
   - Staff → Thấy badge xanh "STAFF"
   - Customer → Không có badge

### Bước 2: Test Menu Dropdown
**ADMIN thấy:**
```
- Admin Dashboard
- Quản lý đơn hàng
- Quản lý sản phẩm
- Quản lý nhân viên
- Danh sách yêu thích
- Đăng xuất
```

**MANAGER thấy:**
```
- Tài khoản của tôi
- Quản lý đơn hàng
- Quản lý sản phẩm
- Quản lý tồn kho
- Danh sách yêu thích
- Đăng xuất
```

**STAFF thấy:**
```
- Tài khoản của tôi
- Quản lý đơn hàng
- Danh sách yêu thích
- Đăng xuất
```

**CUSTOMER thấy:**
```
- Tài khoản của tôi
- Đơn hàng của tôi
- Nâng cấp tài khoản
- Yêu cầu của tôi
- Danh sách yêu thích
- Đăng xuất
```

### Bước 3: Test Redirect khi Login
- **Admin login** → Redirect về: `/admin`
- **Manager login** → Redirect về: `/` (homepage)
- **Staff login** → Redirect về: `/` (homepage)
- **Customer login** → Redirect về: `/` (homepage)

### Bước 4: Test Truy Cập Pages
**Manager test:**
1. Truy cập: `http://127.0.0.1:8000/admin/orders` → ✅ Vào được
2. Truy cập: `http://127.0.0.1:8000/admin/products` → ✅ Vào được
3. Truy cập: `http://127.0.0.1:8000/admin/inventory` → ✅ Vào được
4. Truy cập: `http://127.0.0.1:8000/admin/staff` → ❌ Bị chặn (chỉ admin)

**Staff test:**
1. Truy cập: `http://127.0.0.1:8000/admin/orders` → ✅ Vào được
2. Truy cập: `http://127.0.0.1:8000/admin/products` → ❌ Bị chặn
3. Truy cập: `http://127.0.0.1:8000/admin/staff` → ❌ Bị chặn

---

## 📊 BẢNG SO SÁNH QUYỀN HẠN

| Chức năng | Admin | Manager | Staff | Customer |
|-----------|-------|---------|-------|----------|
| Admin Dashboard | ✅ | ❌ | ❌ | ❌ |
| Quản lý đơn hàng | ✅ | ✅ | ✅ | ❌ |
| Quản lý sản phẩm | ✅ | ✅ | ❌ | ❌ |
| Quản lý tồn kho | ✅ | ✅ | ❌ | ❌ |
| Quản lý nhân viên | ✅ | ❌ | ❌ | ❌ |
| Quản lý reviews | ✅ | ❌ | ❌ | ❌ |
| Xem đơn hàng của mình | ✅ | ✅ | ✅ | ✅ |
| Nâng cấp tài khoản | ❌ | ❌ | ❌ | ✅ |
| Danh sách yêu thích | ✅ | ✅ | ✅ | ✅ |

---

## 🎨 MÀU SẮC BADGE

- 🔴 **ADMIN** - #ff5722 (màu đỏ cam)
- 🟣 **MANAGER** - #9c27b0 (màu tím)
- 🔵 **STAFF** - #2196f3 (màu xanh dương)
- 🟠 **AFFILIATE** - #ff9800 (màu cam)

---

## 🚀 CÁCH TEST NHANH

### Test Manager (longgay@gmail.com):
1. Logout nếu đang login
2. Login: longgay@gmail.com + password của bạn
3. Click avatar → Phải thấy badge tím "MANAGER"
4. Thấy menu: Tài khoản, Quản lý đơn hàng, Quản lý sản phẩm, Quản lý tồn kho
5. Click "Quản lý đơn hàng" → Vào được trang `/admin/orders`

### Test Staff (staff@interior.com):
1. Logout
2. Login: staff@interior.com / staff123
3. Click avatar → Phải thấy badge xanh "STAFF"
4. Thấy menu: Tài khoản, Quản lý đơn hàng (chỉ 2 menu)
5. Click "Quản lý đơn hàng" → Vào được trang `/admin/orders`
6. KHÔNG thấy menu "Quản lý sản phẩm" hoặc "Quản lý tồn kho"

### Test Admin (admin@interior.com):
1. Logout
2. Login: admin@interior.com / admin123
3. Click avatar → Phải thấy badge đỏ "ADMIN"
4. Thấy đầy đủ menu admin
5. Redirect về `/admin` sau khi login

---

## ✅ CHECKLIST

- [ ] Badge hiển thị đúng màu cho từng role
- [ ] Manager thấy menu: Quản lý đơn hàng, sản phẩm, tồn kho
- [ ] Staff chỉ thấy: Quản lý đơn hàng
- [ ] Customer thấy: Nâng cấp tài khoản, Yêu cầu của tôi
- [ ] Admin thấy đầy đủ menu và có Admin Dashboard
- [ ] Redirect đúng sau khi login
- [ ] Manager/Staff có thể truy cập các trang được phép
- [ ] Manager/Staff KHÔNG thể truy cập Admin Dashboard hoặc Quản lý nhân viên

---

**Ghi chú:** Nếu thấy lỗi hoặc menu không đúng, hãy:
1. Hard refresh: Ctrl + Shift + R
2. Clear cache: `php artisan view:clear`
3. Logout và login lại
