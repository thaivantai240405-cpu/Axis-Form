# ✅ Chức năng Quản lý Số lượng Giỏ hàng

## 📋 Tổng quan

Đã thêm chức năng tăng/giảm số lượng sản phẩm trong giỏ hàng với tính năng tự động xóa khi số lượng = 0.

## 🎯 Tính năng chính

### 1. **Tăng số lượng sản phẩm**
- ✅ Hàm `increaseCartQuantity(productId, currentQuantity)`
- ✅ Tăng số lượng lên 1
- ✅ Cập nhật cart count và total tự động
- ✅ Không giới hạn số lượng tối đa

### 2. **Giảm số lượng sản phẩm**
- ✅ Hàm `decreaseCartQuantity(productId, currentQuantity)`
- ✅ Giảm số lượng xuống 1
- ✅ **Tự động xóa sản phẩm khi số lượng = 0**
- ✅ Hiển thị confirm dialog trước khi xóa

### 3. **Cập nhật số lượng**
- ✅ Hàm `updateCartQuantity(productId, quantity)`
- ✅ Cập nhật số lượng theo giá trị cụ thể
- ✅ Tự động remove nếu quantity <= 0

### 4. **Xóa sản phẩm**
- ✅ Hàm `removeFromCart(productId)`
- ✅ Xóa hoàn toàn sản phẩm khỏi giỏ
- ✅ Hiển thị notification thành công
- ✅ Cập nhật UI realtime

## 📁 Files đã thay đổi

### 1. **resources/views/layouts/main.blade.php**

**Thêm các hàm JavaScript mới:**

```javascript
// Cập nhật số lượng giỏ hàng
async function updateCartQuantity(productId, quantity)

// Xóa sản phẩm khỏi giỏ
async function removeFromCart(productId)

// Tăng số lượng
async function increaseCartQuantity(productId, currentQuantity)

// Giảm số lượng (auto-remove khi = 0)
async function decreaseCartQuantity(productId, currentQuantity)
```

**Expose globally:**
```javascript
window.updateCartQuantity = updateCartQuantity;
window.removeFromCart = removeFromCart;
window.increaseCartQuantity = increaseCartQuantity;
window.decreaseCartQuantity = decreaseCartQuantity;
```

### 2. **resources/views/cart/cart.blade.php**

**Cập nhật event listener cho nút giảm:**
```javascript
// Giảm số lượng - auto remove khi = 0
document.querySelectorAll('.qty-decrease').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.dataset.productId;
        const qtyInput = cartItem.querySelector('.qty-input');
        let quantity = parseInt(qtyInput.value);
        
        quantity -= 1;
        
        // Nếu số lượng = 0, xóa sản phẩm
        if (quantity <= 0) {
            if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
                removeFromCart(productId);
            }
        } else {
            qtyInput.value = quantity;
            updateCart(productId, quantity);
        }
    });
});
```

### 3. **resources/views/cart/_mini.blade.php**

**Thiết kế lại Mini Cart với quantity controls:**

- ✅ Hiển thị ảnh sản phẩm (60x60px)
- ✅ Tên sản phẩm (giới hạn 40 ký tự)
- ✅ Nút − (giảm số lượng)
- ✅ Hiển thị số lượng hiện tại
- ✅ Nút + (tăng số lượng)
- ✅ Nút xóa (icon thùng rác)
- ✅ Giá tiền tự động cập nhật
- ✅ Tổng tiền hiển thị rõ ràng
- ✅ Auto-reload sau khi thay đổi

**HTML Structure:**
```html
<div class="mini-cart-item" data-product-id="123">
    <img src="..." />
    <div>
        <div class="name">Tên sản phẩm</div>
        <div class="qty-controls">
            <button onclick="decreaseCartQuantity(123, 2)">−</button>
            <span>2</span>
            <button onclick="increaseCartQuantity(123, 2)">+</button>
            <button onclick="removeFromCart(123)">🗑️</button>
        </div>
        <div class="price">1.500.000₫</div>
    </div>
</div>
```

## 🔧 Cách sử dụng

### Trong Blade Template:

```html
<!-- Nút tăng số lượng -->
<button onclick="increaseCartQuantity({{ $product->id }}, {{ $quantity }})">
    +
</button>

<!-- Nút giảm số lượng -->
<button onclick="decreaseCartQuantity({{ $product->id }}, {{ $quantity }})">
    −
</button>

<!-- Nút xóa -->
<button onclick="removeFromCart({{ $product->id }})">
    Xóa
</button>

<!-- Cập nhật số lượng cụ thể -->
<input type="number" onchange="updateCartQuantity({{ $product->id }}, this.value)">
```

### Trong JavaScript:

```javascript
// Tăng số lượng
await increaseCartQuantity(123, 2); // productId: 123, currentQty: 2

// Giảm số lượng
await decreaseCartQuantity(123, 2); // Nếu currentQty=1, sẽ confirm và xóa

// Cập nhật số lượng cụ thể
await updateCartQuantity(123, 5);

// Xóa sản phẩm
await removeFromCart(123);
```

## 🔄 Luồng hoạt động

### Tăng số lượng:
```
User click [+]
    ↓
increaseCartQuantity(productId, currentQty)
    ↓
updateCartQuantity(productId, currentQty + 1)
    ↓
POST /cart/update
    ↓
Cập nhật UI + Notification
```

