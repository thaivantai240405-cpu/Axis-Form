<!-- SIDEBAR FILTERS -->
<aside class="filter-sidebar">
    <div class="filter-header">
        <h3>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="4" y1="6" x2="20" y2="6"></line>
                <line x1="4" y1="12" x2="20" y2="12"></line>
                <line x1="4" y1="18" x2="20" y2="18"></line>
            </svg>
            Bộ lọc
        </h3>
        <button onclick="clearFiltersAjax()" class="clear-all-btn">Xóa tất cả</button>
    </div>
    
    <form id="filterForm" method="GET" action="<?php echo e(route('products.index')); ?>">
        <!-- DANH MỤC -->
        <div class="filter-section">
            <h4 class="filter-title">Danh mục sản phẩm</h4>
            <div class="filter-options">
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="filter-checkbox">
                        <input type="radio" name="category" value="<?php echo e($category); ?>" 
                            <?php echo e(request('category') == $category ? 'checked' : ''); ?>

                            onchange="submitFiltersAjax()">
                        <span class="checkmark"></span>
                        <span class="label-text"><?php echo e($category); ?></span>
                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        
        <!-- GIÁ -->
        <div class="filter-section">
            <h4 class="filter-title">Khoảng giá</h4>
            <div class="price-range-container">
                <div class="price-inputs-wrapper">
                    <input type="number" name="min_price" id="minPrice" 
                        placeholder="Từ" 
                        value="<?php echo e(request('min_price')); ?>"
                        min="0" 
                        max="<?php echo e($maxPrice); ?>"
                        class="price-input">
                    <span class="price-separator">-</span>
                    <input type="number" name="max_price" id="maxPrice" 
                        placeholder="Đến" 
                        value="<?php echo e(request('max_price')); ?>"
                        min="0" 
                        max="<?php echo e($maxPrice); ?>"
                        class="price-input">
                </div>
                <button type="button" onclick="applyPriceFilterAjax()" class="apply-price-btn">Áp dụng</button>
                
                <!-- Quick Price Filters -->
                <div class="quick-price-filters">
                    <button type="button" onclick="setQuickPriceAjax(0, 2000000)" class="quick-price-btn">Dưới 2 triệu</button>
                    <button type="button" onclick="setQuickPriceAjax(2000000, 5000000)" class="quick-price-btn">2 - 5 triệu</button>
                    <button type="button" onclick="setQuickPriceAjax(5000000, 10000000)" class="quick-price-btn">5 - 10 triệu</button>
                    <button type="button" onclick="setQuickPriceAjax(10000000, 999999999)" class="quick-price-btn">Trên 10 triệu</button>
                </div>
            </div>
        </div>
        
        <!-- ĐÁNH GIÁ -->
        <div class="filter-section">
            <h4 class="filter-title">Đánh giá</h4>
            <div class="filter-options">
                <label class="filter-checkbox rating-filter">
                    <input type="radio" name="rating" value="5" 
                        <?php echo e(request('rating') == '5' ? 'checked' : ''); ?>

                        onchange="submitFiltersAjax()">
                    <span class="checkmark"></span>
                    <span class="label-text">
                        <span class="stars" style="color: #ffa41c;">★★★★★</span>
                        <span style="color: #666; font-size: 13px; margin-left: 4px;">5 sao</span>
                    </span>
                </label>
                <label class="filter-checkbox rating-filter">
                    <input type="radio" name="rating" value="4" 
                        <?php echo e(request('rating') == '4' ? 'checked' : ''); ?>

                        onchange="submitFiltersAjax()">
                    <span class="checkmark"></span>
                    <span class="label-text">
                        <span class="stars" style="color: #ffa41c;">★★★★</span>
                        <span style="color: #666; font-size: 13px; margin-left: 4px;">☆</span>
                        <span style="color: #666; font-size: 13px; margin-left: 4px;">trở lên</span>
                    </span>
                </label>
                <label class="filter-checkbox rating-filter">
                    <input type="radio" name="rating" value="3" 
                        <?php echo e(request('rating') == '3' ? 'checked' : ''); ?>

                        onchange="submitFiltersAjax()">
                    <span class="checkmark"></span>
                    <span class="label-text">
                        <span class="stars" style="color: #ffa41c;">★★★</span>
                        <span style="color: #666; font-size: 13px; margin-left: 4px;">☆☆</span>
                        <span style="color: #666; font-size: 13px; margin-left: 4px;">trở lên</span>
                    </span>
                </label>
            </div>
        </div>
        
        <!-- THƯƠNG HIỆU -->
        <div class="filter-section">
            <h4 class="filter-title">Thương hiệu</h4>
            <div class="filter-options scrollable">
                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="filter-checkbox">
                        <input type="checkbox" name="brand[]" value="<?php echo e($brand); ?>"
                            <?php echo e(in_array($brand, request('brand', [])) ? 'checked' : ''); ?>

                            onchange="submitFiltersAjax()">
                        <span class="checkmark"></span>
                        <span class="label-text"><?php echo e($brand); ?></span>
                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        
        <!-- Hidden sort input -->
        <input type="hidden" name="sort" id="sortInput" value="<?php echo e(request('sort', 'latest')); ?>">
    </form>
</aside>
<?php /**PATH D:\laravel-app - Copy - Copy\resources\views/partials/product-sidebar.blade.php ENDPATH**/ ?>