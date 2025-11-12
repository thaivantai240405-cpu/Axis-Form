# 🌐 API DOCUMENTATION - Laravel E-commerce

## 📋 TỔNG QUAN

**Có 2 loại API trong project:**
1. **RESTful API** (trả về JSON) - Prefix `/api/*`
2. **AJAX Routes** (trả về HTML hoặc JSON) - Routes thông thường

---

## 🔥 RESTFUL API (JSON Response)

### **1. Product Search Autocomplete**

```javascript
// Endpoint
GET /api/products/search?q={search_term}

// File sử dụng
- Không có file nào dùng (Đã chuẩn bị sẵn cho future)

// Controller
ProductController::searchAutocomplete()

// Response format
{
  "products": [
    {
      "id": 1,
      "ten_sanpham": "Ghế Sofa Da",
      "gia": 12500000,
      "anh_sanpham": "/img/products/sofa.jpg",
      "slug": "ghe-sofa-da"
    }
  ]
}

// Mục đích
Tự động gợi ý sản phẩm khi user gõ vào search box
```

---

### **2. Product Quick View**

```javascript
// Endpoint
GET /api/products/{id}/quick-view

// File sử dụng
✅ public/js/quick-view.js (dòng 14)
✅ public/js/comparison.js (dòng 273)

// Controller
ProductController::quickView($id)

// Example Request
fetch('/api/products/5/quick-view')

// Response format
{
  "success": true,
  "product": {
    "id": 5,
    "ten_sanpham": "Ghế Eames",
    "gia": 2500000,
    "gia_goc": 3000000,
    "so_luong": 15,
    "anh_sanpham": "/img/products/eames.jpg",
    "mo_ta": "Ghế thiết kế hiện đại...",
    "thuong_hieu": "Eames",
    "loai_sanpham": "Ghế",
    "rating": 4.5,
    "reviews_count": 23
  }
}

// Mục đích
1. Hiển thị modal quick view khi click "Xem nhanh"
2. Load thông tin sản phẩm trong comparison modal
```

---

### **3. Coupon Validation**

```javascript
// Endpoint
POST /api/coupons/validate

// File sử dụng
- Chưa tích hợp vào checkout (đang chuẩn bị)

// Controller
CouponController::validate()

// Request body
{
  "code": "SUMMER2025",
  "order_total": 5000000
}

// Response format (Success)
{
  "valid": true,
  "coupon": {
    "code": "SUMMER2025",
    "type": "percent",
    "value": 20,
    "discount_amount": 1000000
  },
  "message": "Mã giảm giá hợp lệ"
}

// Response format (Error)
{
  "valid": false,
  "message": "Mã giảm giá không tồn tại"
}

// Mục đích
Validate mã giảm giá trước khi apply vào đơn hàng
```

---

## 🚀 AJAX ROUTES (HTML/JSON Response)

### **4. Product Filtering (AJAX)**

```javascript
// Endpoint
GET /products?category={cat}&brand[]={b1}&price_min={min}&price_max={max}&rating={r}&sort={s}

// File sử dụng
✅ public/js/products-filter.js (dòng 80-82)
   - Sử dụng XMLHttpRequest (old-school AJAX)

// Controller
ProductController::index()

// Example Request
const xhr = new XMLHttpRequest();
xhr.open('GET', '/products?category=sofa&brand[]=Eames&price_min=1000000&price_max=5000000&rating=4&sort=price_asc', true);
xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

// Response format (AJAX request)
Returns HTML fragment (product cards only)

// Response format (Normal request)
Returns full HTML page with Blade template

// Mục đích
Filter sản phẩm theo category, brand, price, rating không reload trang
```

---

### **5. Wishlist Toggle**

