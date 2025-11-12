# 📋 Cấu Trúc Admin Dashboard Layout

## 🎯 Tổng Quan

Đã thiết kế lại toàn bộ admin panel theo kiểu **Dashboard Layout** chuyên nghiệp với:
- **Sidebar bên trái** - Menu navigation cố định
- **Content bên phải** - Nơi hiển thị nội dung chức năng
- **Topbar** - Thanh navigation trên cùng với user info
- **Footer** - Thông tin copyright

## 📁 Cấu Trúc Files

### Layout Chính
- **File**: `resources/views/layouts/admin.blade.php`
- **Mục đích**: Layout wrapper cho tất cả trang admin
- **Đặc điểm**:
  - Modern, clean design với color scheme chuyên nghiệp
  - Responsive cho mobile và tablet
  - Sidebar có thể thu gọn
  - CSS inline để tối ưu performance

### Pages Đã Cập Nhật
1. ✅ **Dashboard** - `resources/views/admin/dashboard.blade.php`
2. ✅ **Staff Management** - `resources/views/admin/staff/index.blade.php`

## 🎨 Design System

### Color Palette
```css
--primary: #6366f1 (Indigo)
--primary-dark: #4f46e5
--primary-light: #818cf8
--success: #10b981 (Green)
--warning: #f59e0b (Amber)
--danger: #ef4444 (Red)
--info: #3b82f6 (Blue)

--bg-main: #f8fafc (Background)
--bg-card: #ffffff (Card)
--bg-sidebar: #1e293b (Dark Slate)
--bg-sidebar-hover: #334155

--text-primary: #0f172a
--text-secondary: #64748b
--text-sidebar: #e2e8f0
--text-sidebar-muted: #94a3b8
```

### Layout Dimensions
```css
--sidebar-width: 260px
--topbar-height: 70px
```

## 🔧 Cấu Trúc Components

### 1. Sidebar (`admin-sidebar`)
```
├── Sidebar Header
│   ├── Logo Icon
│   └── Title "Admin Panel"
│
├── Navigation Sections
│   ├── Tổng quan (Admin only)
│   │   └── Dashboard
│   │
│   ├── Bán hàng
│   │   └── Quản lý đơn hàng (với badge pending count)
│   │
│   ├── Sản phẩm
│   │   ├── Danh sách sản phẩm
│   │   ├── Quản lý tồn kho (Admin/Manager)
│   │   └── Sản phẩm đã xóa (Admin only)
│   │
│   ├── Khách hàng (Admin only)
│   │   ├── Đánh giá sản phẩm
│   │   └── Yêu cầu phân quyền (với badge count)
│   │
│   ├── Marketing (Admin only)
│   │   └── Mã giảm giá
│   │
│   ├── Nhân sự (Admin only)
│   │   └── Quản lý nhân viên
│   │
│   └── Hệ thống
│       ├── Tài khoản của tôi
│       └── Xem website
```

**Phân quyền menu:**
- **Admin**: Xem tất cả menu items
- **Manager**: Bán hàng + Sản phẩm (trừ archive) + Tồn kho
- **Staff**: Chỉ Bán hàng

### 2. Topbar (`admin-topbar`)
```
├── Left Side
│   ├── Sidebar Toggle Button (Mobile)
│   └── Page Title
│
└── Right Side
    ├── View Website Button
    ├── User Dropdown
    │   ├── Avatar
    │   ├── Name
    │   └── Role (Admin/Manager/Staff/User)
    │
    └── Logout Button
```

### 3. Main Content (`admin-content`)
```
├── Success/Error Alerts
├── Page Content (@yield('content'))
└── (No fixed footer - optional per page)
```

## 🎯 Components Có Sẵn

### Stats Cards
```blade
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">Tổng sản phẩm</div>
            <div class="stat-card-icon primary">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
        <div class="stat-card-value">150</div>
        <div class="stat-card-change up">
            <i class="bi bi-arrow-up"></i> +12%
        </div>
    </div>
</div>
```

**Icon Colors:**
- `.primary` - Indigo
- `.success` - Green
- `.warning` - Amber
- `.danger` - Red
- `.info` - Blue

### Cards
```blade
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Card Title</h2>
        <a href="#" class="btn btn-primary">Action</a>
    </div>
    <div class="card-body">
        Content here
    </div>
</div>
```

### Buttons
```blade
<button class="btn btn-primary">Primary</button>
<button class="btn btn-success">Success</button>
<button class="btn btn-warning">Warning</button>
<button class="btn btn-danger">Danger</button>
<button class="btn btn-outline">Outline</button>
```

### Alerts
```blade
<div class="alert alert-success">
    <i class="bi bi-check-circle-fill"></i>
    <div>Success message</div>
</div>

<div class="alert alert-danger">
    <i class="bi bi-exclamation-circle-fill"></i>
    <div>Error message</div>
</div>
```

### Tables
```blade
<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Column 1</th>
                <th>Column 2</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Data 1</td>
                <td>Data 2</td>
            </tr>
        </tbody>
    </table>
</div>
```

### Badges
```blade
<span class="badge badge-primary">Primary</span>
<span class="badge badge-success">Success</span>
<span class="badge badge-warning">Warning</span>
<span class="badge badge-danger">Danger</span>
<span class="badge badge-info">Info</span>
```

### Tabs
```blade
<div class="tabs">
    <a href="#" class="tab active">Tab 1</a>
    <a href="#" class="tab">Tab 2</a>
    <a href="#" class="tab">Tab 3</a>
</div>
```

