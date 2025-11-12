

<?php $__env->startSection('title', 'Tất cả sản phẩm - Interior Shop'); ?>

<?php $__env->startSection('content'); ?>
<div class="products-page">
    <div class="products-container">
        <!-- SIDEBAR FILTERS -->
        <?php echo $__env->make('partials.product-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        
        <!-- MAIN CONTENT -->
        <main class="products-main">
            <!-- BREADCRUMB -->
            <div class="breadcrumb">
                <a href="<?php echo e(url('/')); ?>">Trang chủ</a>
                <span class="separator">/</span>
                <span class="current">Tất cả sản phẩm</span>
            </div>
            
            <!-- TOOLBAR -->
            <div class="products-toolbar">
                <div class="toolbar-left">
                    <h1 class="page-title">Tất cả sản phẩm</h1>
                    <span class="products-count">(<?php echo e($products->total()); ?> sản phẩm)</span>
                </div>
                
                <div class="toolbar-right">
                    <label class="sort-label">Sắp xếp theo:</label>
                    <select id="sortSelect" onchange="changeSortAjax()" class="sort-select">
                        <option value="latest" <?php echo e($sortBy == 'latest' ? 'selected' : ''); ?>>Mới nhất</option>
                        <option value="best_seller" <?php echo e($sortBy == 'best_seller' ? 'selected' : ''); ?>>Bán chạy nhất</option>
                        <option value="highest_rating" <?php echo e($sortBy == 'highest_rating' ? 'selected' : ''); ?>>Đánh giá cao nhất</option>
                        <option value="price_asc" <?php echo e($sortBy == 'price_asc' ? 'selected' : ''); ?>>Giá: Thấp đến cao</option>
                        <option value="price_desc" <?php echo e($sortBy == 'price_desc' ? 'selected' : ''); ?>>Giá: Cao đến thấp</option>
                        <option value="name_asc" <?php echo e($sortBy == 'name_asc' ? 'selected' : ''); ?>>Tên: A-Z</option>
                        <option value="name_desc" <?php echo e($sortBy == 'name_desc' ? 'selected' : ''); ?>>Tên: Z-A</option>
                    </select>
                </div>
            </div>
            
            <!-- PRODUCTS GRID -->
            <?php if($products->count() > 0): ?>
                <div class="products-grid wireframe-products-grid-page">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if (isset($component)) { $__componentOriginal418f2284f17879ae4af9328c64b56b28 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal418f2284f17879ae4af9328c64b56b28 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card-wireframe','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card-wireframe'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal418f2284f17879ae4af9328c64b56b28)): ?>
<?php $attributes = $__attributesOriginal418f2284f17879ae4af9328c64b56b28; ?>
<?php unset($__attributesOriginal418f2284f17879ae4af9328c64b56b28); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal418f2284f17879ae4af9328c64b56b28)): ?>
<?php $component = $__componentOriginal418f2284f17879ae4af9328c64b56b28; ?>
<?php unset($__componentOriginal418f2284f17879ae4af9328c64b56b28); ?>
<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                
                <!-- Pagination -->
                <div class="pagination-wrapper">
                    <?php echo e($products->links()); ?>

                </div>
            <?php else: ?>
                <div class="no-products">
                    <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="1.5">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <h3>Không tìm thấy sản phẩm</h3>
                    <p>Hãy thử thay đổi bộ lọc hoặc tìm kiếm từ khóa khác</p>
                    <button onclick="clearFiltersAjax()" class="btn-clear-filters">Xóa bộ lọc</button>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- Quick View Modal -->
<div class="quick-view-modal" id="quickViewModal">
    <div class="quick-view-content">
        <button class="quick-view-close" onclick="closeQuickView()">×</button>
        <div class="quick-view-body" id="quickViewBody">
            <!-- Content will be loaded dynamically -->
            <div style="text-align: center; padding: 60px; color: #999;">
                <p>Đang tải...</p>
            </div>
        </div>
    </div>
</div>

<!-- Comparison Floating Button -->
<button class="compare-float-btn" id="compareFloatBtn" style="display: none;" onclick="CompareManager.openComparisonModal()">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
    </svg>
    So sánh
    <span class="compare-count-badge" id="compareCountBadge">0</span>
