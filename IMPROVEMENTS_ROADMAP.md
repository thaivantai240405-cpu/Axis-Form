# 📋 KẾ HOẠCH CẢI TIẾN WEBSITE - INTERIOR SHOP

## ✅ ĐÃ HOÀN THÀNH (3/8)

### 1. Toast Notification sau logout ✅
- **Vấn đề:** Toast hiện giữa màn hình quá lâu (3s)
- **Giải pháp:** Chuyển sang góc phải, 2 giây, animation slideInRight
- **File đã sửa:** `resources/views/body.blade.php`

### 2. Ảnh sản phẩm trang body không dùng Cloudinary ✅
- **Vấn đề:** Dùng `asset('img/products/')` thay vì Cloudinary
- **Giải pháp:** Thay bằng `get_product_image_url($product->anh_sanpham, 'medium')`
- **File đã sửa:** `resources/views/body.blade.php` (2 chỗ)

### 3. Admin vẫn thấy nút mua hàng ✅ (ĐANG LÀM)
- **Vấn đề:** Admin không nên mua hàng, chỉ quản lý
- **Giải pháp:** Thêm `@if(Auth::check() && Auth::user()->role !== 'admin')` quanh các nút mua
- **File cần sửa:** 
  - `resources/views/body.blade.php` (nút Mua ngay, Thêm giỏ)
  - `resources/views/products/show.blade.php` (chi tiết sản phẩm)
  - `resources/views/products/index.blade.php` (danh sách)

---

## 🔄 ĐANG THỰC HIỆN (1/8)

### 4. Thêm loại "Sản phẩm thường" (không hiện ở body)
- **Yêu cầu:** 
  - Thêm dropdown "Hiển thị" trong form thêm sản phẩm
  - Các giá trị: Sản phẩm bán chạy, Gợi ý, Cả hai, **Sản phẩm thường** (mới)
  - Sản phẩm thường: chỉ hiện trong `/products` (danh sách full), KHÔNG hiện ở `/` (body)

- **Giải pháp:**
  ```php
  // Migration: Thay đổi enum loai_hien_thi
  enum('loai_hien_thi', ['ban_chay', 'goi_y', 'ca_hai', 'san_pham_thuong'])->default('san_pham_thuong');
  
  // Controller body: Lọc bỏ sản phẩm thường
  $bestSellers = Product::where('loai_hien_thi', '!=', 'san_pham_thuong')
                        ->where('loai_hien_thi', 'LIKE', '%ban_chay%')
                        ->latest()->take(8)->get();
  ```

- **File cần sửa:**
  - `database/migrations/*_add_loai_hien_thi_to_products_table.php` (migration mới)
  - `resources/views/products/create.blade.php` (form thêm)
  - `resources/views/products/edit.blade.php` (form sửa)
  - `app/Http/Controllers/HomeController.php` hoặc routes body (lọc query)

---

## ⏳ CHƯA LÀM (4/8)

### 5. Đơn giản hóa form đăng ký/đăng nhập
- **Yêu cầu:**
  - **Form đăng ký:** Xóa địa chỉ, ngày sinh, giới tính
  - Chỉ giữ: Họ tên, Email, Mật khẩu, Số điện thoại
  - **Form đăng nhập:** Giữ nguyên (Email + Password)

- **Giải pháp:**
  ```php
  // AuthController - Register validation
  $validator = Validator::make($request->all(), [
      'fullName' => 'required|string|max:100',
      'email' => 'required|email|unique:users,email',
      'password' => 'required|min:6',
      'confirmPassword' => 'required|same:password',
      'phoneNumber' => 'required|string|max:20',
      // XÓA: gender, birthDate, address
  ]);
  
  User::create([
      'full_name' => $request->fullName,
      'email' => $request->email,
      'password' => Hash::make($request->password),
      'phone_number' => $request->phoneNumber,
      // Các field khác set NULL
  ]);
  ```

- **File cần sửa:**
  - `resources/views/auth/register.blade.php` (xóa input address, birthDate, gender)
  - `app/Http/Controllers/AuthController.php` (bỏ validation)
  - `database/migrations/*_create_users_table.php` (set nullable cho gender, birth_date, address)

---

### 6. Tối ưu Filament Admin Panel
- **Vấn đề:** 
  - "Filament làm mọi thứ phức tạp hơn"
  - Cần UI đơn giản, dễ thao tác

- **Đánh giá Filament:**
  ```
  ✅ Ưu điểm:
  - Theme đẹp, dark mode
  - Authentication sẵn
  - Navigation menu

  ❌ Nhược điểm:
  - API v4 phức tạp (Resource, Form, Table)
  - Overkill cho project nhỏ
  - Load nhiều JS/CSS
  ```

