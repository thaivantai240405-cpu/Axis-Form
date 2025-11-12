# 🎨 Filament Admin Panel Setup Guide

## 📦 Installation Steps

### 1. Install Filament
```bash
composer require filament/filament:"^3.2" -W
```

### 2. Install Filament Panel
```bash
php artisan filament:install --panels
```

### 3. Create Admin User
```bash
php artisan make:filament-user
```
- Name: Admin
- Email: admin@example.com
- Password: (your choice)

### 4. Access Admin Panel
```
http://127.0.0.1:8000/admin
```

---

## 🛠️ Create Resources (Auto CRUD)

### Product Resource
```bash
php artisan make:filament-resource Product --generate
```

### Order Resource
```bash
php artisan make:filament-resource Order --generate
```

### Review Resource
```bash
php artisan make:filament-resource Review --generate
```

### User Resource
```bash
php artisan make:filament-resource User --generate
```

---

## 🎯 Features You'll Get

✅ **Dashboard**: Thống kê doanh thu, đơn hàng, sản phẩm  
✅ **CRUD**: Tạo/Sửa/Xóa Products, Orders, Users, Reviews  
✅ **Table Filters**: Lọc theo ngày, trạng thái, giá...  
✅ **Search**: Tìm kiếm nhanh  
✅ **Bulk Actions**: Xóa nhiều records cùng lúc  
✅ **File Upload**: Upload ảnh qua Cloudinary  
✅ **Responsive**: Hoạt động tốt trên mobile  
✅ **Dark Mode**: Chế độ tối  

---

## 🔐 Role-Based Access

Default: Chỉ user có `role = 'admin'` mới vào được `/admin`

Customize trong: `app/Providers/Filament/AdminPanelProvider.php`

---

## 📚 Documentation

- Official: https://filamentphp.com/docs
- Demo: https://demo.filamentphp.com/admin
- GitHub: https://github.com/filamentphp/filament

---

## 🎨 Customization

### Change Logo
```php
// AdminPanelProvider.php
->brandLogo(asset('img/logo.png'))
```

### Change Colors
```php
->colors([
    'primary' => Color::Amber,
])
```

### Add Navigation Groups
```php
->navigationGroups([
    'Shop',
    'Customers',
    'Settings',
])
```

---

## 🚀 Next Steps After Setup

1. ✅ Create admin user
2. ✅ Login to `/admin`
3. ✅ Generate resources for Product, Order, User, Review
4. ✅ Customize dashboard widgets
5. ✅ Add charts and statistics
6. ✅ Configure Cloudinary upload

---

## ⚠️ Common Issues

### Issue: "Class 'Filament\Panel' not found"
**Fix:** Run `composer dump-autoload`

### Issue: "Route [filament.admin.auth.login] not defined"
**Fix:** Run `php artisan filament:install --panels`

### Issue: Can't access /admin
**Fix:** Make sure user has `role = 'admin'` in database

---

## 🎉 Ready to Use!

After installation, you'll have:
- **Admin Panel**: http://127.0.0.1:8000/admin
- **Login Page**: Auto-generated with validation
- **Dashboard**: Modern UI with statistics
- **Resources**: Full CRUD for all models

Happy coding! 🚀
