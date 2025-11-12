# 📦 HƯỚNG DẪN SỬ DỤNG SOFT DELETE - QUẢN LÝ SẢN PHẨM ĐÃ XÓA

## 🎯 **MỤC ĐÍCH**

Tính năng Soft Delete cho phép admin **"xóa mềm"** sản phẩm thay vì xóa hoàn toàn khỏi database. 

### ✅ **Lợi ích:**

1. **Khách hàng vẫn thấy sản phẩm trong lịch sử đơn hàng**
   - Đã mua "Ghế Sofa A" → Vẫn hiển thị trong "Đơn hàng của tôi"
   - Có thể xem lại thông tin, review sản phẩm đã mua

2. **Phục vụ báo cáo thuế, kế toán**
   - Xem tổng doanh thu từ sản phẩm đã ngừng kinh doanh
   - Export Excel cho kế toán
   - Thống kê số lượng đã bán

3. **Có thể khôi phục lại**
   - Sản phẩm hết hàng tạm thời → Xóa
   - Khi nhập hàng lại → Khôi phục

---

## 📊 **CÁC TRANG WEB SỬ DỤNG SOFT DELETE**

### **Shopee:**
```
Sản phẩm của tôi
├─ Đang hoạt động (120)
├─ Hết hàng (15)
└─ Đã xóa (45) ← Sản phẩm ngừng kinh doanh
```

### **Lazada:**
- Lưu sản phẩm đã xóa trong **90 ngày**
- Sau 90 ngày → Xóa vĩnh viễn tự động

### **Amazon:**
- Tab "Archived Products"
- Dùng cho báo cáo doanh thu

---

## 🛠️ **CÁC TÍNH NĂNG ĐÃ TRIỂN KHAI**

### 1️⃣ **Xem sản phẩm đã xóa**
**URL:** `/admin/products/archived`

**Hiển thị:**
- ✅ Tổng số sản phẩm đã xóa
- ✅ Đã xóa trong tháng này
- ✅ Tổng doanh thu từ sản phẩm đã xóa
- ✅ Danh sách sản phẩm với:
  - Ảnh (làm mờ)
  - Tên sản phẩm
  - Giá
  - Số lượng đã bán
  - Doanh thu
  - Ngày xóa

### 2️⃣ **Khôi phục sản phẩm**
**Hành động:** Click nút "Khôi phục"

**Kết quả:**
- Sản phẩm hiển thị lại trên website
- Khách có thể mua lại
- Giữ nguyên tất cả dữ liệu (review, rating, đơn hàng cũ)

### 3️⃣ **Xóa vĩnh viễn**
**Hành động:** Click nút "Xóa vĩnh viễn"

**Cảnh báo:** ⚠️ Không thể hoàn tác!

**Kết quả:**
- Xóa hoàn toàn khỏi database
- ⚠️ Lịch sử đơn hàng vẫn được giữ (trong bảng `order_items`)
- ⚠️ Reviews của sản phẩm sẽ mất

---

## 💻 **CÁCH SỬ DỤNG**

### **Bước 1: Xóa sản phẩm (Soft Delete)**

1. Vào `/admin/products`
2. Click nút **"Xóa"** ở sản phẩm muốn ngừng kinh doanh
3. Confirm xóa

**Code backend:**
```php
// ProductController@destroy
$product->delete(); // Soft delete
// Chỉ set deleted_at = NOW(), không xóa row
```

**Kết quả:**
- ❌ Sản phẩm **KHÔNG hiển thị** trên:
  - Trang chủ
  - Trang sản phẩm
  - Tìm kiếm
- ✅ Sản phẩm **VẪN HIỂN THỊ** trong:
  - Lịch sử đơn hàng của khách
  - Trang `/admin/products/archived`

---

### **Bước 2: Xem sản phẩm đã xóa**

1. Vào `/admin/products`
2. Click nút **"Sản phẩm đã xóa (X)"** (màu đỏ)
3. Xem danh sách + thống kê

