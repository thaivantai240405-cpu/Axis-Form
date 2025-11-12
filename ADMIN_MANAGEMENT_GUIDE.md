# 👔 HỆ THỐNG PHÂN QUYỀN CHO QUẢN LÝ

## 🎯 Các Vai Trò Quản Lý (Recommendation)

### 1. **Super Admin** (Chủ cửa hàng)
- ✅ Full quyền toàn hệ thống
- ✅ Tạo/xóa Admin khác
- ✅ Quản lý cấu hình hệ thống
- ✅ Xem tất cả báo cáo tài chính

### 2. **Admin** (Quản lý cấp cao)
- ✅ Quản lý sản phẩm (CRUD)
- ✅ Xử lý đơn hàng
- ✅ Duyệt role requests
- ✅ Quản lý users
- ✅ Xem báo cáo doanh thu
- ❌ Không tạo Admin khác

### 3. **Manager** (Quản lý kho/bán hàng) - NEW
- ✅ Quản lý sản phẩm (CRUD)
- ✅ Xử lý đơn hàng
- ✅ Xem báo cáo
- ❌ Không duyệt role requests
- ❌ Không quản lý users

### 4. **Staff** (Nhân viên) - NEW
- ✅ Xem sản phẩm
- ✅ Xử lý đơn hàng (update status)
- ❌ Không thêm/xóa sản phẩm
- ❌ Không xem báo cáo tài chính

---

## 🔧 Implementation Plan

### Bước 1: Update Database

```sql
-- Thêm roles mới vào enum
ALTER TABLE users 
MODIFY COLUMN role ENUM(
    'customer', 
    'admin', 
    'manager',  -- NEW
    'staff',    -- NEW
    'affiliate'
) NOT NULL DEFAULT 'customer';
```

### Bước 2: Create Migration

```bash
php artisan make:migration add_manager_staff_roles_to_users_table
```

### Bước 3: Update Middleware

Tạo middleware kiểm tra quyền:
- `IsAdmin` - chỉ admin
- `IsManager` - admin hoặc manager
- `IsStaff` - admin, manager, hoặc staff

### Bước 4: Update Routes

```php
// Admin only
Route::middleware(['auth', 'admin'])->group(function() {
    Route::get('/admin/users', ...);
    Route::post('/admin/role-requests/{id}/approve', ...);
});

// Manager và Admin
Route::middleware(['auth', 'manager'])->group(function() {
    Route::resource('/admin/products', ...);
    Route::get('/admin/orders', ...);
});

// Staff, Manager và Admin
Route::middleware(['auth', 'staff'])->group(function() {
    Route::patch('/admin/orders/{id}/status', ...);
});
```

---

## 🚀 Quick Setup - Thêm Manager/Staff

### Option A: Via Script (Nhanh)

```php
// create-manager.php
$manager = User::create([
    'full_name' => 'Nguyễn Văn A',
    'email' => 'manager@store.com',
    'password' => bcrypt('password'),
    'phone_number' => '0912345678',
    'role' => 'manager',
    'is_verified' => true,
]);
```

### Option B: Via Admin Panel (Sau khi có UI)

1. Admin vào trang "Quản lý nhân viên"
2. Click "Thêm nhân viên"
3. Chọn role: Manager/Staff
4. Gửi email mời

---

## 📊 Permission Matrix

| Chức năng | Customer | Affiliate | Staff | Manager | Admin |
|-----------|----------|-----------|-------|---------|-------|
| Mua hàng | ✅ | ✅ | ✅ | ✅ | ✅ |
| Link affiliate | ❌ | ✅ | ❌ | ❌ | ✅ |
| Xem đơn hàng (all) | ❌ | ❌ | ✅ | ✅ | ✅ |
| Cập nhật trạng thái | ❌ | ❌ | ✅ | ✅ | ✅ |
| Thêm/sửa sản phẩm | ❌ | ❌ | ❌ | ✅ | ✅ |
| Xóa sản phẩm | ❌ | ❌ | ❌ | ✅ | ✅ |
| Duyệt role request | ❌ | ❌ | ❌ | ❌ | ✅ |
| Quản lý users | ❌ | ❌ | ❌ | ❌ | ✅ |
| Xem báo cáo tài chính | ❌ | ❌ | ❌ | ✅ | ✅ |
| Tạo Admin khác | ❌ | ❌ | ❌ | ❌ | ✅ |

---

## 💡 Use Cases

### Scenario 1: Thuê Nhân Viên Bán Hàng
```
Tạo account: role = 'staff'
Quyền: Xem đơn, update trạng thái
Không thể: Thêm sản phẩm, xem doanh thu
```

### Scenario 2: Đối Tác Quản Lý Kho
```
Tạo account: role = 'manager'
Quyền: Quản lý sản phẩm, đơn hàng, xem báo cáo
Không thể: Duyệt role request, tạo admin
```

### Scenario 3: Giao Toàn Bộ Cho Người Khác
```
Upgrade account: role = 'admin'
Hoặc: Tạo admin mới, rồi tự downgrade về customer
```

---

## 🔐 Security Best Practices

1. **Không share Super Admin**
   - Chỉ 1 người giữ Super Admin
   - Người khác dùng Admin/Manager

2. **Log Mọi Hành Động Admin**
   - Track ai sửa gì, khi nào
   - Dùng package: `spatie/laravel-activitylog`

3. **2FA cho Admin**
   - Bắt buộc xác thực 2 lớp
   - SMS/Email OTP

4. **IP Whitelist**
   - Admin chỉ login từ IP cố định
   - Hoặc VPN công ty

---

## ⚡ Quick Commands

### Tạo Admin mới:
```bash
php create-admin.php
```

### Nâng cấp user lên Admin:
```bash
php upgrade-to-admin.php
```

### Xuống cấp Admin về Customer:
```bash
php artisan tinker
>>> User::find(1)->update(['role' => 'customer']);
```

### List tất cả Admins:
```bash
php artisan tinker
>>> User::where('role', 'admin')->get(['id', 'full_name', 'email']);
```

---

## 🎯 Recommendation Cho Bạn

**Hiện tại (1 cửa hàng nhỏ):**
```
✅ Customer (khách hàng)
✅ Affiliate (cộng tác viên) 
✅ Admin (bạn + 1-2 người tin cậy)
❌ Manager/Staff - Chưa cần
```

**Khi mở rộng:**
```
✅ Customer
✅ Affiliate
✅ Staff (nhân viên bán hàng) - 3-5 người
✅ Manager (quản lý kho) - 1-2 người
✅ Admin (bạn)
```

---

**🎉 Dùng script `create-admin.php` để tạo admin mới ngay!**