</button>

<!-- Comparison Modal -->
<div class="comparison-modal-overlay" id="comparisonModal">
    <div class="comparison-modal">
        <div class="comparison-modal-header">
            <h2>🔄 So sánh sản phẩm</h2>
            <div>
                <button class="btn-clear-compare" onclick="CompareManager.clearCompare()">Xóa tất cả</button>
                <button class="comparison-modal-close" onclick="CompareManager.closeComparisonModal()">×</button>
            </div>
        </div>
        <div class="comparison-modal-body" id="comparisonTableContainer">
            <table class="comparison-table" id="comparisonTable">
                <tbody>
                    <!-- Dynamic content -->
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/products-list.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/quick-view.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/comparison.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<!-- AJAX Filter Script -->
<script src="<?php echo e(asset('js/products-filter.js')); ?>"></script>

<script>
    // Wishlist functionality (placeholder - will be implemented later)
    function toggleWishlist(productId) {
        const button = event.currentTarget;
        
        // Use the global toggleWishlist from body.blade.php if available
        if (typeof window.toggleWishlist === 'function' && window.toggleWishlist !== toggleWishlist) {
            window.toggleWishlist(productId);
        } else {
            button.classList.toggle('active');
        }
    }
    
    // Buy now function - adds to cart then redirects to checkout
    function buyNowProduct(productId) {
        // Use the global buyNow function from header
        if (typeof buyNow === 'function') {
            buyNow(productId, 1);
        } else {
            // Fallback: check authentication and show modal or redirect
            if (!window.isAuthenticated) {
                if (typeof showAuthModal === 'function') {
                    showAuthModal();
                } else {
                    window.location.href = '<?php echo e(route("login")); ?>';
                }
                return;
            }
            
            // If buyNow not found, use addToCart and redirect
            if (typeof addToCart === 'function') {
                addToCart(productId, 1);
                setTimeout(() => {
                    window.location.href = '<?php echo e(url("/checkout")); ?>';
                }, 800);
            } else {
                window.toast.error('Vui lòng thử lại sau!');
            }
        }
    }
</script>

<!-- Quick View Script -->
<script src="<?php echo e(asset('js/quick-view.js')); ?>"></script>

<!-- Comparison Script -->
<script src="<?php echo e(asset('js/comparison.js')); ?>"></script>

<style>
    /* Wireframe Grid for Products Index - FIXED SIZE like home */
    .wireframe-products-grid-page {
        display: grid !important;
        grid-template-columns: repeat(auto-fit, 320px) !important;
        gap: 24px;
        justify-content: start;
    }

    /* NO change when sidebar expands - cards stay same size */
    body:has(.sidebar:hover:not(.sidebar-locked)) .wireframe-products-grid-page,
    body:has(.sidebar.sidebar-locked) .wireframe-products-grid-page {
        grid-template-columns: repeat(auto-fit, 320px) !important;
        gap: 24px;
    }

    @media (max-width: 1400px) {
        .wireframe-products-grid-page {
            grid-template-columns: repeat(auto-fit, 300px) !important;
            gap: 20px;
        }
        
        body:has(.sidebar:hover:not(.sidebar-locked)) .wireframe-products-grid-page,
        body:has(.sidebar.sidebar-locked) .wireframe-products-grid-page {
            grid-template-columns: repeat(auto-fit, 300px) !important;
        }
    }

    @media (max-width: 1200px) {
        .wireframe-products-grid-page {
            grid-template-columns: repeat(auto-fit, 280px) !important;
            gap: 18px;
        }
    }

    @media (max-width: 768px) {
        .wireframe-products-grid-page {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) !important;
            gap: 16px;
        }
    }

    @media (max-width: 576px) {
        .wireframe-products-grid-page {
            grid-template-columns: 1fr !important;
            gap: 16px;
        }
    }
</style>

<script>
    // Initialize Comparison on page load
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof CompareManager !== 'undefined') {
            CompareManager.init();
        }
    });
</script>

<!-- Recently Viewed Products -->
<?php echo $__env->make('partials.recently-viewed', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laravel-app - Copy - Copy\resources\views/products/index.blade.php ENDPATH**/ ?>