# Tóm tắt Tích hợp Layout Mới

## ✅ Đã hoàn thành

### 1. Layout chính với Sidebar
**File**: `resources/views/layouts/main.blade.php`

**Đặc điểm**:
- Sidebar bên trái (fixed) - Màu xanh đậm `#2d3e50`
- Header trên cùng (sticky) - Trắng
- Content scrollable
- Responsive mobile

**Màu sắc**:
- Sidebar: `#2d3e50` (xanh đậm)
- Logo background: `#1e2a38`
- Active menu: `#3d5a80` với border `#5dade2`
- Hover: `rgba(255,255,255,0.05)`

### 2. Trang chủ mới
**File**: `resources/views/home.blade.php`

**Sections**:
1. **Hero Banner Slider**
   - Auto slide 10 giây
   - Prev/Next buttons
   - Dots indicator
   - 3 slides với overlay text

2. **Sản phẩm bán chạy**
   - Horizontal scroll
   - Product cards giống 100% trang sản phẩm
   - Prev/Next navigation

3. **Khám phá theo phòng**
   - Grid 4 cột
   - Hover overlay
   - Link đến products filtered

4. **Gợi ý cho bạn**
   - Grid layout
   - Product cards đầy đủ tính năng

### 3. Product Cards - Giống 100% trang sản phẩm
**File CSS**: `public/css/home-products.css`

**Tính năng**:
- ✅ Product badges (sale, new)
- ✅ Wishlist button (heart icon)
- ✅ Quick view button
- ✅ Product specs (loại, kích thước)
- ✅ Rating stars (5 sao)
- ✅ Price display (giá hiện tại + giá cũ)
- ✅ Brand & stock status
- ✅ 2 action buttons:
  - "Thêm vào giỏ" (border button)
  - "Mua ngay" (red button `#ff0000`)

**Màu sắc chính**:
- Sale badge: `#ee4d2d` (đỏ Shopee)
- New badge: `#27ae60` (xanh lá)
- Rating stars: `#ffa41c` (vàng)
- In stock: `#27ae60`
- Out of stock: `#e74c3c`

**Kích thước**:
- Card width: `220px` (scroll) / auto-fill (grid)
- Image: Square (padding-top: 100%)
- Gap: `16px`
- Border radius: `8px`
- Shadow: `0 1px 4px rgba(0,0,0,0.08)`

### 4. Layout cho trang Products
**File**: `resources/views/layouts/products.blade.php`

**Mục đích**: Wrapper layout để trang products có thể dùng sidebar mới

## 📁 Cấu trúc Files

```
resources/views/
├── layouts/
│   ├── main.blade.php          # Layout chính (sidebar + header)
│   ├── products.blade.php      # Layout cho products
│   └── app.blade.php           # Layout cũ (giữ nguyên)
├── home.blade.php              # Trang chủ mới
├── about.blade.php             # Giới thiệu
├── design.blade.php            # Thiết kế thi công
└── products/
    └── index.blade.php         # Trang sản phẩm (giữ nguyên)

public/css/
├── main-layout.css             # CSS cho sidebar + header
├── home-products.css           # CSS cho product cards (giống trang sản phẩm)
└── products-list.css           # CSS trang sản phẩm gốc

public/img/
├── banner1.jpg                 # Banner slider
├── banner2.jpg
├── banner3.jpg
└── rooms/
    ├── living-room.jpg
    ├── bedroom.jpg
    ├── dining.jpg
    └── office.jpg
```

## 🎨 Design System

### Colors
```css
/* Primary */
--sidebar-bg: #2d3e50;
--sidebar-logo-bg: #1e2a38;
--sidebar-active: #3d5a80;
--sidebar-border: #5dade2;

/* Product Cards */
--sale-red: #ee4d2d;
--success-green: #27ae60;
--rating-yellow: #ffa41c;
--buy-now-red: #ff0000;

/* Neutral */
--bg-light: #f5f5f5;
--bg-white: #ffffff;
--text-dark: #333;
--text-gray: #666;
--border-gray: #e0e0e0;
```

### Spacing
```css
/* Sections */
--section-margin: 60px;
--section-header-margin: 24px;

/* Cards */
--card-padding: 12px;
--card-gap: 16px;
--card-border-radius: 8px;

/* Grid */
--grid-gap: 16px;
```

### Typography
```css
/* Headings */
--section-title: 24px / 700 / uppercase;
--product-name: 14px / 600;

/* Body */
--spec-text: 11px;
--price-text: 18px / 600;
--meta-text: 12px;
```

## 🔄 Routes

```php
Route::get('/', ...)->name('home');              // Trang chủ mới
Route::get('/about', ...)->name('about');        // Giới thiệu
Route::get('/design', ...)->name('design');      // Thiết kế
Route::get('/products', ...)->name('products.index'); // Sản phẩm (cũ)
```

## 📱 Responsive

### Desktop (> 768px)
- Sidebar: 260px fixed
- Content: calc(100% - 260px)
- Product cards: 220px

### Mobile (≤ 768px)
- Sidebar: Hidden, toggle với button
- Content: 100% width
- Product cards: 180px
- Mobile overlay khi mở sidebar

## 🚀 Cách sử dụng

### Tạo trang mới với layout sidebar
```php
@extends('layouts.main')

@section('title', 'Tiêu đề')

@section('content')
    <!-- Nội dung -->
@endsection

@push('styles')
    <!-- CSS riêng -->
@endpush

@push('scripts')
    <!-- JS riêng -->
@endpush
```

### Sử dụng Product Cards
```html
<div class="products-scroll" id="section-id">
    <div class="product-card">
        <!-- Copy structure từ home.blade.php -->
    </div>
</div>
```

## ⚠️ Lưu ý

1. **Layout cũ vẫn hoạt động**: `layouts/app.blade.php` không bị ảnh hưởng
2. **Trang products hiện tại**: Vẫn dùng layout cũ, chưa tích hợp sidebar mới
3. **CSS độc lập**: Mỗi layout có CSS riêng, không conflict
4. **Images**: Banner và room images đang dùng placeholder, cần thay bằng hình thật

## 🔧 Tích hợp trang Products vào layout mới

### Option 1: Tạo route mới
```php
Route::get('/products-new', function() {
    // Logic tương tự products.index
    return view('products.index-new');
})->name('products.new');
```

### Option 2: Thay thế layout hiện tại
Trong `products/index.blade.php`:
```php
// Thay vì:
<!DOCTYPE html>...

// Dùng:
@extends('layouts.products')
@section('content')
    <!-- Content hiện tại -->
@endsection
```

## 📊 Performance

- CSS được tách riêng, load theo nhu cầu
- Images dùng lazy loading
- Slider auto-stop khi không hover
- Smooth scroll cho product sections

## 🎯 Next Steps

1. ✅ Thay hình ảnh placeholder bằng hình thật
2. ✅ Kết nối dữ liệu sản phẩm từ database
3. ⏳ Tích hợp trang products vào layout mới
4. ⏳ Implement wishlist functionality
5. ⏳ Implement quick view modal
6. ⏳ Add to cart functionality
7. ⏳ Test responsive trên mobile