```javascript
// Endpoint
POST /wishlist/toggle

// File sử dụng
✅ resources/views/products/index.blade.php (inline script)
✅ resources/views/products/show.blade.php (inline script)

// Controller
WishlistController::toggle()

// Request body
{
  "product_id": 5,
  "_token": "csrf_token"
}

// Response format
{
  "success": true,
  "action": "added",  // hoặc "removed"
  "message": "Đã thêm vào wishlist"
}

// Example Usage
fetch('/wishlist/toggle', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({ product_id: productId })
})

// Mục đích
Thêm/xóa sản phẩm khỏi wishlist với icon trái tim đổi màu real-time
```

---

### **6. Get Wishlist IDs**

```javascript
// Endpoint
GET /wishlist/ids

// File sử dụng
✅ resources/views/products/index.blade.php (inline script)
   - Load khi trang products load để hiển thị icon trái tim đúng

// Controller
WishlistController::getWishlistIds()

// Response format
{
  "wishlist_ids": [1, 5, 12, 23, 45]
}

// Example Usage
fetch('/wishlist/ids')
    .then(res => res.json())
    .then(data => {
        // Mark products as in wishlist
        data.wishlist_ids.forEach(id => {
            document.querySelector(`[data-product-id="${id}"] .wishlist-icon`).classList.add('active');
        });
    });

// Mục đích
Hiển thị icon trái tim đỏ cho products đã có trong wishlist
```

---

### **7. Cart Add**

```javascript
// Endpoint
POST /cart/add

// File sử dụng
✅ resources/views/products/show.blade.php (inline script)

// Controller
CartController::add()

// Request body
{
  "product_id": 5,
  "quantity": 2,
  "_token": "csrf_token"
}

// Response format
{
  "success": true,
  "message": "Đã thêm vào giỏ hàng",
  "cart_count": 5
}

// Mục đích
Thêm sản phẩm vào cart và update badge số lượng real-time
```

---

### **8. Cart Update**

```javascript
// Endpoint
POST /cart/update

// File sử dụng
✅ resources/views/cart/index.blade.php (inline script)

// Controller
CartController::update()

// Request body
{
  "product_id": 5,
  "quantity": 3,
  "_token": "csrf_token"
}

// Response format
{
  "success": true,
  "message": "Đã cập nhật giỏ hàng",
  "subtotal": 7500000,
  "total": 7500000
}

// Mục đích
Update số lượng sản phẩm trong cart và tính lại tổng tiền real-time
```

---

### **9. Cart Remove**

```javascript
// Endpoint
POST /cart/remove

// File sử dụng
✅ resources/views/cart/index.blade.php (inline script)

// Controller
CartController::remove()

// Request body
{
  "product_id": 5,
  "_token": "csrf_token"
}

// Response format
{
  "success": true,
  "message": "Đã xóa sản phẩm khỏi giỏ hàng"
}

// Mục đích
Xóa sản phẩm khỏi cart và cập nhật UI real-time
```

---

### **10. Cart Get (Get Cart Data)**

```javascript
// Endpoint
GET /cart/get

// File sử dụng
- Chưa sử dụng (đang chuẩn bị cho mobile app hoặc API)

// Controller
CartController::getCart()

// Response format
{
  "items": [
    {
      "product_id": 5,
      "ten_sanpham": "Ghế Eames",
      "gia": 2500000,
      "quantity": 2,
      "subtotal": 5000000
    }
  ],
  "total": 5000000,
  "count": 2
}

// Mục đích
API để lấy thông tin giỏ hàng (dành cho mobile app hoặc external integration)
```

---

### **11. Review Like**

```javascript
// Endpoint
POST /reviews/{id}/like

// File sử dụng
✅ resources/views/products/show.blade.php (inline script trong review section)

// Controller
ReviewController::like($id)

// Request body
{
  "_token": "csrf_token"
}

// Response format
{
  "success": true,
  "likes": 15,
  "message": "Đã thích review"
}

// Mục đích
Like review và update số lượng likes real-time
```

---

### **12. Review Dislike**

