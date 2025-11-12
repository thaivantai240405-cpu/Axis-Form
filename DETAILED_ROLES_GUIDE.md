# 🎯 HỆ THỐNG PHÂN QUYỀN CHI TIẾT

**Ngày tạo:** November 5, 2025  
**Phiên bản:** 2.0 - Multi-level Access Control

---

## 📋 CẤU TRÚC PHÂN QUYỀN

```
┌─────────────────────────────────────────┐
│            🔐 ADMIN (Level 1)           │
│              Toàn quyền                 │
└─────────────────┬───────────────────────┘
                  │
        ┌─────────┴─────────┐
        │                   │
┌───────▼──────────┐  ┌────▼─────────────┐
│  🎯 MANAGER      │  │  👔 STAFF         │
│  (Level 2)       │  │  (Level 3)        │
│  Quản lý kho     │  │  Nhân viên        │
└──────────────────┘  └───────────────────┘
```

---

## 🎭 5 VAI TRÒ TRONG HỆ THỐNG

### 1. 👥 **Customer** (Khách hàng)
**Mặc định khi đăng ký**

**Quyền:**
- ✅ Mua hàng
- ✅ Xem đơn hàng của mình
- ✅ Review, đánh giá sản phẩm
- ✅ Wishlist (yêu thích)

**Không được:**
- ❌ Truy cập admin panel
- ❌ Xem đơn hàng của người khác

---

### 2. 💼 **Affiliate** (Cộng tác viên)
**Đăng ký qua role request**

**Quyền:**
- ✅ Tất cả quyền của Customer
- ✅ Nhận link affiliate riêng
- ✅ Kiếm hoa hồng 5-10%
- ✅ Xem dashboard thống kê riêng
- ✅ Rút tiền hàng tháng

**Không được:**
- ❌ Truy cập admin panel
- ❌ Xem thông tin affiliate khác

---

### 3. 👔 **Staff** (Nhân viên bán hàng)
**Admin/Manager tạo**

**Quyền:**
- ✅ Xem danh sách đơn hàng (tất cả)
- ✅ Cập nhật trạng thái đơn hàng
- ✅ Xem chi tiết đơn hàng
- ✅ Xem danh sách sản phẩm
- ✅ Tìm kiếm khách hàng

**Không được:**
- ❌ Thêm/sửa/xóa sản phẩm
- ❌ Xem báo cáo tài chính
- ❌ Quản lý users
- ❌ Duyệt role requests

**Phù hợp với:**
- Nhân viên bán hàng
- Nhân viên chăm sóc khách hàng
- Shipper (xem đơn cần giao)

---

### 4. 🎯 **Manager** (Quản lý)
**Admin tạo**

**Quyền:**
- ✅ Tất cả quyền của Staff
- ✅ Quản lý sản phẩm (CRUD)
- ✅ Quản lý kho hàng
- ✅ Xem báo cáo doanh thu
- ✅ Xem báo cáo tồn kho
- ✅ Quản lý danh mục sản phẩm

**Không được:**
- ❌ Duyệt role requests
- ❌ Quản lý users/admins
- ❌ Tạo admin mới
- ❌ Cấu hình hệ thống

**Phù hợp với:**
- Quản lý cửa hàng
- Quản lý kho
- Trưởng phòng kinh doanh

---

### 5. 🔐 **Admin** (Quản trị viên)
**Cấp cao nhất**

**Quyền:**
- ✅ Tất cả quyền của Manager
- ✅ Duyệt/từ chối role requests
- ✅ Quản lý tất cả users
- ✅ Tạo Admin/Manager/Staff mới
- ✅ Xóa/khóa tài khoản
- ✅ Xem báo cáo tài chính chi tiết
- ✅ Cấu hình hệ thống

**Phù hợp với:**
- Chủ cửa hàng
- Giám đốc
- IT Manager

---

## 🔧 CÀI ĐẶT

### Bước 1: Chạy Migration

```bash
php artisan migrate
```

Sẽ thêm `manager` và `staff` vào ENUM role.

### Bước 2: Tạo Tài Khoản Test

#### Tạo Admin:
```bash
php create-admin-auto.php
# Email: admin@store.com
# Password: admin123
```

#### Tạo Manager:
```bash
php create-manager.php
# Email: manager@store.com
# Password: manager123
```

#### Tạo Staff:
```bash
php create-staff.php
# Email: staff@store.com
# Password: staff123
```

### Bước 3: Kiểm Tra

```bash
php list-all-roles.php
```

Sẽ hiển thị tất cả users theo từng role.

---

## 📁 FILES ĐÃ TẠO

### 1. Migrations:
- ✅ `2025_11_05_014500_add_manager_staff_roles.php`

### 2. Middleware:
- ✅ `app/Http/Middleware/IsAdmin.php`
- ✅ `app/Http/Middleware/IsManager.php`
- ✅ `app/Http/Middleware/IsStaff.php`

### 3. Scripts:
- ✅ `create-manager.php`
- ✅ `create-staff.php`
- ✅ `list-all-roles.php`
- ✅ `setup-roles.bat` (Windows)

### 4. Model Updates:
- ✅ `User.php` - Added helper methods

### 5. Config:
- ✅ `bootstrap/app.php` - Registered middleware

---

## 🚀 SỬ DỤNG MIDDLEWARE

### Trong Routes (web.php):