**Thống kê hiển thị:**
```
📦 Tổng sản phẩm đã xóa: 45
⚠️ Đã xóa trong tháng này: 12
💰 Tổng doanh thu: 125.000.000₫
```

**Danh sách:**
| ID | Ảnh | Tên | Giá | Đã bán | Doanh thu | Ngày xóa | Thao tác |
|----|-----|-----|-----|--------|-----------|----------|----------|
| #123 | 🖼️ | Ghế Sofa A | 1.000.000₫ | 45 sp | 45.000.000₫ | 25/10/2025 | 🔄 Khôi phục / 🗑️ Xóa vĩnh viễn |

---

### **Bước 3: Khôi phục sản phẩm**

**Khi nào cần:**
- Sản phẩm tạm hết hàng → Nhập hàng lại
- Xóa nhầm → Khôi phục

**Cách làm:**
1. Vào `/admin/products/archived`
2. Tìm sản phẩm cần khôi phục
3. Click nút **"Khôi phục"** (màu xanh)
4. Confirm

**Code backend:**
```php
$product->restore(); // Khôi phục
// Set deleted_at = NULL
```

**Kết quả:**
- ✅ Sản phẩm hiển thị lại trên website
- ✅ Giữ nguyên: Reviews, ratings, số lượng đã bán, ảnh
- ✅ Khách có thể mua lại

---

### **Bước 4: Xóa vĩnh viễn (không khuyến khích)**

**⚠️ CẢNH BÁO:** Chỉ dùng khi chắc chắn không cần sản phẩm nữa!

**Khi nào dùng:**
- Sản phẩm vi phạm pháp luật
- Dọn dẹp database sau nhiều năm
- Sản phẩm trùng lặp

**Cách làm:**
1. Vào `/admin/products/archived`
2. Click nút **"Xóa vĩnh viễn"** (màu đỏ)
3. Confirm cảnh báo: **"⚠️ XÓA VĨNH VIỄN? Không thể hoàn tác!"**

**Code backend:**
```php
$product->forceDelete(); // Xóa hoàn toàn
// DELETE FROM products WHERE id = X
```

**Kết quả:**
- ❌ Xóa hoàn toàn khỏi bảng `products`
- ✅ Lịch sử đơn hàng **vẫn giữ** (bảng `order_items`)
- ❌ Reviews của sản phẩm **bị mất** (nếu có foreign key constraint)

---

## 📈 **BÁO CÁO & THỐNG KÊ**

### **1. Dashboard Stats**
```
Tổng sản phẩm đã xóa: 45
Đã xóa tháng 10/2025: 12
Tổng doanh thu từ sản phẩm đã xóa: 125.600.000₫
```

### **2. Chi tiết từng sản phẩm**
- Số lượng đã bán
- Doanh thu (price × quantity từ order_items)
- Ngày xóa
- Thời gian từ khi xóa

### **3. Export Excel (TODO)**
```php
// Xuất báo cáo cho kế toán
Route::get('/admin/products/archived/export', function() {
    return Excel::download(new ArchivedProductsExport, 'products-archived.xlsx');
});
```

**Nội dung file Excel:**
- ID sản phẩm
- Tên sản phẩm
- Loại sản phẩm
- Giá
- Số lượng đã bán
- Tổng doanh thu
- Ngày xóa
- Lý do xóa (nếu có)

---

## 🔍 **QUERY PRODUCTS ĐÃ XÓA**

### **Lấy tất cả sản phẩm đã xóa:**
```php
$products = Product::onlyTrashed()->get();
```

### **Lấy sản phẩm đã xóa + chưa xóa:**
```php
$products = Product::withTrashed()->get();
```

### **Lấy sản phẩm đã xóa với thống kê:**
```php
$products = Product::onlyTrashed()
    ->withCount('orderItems') // Đếm số đơn
    ->withSum('orderItems', 'quantity') // Tổng số lượng bán
    ->latest('deleted_at')
    ->paginate(20);
```