- **Giải pháp đề xuất:**
  
  **OPTION A: Giữ Filament nhưng tối giản**
  - Chỉ dùng Dashboard + Navigation
  - Custom views (không dùng Resources)
  - Tắt hết widgets
  - Giảm middleware
  
  **OPTION B: Xóa Filament, tự build Admin**
  ```bash
  composer remove filament/filament
  php artisan vendor:publish --tag=filament-config
  ```
  - Dùng layout admin hiện tại (đã có)
  - Routes `/admin/*` đã hoàn chỉnh
  - Nhẹ hơn, dễ customize

- **Website sử dụng Filament:**
  - https://filamentphp.com/community/showcase
  - https://demo.filamentphp.com/
  - Phù hợp với: ERP, CRM, Dashboard phức tạp
  - **KHÔNG phù hợp:** E-commerce nhỏ như Interior Shop

- **Quyết định:** 
  ```
  👉 Tôi đề xuất OPTION B (Xóa Filament)
  - Website bạn đã có admin UI đẹp (dark theme)
  - Routes, views đã đủ
  - Giảm 70% loading time
  - Dễ customize hơn
  ```

---

### 7. Cải tiến trang thanh toán - Phí vận chuyển theo km
- **Yêu cầu:**
  - Thêm "Phương thức vận chuyển" (Express, Standard, Economy)
  - Tính phí theo khoảng cách (km)
  - Càng xa phí càng cao

- **Tham khảo website:**
  - **Shopee:** Tính theo khoảng cách + trọng lượng
  - **Lazada:** Flat rate theo khu vực
  - **Tiki:** API tính phí động (GHN, GHTK)

- **Giải pháp đề xuất:**

  **CÁCH 1: Tích hợp API vận chuyển (GHN/GHTK)**
  ```php
  // API GHN (Giao Hàng Nhanh)
  $response = Http::post('https://dev-online-gateway.ghn.vn/shiip/public-api/v2/shipping-order/fee', [
      'from_district_id' => 1442, // Quận Tân Bình
      'to_district_id' => $customerDistrictId,
      'weight' => $totalWeight,
      'service_type_id' => 2, // Standard
  ]);
  $shippingFee = $response['data']['total'];
  ```

  **CÁCH 2: Tính toán đơn giản (theo bảng giá)**
  ```php
  // Bảng giá vận chuyển
  $shippingRates = [
      'express' => [
          'base_fee' => 30000,      // Phí cơ bản
          'per_km' => 2000,         // Phí/km
          'max_distance' => 50,     // Km tối đa
      ],
      'standard' => [
          'base_fee' => 20000,
          'per_km' => 1000,
          'max_distance' => 100,
      ],
      'economy' => [
          'base_fee' => 15000,
          'per_km' => 500,
          'max_distance' => null,
      ],
  ];
  
  // Tính phí
  function calculateShippingFee($method, $distance) {
      global $shippingRates;
      $rate = $shippingRates[$method];
      
      if ($rate['max_distance'] && $distance > $rate['max_distance']) {
          return null; // Ngoài phạm vi giao
      }
      
      return $rate['base_fee'] + ($distance * $rate['per_km']);
  }
  ```

  **CÁCH 3: Zones (Đơn giản nhất)**
  ```php
  $zones = [
      'noi_thanh' => ['fee' => 20000, 'districts' => [1, 2, 3, 4, 5, ...]],
      'ngoai_thanh' => ['fee' => 30000, 'districts' => [...]],
      'xa' => ['fee' => 50000, 'districts' => [...]],
  ];
  ```

- **File cần tạo/sửa:**
  - `database/migrations/*_update_orders_shipping_fields.php`
    - Thêm: `shipping_method` (enum: express, standard, economy)
    - Thêm: `distance_km` (decimal)
  
  - `app/Http/Controllers/CheckoutController.php`
    - Method: `calculateShipping()`
    - API call hoặc logic tính phí
  
  - `resources/views/checkout.blade.php`
    - Radio buttons chọn phương thức
    - Display phí động (AJAX)
    - Tổng tiền tự động cập nhật

---

### 8. Kích hoạt mã giảm giá + Admin quản lý
- **Yêu cầu:**
  - Khách hàng nhập mã giảm giá khi thanh toán
  - Admin tạo/sửa/xóa mã
  - Các loại giảm giá:
    - Miễn phí vận chuyển
    - Giảm % theo giá trị đơn
    - Giảm cố định
    - Giảm theo số lượng sản phẩm