```php
// Chỉ Admin
Route::middleware(['auth', 'admin'])->group(function() {
    Route::get('/admin/users', [UserController::class, 'index']);
    Route::post('/admin/role-requests/{id}/approve', ...);
});

// Admin hoặc Manager
Route::middleware(['auth', 'manager'])->group(function() {
    Route::resource('/admin/products', ProductController::class);
    Route::get('/admin/reports/revenue', ...);
});

// Admin, Manager, hoặc Staff
Route::middleware(['auth', 'staff'])->group(function() {
    Route::get('/admin/orders', [OrderController::class, 'index']);
    Route::patch('/admin/orders/{id}/status', ...);
});
```

### Trong Blade Views:

```blade
@if(auth()->user()->isAdmin())
    <a href="/admin/users">Quản lý Users</a>
@endif

@if(auth()->user()->hasManagementAccess())
    <a href="/admin/products">Quản lý Sản phẩm</a>
@endif

@if(auth()->user()->hasStaffAccess())
    <a href="/admin/orders">Xem Đơn hàng</a>
@endif
```

### Trong Controller:

```php
public function index()
{
    // Chỉ admin mới xem được tất cả users
    if (!auth()->user()->isAdmin()) {
        abort(403, 'Không có quyền');
    }
    
    // ...
}

public function updateStatus(Request $request, $id)
{
    // Staff, Manager, Admin đều update được
    if (!auth()->user()->hasStaffAccess()) {
        abort(403, 'Không có quyền');
    }
    
    // ...
}
```

---

## 📊 MA TRẬN QUYỀN CHI TIẾT

| Chức năng | Customer | Affiliate | Staff | Manager | Admin |
|-----------|----------|-----------|-------|---------|-------|
| **KHÁCH HÀNG** |
| Mua hàng | ✅ | ✅ | ✅ | ✅ | ✅ |
| Xem đơn của mình | ✅ | ✅ | ✅ | ✅ | ✅ |
| Review sản phẩm | ✅ | ✅ | ✅ | ✅ | ✅ |
| Wishlist | ✅ | ✅ | ✅ | ✅ | ✅ |
| **AFFILIATE** |
| Link affiliate | ❌ | ✅ | ❌ | ❌ | ✅ |
| Nhận hoa hồng | ❌ | ✅ | ❌ | ❌ | ✅ |
| Xem stats riêng | ❌ | ✅ | ❌ | ❌ | ✅ |
| **ĐƠN HÀNG** |
| Xem tất cả đơn | ❌ | ❌ | ✅ | ✅ | ✅ |
| Update trạng thái | ❌ | ❌ | ✅ | ✅ | ✅ |
| Hủy đơn hàng | ❌ | ❌ | ❌ | ✅ | ✅ |
| **SẢN PHẨM** |
| Xem products | ✅ | ✅ | ✅ | ✅ | ✅ |
| Thêm product | ❌ | ❌ | ❌ | ✅ | ✅ |
| Sửa product | ❌ | ❌ | ❌ | ✅ | ✅ |
| Xóa product | ❌ | ❌ | ❌ | ✅ | ✅ |
| **BÁO CÁO** |
| Xem doanh thu | ❌ | ❌ | ❌ | ✅ | ✅ |
| Xem tồn kho | ❌ | ❌ | ❌ | ✅ | ✅ |
| Export data | ❌ | ❌ | ❌ | ✅ | ✅ |
| **QUẢN TRỊ** |
| Duyệt role request | ❌ | ❌ | ❌ | ❌ | ✅ |
| Quản lý users | ❌ | ❌ | ❌ | ❌ | ✅ |
| Tạo admin mới | ❌ | ❌ | ❌ | ❌ | ✅ |
| Cấu hình hệ thống | ❌ | ❌ | ❌ | ❌ | ✅ |

---

## 🎯 USE CASES THỰC TẾ

### Scenario 1: Mở cửa hàng mới
```
1 Admin (chủ shop)
1 Manager (quản lý kho)
2 Staff (nhân viên bán hàng)
```

### Scenario 2: Cửa hàng nhỏ (1-2 người)
```
1 Admin (chủ + làm mọi việc)
Hoặc:
1 Admin + 1 Manager
```

### Scenario 3: Chuỗi cửa hàng
```
1 Admin (CEO)
3 Manager (mỗi chi nhánh 1)
10 Staff (phân bổ các chi nhánh)
```

---

## 🔐 BẢO MẬT

### Best Practices:

1. **Không share Admin account**
   - Mỗi người 1 account riêng
   - Track được ai làm gì

2. **Principle of Least Privilege**
   - Cho đúng quyền cần thiết
   - Staff chỉ làm việc của Staff

3. **Regular Audit**
   - Định kỳ review danh sách admins
   - Xóa account không dùng

4. **2FA cho Admin/Manager**
   - Thêm layer bảo mật
   - SMS/Email OTP

---

## 📝 QUẢN LÝ HÀNG NGÀY

### Thêm nhân viên mới:
```bash
# Tạo Staff
php create-staff.php
# (Sửa email/tên trong file)
```

### Thăng chức:
```bash
php artisan tinker
>>> User::find(5)->update(['role' => 'manager']);
```

### Giáng chức:
```bash
php artisan tinker
>>> User::find(3)->update(['role' => 'staff']);
```

### Xem danh sách:
```bash
php list-all-roles.php
```

---

## ✅ HOÀN THÀNH!

**Hệ thống đã có đầy đủ 5 cấp quyền:**
1. ✅ Customer
2. ✅ Affiliate
3. ✅ Staff (MỚI)
4. ✅ Manager (MỚI)
5. ✅ Admin

**Chạy lệnh để cài đặt:**
```bash
setup-roles.bat
```

Hoặc thủ công:
```bash
php artisan migrate
php create-manager.php
php create-staff.php
php list-all-roles.php
```

🎉 **Hệ thống phân quyền chi tiết đã sẵn sàng!**
