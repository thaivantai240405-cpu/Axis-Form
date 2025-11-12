# 🚚 ITEM 7: PHÍ VẬN CHUYỂN - ĐANG TRIỂN KHAI

## ✅ ĐÃ HOÀN THÀNH

### 1. Migration ✅
File: `database/migrations/2025_11_02_120000_add_shipping_fields_to_orders_table.php`

**Columns thêm vào orders:**
- `shipping_method` (enum: standard, express, economy)
- `shipping_fee` (decimal 10,2)
- `shipping_address` (text)
- `district` (string 100)
- `province` (string 100)
- `distance_km` (decimal 8,2 - optional)

### 2. ShippingService ✅
File: `app/Services/ShippingService.php`

**Features:**
- ⚡ **3 Zones:** Nội thành, Ngoại thành, Xa
- 🚚 **3 Methods:** Economy, Standard, Express
- 📍 **63 Tỉnh/Thành:** Danh sách đầy đủ VN
- 🗺️ **Districts:** TP.HCM (23 quận/huyện), Hà Nội (14 quận/huyện)

**Bảng giá:**
| Zone | Economy | Standard | Express | Thời gian |
|------|---------|----------|---------|-----------|
| Nội thành | 15,000đ | 20,000đ | 35,000đ | 1 ngày |
| Ngoại thành | 25,000đ | 30,000đ | 50,000đ | 2 ngày |
| Xa | 40,000đ | 50,000đ | 80,000đ | 4+ ngày |

### 3. API Endpoints ✅
File: `routes/web.php`

**Routes:**
```php
POST /api/calculate-shipping
- Input: province, district, method
- Output: {fee, zone, method, estimated_days, estimated_text}

GET /api/districts/{province}
- Output: {districts: [...]}
```

---

## 🔄 ĐANG LÀM

### 4. Cập nhật Checkout UI
File: `resources/views/checkout/index.blade.php`

**Cần thêm:**
1. Dropdown select tỉnh/thành (63 options)
2. Dropdown quận/huyện (động dựa trên tỉnh)
3. Radio buttons chọn shipping method (3 options)
4. Display phí ship động
5. Tổng tiền tự động cập nhật (subtotal + shipping)

**Cần thêm JavaScript:**
```javascript
// Load districts khi chọn province
$('#provinceSelect').change(function() {
    loadDistricts($(this).val());
});

// Tính phí khi chọn district hoặc method
$('#districtSelect, input[name=shipping_method]').change(function() {
    calculateShipping();
});

function calculateShipping() {
    $.post('/api/calculate-shipping', {
        province: $('#provinceSelect').val(),
        district: $('#districtSelect').val(),
        method: $('input[name=shipping_method]:checked').val()
    }, function(data) {
        $('#shippingFee').text(formatMoney(data.data.fee));
        $('#estimatedTime').text(data.data.estimated_text);
        updateTotal();
    });
}
```

---

## ⏳ CHƯA LÀM

### 5. Cập nhật CartController
File: `app/Http/Controllers/CartController.php`

**Method processCheckout():**
```php
public function processCheckout(Request $request) {
    $validated = $request->validate([
        // ... existing fields
        'province' => 'required|string',
        'district' => 'required|string',
        'shipping_method' => 'required|in:standard,express,economy',
    ]);
    
    // Tính phí ship
    $shippingService = new ShippingService();
    $shippingData = $shippingService->calculateShippingFee(
        $validated['province'],
        $validated['district'],
        $validated['shipping_method']
    );
    
    // Tạo order
    $order = Order::create([
        // ... existing data
        'shipping_method' => $validated['shipping_method'],
        'shipping_fee' => $shippingData['fee'],
        'shipping_address' => $request->address,
        'district' => $validated['district'],
        'province' => $validated['province'],
        'total' => $cartTotal + $shippingData['fee'], // Cộng phí ship
    ]);
}
```

### 6. Cập nhật Admin Orders View
File: `resources/views/admin/orders.blade.php`

**Thêm columns:**
- Phương thức vận chuyển (icon + text)
- Phí ship
- Địa chỉ giao hàng đầy đủ

---

## 📋 CHECKLIST

- [x] Migration add shipping fields
- [x] ShippingService với zones logic
- [x] API endpoints (calculate, get districts)
- [ ] Checkout UI với shipping selection
- [ ] JavaScript tính phí động
- [ ] CartController lưu shipping info
- [ ] Admin orders view hiển thị shipping

---

## 🎯 TIẾP THEO

Sẽ cập nhật checkout.blade.php ngay bây giờ!