### Forms
```blade
<div class="form-group">
    <label>Label</label>
    <input type="text" class="form-control" placeholder="Placeholder">
</div>

<div class="form-group">
    <label>Select</label>
    <select class="form-control">
        <option>Option 1</option>
        <option>Option 2</option>
    </select>
</div>

<div class="form-group">
    <label>Textarea</label>
    <textarea class="form-control"></textarea>
</div>
```

## 📱 Responsive Behavior

### Desktop (>1024px)
- Sidebar luôn hiển thị
- Main content có margin-left = sidebar width
- Topbar full width với user info

### Tablet/Mobile (≤1024px)
- Sidebar ẩn mặc định
- Sidebar overlay khi toggle
- Main content full width
- User info name ẩn, chỉ hiện avatar

## 🚀 Cách Sử Dụng

### Tạo Trang Admin Mới

1. **Extend layout:**
```blade
@extends('layouts.admin')
```

2. **Set page title:**
```blade
@section('title', 'Page Title')
@section('page-title', 'Page Title in Topbar')
```

3. **Add content:**
```blade
@section('content')
    <!-- Your content here -->
    
    <!-- Stats example -->
    <div class="stats-grid">
        <div class="stat-card">
            <!-- ... -->
        </div>
    </div>
    
    <!-- Card example -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Title</h2>
        </div>
        <div class="card-body">
            <!-- Content -->
        </div>
    </div>
@endsection
```

4. **Optional: Add custom styles:**
```blade
@section('styles')
<style>
    /* Custom CSS */
</style>
@endsection
```

5. **Optional: Add custom scripts:**
```blade
@section('scripts')
<script>
    // Custom JavaScript
</script>
@endsection
```

## ✨ Features

### Active Menu Detection
Menu items tự động highlight dựa trên route:
```blade
{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}
```

### Role-Based Menu
Menu tự động thay đổi theo role:
```blade
@if(Auth::user()->role === 'admin')
    <!-- Admin menu -->
@elseif(Auth::user()->role === 'manager')
    <!-- Manager menu -->
@endif
```

### Badge Notifications
Hiển thị số lượng pending items:
```blade
@php
    $pendingCount = \App\Models\Order::where('status', 'pending')->count();
@endphp
@if($pendingCount > 0)
    <span class="nav-badge">{{ $pendingCount }}</span>
@endif
```

### Mobile Sidebar Toggle
JavaScript tự động xử lý:
```javascript
// Toggle sidebar
sidebarToggle.addEventListener('click', () => {
    adminSidebar.classList.toggle('mobile-open');
});

// Close sidebar khi click outside
document.addEventListener('click', (e) => {
    if (window.innerWidth <= 1024) {
        if (!adminSidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
            adminSidebar.classList.remove('mobile-open');
        }
    }
});
```

## 🎨 Customization

### Thay Đổi Color Scheme
Edit CSS variables trong `layouts/admin.blade.php`:
```css
:root {
    --primary: #6366f1;  /* Change this */
    --sidebar-width: 260px;  /* Change sidebar width */
    /* ... */
}
```

### Thay Đổi Logo
```blade
<div class="sidebar-logo">
    <i class="bi bi-grid-3x3-gap-fill"></i>  <!-- Change icon -->
    <span class="sidebar-logo-text">Admin Panel</span>  <!-- Change text -->
</div>
```

### Thêm Menu Item Mới
```blade
<div class="nav-item">
    <a href="{{ route('your.route') }}" 
       class="nav-link {{ request()->routeIs('your.route') ? 'active' : '' }}">
        <i class="bi bi-your-icon"></i>
        <span>Menu Text</span>
    </a>
</div>
```

## 📝 Next Steps

### Trang Cần Cập Nhật
- [ ] Products List
- [ ] Products Create/Edit
- [ ] Orders List
- [ ] Orders Detail
- [ ] Inventory Management
- [ ] Reviews
- [ ] Coupons
- [ ] Role Requests

### Enhancements
- [ ] Dark mode toggle
- [ ] Notifications dropdown
- [ ] Search functionality in topbar
- [ ] User settings page
- [ ] Activity log
- [ ] Export data features

## 🔗 Dependencies

- **Bootstrap Icons**: v1.11.1
- **Google Fonts**: Inter font family
- **Laravel Blade**: Template engine
- **Pure CSS**: No external CSS framework

## 📊 Performance

- **Inline CSS**: Giảm HTTP requests
- **Lazy loading**: Images với loading="lazy"
- **Preconnect**: Cloudinary và Google Fonts
- **DNS prefetch**: Tối ưu resource loading
- **Minimal JavaScript**: Chỉ sidebar toggle logic

## 🐛 Known Issues

### Fixed
- ✅ Sidebar toggle cho mobile
- ✅ Active menu detection
- ✅ Role-based menu visibility
- ✅ Modal styling consistency

### To Fix
- ⚠️ Pagination styling cần update
- ⚠️ Form validation styling
- ⚠️ Date picker integration

## 📞 Support

Để tạo trang admin mới, chỉ cần:
1. Copy structure từ `dashboard.blade.php`
2. Extend `layouts.admin`
3. Sử dụng components có sẵn
4. Test trên mobile và desktop

---

**Last Updated**: {{ date('d/m/Y H:i') }}
**Version**: 1.0.0
**Laravel Version**: 11.x