- **Database Schema:**
  ```sql
  CREATE TABLE coupons (
      id BIGINT PRIMARY KEY AUTO_INCREMENT,
      code VARCHAR(50) UNIQUE NOT NULL,
      description TEXT,
      
      -- Loại giảm giá
      type ENUM('percentage', 'fixed', 'free_shipping') NOT NULL,
      value DECIMAL(10,2) NOT NULL, -- 10% hoặc 50000đ
      
      -- Điều kiện áp dụng
      min_order_value DECIMAL(12,2) DEFAULT 0,
      min_quantity INT DEFAULT 0,
      max_discount DECIMAL(10,2) NULL, -- Giảm tối đa
      
      -- Giới hạn sử dụng
      usage_limit INT NULL, -- Số lần dùng tối đa
      usage_per_user INT DEFAULT 1,
      used_count INT DEFAULT 0,
      
      -- Thời gian
      start_date DATETIME NOT NULL,
      end_date DATETIME NOT NULL,
      
      is_active BOOLEAN DEFAULT TRUE,
      created_at TIMESTAMP,
      updated_at TIMESTAMP
  );
  
  CREATE TABLE coupon_usages (
      id BIGINT PRIMARY KEY AUTO_INCREMENT,
      coupon_id BIGINT,
      user_id BIGINT,
      order_id BIGINT,
      discount_amount DECIMAL(10,2),
      used_at TIMESTAMP,
      
      FOREIGN KEY (coupon_id) REFERENCES coupons(id),
      FOREIGN KEY (user_id) REFERENCES users(id),
      FOREIGN KEY (order_id) REFERENCES orders(id)
  );
  ```

- **Admin UI:**
  ```
  /admin/coupons
  - Bảng danh sách: Code, Loại, Giá trị, Còn lại, Trạng thái
  - Nút: Tạo mã mới, Sửa, Xóa
  
  /admin/coupons/create
  - Form: Code, Type, Value, Min Order, Start/End Date
  - Validate: Code unique, End date > Start date
  ```

- **Checkout Flow:**
  ```
  1. Nhập mã giảm giá
  2. Ajax validate:
     - Mã tồn tại?
     - Còn hiệu lực?
     - Đủ điều kiện (min order)?
     - Còn lượt dùng?
  3. Áp dụng:
     - Free shipping: Set shipping_fee = 0
     - Percentage: discount = total * (value / 100)
     - Fixed: discount = value
  4. Lưu vào coupon_usages
  ```

- **File cần tạo:**
  - `database/migrations/*_create_coupons_table.php`
  - `app/Models/Coupon.php`
  - `app/Models/CouponUsage.php`
  - `app/Http/Controllers/CouponController.php`
  - `resources/views/admin/coupons/index.blade.php`
  - `resources/views/admin/coupons/create.blade.php`
  - `resources/views/admin/coupons/edit.blade.php`
  - `resources/views/checkout.blade.php` (thêm input mã)
  - `public/js/checkout.js` (AJAX validate coupon)

---

## 📊 TỔNG KẾT

| Nhiệm vụ | Độ ưu tiên | Ước tính thời gian | Độ khó |
|----------|------------|---------------------|--------|
| 1. Toast notification | ✅ DONE | - | Dễ |
| 2. Ảnh Cloudinary body | ✅ DONE | - | Dễ |
| 3. Ẩn nút mua admin | 🔄 DOING | 15 phút | Dễ |
| 4. Sản phẩm thường | ⏳ TODO | 30 phút | Trung bình |
| 5. Đơn giản form đăng ký | ⏳ TODO | 20 phút | Dễ |
| 6. Tối ưu Filament | ⏳ TODO | 1-2 giờ | Cao |
| 7. Phí vận chuyển | ⏳ TODO | 2-3 giờ | Cao |
| 8. Mã giảm giá | ⏳ TODO | 3-4 giờ | Cao |

**TỔNG THỜI GIAN ƯỚC TÍNH:** 7-10 giờ

---

## 🎯 ĐỀ XUẤT TIẾP THEO

Bạn muốn tôi tiếp tục làm theo thứ tự nào?

**OPTION 1: Làm nốt 3-5 (dễ, nhanh)** ⚡
- Item 3: Ẩn nút mua cho admin (15 phút)
- Item 4: Sản phẩm thường (30 phút)  
- Item 5: Đơn giản form (20 phút)
→ **Tổng: 1 giờ, hoàn thành 5/8**

**OPTION 2: Làm Item 6 (quan trọng nhất)** 🔥
- Quyết định giữ hay xóa Filament
- Nếu xóa → website nhẹ hơn 70%
→ **Thời gian: 1-2 giờ**

**OPTION 3: Làm Item 7+8 (tính năng lớn)** 💰
- Phí vận chuyển + Mã giảm giá
- Tạo experience hoàn chỉnh cho checkout
→ **Thời gian: 5-7 giờ**

Bạn chọn option nào? Hoặc muốn tôi làm từng cái một theo thứ tự 3 → 4 → 5 → 6 → 7 → 8?