### Giảm số lượng:
```
User click [−]
    ↓
decreaseCartQuantity(productId, currentQty)
    ↓
currentQty - 1 = 0?
    ↓
┌───────┴────────┐
│                │
YES              NO
│                │
↓                ↓
Confirm?     updateCartQuantity()
│                ↓
↓            Cập nhật UI
removeFromCart()
↓
Xóa sản phẩm + Notification
```

### Xóa sản phẩm:
```
User click [Xóa]
    ↓
Confirm dialog
    ↓
User chọn OK?
    ↓
removeFromCart(productId)
    ↓
POST /cart/remove
    ↓
Xóa khỏi UI
    ↓
Notification "Đã xóa sản phẩm!"
    ↓
Reload mini cart
```

## 📊 API Endpoints

### POST /cart/update
**Request:**
```json
{
  "product_id": 123,
  "quantity": 3
}
```

**Response:**
```json
{
  "success": true,
  "cart": {...},
  "cartCount": 5,
  "cartTotal": 15000000
}
```

### POST /cart/remove
**Request:**
```json
{
  "product_id": 123
}
```

**Response:**
```json
{
  "success": true,
  "cart": {...},
  "cartCount": 4,
  "cartTotal": 12000000
}
```

## 🎨 UI Components

### Mini Cart Item:
```
┌────────────────────────────────────────┐
│ [IMG]  Tên sản phẩm ngắn gọn          │
│        [−] [2] [+] [🗑️]                │
│        1.500.000₫                      │
└────────────────────────────────────────┘
```

### Cart Page Item:
```
┌────────────────────────────────────────┐
│ [IMAGE]  Tên sản phẩm chi tiết         │
│          Màu: Xám                      │
│          [−] [2] [+]  1.500.000₫  [Xóa]│
└────────────────────────────────────────┘
```

## 🧪 Test Cases

### Test 1: Tăng số lượng
1. Click nút [+]
2. ✅ Số lượng tăng lên 1
3. ✅ Giá tiền cập nhật
4. ✅ Cart count tăng
5. ✅ Không có notification (silent update)

### Test 2: Giảm số lượng (quantity > 1)
1. Click nút [−] khi quantity = 3
2. ✅ Số lượng giảm xuống 2
3. ✅ Giá tiền cập nhật
4. ✅ Cart count giảm

### Test 3: Giảm số lượng xuống 0
1. Click nút [−] khi quantity = 1
2. ✅ Hiển thị confirm dialog
3. ✅ User chọn OK → Sản phẩm bị xóa
4. ✅ User chọn Cancel → Giữ nguyên quantity = 1

### Test 4: Xóa sản phẩm trực tiếp
1. Click nút [Xóa]
2. ✅ Hiển thị confirm dialog
3. ✅ Sản phẩm biến mất khỏi giỏ
4. ✅ Notification "Đã xóa sản phẩm!"
5. ✅ Cart count cập nhật

### Test 5: Mini Cart auto-reload
1. Thay đổi số lượng trong mini cart
2. ✅ Mini cart tự động reload
3. ✅ Hiển thị số lượng mới
4. ✅ Tổng tiền cập nhật

## 🚀 Tính năng đặc biệt

### 1. **Auto-remove khi quantity = 0**
- Không cho phép quantity < 0
- Tự động trigger removeFromCart khi quantity = 0
- Hiển thị confirm trước khi xóa

### 2. **Confirm Dialog**
```javascript
if (confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')) {
    removeFromCart(productId);
}
```

### 3. **Silent Updates vs Notifications**
- Tăng/Giảm số lượng: **Silent** (không hiển thị notification)
- Xóa sản phẩm: **Hiển thị notification** "Đã xóa sản phẩm!"
- Thêm vào giỏ: **Hiển thị notification** "Đã thêm vào giỏ hàng!"

### 4. **Realtime UI Update**
- Cart count badge tự động cập nhật
- Giá tiền item tự động tính lại
- Tổng tiền tự động cập nhật
- Mini cart tự động reload

### 5. **Error Handling**
```javascript
try {
    const result = await updateCartQuantity(productId, quantity);
    if (!result) {
        // Handle error
    }
} catch (error) {
    console.error('Error:', error);
    showNotification('error', 'Có lỗi xảy ra!');
}
```

## 📝 Notes

- ✅ Tất cả hàm đều là **async/await**
- ✅ Return **data object** khi thành công, **false** khi lỗi
- ✅ Tự động cập nhật UI sau mỗi thao tác
- ✅ Sử dụng AJAX, không reload trang
- ✅ Confirm dialog cho các thao tác xóa
- ✅ Console logging để debug

## 🔗 Related Files

- `resources/views/layouts/main.blade.php` - Global cart functions
- `resources/views/cart/cart.blade.php` - Cart page
- `resources/views/cart/_mini.blade.php` - Mini cart component
- `app/Http/Controllers/CartController.php` - Backend controller
- `routes/web.php` - Cart routes

## 🎯 Checklist hoàn thành

- [x] Hàm tăng số lượng
- [x] Hàm giảm số lượng
- [x] Tự động xóa khi quantity = 0
- [x] Confirm dialog trước khi xóa
- [x] Cập nhật UI realtime
- [x] Mini cart với quantity controls
- [x] Notification cho xóa sản phẩm
- [x] Error handling đầy đủ
- [x] Console logging
- [x] Expose globally
- [x] Documentation

---

**Ngày cập nhật:** 11/11/2025  
**Trạng thái:** ✅ Hoàn thành và test thành công
