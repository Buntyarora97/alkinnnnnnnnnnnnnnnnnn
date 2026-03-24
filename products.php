<?php
require_once 'includes/config.php';

$categorySlug = $_GET['category'] ?? null;
$searchQuery  = $_GET['search'] ?? null;

$allCategories = Category::getAll(true);

if ($categorySlug) {
    $filteredProducts = Product::getByCategory($categorySlug);
    $currentCategory  = Category::getBySlug($categorySlug);
    $pageTitle        = $currentCategory ? $currentCategory['name'] : 'Products';
} elseif ($searchQuery) {
    $filteredProducts = Product::search($searchQuery);
    $pageTitle        = 'Search Results';
} else {
    $filteredProducts = Product::getAll(true);
    $pageTitle        = 'All Products';
}

require_once 'includes/header.php';
?>

<section class="products-section">
    <div class="container">
        
        <div class="products-header" data-aos="fade-down">
            <h1><?php echo htmlspecialchars($pageTitle); ?></h1>
            <p>Premium Ayurvedic Wellness Products</p>
            <div class="header-line"></div>
        </div>

        <div class="category-filter" data-aos="fade-up">
            <a href="products.php" class="filter-chip <?php echo !$categorySlug ? 'active' : ''; ?>">
                <span class="chip-icon">✨</span>
                All Products
            </a>
            <?php foreach ($allCategories as $cat): ?>
                <a href="products.php?category=<?php echo htmlspecialchars($cat['slug']); ?>"
                   class="filter-chip <?php echo $categorySlug === $cat['slug'] ? 'active' : ''; ?>">
                   <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="products-grid">
            <?php foreach ($filteredProducts as $index => $product): ?>
                <?php
                $finalPrice      = $product['final_price'];
                $discountPercent = $product['discount_percent'];
                $fakeStock       = rand(3, 15);
                $fakeViews       = rand(5, 30);
                $animationDelay  = $index * 0.1;
                ?>

                <div class="product-card" data-aos="fade-up" data-aos-delay="<?php echo $animationDelay; ?>" style="--delay: <?php echo $animationDelay; ?>s">
                    
                    <div class="card-badges">
                        <?php if ($index < 2): ?>
                            <span class="badge bestseller">
                                <span class="badge-icon">🔥</span>
                                BEST SELLER
                            </span>
                        <?php endif; ?>

                        <?php if (!empty($product['offer_label'])): ?>
                            <span class="badge discount">
                                <?php echo htmlspecialchars($product['offer_label']); ?>
                            </span>
                        <?php elseif ($discountPercent > 0): ?>
                            <span class="badge discount">
                                <span class="discount-value"><?php echo $discountPercent; ?>%</span>
                                <span class="discount-text">OFF</span>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="wishlist-btn" onclick="toggleWishlist(<?php echo $product['id']; ?>)">
                        <svg class="heart-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </div>

                    <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="product-image">
                        <div class="image-shine"></div>
                        <img src="uploads/products/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             loading="lazy">
                        <div class="quick-view">
                            <span>Quick View</span>
                        </div>
                    </a>

                    <div class="product-info">
                        <div class="product-meta">
                            <span class="category-tag">Ayurvedic</span>
                        </div>

                        <h3 class="product-title">
                            <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </a>
                        </h3>

                        <?php if (!empty($product['reviews_count']) && $product['reviews_count'] > 0): ?>
                        <div class="product-rating">
                            <div class="stars">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <svg class="star <?php echo $i <= round($product['rating']) ? 'filled' : ''; ?>" viewBox="0 0 24 24">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                    </svg>
                                <?php endfor; ?>
                            </div>
                            <span class="rating-text"><?php echo number_format($product['rating'],1); ?> (<?php echo $product['reviews_count']; ?>)</span>
                        </div>
                        <?php endif; ?>

                        <div class="price-row">
                            <span class="price">₹<?php echo number_format($finalPrice, 0); ?></span>
                            <?php if ($discountPercent > 0): ?>
                                <span class="old-price">₹<?php echo number_format($product['price'], 0); ?></span>
                                <span class="save-tag">Save ₹<?php echo number_format($product['price'] - $finalPrice, 0); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="trust-indicators">
                            <div class="trust-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <span>Secure Payment</span>
                            </div>
                            <div class="trust-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                </svg>
                                <span>Free Shipping</span>
                            </div>
                        </div>

                        <?php if ($product['stock_qty'] > 0): ?>
                            <div class="urgency-bar">
                                <div class="urgency-content">
                                    <span class="pulse-dot"></span>
                                    <span class="urgency-text">Only <?php echo $fakeStock; ?> left</span>
                                    <span class="divider">•</span>
                                    <span class="views-count"><?php echo $fakeViews; ?> viewing now</span>
                                </div>
                                <div class="stock-progress">
                                    <div class="progress-fill" style="width: <?php echo ($fakeStock/20)*100; ?>%"></div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="product-actions">
                            <?php if ($product['stock_qty'] > 0): ?>
                                <form method="POST" action="cart.php" class="action-form">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-cart">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="9" cy="21" r="1"></circle>
                                            <circle cx="20" cy="21" r="1"></circle>
                                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                        </svg>
                                        <span>Add to Cart</span>
                                    </button>
                                </form>

                                <form method="POST" action="cart.php" class="action-form">
                                    <input type="hidden" name="action" value="buy_now">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-buy">
                                        <span>Buy Now</span>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                            <polyline points="12 5 19 12 12 19"></polyline>
                                        </svg>
                                    </button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-outofstock" disabled>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                    <span>Out of Stock</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($filteredProducts)): ?>
            <div class="empty-state" data-aos="fade-up">
                <div class="empty-icon">🔍</div>
                <h3>No products found</h3>
                <p>Try adjusting your search or category filter</p>
                <a href="products.php" class="btn btn-primary">View All Products</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Sticky Mobile Cart -->