### **Tính doanh thu:**
```php
$revenue = DB::table('order_items')
    ->where('product_id', $productId)
    ->sum(DB::raw('price * quantity'));
```

---

## 🗄️ **CẤU TRÚC DATABASE**

### **Bảng `products`:**
```sql
CREATE TABLE products (
    id BIGINT PRIMARY KEY,
    ten_sanpham VARCHAR(255),
    gia DECIMAL(10,2),
    ...
    deleted_at TIMESTAMP NULL,        -- Soft delete
    deleted_by VARCHAR(255) NULL,     -- Ai đã xóa
    delete_reason TEXT NULL,          -- Lý do xóa
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

**Khi xóa mềm:**
```sql
-- Thay vì:
DELETE FROM products WHERE id = 123;

-- Laravel làm:
UPDATE products 
SET deleted_at = NOW() 
WHERE id = 123;
```

**Khi query:**
```sql
-- Chỉ lấy sản phẩm chưa xóa:
SELECT * FROM products WHERE deleted_at IS NULL;

-- Lấy sản phẩm đã xóa:
SELECT * FROM products WHERE deleted_at IS NOT NULL;
```

---

## 🔐 **BẢO MẬT & PHÂN QUYỀN**

### **Chỉ Admin mới xem được:**
```php
Route::middleware(['auth', 'admin'])->group(function() {
    Route::get('/admin/products/archived', ...);
    Route::post('/admin/products/{id}/restore', ...);
    Route::delete('/admin/products/{id}/force-delete', ...);
});
```

### **Khách hàng:**
- ❌ Không thấy sản phẩm đã xóa trên website
- ✅ Vẫn thấy trong lịch sử đơn hàng của họ
- ✅ Có thể review sản phẩm đã mua (dù đã xóa)

---

## ⚡ **TIPS & TRICKS**

### **1. Auto delete sau 90 ngày (như Lazada):**
```php
// app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    $schedule->call(function () {
        Product::onlyTrashed()
            ->where('deleted_at', '<', now()->subDays(90))
            ->forceDelete(); // Xóa vĩnh viễn
    })->daily();
}
```

### **2. Log khi xóa:**
```php
// ProductController@destroy
$product->deleted_by = Auth::user()->email;
$product->delete_reason = request('reason');
$product->save();
$product->delete();
```

### **3. Thông báo khi có sản phẩm sắp bị xóa vĩnh viễn:**
```php
$productsToDelete = Product::onlyTrashed()
    ->whereBetween('deleted_at', [
        now()->subDays(90),
        now()->subDays(83) // 7 ngày trước
    ])->get();

// Send email notification
```

---

## 📞 **HỖ TRỢ**

**Nếu gặp vấn đề:**

1. **Sản phẩm đã xóa vẫn hiện trên website?**
   - Kiểm tra `Product::latest()` → Đổi thành `Product::latest()->get()` (không withTrashed)
   - Clear cache: `php artisan cache:clear`

2. **Không thấy trang archived?**
   - Kiểm tra đã run migration: `php artisan migrate`
   - Check route: `php artisan route:list | grep archived`

3. **Lỗi khi force delete?**
   - Có thể do foreign key constraint
   - Xóa reviews trước hoặc dùng `onDelete('cascade')` trong migration

---

## 🎓 **HỌC THÊM**

**Laravel Soft Delete Documentation:**
https://laravel.com/docs/eloquent#soft-deleting

**Best Practices:**
- ✅ Dùng Soft Delete cho dữ liệu quan trọng (products, orders)
- ✅ Dùng Hard Delete cho dữ liệu tạm (sessions, cache)
- ✅ Backup database trước khi force delete
- ✅ Log mọi hành động xóa vĩnh viễn

---

**Ngày tạo:** 01/11/2025  
**Version:** 1.0  
**Tác giả:** AI Assistant
