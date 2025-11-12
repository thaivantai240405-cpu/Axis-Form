# TEST LOGIN REQUIRED MODAL

## Cách test trong Console:

1. Mở Console (F12)
2. Gõ lệnh:

```javascript
// Test 1: Kiểm tra modal có tồn tại không
document.getElementById('loginRequiredModal')

// Test 2: Kiểm tra trạng thái đăng nhập
window.isAuthenticated

// Test 3: Gọi trực tiếp hàm hiển thị modal
showLoginRequiredModal()

// Test 4: Kiểm tra function có tồn tại không
typeof showLoginRequiredModal
```

## Kết quả mong đợi:

- Test 1: Phải trả về `<div>` element
- Test 2: Phải là `false` (nếu đã đăng xuất)
- Test 3: Modal phải hiện lên
- Test 4: Phải là `"function"`

## Nếu Test 3 không hiện modal:

Thử lệnh này để force display:
```javascript
const modal = document.getElementById('loginRequiredModal');
modal.style.display = 'flex';
modal.style.zIndex = '999999';
```
