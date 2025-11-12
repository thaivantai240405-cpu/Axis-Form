# 🎨 Hướng dẫn Setup Cloudinary cho Laravel

## 📋 Bước 1: Đăng ký tài khoản Cloudinary

1. Truy cập: https://cloudinary.com/users/register/free
2. Đăng ký tài khoản **MIỄN PHÍ**
3. Sau khi đăng ký, vào **Dashboard** để lấy thông tin

## 🔑 Bước 2: Lấy thông tin API từ Cloudinary Dashboard

Trong Dashboard, bạn sẽ thấy:
```
Cloud name: your_cloud_name
API Key: your_api_key
API Secret: your_api_secret
```

## ⚙️ Bước 3: Cấu hình .env file

Mở file `.env` và cập nhật các dòng sau:

```env
# Cloudinary Configuration
CLOUDINARY_CLOUD_NAME=your_cloud_name_here
CLOUDINARY_API_KEY=your_api_key_here
CLOUDINARY_API_SECRET=your_api_secret_here
CLOUDINARY_URL=cloudinary://your_api_key:your_api_secret@your_cloud_name
```

**Ví dụ thực tế:**
```env
CLOUDINARY_CLOUD_NAME=dtabcdefg
CLOUDINARY_API_KEY=123456789012345
CLOUDINARY_API_SECRET=abcdefghijklmnopqrstuvwxyz123456
CLOUDINARY_URL=cloudinary://123456789012345:abcdefghijklmnopqrstuvwxyz123456@dtabcdefg
```

## 📦 Bước 4: Cài đặt Cloudinary Package (Đã hoàn thành)

```bash
composer require cloudinary-labs/cloudinary-laravel
```

## 🗄️ Bước 5: Chạy Migration

```bash
php artisan migrate
```

Migration này sẽ thêm cột `cloudinary_public_id` vào bảng:
- `products`
- `review_images`

## 🎯 Bước 6: Publish Config (Tùy chọn)

```bash
php artisan vendor:publish --provider="CloudinaryLabs\CloudinaryLaravel\CloudinaryServiceProvider" --tag="cloudinary-laravel-config"
```

Config file sẽ được tạo tại: `config/cloudinary.php`

## ✅ Bước 7: Test Upload

Tạo một sản phẩm mới hoặc review với hình ảnh để test:

1. Upload sản phẩm mới → Ảnh sẽ lên Cloudinary
2. Kiểm tra trong Cloudinary Dashboard → Media Library
3. Ảnh sẽ nằm trong folder `products/` hoặc `reviews/`

## 🚀 Các tính năng đã được tích hợp

### 1. **ProductController** - Upload ảnh sản phẩm
- ✅ Upload với tự động resize (max 1000x1000)
- ✅ Tự động tối ưu chất lượng
- ✅ Tự động convert format (WebP)
- ✅ Xóa ảnh cũ khi update/delete

### 2. **ReviewController** - Upload ảnh review
- ✅ Upload tối đa 5 ảnh/review
- ✅ Resize ảnh review (max 800x800)
- ✅ Tự động tối ưu

### 3. **CloudinaryService** - Helper class
- ✅ `uploadImage()` - Upload 1 ảnh
- ✅ `deleteImage()` - Xóa ảnh
- ✅ `getImageUrl()` - Lấy URL với transformation
- ✅ `getResponsiveUrl()` - Responsive images
- ✅ `uploadMultiple()` - Upload nhiều ảnh
- ✅ `deleteMultiple()` - Xóa nhiều ảnh

## 📸 Sử dụng Cloudinary trong Views

### Hiển thị ảnh sản phẩm:
```blade
{{-- Ảnh gốc --}}
<img src="{{ $product->anh_sanpham }}" alt="{{ $product->ten_sanpham }}">

{{-- Hoặc sử dụng CloudinaryService để tạo responsive images --}}
@inject('cloudinary', 'App\Services\CloudinaryService')

{{-- Thumbnail 150x150 --}}
<img src="{{ $cloudinary->getResponsiveUrl($product->cloudinary_public_id, 'thumbnail') }}">

{{-- Medium 600x600 --}}
<img src="{{ $cloudinary->getResponsiveUrl($product->cloudinary_public_id, 'medium') }}">

{{-- Large 1200x1200 --}}
<img src="{{ $cloudinary->getResponsiveUrl($product->cloudinary_public_id, 'large') }}">
```

### Custom transformations:
```blade
@inject('cloudinary', 'App\Services\CloudinaryService')

{{-- Ảnh tròn --}}
<img src="{{ $cloudinary->getImageUrl($product->cloudinary_public_id, [
    'width' => 200,
    'height' => 200,
    'crop' => 'fill',
    'gravity' => 'face',
    'radius' => 'max'
]) }}">

{{-- Ảnh với overlay/watermark --}}
<img src="{{ $cloudinary->getImageUrl($product->cloudinary_public_id, [
    'overlay' => 'watermark',
    'gravity' => 'south_east',
    'opacity' => 50
]) }}">
```

## 🎨 Các transformation phổ biến

```php
// Resize giữ tỷ lệ
['width' => 500, 'crop' => 'scale']

// Crop và fill
['width' => 500, 'height' => 500, 'crop' => 'fill']

// Làm mờ background
['background' => 'auto:predominant', 'crop' => 'pad']

// Tự động focus vào mặt người
['gravity' => 'face', 'crop' => 'thumb']

// Convert sang grayscale
['effect' => 'grayscale']

// Thêm border
['border' => '5px_solid_black']
```

## 💰 Free Tier Limits

**Cloudinary Free Plan:**
- ✅ 25 GB Storage
- ✅ 25 GB Bandwidth/tháng
- ✅ 25,000 transformations/tháng
- ✅ Không giới hạn số ảnh

**Đủ cho:**
- ~5,000-10,000 ảnh sản phẩm
- ~50,000-100,000 pageviews/tháng

## 🔧 Troubleshooting

### Lỗi: "Call to undefined method Cloudinary::upload()"
**Giải pháp:**
```bash
composer dump-autoload
php artisan cache:clear
php artisan config:clear
```

### Lỗi: "Invalid Cloudinary URL"
**Giải pháp:**
- Kiểm tra lại `.env` file
- Đảm bảo không có khoảng trắng thừa
- Format: `cloudinary://API_KEY:API_SECRET@CLOUD_NAME`

### Ảnh không hiển thị
**Giải pháp:**
1. Kiểm tra trong Cloudinary Dashboard → Media Library
2. Check URL ảnh có đúng không
3. Kiểm tra `cloudinary_public_id` trong database

## 📚 Documentation

- **Cloudinary Laravel**: https://github.com/cloudinary-labs/cloudinary-laravel
- **Cloudinary PHP SDK**: https://cloudinary.com/documentation/php_integration
- **Transformations**: https://cloudinary.com/documentation/image_transformations

## 🎉 Hoàn thành!

Giờ đây website của bạn đã:
- ✅ Tự động tối ưu ảnh
- ✅ Load nhanh hơn với CDN
- ✅ Responsive images
- ✅ Không lo về storage space
- ✅ Dễ dàng backup và migrate

---

**Note:** Nhớ backup database trước khi migrate nhé! 🔒