```javascript
// Endpoint
POST /reviews/{id}/dislike

// File sử dụng
✅ resources/views/products/show.blade.php (inline script)

// Controller
ReviewController::dislike($id)

// Response format
{
  "success": true,
  "dislikes": 3,
  "message": "Đã không thích review"
}

// Mục đích
Dislike review và update số lượng dislikes real-time
```

---

### **13. Review Report**

```javascript
// Endpoint
POST /reviews/{id}/report

// File sử dụng
✅ resources/views/products/show.blade.php (inline script)

// Controller
ReviewController::report($id)

// Request body
{
  "reason": "Spam",
  "_token": "csrf_token"
}

// Response format
{
  "success": true,
  "message": "Đã báo cáo review"
}

// Mục đích
Report review vi phạm để admin kiểm tra
```

---

## 📊 TỔNG HỢP API USAGE

### **Theo Công Nghệ:**

| Công nghệ | Số API | Files sử dụng |
|-----------|--------|---------------|
| **XMLHttpRequest** | 1 | products-filter.js |
| **Fetch API** | 12 | comparison.js, quick-view.js, blade templates |
| **Form Submit (AJAX)** | 5 | Cart, Wishlist, Review actions |

---

### **Theo Chức Năng:**

| Chức năng | Số API | Loại |
|-----------|--------|------|
| **Products** | 3 | GET (search, quick-view, filter) |
| **Cart** | 4 | POST (add, update, remove), GET (get) |
| **Wishlist** | 3 | POST (toggle, remove), GET (ids) |
| **Reviews** | 3 | POST (like, dislike, report) |
| **Coupons** | 1 | POST (validate) |

---

### **Theo Response Type:**

| Type | Số API | Examples |
|------|--------|----------|
| **JSON** | 12 | Tất cả API trừ product filter |
| **HTML Fragment** | 1 | Product filter (AJAX) |

---

## 🔐 AUTHENTICATION REQUIREMENTS

### **Public APIs (không cần login):**
- ✅ `GET /api/products/search`
- ✅ `GET /api/products/{id}/quick-view`
- ✅ `POST /api/coupons/validate`
- ✅ `GET /products` (filter)

### **Protected APIs (cần login):**
- 🔒 `POST /wishlist/toggle`
- 🔒 `GET /wishlist/ids`
- 🔒 `POST /cart/add`
- 🔒 `POST /cart/update`
- 🔒 `POST /cart/remove`
- 🔒 `GET /cart/get`
- 🔒 `POST /reviews/{id}/like`
- 🔒 `POST /reviews/{id}/dislike`
- 🔒 `POST /reviews/{id}/report`

---

## 💡 EXAMPLE USAGE

### **1. Fetch API (Modern)**

```javascript
// Example 1: Quick View Modal
async function loadQuickView(productId) {
    try {
        const response = await fetch(`/api/products/${productId}/quick-view`);
        const data = await response.json();
        
        if (data.success) {
            displayQuickViewModal(data.product);
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

// Example 2: Wishlist Toggle
async function toggleWishlist(productId) {
    try {
        const response = await fetch('/wishlist/toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ product_id: productId })
        });
        
        const data = await response.json();
        
        if (data.success) {
            updateWishlistIcon(productId, data.action);
            showToast(data.message);
        }
    } catch (error) {
        console.error('Error:', error);
    }
}
```

---

### **2. XMLHttpRequest (Legacy)**

```javascript
// Example: Product Filter (products-filter.js)
function filterProducts(url) {
    const xhr = new XMLHttpRequest();
    
    xhr.open('GET', url, true);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            // Replace product grid with new HTML
            document.getElementById('products-grid').innerHTML = xhr.responseText;
        }
    };
    
    xhr.onerror = function() {
        console.error('Request failed');
    };
    
    xhr.send();
}
```

---

## 🎯 API RESPONSE PATTERNS

### **Success Response:**
```json
{
  "success": true,
  "data": { ... },
  "message": "Success message"
}
```

### **Error Response:**
```json
{
  "success": false,
  "message": "Error message",
  "errors": {
    "field": ["validation error"]
  }
}
```