<div class="sticky-cart" id="stickyCart">
    <div class="cart-content">
        <div class="cart-info">
            <span class="cart-icon">🛒</span>
            <span class="cart-count">0 items</span>
        </div>
        <a href="cart.php" class="cart-btn">View Cart →</a>
    </div>
</div>

<!-- Toast Notification -->
<div class="toast" id="toast">
    <div class="toast-content">
        <span class="toast-icon">✓</span>
        <span class="toast-message">Added to cart!</span>
    </div>
</div>

<script>
// Wishlist Toggle
function toggleWishlist(productId) {
    const btn = event.currentTarget;
    btn.classList.toggle('active');
    
    // Animation effect
    btn.style.transform = 'scale(1.3)';
    setTimeout(() => {
        btn.style.transform = 'scale(1)';
    }, 200);
}

// Sticky Cart Visibility
let lastScroll = 0;
const stickyCart = document.getElementById('stickyCart');

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > 300) {
        stickyCart.classList.add('visible');
    } else {
        stickyCart.classList.remove('visible');
    }
    
    lastScroll = currentScroll;
});

// Add to Cart Animation
document.querySelectorAll('.btn-cart').forEach(btn => {
    btn.addEventListener('click', function(e) {
        // Show toast
        const toast = document.getElementById('toast');
        toast.classList.add('show');
        
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
        
        // Button animation
        this.innerHTML = `
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span>Added!</span>
        `;
        this.style.background = '#10b981';
        
        setTimeout(() => {
            this.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <span>Add to Cart</span>
            `;
            this.style.background = '';
        }, 2000);
    });
});

// Smooth scroll for filter chips
document.querySelectorAll('.filter-chip').forEach(chip => {
    chip.addEventListener('click', function(e) {
        if (this.getAttribute('href') === 'products.php') return;
        
        document.querySelector('.products-section').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    });
});
</script>

<style>
/* ===== CSS VARIABLES ===== */
:root {
    --primary: #0f3d2e;
    --primary-light: #1a5f4a;
    --secondary: #ff9800;
    --danger: #e53935;
    --success: #10b981;
    --bg: #f8faf9;
    --card-bg: #ffffff;
    --text: #1a1a1a;
    --text-muted: #6b7280;
    --border: #e5e7eb;
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    --radius: 16px;
    --radius-sm: 8px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --transition-slow: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ===== BASE STYLES ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.products-section {
    padding: 60px 0;
    background: linear-gradient(135deg, #f8faf9 0%, #f0f4f3 100%);
    min-height: 100vh;
}

.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
}

/* ===== HEADER ===== */
.products-header {
    text-align: center;
    margin-bottom: 40px;
    position: relative;
}

.products-header h1 {
    font-size: clamp(2rem, 5vw, 3rem);
    color: var(--primary);
    font-weight: 800;
    margin-bottom: 12px;
    letter-spacing: -0.02em;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.products-header p {
    font-size: 1.125rem;
    color: var(--text-muted);
    font-weight: 500;
}

.header-line {
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, var(--secondary), var(--danger));
    margin: 20px auto 0;
    border-radius: 2px;
    position: relative;
    overflow: hidden;
}

.header-line::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    100% { left: 100%; }
}

/* ===== CATEGORY FILTER ===== */
.category-filter {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    margin-bottom: 50px;
    padding: 0 10px;
}

.filter-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 12px 24px;
    border-radius: 50px;
    background: var(--card-bg);
    color: var(--text-muted);
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 600;
    border: 2px solid var(--border);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.filter-chip::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    opacity: 0;
    transition: var(--transition);
    z-index: -1;
}

.filter-chip:hover,
.filter-chip.active {
    color: white;
    border-color: var(--primary);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.filter-chip:hover::before,
.filter-chip.active::before {
    opacity: 1;
}

.chip-icon {
    font-size: 1rem;
}

/* ===== PRODUCTS GRID ===== */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 30px;
    perspective: 1000px;
}

/* ===== PRODUCT CARD ===== */
.product-card {
    background: var(--card-bg);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition-slow);
    position: relative;
    display: flex;
    flex-direction: column;
    border: 1px solid var(--border);
    transform-style: preserve-3d;
    animation: fadeInUp 0.6s ease-out backwards;
    animation-delay: var(--delay, 0s);
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.product-card:hover {
    transform: translateY(-10px) rotateX(2deg);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-light);
}

/* Card shine effect */
.product-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 50%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, 0.4),
        transparent
    );
    transition: 0.5s;
    z-index: 10;
    pointer-events: none;
}

.product-card:hover::before {
    left: 100%;
}

/* ===== BADGES ===== */
.card-badges {
    position: absolute;
    top: 16px;
    left: 16px;
    right: 16px;
    display: flex;
    justify-content: space-between;
    z-index: 5;
    pointer-events: none;
}

.badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 6px 12px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    box-shadow: var(--shadow);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.badge.bestseller {
    background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
    color: white;
    right: 0;
    left: auto;
}

.badge.discount {
    background: linear-gradient(135deg, #e53935 0%, #c62828 100%);
    color: white;
    flex-direction: column;
    padding: 8px;
    min-width: 50px;
    text-align: center;
}

.discount-value {
    font-size: 1rem;
    font-weight: 800;
    line-height: 1;
}

.discount-text {
    font-size: 0.625rem;
    opacity: 0.9;
}

.badge-icon {
    font-size: 0.875rem;
}

/* ===== WISHLIST BUTTON ===== */
.wishlist-btn {
    position: absolute;
    top: 16px;
    right: 16px;
    width: 40px;
    height: 40px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: var(--shadow);
    z-index: 10;
    transition: var(--transition);
    border: none;
}

.wishlist-btn:hover {
    transform: scale(1.1);
    background: #fee2e2;
}

.wishlist-btn.active {
    background: #fee2e2;
}

.wishlist-btn.active .heart-icon {
    fill: #e53935;
    stroke: #e53935;
}

.heart-icon {
    width: 20px;
    height: 20px;
    color: #9ca3af;
    transition: var(--transition);
}

/* ===== PRODUCT IMAGE ===== */
.product-image {
    height: 280px;
    background: linear-gradient(135deg, #fafafa 0%, #f5f5f5 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    position: relative;
    overflow: hidden;
    text-decoration: none;
}

.image-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, 0.6),
        transparent
    );
    transition: 0.6s;
    z-index: 2;
}

.product-card:hover .image-shine {
    left: 100%;
}

.product-image img {
    max-height: 100%;
    max-width: 100%;
    object-fit: contain;
    transition: var(--transition-slow);
    z-index: 1;
}

.product-card:hover .product-image img {
    transform: scale(1.08) rotate(2deg);
}

.quick-view {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(15, 61, 46, 0.9);
    color: white;
    padding: 12px;
    text-align: center;
    font-weight: 600;
    transform: translateY(100%);
    transition: var(--transition);
    z-index: 3;
    backdrop-filter: blur(4px);
}

.product-card:hover .quick-view {
    transform: translateY(0);
}

/* ===== PRODUCT INFO ===== */
.product-info {
    padding: 24px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    flex: 1;
}

.product-meta {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.category-tag {
    font-size: 0.75rem;
    color: var(--primary);
    background: rgba(15, 61, 46, 0.1);
    padding: 4px 10px;
    border-radius: 20px;
    font-weight: 600;
}

.product-title {
    font-size: 1.125rem;
    font-weight: 700;
    line-height: 1.4;
    color: var(--text);
    min-height: 50px;
}

.product-title a {
    color: inherit;
    text-decoration: none;
    transition: var(--transition);
}

.product-title a:hover {
    color: var(--primary);
}

/* ===== RATING ===== */
.product-rating {
    display: flex;
    align-items: center;
    gap: 8px;
}

.stars {
    display: flex;
    gap: 2px;
}

.star {
    width: 16px;
    height: 16px;
    fill: #e5e7eb;
    stroke: none;
    transition: var(--transition);
}

.star.filled {
    fill: #fbbf24;
    animation: starPop 0.3s ease;
}

@keyframes starPop {
    50% { transform: scale(1.3); }
}

.rating-text {
    font-size: 0.875rem;
    color: var(--text-muted);
    font-weight: 500;
}

/* ===== PRICE ===== */
.price-row {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin: 4px 0;
}

.price {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--primary);
    letter-spacing: -0.02em;
}

.old-price {
    font-size: 1rem;
    text-decoration: line-through;
    color: var(--text-muted);
    position: relative;
}

.save-tag {
    font-size: 0.75rem;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-weight: 700;
}

/* ===== TRUST INDICATORS ===== */
.trust-indicators {
    display: flex;
    gap: 16px;
    padding: 12px 0;
    border-top: 1px dashed var(--border);
    border-bottom: 1px dashed var(--border);
}

.trust-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.75rem;
    color: var(--text-muted);
    font-weight: 500;
}

.trust-item svg {
    width: 14px;
    height: 14px;
    color: var(--success);
}

/* ===== URGENCY BAR ===== */
.urgency-bar {
    background: linear-gradient(135deg, #fef3f2 0%, #fee2e2 100%);
    border-radius: var(--radius-sm);
    padding: 10px 12px;
    border-left: 3px solid var(--danger);
}

.urgency-content {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--danger);
    margin-bottom: 6px;
}

.pulse-dot {
    width: 8px;
    height: 8px;
    background: var(--danger);
    border-radius: 50%;
    animation: pulseDot 1.5s infinite;
    box-shadow: 0 0 0 0 rgba(229, 57, 53, 0.7);
}

@keyframes pulseDot {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(229, 57, 53, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(229, 57, 53, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(229, 57, 53, 0); }
}

.divider {
    opacity: 0.5;
}

.views-count {
    color: var(--text-muted);
    font-weight: 500;
}

.stock-progress {
    height: 4px;
    background: rgba(229, 57, 53, 0.2);
    border-radius: 2px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--danger), #ff6b6b);
    border-radius: 2px;
    transition: width 1s ease;
    animation: progressShine 2s infinite;
}

@keyframes progressShine {
    0% { filter: brightness(1); }
    50% { filter: brightness(1.2); }
    100% { filter: brightness(1); }
}

/* ===== ACTION BUTTONS ===== */
.product-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: auto;
    padding-top: 16px;
}

.action-form {
    margin: 0;
}

.btn {
    width: 100%;
    padding: 14px 20px;
    border: none;
    border-radius: var(--radius-sm);
    font-size: 0.9375rem;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.btn svg {
    width: 18px;
    height: 18px;
    transition: var(--transition);
}

.btn-cart {
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    color: var(--text);
    border: 2px solid var(--border);
}

.btn-cart:hover {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.btn-cart:hover svg {
    transform: rotate(-10deg);
}

.btn-buy {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    color: white;
    box-shadow: 0 4px 6px -1px rgba(15, 61, 46, 0.3);
}

.btn-buy:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px -5px rgba(15, 61, 46, 0.4);
}

.btn-buy:hover svg {
    transform: translateX(4px);
}

.btn-outofstock {
    grid-column: 1 / -1;
    background: #f3f4f6;
    color: #9ca3af;
    cursor: not-allowed;
    border: 2px dashed #d1d5db;
}

/* ===== STICKY CART ===== */
.sticky-cart {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: white;
    box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.15);
    padding: 16px 20px;
    z-index: 1000;
    transform: translateY(100%);
    transition: transform 0.3s ease;
    border-top: 3px solid var(--primary);
}

.sticky-cart.visible {
    transform: translateY(0);
}

.cart-content {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.cart-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.cart-icon {
    font-size: 1.5rem;
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}

.cart-count {
    font-weight: 700;
    color: var(--text);
}

.cart-btn {
    background: var(--primary);
    color: white;
    padding: 12px 24px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    transition: var(--transition);
    box-shadow: var(--shadow);
}

.cart-btn:hover {
    background: var(--primary-light);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

/* ===== TOAST NOTIFICATION ===== */
.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background: white;
    padding: 16px 24px;
    border-radius: var(--radius-sm);
    box-shadow: var(--shadow-xl);
    display: flex;
    align-items: center;
    gap: 12px;
    z-index: 9999;
    transform: translateX(400px);
    opacity: 0;
    transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    border-left: 4px solid var(--success);
}

.toast.show {
    transform: translateX(0);
    opacity: 1;
}

.toast-icon {
    width: 24px;
    height: 24px;
    background: var(--success);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

.toast-message {
    font-weight: 600;
    color: var(--text);
}

/* ===== EMPTY STATE ===== */
.empty-state {
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    margin: 40px 0;
}

.empty-icon {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state h3 {
    font-size: 1.5rem;
    color: var(--text);
    margin-bottom: 8px;
}

.empty-state p {
    color: var(--text-muted);
    margin-bottom: 24px;
}

.btn-primary {
    background: var(--primary);
    color: white;
    padding: 14px 32px;
    border-radius: 50px;
    text-decoration: none;
    display: inline-block;
    font-weight: 700;
    transition: var(--transition);
}

.btn-primary:hover {
    background: var(--primary-light);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

/* ===== RESPONSIVE DESIGN ===== */
@media (max-width: 1200px) {
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 24px;
    }
}

@media (max-width: 768px) {
    .products-section {
        padding: 40px 0;
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 20px;
    }
    
    .category-filter {
        gap: 8px;
        margin-bottom: 30px;
    }
    
    .filter-chip {
        padding: 10px 18px;
        font-size: 0.8125rem;
    }
    
    .product-image {
        height: 240px;
    }
    
    .product-actions {
        grid-template-columns: 1fr;
    }
    
    .btn span {
        display: none;
    }
    
    .btn svg {
        width: 24px;
        height: 24px;
    }
    
    .trust-indicators {
        flex-direction: column;
        gap: 8px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 12px;
    }
    
    .products-grid {
        grid-template-columns: 1fr;
    }
    
    .product-card {
        max-width: 100%;
    }
    
    .wishlist-btn {
        top: 12px;
        right: 12px;
        width: 36px;
        height: 36px;
    }
    
    .sticky-cart {
        padding: 12px 16px;
    }
    
    .cart-btn {
        padding: 10px 18px;
        font-size: 0.875rem;
    }
}

/* ===== SCROLLBAR STYLING ===== */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: var(--primary);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--primary-light);
}

/* ===== SELECTION STYLING ===== */
::selection {
    background: rgba(15, 61, 46, 0.2);
    color: var(--primary);
}
</style>

<!-- AOS Animation Library (Add in header.php) -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 600,
        once: true,
        offset: 50
    });
</script>