### **Product Data Format:**
```json
{
  "id": 5,
  "ten_sanpham": "Product Name",
  "gia": 2500000,
  "gia_goc": 3000000,
  "so_luong": 15,
  "anh_sanpham": "/img/products/image.jpg",
  "mo_ta": "Description...",
  "thuong_hieu": "Brand",
  "loai_sanpham": "Category",
  "rating": 4.5,
  "reviews_count": 23
}
```

---

## 📈 PERFORMANCE CONSIDERATIONS

### **1. AJAX Request Optimization**
- ✅ **Debouncing:** Search autocomplete (300ms delay)
- ✅ **Request Cancellation:** Cancel previous request nếu user gõ tiếp
- ✅ **Loading Indicators:** Hiển thị spinner khi loading
- ✅ **Error Handling:** Try-catch và hiển thị thông báo lỗi

### **2. Caching Strategy**
- 🔄 **LocalStorage:** Comparison list (persistent)
- 🔄 **Session Storage:** Cart data
- 🔄 **In-memory Cache:** Wishlist IDs (load 1 lần khi trang load)

### **3. Network Efficiency**
- ⚡ **Lazy Loading:** Load product images khi scroll
- ⚡ **Pagination:** 20 products per page
- ⚡ **Selective Fields:** API chỉ trả về fields cần thiết

---

## 🔧 CSRF PROTECTION

**Tất cả POST/PUT/DELETE requests phải có CSRF token:**

```javascript
// Method 1: Meta tag
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

fetch('/api/endpoint', {
    method: 'POST',
    headers: {
        'X-CSRF-TOKEN': csrfToken
    }
});

// Method 2: Hidden input (Form)
<input type="hidden" name="_token" value="{{ csrf_token() }}">
```

---

## 📝 FUTURE APIs (Planned)

### **Chưa implement:**
1. ❌ `GET /api/products/autocomplete` - Search suggestions
2. ❌ `POST /api/cart/apply-coupon` - Apply coupon to cart
3. ❌ `GET /api/orders/{id}/tracking` - Track order status
4. ❌ `POST /api/reviews/{id}/images` - Upload review images separately
5. ❌ `GET /api/stats/dashboard` - Admin dashboard statistics

---

## 🎓 KEY LEARNINGS

### **API Design Principles Followed:**

1. ✅ **RESTful Naming:** `/api/products/{id}` not `/getProduct.php?id=5`
2. ✅ **HTTP Methods:** GET (read), POST (create), PUT (update), DELETE (delete)
3. ✅ **JSON Response:** Consistent format với `success`, `data`, `message`
4. ✅ **Error Handling:** Proper HTTP status codes (200, 400, 404, 500)
5. ✅ **CSRF Protection:** Tất cả mutation requests có CSRF token
6. ✅ **Authentication:** Middleware kiểm tra login cho protected routes

### **Why Two API Styles?**

**RESTful API (`/api/*`):**
- Trả về JSON
- Designed cho SPA, mobile app
- Reusable across platforms
- Example: `/api/products/{id}/quick-view`

**AJAX Routes (thông thường):**
- Có thể trả về HTML hoặc JSON
- Laravel tự phát hiện AJAX request (via `X-Requested-With` header)
- Dùng cho progressive enhancement
- Example: `/products` (filter với AJAX)

---

## 🚀 SUMMARY

| Metric | Value |
|--------|-------|
| **Total APIs** | 13 APIs |
| **RESTful JSON APIs** | 3 APIs |
| **AJAX Routes** | 10 APIs |
| **Protected APIs** | 9 APIs |
| **Public APIs** | 4 APIs |
| **JavaScript Files Using APIs** | 5 files |
| **Technologies** | XMLHttpRequest, Fetch API, FormData |

---

📅 **Last Updated:** October 28, 2025  
📖 **Related Docs:** WEBSITE_FEATURES_AND_TECHNOLOGIES.md, QUICK_TECH_REFERENCE.md
