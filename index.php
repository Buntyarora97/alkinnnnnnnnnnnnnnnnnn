<?php
    require_once __DIR__ . '/includes/config.php';
    $pageTitle = 'Home';
    
    try {
        $heroSlides = Hero::getAll(true);
    } catch (Exception $e) {
        error_log("Hero Error: " . $e->getMessage());
        $heroSlides = [];
    }
    
    try {
        $featuredProducts = Product::getFeatured(12);
    } catch (Exception $e) {
        error_log("Featured Products Error: " . $e->getMessage());
        $featuredProducts = [];
    }

    try {
        $newArrivals = Product::getNewArrivals(8);
    } catch (Exception $e) {
        error_log("New Arrivals Error: " . $e->getMessage());
        $newArrivals = [];
    }
    
    try {
        $allCategories = Category::getAll(true);
    } catch (Exception $e) {
        error_log("Categories Error: " . $e->getMessage());
        $allCategories = [];
    }
    
    require_once __DIR__ . '/includes/header.php';
    ?>

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  @media (min-width: 1025px) {
    .desktop-only { display: block !important; }
    .mobile-only { display: none !important; }
  }
  @media (max-width: 1024px) {
    .desktop-only { display: none !important; }
    .mobile-only { display: block !important; }
  }
</style>

    <style>
        .livvra-hero-section {
            width: 100%;
            height: 120vh;
            position: relative;
            overflow: hidden;
            display: block !important;
        }
    
        .livvra-hero-section .swiper {
            width: 100%;
            height: 100%;
        }
    
        .livvra-hero-section .swiper-slide {
            width: 100%;
            height: 100%;
            position: relative;
        }
    
        .livvra-desktop-view, .livvra-mobile-view {
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: absolute;
            top: 0;
            left: 0;
        }
    
        .livvra-desktop-view { display: block; }
        .livvra-mobile-view { display: none; }
    
        @media (max-width: 768px) {
            .livvra-hero-section { height: 80vh; }
            .livvra-desktop-view { display: none; }
            .livvra-mobile-view { display: block; }
        }
    
        .livvra-hero-section .swiper-button-next, 
        .livvra-hero-section .swiper-button-prev {
            color: #fff !important;
            background: rgba(0,0,0,0.3) !important;
            width: 45px !important;
            height: 45px !important;
            border-radius: 50% !important;
            z-index: 999 !important;
        }
        .livvra-hero-section .swiper-button-next:after, 
        .livvra-hero-section .swiper-button-prev:after { font-size: 18px !important; font-weight: bold; }
        
        .livvra-hero-section .swiper-pagination-bullet-active {
            background: #fff;
            opacity: 1;
            width: 30px;
            border-radius: 10px;
        }
    
        .livra-trust-strip {
            width: 100%;
            overflow: hidden;
            background: #0f3d2e;
            padding: 16px 0;
        }
        .livra-trust-marquee { width: 100%; overflow: hidden; }
        .livra-trust-track {
            display: flex;
            width: max-content;
            gap: 18px;
            animation: livraScroll 25s linear infinite;
        }
        .livra-trust-pill {
            display: flex; align-items: center; gap: 8px;
            padding: 10px 18px; background: rgba(255,255,255,0.1);
            color: #ffffff; border-radius: 999px; font-size: 14px; white-space: nowrap;
        }
        @keyframes livraScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
    
    /* Category Navigation Styling */
    .category-nav-bar { background: #fdfdfd; border-bottom: 1px solid #f0f0f0; padding: 3px 0; overflow: hidden; position: relative; width: 100%; display: none; }
    
    /* Fixed behavior for mobile (No Sticky) */
    @media (max-width: 768px) {
        .category-nav-bar.mobile-only-bar {
            display: block !important;
            position: relative !important;
            z-index: 100 !important;
            box-shadow: none !important;
            margin-bottom: 0 !important;
        }
        .category-nav-bar.desktop-only-bar {
            display: none !important;
        }
    }
    
    @media (min-width: 769px) {
        .category-nav-bar.desktop-only-bar {
            display: block !important;
        }
        .category-nav-bar.mobile-only-bar {
            display: none !important;
        }
    }

    .category-scroll { 
        display: flex !important; 
        align-items: center !important;
        overflow-x: auto !important; 
        overflow-y: hidden !important;
        -webkit-overflow-scrolling: touch !important;
        scrollbar-width: none !important; 
        -ms-overflow-style: none !important;
        justify-content: flex-start !important; 
        /*padding: 0 15px !important;*/
        white-space: nowrap !important;
        width: 100% !important;
        touch-action: pan-x !important;
        margin: 0 !important;
        gap: 1px !important;
        position: relative !important;
        z-index: 100 !important;
    }
    .category-scroll::-webkit-scrollbar { display: none !important; }
    
    .category-item-mobile { 
        display: inline-flex !important; 
        flex-direction: column !important; 
        align-items: center !important; 
        gap: 8px !important; 
        text-decoration: none !important; 
        flex: 0 0 auto !important;
        position: relative !important;
        pointer-events: auto !important;
        min-width: 70px !important;
    }
    
    .category-icon-circle-mobile {
        width: 65px !important; 
        height: 65px !important; 
        border-radius: 50% !important; 
        display: flex !important;
        align-items: center !important; 
        justify-content: center !important; 
        overflow: hidden !important; 
        border: 1px solid #e8e8e8 !important;
        background: #fdfdfd !important;
        transition: all 0.3s ease;
    }
    
    .category-icon-circle-mobile:hover {
        border-color: #76a33a !important;
        transform: scale(1.05);
    }
    
    .category-icon-circle-mobile img { 
        width: 60% !important; 
        height: 60% !important; 
        object-fit: contain !important; 
    }
    
    .category-item-mobile span { 
        font-size: 11px !important; 
        font-weight: 600 !important; 
        color: #444 !important; 
        text-align: center !important;
        text-transform: capitalize !important;
    }

    .mobile-category-divider {
        height: 60px;
        width: 1px;
        background: #eee;
        align-self: center;
        flex-shrink: 0;
    }

    .nav-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        background: rgba(255,255,255,0.95);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: #999;
        z-index: 10;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        pointer-events: none;
        border: 1px solid #eee;
    }
    .arrow-left { left: 5px; }
    .arrow-right { right: 5px; }
    
        .concern-pills-section { padding: 30px 0; background: #fff; }
        .concern-pills-header { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
        .concern-pill {
            display: flex; align-items: center; padding: 6px 16px; background: #fff;
            border: 1px solid #dcdcdc; border-radius: 8px; cursor: pointer; gap: 10px; transition: all 0.3s ease;
        }
        .concern-pill.active { background: #f1f8f1; border-color: #4A7C59; }
        .pill-thumb { width: 32px; height: 32px; border-radius: 50%; overflow: hidden; background: #f0f0f0; }
        .pill-thumb img { width: 100%; height: 100%; object-fit: cover; }
    
        .product-grid-home { display: grid; gap: 25px; grid-template-columns: repeat(4, 1fr); margin-top: 20px; }
        @media (max-width: 1024px) { .product-grid-home { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 768px) { .product-grid-home { grid-template-columns: repeat(2, 1fr); gap: 15px; } }
    </style>
    
    <!-- Hero Section -->
    <style>
        .hero-container {
            width: 100%;
            position: relative;
            background: #f4f4f4;
        }
        /* Maintain Aspect Ratio for Screenshot Style (Approx 3:1 or 2.5:1 for desktop) */
        .hero-carousel-wrapper {
            position: relative;
            width: 100%;
            /* For desktop, let it follow image aspect ratio, but constrain height if needed */
            max-height: 500px; 
            overflow: hidden;
        }
        .hero-slide img {
            width: 100%;
            height: auto;
            object-fit: cover;
            display: block;
        }
        @media (max-width: 768px) {
            .hero-carousel-wrapper {
                max-height: none; /* Let mobile banners define height */
            }
        }
        /* Slider dots styling */
        .glider-dot {
            width: 8px;
            height: 8px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            display: inline-block;
            margin: 0 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .glider-dot.active {
            background: #ffffff;
            width: 24px;
            border-radius: 4px;
        }
        /* Carousel Slide Transition */
        .hero-slide {
            display: none;
            animation: fade 0.5s ease-in-out;
        }
        .hero-slide.active {
            display: block;
        }
        @keyframes fade {
            from { opacity: 0.8; }
            to { opacity: 1; }
        }
    </style>
    
    
    
 <!-- Mobile Category Navigation (Kapiva Style) -->
    <div class="category-nav-bar mobile-only-bar">
        <div class="category-scroll">
            <?php foreach ($allCategories as $cat): 
                if (($cat['show_on_mobile_top_slider'] ?? 0) == 1):
            ?>
                <a href="products.php?category=<?php echo $cat['id']; ?>" class="category-item-mobile">
                    <div class="category-icon-circle-mobile" style="background-color: <?php 
                        $colors = ['#f1f8f1', '#eef7f1', '#fdfbf0', '#fce8e4', '#f3f4f6'];
                        echo $colors[$cat['id'] % count($colors)]; 
                    ?> !important;">
                        <?php if (!empty($cat['icon_upload'])): ?>
                            <img src="uploads/categories/<?php echo htmlspecialchars($cat['icon_upload']); ?>" alt="<?php echo htmlspecialchars($cat['name']); ?>">
                        <?php elseif (!empty($cat['image'])): ?>
                            <img src="uploads/categories/<?php echo htmlspecialchars($cat['image']); ?>" alt="<?php echo htmlspecialchars($cat['name']); ?>">
                        <?php else: ?>
                            <div class="flex items-center justify-center w-full h-full bg-[#f1f8f1]">
                                <i class="fa <?php echo htmlspecialchars($cat['icon_class'] ?? 'fa-leaf'); ?>" style="color: #76a33a; font-size: 20px;"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <span><?php echo htmlspecialchars($cat['name']); ?></span>
                </a>
                <div class="mobile-category-divider"></div>
            <?php 
                endif;
            endforeach; ?>
        </div>
    </div>
    
    
    
    
    
    <main class="hero-container">
        <div id="hero-carousel" class="hero-carousel-wrapper group">
            <div class="relative w-full overflow-hidden">
                <div class="hero-slide active">
                    <img src="assets/products-banners/db1.jpg" class="desktop-only">
                    <img src="assets/products-banners/mb1.jpg" class="mobile-only">
                </div>
                
                <!--  <div class="hero-slide">-->
                <!--    <img src="assets/images/herobanner/1.jpg.jpeg" class="desktop-only">-->
                <!--    <img src="assets/images/herobanner/Mobile-banner-1.jpeg" class="mobile-only">-->
                <!--</div>-->
                <div class="hero-slide">
                    <img src="assets/products-banners/db2.jpg" class="desktop-only">
                    <img src="assets/products-banners/mb2.jpg" class="mobile-only">
                </div>
                <div class="hero-slide">
                    <img src="assets/products-banners/db3.jpg" class="desktop-only">
                    <img src="assets/products-banners/mb3.jpg" class="mobile-only">
                </div>
                <div class="hero-slide">
                    <img src="assets/products-banners/db4.jpg" class="desktop-only">
                    <img src="assets/products-banners/mb4.jpg" class="mobile-only">
                </div>
            </div>
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center space-x-1 z-10">
                <span class="glider-dot active" data-slide="0"></span>
                <span class="glider-dot" data-slide="1"></span>
                <span class="glider-dot" data-slide="2"></span>
                <span class="glider-dot" data-slide="3"></span>
            </div>
        </div>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.glider-dot');
        let currentSlide = 0;
        let slideInterval;

        function showSlide(index) {
            slides.forEach(s => s.classList.remove('active'));
            dots.forEach(d => d.classList.remove('active'));
            
            slides[index].classList.add('active');
            dots[index].classList.add('active');
            currentSlide = index;
        }

        function nextSlide() {
            let next = (currentSlide + 1) % slides.length;
            showSlide(next);
        }

        function startAutoplay() {
            slideInterval = setInterval(nextSlide, 4000);
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                clearInterval(slideInterval);
                showSlide(index);
                startAutoplay();
            });
        });

        startAutoplay();
    });
    </script>
    
    <!-- ===== ALKIN TRUST MARQUEE ===== -->
<div style="width:100%; overflow:hidden; background:#1a1a1a; padding:18px 0; border-top:1px solid #333; border-bottom:1px solid #333;">
    <div style="display:flex; width:max-content; gap:35px; animation:alkinMarquee 25s linear infinite;">
        
        <!-- Item 1 -->
        <div style="display:flex; align-items:center; gap:10px; padding:10px 22px; background:#2d2d2d; color:#fff; border-radius:50px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid #444;">
            <i class="fas fa-check-circle" style="color:#fff;"></i>
            <span>Alkin Certified</span>
        </div>
        
        <!-- Item 2 -->
        <div style="display:flex; align-items:center; gap:10px; padding:10px 22px; background:#2d2d2d; color:#fff; border-radius:50px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid #444;">
            <i class="fas fa-shield-alt" style="color:#fff;"></i>
            <span>5 Year Warranty</span>
        </div>
        
        <!-- Item 3 -->
        <div style="display:flex; align-items:center; gap:10px; padding:10px 22px; background:#2d2d2d; color:#fff; border-radius:50px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid #444;">
            <i class="fas fa-tint" style="color:#fff;"></i>
            <span>99.9% Pure Water</span>
        </div>
        
        <!-- Item 4 -->
        <div style="display:flex; align-items:center; gap:10px; padding:10px 22px; background:#2d2d2d; color:#fff; border-radius:50px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid #444;">
            <i class="fas fa-truck" style="color:#fff;"></i>
            <span>Free Installation</span>
        </div>
        
        <!-- Item 5 -->
        <div style="display:flex; align-items:center; gap:10px; padding:10px 22px; background:#2d2d2d; color:#fff; border-radius:50px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid #444;">
            <i class="fas fa-headset" style="color:#fff;"></i>
            <span>24/7 Support</span>
        </div>
        
        <!-- Item 6 -->
        <div style="display:flex; align-items:center; gap:10px; padding:10px 22px; background:#2d2d2d; color:#fff; border-radius:50px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid #444;">
            <i class="fas fa-award" style="color:#fff;"></i>
            <span>ISO Certified</span>
        </div>

        <!-- DUPLICATE FOR INFINITE LOOP -->
        <div style="display:flex; align-items:center; gap:10px; padding:10px 22px; background:#2d2d2d; color:#fff; border-radius:50px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid #444;">
            <i class="fas fa-check-circle" style="color:#fff;"></i>
            <span>Alkin Certified</span>
        </div>
        <div style="display:flex; align-items:center; gap:10px; padding:10px 22px; background:#2d2d2d; color:#fff; border-radius:50px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid #444;">
            <i class="fas fa-shield-alt" style="color:#fff;"></i>
            <span>5 Year Warranty</span>
        </div>
        <div style="display:flex; align-items:center; gap:10px; padding:10px 22px; background:#2d2d2d; color:#fff; border-radius:50px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid #444;">
            <i class="fas fa-tint" style="color:#fff;"></i>
            <span>99.9% Pure Water</span>
        </div>
        <div style="display:flex; align-items:center; gap:10px; padding:10px 22px; background:#2d2d2d; color:#fff; border-radius:50px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid #444;">
            <i class="fas fa-truck" style="color:#fff;"></i>
            <span>Free Installation</span>
        </div>
        <div style="display:flex; align-items:center; gap:10px; padding:10px 22px; background:#2d2d2d; color:#fff; border-radius:50px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid #444;">
            <i class="fas fa-headset" style="color:#fff;"></i>
            <span>24/7 Support</span>
        </div>
        <div style="display:flex; align-items:center; gap:10px; padding:10px 22px; background:#2d2d2d; color:#fff; border-radius:50px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid #444;">
            <i class="fas fa-award" style="color:#fff;"></i>
            <span>ISO Certified</span>
        </div>
        
    </div>
</div>

<style>
@keyframes alkinMarquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
</style>
    
    <!-- SELECT CONCERN Section -->
    <style>
        .concern-item {
            transition: all 0.2s ease;
            white-space: nowrap;
            border-radius: 6px;
            border: 1px solid #c2c9b4;
            padding: 6px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            cursor: pointer;
            min-width: fit-content;
            flex-shrink: 0;
        }
        .concern-item.active {
            background-color: #f1f6e9;
            border-color: #76a33a;
        }
        .concern-item:hover {
            border-color: #76a33a;
        }
        /* Horizontal scroll hide */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

   

   <!-- SELECT CONCERN: Filtered for visibility -->
<section class="bg-white py-6 border-b border-gray-100">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-center gap-4">

            <!-- Heading -->
            <div class="flex items-center gap-2 shrink-0">
                <i data-lucide="filter" class="w-4 h-4 text-[#76a33a]"></i>
                <h2 class="font-bold text-[#212121] uppercase text-[12px] tracking-wider">
                   Explore Our Water Solutions:
                </h2>
            </div>

            <!-- Categories -->
            <div class="flex items-center gap-2 lg:gap-3 overflow-x-auto no-scrollbar py-1 flex-wrap">

                <?php foreach ($allCategories as $cat): 
                    $showOnMobile  = ($cat['show_on_mobile_concern'] ?? 1) == 1;
                    $showOnDesktop = ($cat['show_on_desktop_concern'] ?? 1) == 1;
                ?>

                <a 
                    href="products.php?category=<?php echo $cat['id']; ?>"
                    data-category="<?php echo $cat['id']; ?>"
                    class="concern-item 
                        <?php echo $showOnMobile ? 'flex' : 'hidden'; ?> 
                        <?php echo $showOnDesktop ? 'lg:flex' : 'lg:hidden'; ?> 
                        items-center gap-2 px-3 py-1 rounded-full 
                        hover:bg-gray-100 transition duration-200"
                >

                    <div class="w-7 h-7 rounded-full overflow-hidden bg-gray-100 flex-shrink-0">
                        <?php if (!empty($cat['icon_upload'])): ?>
                            <img src="uploads/categories/<?php echo htmlspecialchars($cat['icon_upload']); ?>" 
                                 class="w-full h-full object-cover">
                        <?php elseif (!empty($cat['image'])): ?>
                            <img src="uploads/categories/<?php echo htmlspecialchars($cat['image']); ?>" 
                                 class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center bg-[#f1f8f1]">
                                <i data-lucide="leaf" class="w-3 h-3 text-[#76a33a]"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <span class="text-[13px] font-semibold text-[#212121]">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </span>

                </a>

                <?php endforeach; ?>

            </div>

        </div>
    </div>
</section>
    <!-- Best Sellers Section -->
    <style>
        .product-grid-home {
            display: grid;
            gap: 25px;
            grid-template-columns: repeat(4, 1fr);
            margin-top: 20px;
        }
        @media (max-width: 1024px) { .product-grid-home { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 768px) { 
            .product-grid-home { 
                grid-template-columns: repeat(2, 1fr) !important; 
                gap: 10px !important; 
                padding: 0 10px !important;
            } 
            .luxury-image-wrapper {
                height: 180px !important;
                padding: 10px !important;
            }
            .luxury-buy-now-btn {
                font-size: 12px !important;
                height: 40px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            .luxury-cart-icon-btn {
                width: 50px !important;
                height: 40px !important;
            }
            .luxury-rating-badge {
                top: 8px !important;
                left: 8px !important;
                font-size: 10px !important;
                padding: 1px 6px !important;
            }
            .luxury-badge-discount {
                top: 8px !important;
                right: 8px !important;
                font-size: 10px !important;
                padding: 1px 6px !important;
            }
        }

        .product-card-luxury {
            border: 1px solid #f1f1f1;
            border-radius: 8px;
            overflow: hidden;
            background: white;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .product-card-luxury:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .luxury-image-wrapper {
            position: relative;
            background: #f8f8f8;
            padding: 16px;
            display: flex;
            justify-content: center;
            height: 250px;
        }
        .luxury-badge-discount {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #e9f0df;
            color: #76a33a;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            z-index: 10;
        }
        .luxury-rating-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(255, 255, 255, 0.8);
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 4px;
            z-index: 10;
        }
        .luxury-coin-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff8e5;
            padding: 4px 10px;
            border-radius: 50px;
            margin-bottom: 12px;
        }
        .luxury-coin-icon {
            width: 16px;
            height: 16px;
            background: #fbbf24;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 800;
        }
        .luxury-delivery-info {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 16px;
        }
        .luxury-buy-now-btn {
    background: #000000;
    color: #ffffff;
    font-weight: 700;
    font-size: 14px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    flex-grow: 1;
    transition: all 0.3s ease;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.luxury-buy-now-btn:hover{
    background:#333333;
}
        .luxury-cart-icon-btn {
            width: 64px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #374151;
            color: white;
            border-right: 1px solid #4b5563;
        }
    </style>

  <section class="bg-white py-8 px-4 lg:px-8">
    <div class="max-w-[1400px] mx-auto">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl lg:text-2xl font-bold text-[#212121]">
                Alkin Bestsellers
            </h2>
            <a href="products.php" class="text-sm font-semibold text-[#76a33a] hover:underline">
                View all
            </a>
        </div>

        <div id="product-container" class="product-grid-home">

        <?php foreach (array_slice($featuredProducts, 0, 8) as $product): 

            $final_price      = (float)($product['final_price'] ?? $product['price']);
            $discount_percent = (int)($product['discount_percent'] ?? 0);
            $mrp              = (float)($product['price'] ?? 0);
            $coins = floor($final_price * 0.05);

        ?>

            <div class="category-product-item product-card-luxury" 
                 data-category-id="<?php echo $product['category_id']; ?>">

                <div class="luxury-image-wrapper">

                    <!-- Rating -->
                    <div class="luxury-rating-badge">
                        <i data-lucide="star" class="w-3 h-3 fill-yellow-400 text-yellow-400"></i>

                        <?php if (!empty($product['reviews_count']) && $product['reviews_count'] > 0): ?>
                            <span>
                                <?php echo number_format($product['rating'],1); ?>/5
                                (<?php echo $product['reviews_count']; ?>)
                            </span>
                        <?php else: ?>
                            <span>New</span>
                        <?php endif; ?>
                    </div>

                    <!-- Discount Badge -->
                    <?php if ($discount_percent > 0): ?>
                        <div class="luxury-badge-discount">
                            <?php echo $discount_percent; ?>% OFF
                        </div>
                    <?php endif; ?>

                    <!-- ✅ IMAGE CLICKABLE -->
                    <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                        <img src="uploads/products/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="object-contain h-full">
                    </a>

                </div>

                <div class="p-4 flex-grow flex flex-col">

                    <!-- ✅ NAME CLICKABLE -->
                    <h3 class="text-sm font-semibold text-gray-800 line-clamp-2 min-h-[40px] mb-2">
                        <a href="product-detail.php?id=<?php echo $product['id']; ?>" 
                           class="hover:text-[#76a33a] transition-colors">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </a>
                    </h3>

                    <!-- Price -->
                    <div class="flex items-baseline gap-2 mb-2">
                        <span class="text-xl font-bold text-[#212121]">
                            ₹<?php echo number_format($final_price, 0); ?>
                        </span>

                        <?php if ($discount_percent > 0): ?>
                            <span class="text-xs text-gray-400 line-through">
                                ₹<?php echo number_format($mrp, 0); ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Coins -->
                    <div class="luxury-coin-badge">
                        <div class="luxury-coin-icon">C</div>
                        <span class="text-[11px] font-bold text-gray-700">
                            Earn <?php echo $coins; ?> Alkin coins
                        </span>
                    </div>

                    <!-- Delivery -->
                    <div class="luxury-delivery-info mt-auto">
                        <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                        <span>
                            Delivered by <?php echo date('j', strtotime('+3 days')); ?> - 
                            <?php echo date('j M', strtotime('+4 days')); ?>
                        </span>
                    </div>

                   <!-- Buttons -->
<div class="flex items-center mt-2 border-t border-gray-100">

<?php if ($product['stock_qty'] > 0): ?>

    <button class="luxury-cart-icon-btn"
            onclick="addToCart(<?php echo $product['id']; ?>)">
        <i data-lucide="shopping-cart" class="w-5 h-5"></i>
    </button>

    <button class="luxury-buy-now-btn"
            onclick="buyNow(<?php echo $product['id']; ?>)">
        BUY NOW
    </button>

<?php else: ?>

    <button class="luxury-buy-now-btn"
            style="width:100%; background:#d1d5db; cursor:not-allowed;"
            disabled>
        OUT OF STOCK
    </button>

<?php endif; ?>

</div>

                </div>
            </div>

        <?php endforeach; ?>

        </div>

        <div class="text-center mt-12">
            <a href="products.php"
               class="text-[#b57d62] font-bold border-b-2 border-[#b57d62] pb-1 hover:text-[#a06b52] hover:border-[#a06b52] transition-all">
                View all products
            </a>
        </div>

    </div>
</section>
    
    <style>
    /* Section Spacing & Header Layout */
    .category-section {
        padding: 60px 0 !important; /* Reduced padding for tighter feel */
    }
    
    .concern-header-layout {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 30px;
        gap: 30px;
    }
    
    .concern-title-group {
        text-align: left;
    }
    
    .concern-subtitle-group {
        text-align: right;
        max-width: 400px;
    }
    
    .concern-subtitle-group .section-subtitle {
        margin: 0;
        font-size: 1.05rem;
        color: #6C757D;
    }
    
    /* Category Filter Row Refinement */
    .category-filter-row {
        margin-bottom: 35px;
    }
    
    .category-filter-scroll {
        display: flex;
        gap: 20px;
        overflow-x: auto;
        padding: 10px 5px 20px;
        scrollbar-width: none;
    }
    
    .filter-pill {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-width: 120px; /* Slightly larger */
        padding: 20px;
        background: #fff;
        border: 1px solid rgba(201, 162, 39, 0.15); /* Softer border */
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); /* Subtle shadow */
    }
    
    .filter-pill:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(201, 162, 39, 0.08);
        border-color: #C9A227;
    }
    
    .filter-pill i {
        font-size: 1.6rem;
        color: #4A7C59;
        margin-bottom: 10px;
    }
    
    .filter-pill span {
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .filter-pill.active {
        background: #4A7C59;
        border-color: #4A7C59;
        box-shadow: 0 8px 25px rgba(74, 124, 89, 0.25);
    }
    
    /* Product Card Rating UI */
    .product-rating-premium {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }
    
    .product-rating-premium .stars {
        display: flex;
        gap: 2px;
    }
    
    .product-rating-premium .stars i {
        font-size: 0.8rem;
        color: #E5E7EB;
    }
    
    .product-rating-premium .stars i.filled {
        color: #C9A227;
    }
    
    .product-rating-premium .review-count {
        font-size: 0.8rem;
        color: #9CA3AF;
    }
    
    /* Concern Section Layout Refinements */
    .category-grid-premium {
        display: grid !important;
        gap: 25px !important;
        grid-template-columns: repeat(4, 1fr) !important;
    }
    
    @media (max-width: 1024px) {
        .concern-header-layout {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        .concern-subtitle-group {
            text-align: left;
        }
        .category-grid-premium {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }
    
    @media (max-width: 600px) {
        .category-grid-premium {
            grid-template-columns: 1fr !important;
        }
        .filter-pill {
            min-width: 100px;
            padding: 15px;
        }
    }
    
    
    .category-filter-scroll {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding: 10px 5px;
        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none;  /* IE and Edge */
    }
    
    .category-filter-scroll::-webkit-scrollbar {
        display: none; /* Chrome, Safari and Opera */
    }
    
    .filter-pill {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-width: 100px;
        padding: 15px;
        background: #fff;
        border: 1px solid rgba(201, 162, 39, 0.2);
        border-radius: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }
    
    .filter-pill i {
        font-size: 1.5rem;
        color: #4A7C59;
        margin-bottom: 8px;
        transition: all 0.3s ease;
    }
    
    .filter-pill span {
        font-size: 0.85rem;
        font-weight: 600;
        color: #2C3E50;
        white-space: nowrap;
    }
    
    .filter-pill:hover {
        border-color: #C9A227;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(201, 162, 39, 0.1);
    }
    
    .filter-pill.active {
        background: #4A7C59;
        border-color: #4A7C59;
        box-shadow: 0 8px 20px rgba(74, 124, 89, 0.2);
    }
    
    .filter-pill.active i, 
    .filter-pill.active span {
        color: #fff;
    }
    
    .category-product-item {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .category-product-item.hidden {
        display: none;
        opacity: 0;
        transform: scale(0.9);
    }
    
    @media (max-width: 768px) {
        .filter-pill {
            min-width: 90px;
            padding: 12px;
        }
    }
    </style>
    
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Lucide
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        const carousel = document.getElementById('hero-carousel');
        if (carousel) {
            const slides = carousel.querySelectorAll('.hero-slide');
            const dots = carousel.querySelectorAll('.glider-dot');
            let currentSlide = 0;
            let slideInterval;

            function showSlide(index) {
                slides.forEach(s => s.classList.remove('active'));
                dots.forEach(d => d.classList.remove('active'));
                
                slides[index].classList.add('active');
                dots[index].classList.add('active');
                currentSlide = index;
            }

            function nextSlide() {
                let next = (currentSlide + 1) % slides.length;
                showSlide(next);
            }

            function startAutoplay() {
                clearInterval(slideInterval);
                slideInterval = setInterval(nextSlide, 4000);
            }

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    showSlide(index);
                    startAutoplay();
                });
            });

            startAutoplay();
        }

        // Concern filter logic
        const items = document.querySelectorAll('.category-product-item');
        const concernItems = document.querySelectorAll('.concern-item');

        // Story carousel scroll logic
        const storyTrack = document.getElementById('stories-track');
        const prevBtn = document.querySelector('.btn-prev');
        const nextBtn = document.querySelector('.btn-next');

        if (storyTrack && prevBtn && nextBtn) {
            prevBtn.addEventListener('click', () => {
                storyTrack.scrollBy({ left: -300, behavior: 'smooth' });
            });
            nextBtn.addEventListener('click', () => {
                storyTrack.scrollBy({ left: 300, behavior: 'smooth' });
            });
        }
    });
    </script>
    
    
    <style>
        @media (max-width: 768px) {
            .mobile-only-bar { display: block !important; }
            .desktop-only-bar { display: none !important; }
        }
    </style>
    
    <style>.trust-scroller-section {
          background: #fdfaf3;
          overflow: hidden;
          padding: 12px 0;
          border-top: 1px solid rgba(0,0,0,0.05);
          border-bottom: 1px solid rgba(0,0,0,0.05);
        }
    
        .trust-marquee {
          width: 100%;
          overflow: hidden;
        }
    
        .trust-track {
          display: flex;
          gap: 40px;
          width: max-content;
        }
    
        .trust-pill {
          display: flex;
          align-items: center;
          gap: 10px;
          white-space: nowrap;
          background: #fff;
          padding: 6px 16px;
          border-radius: 50px;
          font-size: 0.85rem;
          font-weight: 600;
          color: #4A7C59;
          border: 1px solid rgba(201,162,39,0.2);
        }
    
        .trust-pill i {
          color: #C9A227;
        }
    </style>
    <script>
    document.addEventListener("DOMContentLoaded", () => {
      const track = document.querySelector(".trust-track");
      if (!track) return;
    
      // Duplicate content for infinite loop
      track.innerHTML += track.innerHTML;
    
      let position = 0;
      const speed = 0.5; // control speed (0.3 slow, 1 fast)
    
      function move() {
        position -= speed;
        if (Math.abs(position) >= track.scrollWidth / 2) {
          position = 0;
        }
        track.style.transform = `translateX(${position}px)`;
        requestAnimationFrame(move);
      }
    
      move();
    });
    </script>
    
    
    
      <?php
    try {
        $stories = Story::getAll();
    } catch (Exception $e) {
        error_log("Stories Error: " . $e->getMessage());
        $stories = [];
    }
    ?>
    <!-- Real People, Real Stories Section -->
    <style>
        .stories-section {
            padding: 60px 0;
            background: #fff;
            overflow: hidden;
        }
        .stories-header h2 {
            font-size: 32px;
            font-weight: 700;
            color: #212121;
            margin-bottom: 40px;
            font-family: 'Inter', sans-serif;
        }
        .stories-carousel {
            position: relative;
            width: 100%;
        }
        .stories-track {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            scroll-behavior: smooth;
            padding-bottom: 20px;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .stories-track::-webkit-scrollbar {
            display: none;
        }
        .story-card {
            flex: 0 0 280px;
            background: #fff;
        }
        .story-image {
            width: 100%;
            aspect-ratio: 1/1;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 15px;
            background: #f5f5f5;
        }
        .story-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .story-rating {
            display: flex;
            gap: 2px;
            margin-bottom: 10px;
        }
        .story-rating i {
            color: #76a33a;
            font-size: 14px;
        }
        .story-name {
            font-weight: 800;
            font-size: 15px;
            color: #212121;
            margin-bottom: 5px;
            font-family: 'Inter', sans-serif;
        }
        .story-text {
            font-size: 13px;
            color: #444;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .carousel-btn {
            position: absolute;
            top: 40%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            cursor: pointer;
            z-index: 10;
            border: 1px solid #eee;
        }
        .btn-prev { left: -20px; }
        .btn-next { right: -20px; }
        
    <style>
        .stories-track {
            display: flex !important;
            gap: 20px !important;
            overflow-x: auto !important;
            scroll-behavior: smooth !important;
            padding: 10px 5px 30px !important;
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
            white-space: nowrap !important;
        }
        .stories-track::-webkit-scrollbar {
            display: none !important;
        }
        .story-card {
            flex: 0 0 280px !important;
            background: #fff !important;
            white-space: normal !important;
            display: block !important;
        }
        @media (max-width: 768px) { 
            .story-card {
                flex: 0 0 240px !important;
            }
        }
    </style>


<!-- ==================== STORIES SECTION ==================== -->
<section class="stories-section">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-8">
        <div class="stories-header">
            <h2>Real people, real stories</h2>
        </div>
        <div class="stories-carousel relative">
            <div class="carousel-btn btn-prev" onclick="scrollStories(-1)">
                <i class="fas fa-chevron-left"></i>
            </div>
            <div class="carousel-btn btn-next" onclick="scrollStories(1)">
                <i class="fas fa-chevron-right"></i>
            </div>
            <div class="stories-track" id="stories-track">
                <?php
                $demoImages = [
                    "https://alkinwater.co.in/wp-content/uploads/2019/09/WhatsApp-Image-2026-01-13-at-2.15.04-PM.jpeg",
                    "https://alkinwater.co.in/wp-content/uploads/2019/12/9.jpeg",
                    "https://alkinwater.co.in/wp-content/uploads/2024/06/WhatsApp-Image-2026-01-15-at-12.55.35-PM-1.jpeg",
                    "https://alkinwater.co.in/wp-content/uploads/2026/01/WhatsApp-Image-2026-01-15-at-2.35.02-PM-1.jpeg"
                ];
                foreach($demoImages as $img): ?>
                <div class="story-card">
                    <div class="story-image">
                        <img src="<?php echo $img; ?>" alt="Customer Story">
                    </div>
                    <div class="story-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="story-name">ALKIN Customer</div>
                    <div class="story-text">Excellent purifier. Water tastes fresh and installation was quick.</div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<style>
.stories-section { padding: 60px 0; background: #fff; overflow: hidden; }
.stories-header h2 { font-size: 28px; font-weight: 700; color: #212121; margin-bottom: 40px; }
.stories-track { display: flex; gap: 20px; overflow-x: auto; scroll-behavior: smooth; padding-bottom: 20px; }
.stories-track::-webkit-scrollbar { display: none; }
.story-card { flex: 0 0 280px; background: #fff; }
.story-image { width: 100%; aspect-ratio: 1/1; border-radius: 12px; overflow: hidden; margin-bottom: 15px; background: #f5f5f5; }
.story-image img { width: 100%; height: 100%; object-fit: cover; }
.story-rating { display: flex; gap: 2px; margin-bottom: 10px; }
.story-rating i { color: #000; font-size: 14px; }
.story-name { font-weight: 800; font-size: 15px; color: #212121; margin-bottom: 5px; }
.story-text { font-size: 13px; color: #444; line-height: 1.5; }
.carousel-btn {
    position: absolute;
    top: 40%;
    transform: translateY(-50%);
    width: 40px;
    height: 40px;
    background: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    cursor: pointer;
    z-index: 10;
    border: 1px solid #eee;
}
.btn-prev { left: -20px; }
.btn-next { right: -20px; }
@media(max-width: 768px) {
    .story-card { flex: 0 0 240px; }
    .carousel-btn { display: none; }
}
</style>

<script>
function scrollStories(direction) {
    const track = document.getElementById('stories-track');
    track.scrollBy({ left: direction * 300, behavior: 'smooth' });
}
</script>

<!-- ==================== REELS SECTION ==================== -->
<section class="alkin-reels-section">
    <h2 class="reel-heading-neon">WATCH ALKIN IN ACTION</h2>
    <div class="reel-scroll">
        <?php
        $reels = [];
        try {
            $stmt = db()->prepare("SELECT r.*, p.id as product_id, p.name, p.price, p.offer_price FROM reels r LEFT JOIN products p ON r.product_id = p.id WHERE r.is_active = 1 ORDER BY r.id DESC");
            $stmt->execute();
            $reels = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            // Silent fail
        }
        
        if(empty($reels)) {
            // Demo reels
            $reels = [
                ['video' => 'demo1.mp4', 'name' => 'ALKIN RO Purifier', 'price' => 15000, 'offer_price' => 12000, 'product_id' => 1],
                ['video' => 'demo2.mp4', 'name' => 'ALKIN UV Purifier', 'price' => 8000, 'offer_price' => 0, 'product_id' => 2],
                ['video' => 'demo3.mp4', 'name' => 'ALKIN Alkaline', 'price' => 25000, 'offer_price' => 22000, 'product_id' => 3],
            ];
        }
        
        foreach($reels as $reel):
            $price = (float)($reel['price'] ?? 0);
            $offer = (float)($reel['offer_price'] ?? 0);
            $final = $offer > 0 ? $offer : $price;
            $discount = ($offer > 0 && $price > 0) ? round((($price - $offer)/$price)*100) : 0;
        ?>
        <div class="reel-card">
            <div class="reel-video">
                <video autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1548839140-29a749e1cf4d?w=400&h=600&fit=crop">
                    <source src="uploads/reels/<?php echo htmlspecialchars($reel['video']); ?>" type="video/mp4">
                </video>
                <div class="views-badge">1.2k Views</div>
                <div class="reel-icons">
                    <span class="heart">❤</span>
                    <span class="share-btn">➤</span>
                </div>
            </div>
            <div class="reel-product">
                <div class="reel-product-name"><?php echo htmlspecialchars($reel['name'] ?? 'ALKIN Water Purifier'); ?></div>
                <div class="reel-price">
                    ₹<?php echo number_format($final, 0); ?>
                    <?php if($discount > 0): ?>
                    <span class="mrp">₹<?php echo number_format($price, 0); ?></span>
                    <span class="off"><?php echo $discount; ?>% OFF</span>
                    <?php endif; ?>
                </div>
                <?php if(!empty($reel['product_id'])): ?>
                <a href="product-detail.php?id=<?php echo $reel['product_id']; ?>" class="buy-btn">Buy Now</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<style>
.alkin-reels-section { padding: 80px 0; background: #f5f5f5; }
.reel-heading-neon {
    text-align: center;
    font-size: 48px;
    font-weight: 900;
    text-transform: uppercase;
    margin-bottom: 60px;
    background: linear-gradient(90deg, #1a1a1a, #4a4a4a, #1a1a1a);
    background-size: 400%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: gradientMove 6s linear infinite;
}
@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    100% { background-position: 100% 50%; }
}
.reel-scroll {
    display: flex;
    gap: 30px;
    overflow-x: auto;
    padding: 0 60px;
    scroll-behavior: smooth;
}
.reel-scroll::-webkit-scrollbar { display: none; }
.reel-card {
    min-width: 300px;
    max-width: 300px;
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: 0.3s;
    flex-shrink: 0;
}
.reel-card:hover { transform: translateY(-6px); }
.reel-video { position: relative; }
.reel-video video {
    width: 100%;
    height: 450px;
    object-fit: cover;
}
.views-badge {
    position: absolute;
    bottom: 15px;
    left: 15px;
    background: rgba(0,0,0,0.8);
    color: #fff;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 13px;
}
.reel-icons {
    position: absolute;
    right: 15px;
    bottom: 120px;
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.reel-icons span {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(0,0,0,0.6);
    border-radius: 50%;
    color: #fff;
    font-size: 18px;
    cursor: pointer;
    transition: 0.2s;
}
.reel-icons span:hover { background: #76a33a; transform: scale(1.15); }
.reel-product { padding: 20px; }
.reel-product-name { font-size: 16px; font-weight: 700; margin-bottom: 10px; }
.reel-price { font-size: 18px; font-weight: 800; margin-bottom: 15px; }
.mrp { text-decoration: line-through; color: #888; margin-left: 8px; font-size: 14px; }
.off { color: #ef4444; margin-left: 8px; font-size: 14px; }
.buy-btn {
    display: block;
    background: #1a1a1a;
    color: #fff;
    text-align: center;
    padding: 14px 0;
    border-radius: 14px;
    text-decoration: none;
    font-weight: 700;
    transition: 0.3s;
}
.buy-btn:hover { background: #333; }
@media(max-width: 768px) {
    .reel-heading-neon { font-size: 28px; }
    .reel-card { min-width: 230px; max-width: 230px; }
    .reel-video video { height: 340px; }
    .reel-scroll { padding: 0 20px; gap: 20px; }
}
</style>

<!-- ==================== WHY CHOOSE SECTION ==================== -->
<section class="alkin-why">
    <div class="container">
        <div class="alkin-why-header">
            <h2>Why Choose <span>ALKIN</span></h2>
            <p>Advanced purification technology designed to deliver safe and healthy drinking water for every home.</p>
        </div>
        <div class="alkin-why-grid">
            <div class="alkin-why-card">
                <div class="icon">💧</div>
                <h3>Advanced Purification</h3>
                <p>Multi-stage RO, UV and UF purification removes harmful contaminants and ensures safe drinking water.</p>
            </div>
            <div class="alkin-why-card">
                <div class="icon">⚙️</div>
                <h3>Smart Technology</h3>
                <p>Built with modern filtration systems and intelligent monitoring for reliable performance.</p>
            </div>
            <div class="alkin-why-card">
                <div class="icon">🛡️</div>
                <h3>Safe & Hygienic</h3>
                <p>Designed with food-grade materials to maintain the purity and hygiene of drinking water.</p>
            </div>
            <div class="alkin-why-card">
                <div class="icon">🔋</div>
                <h3>Energy Efficient</h3>
                <p>Low power consumption with high purification efficiency for everyday use.</p>
            </div>
            <div class="alkin-why-card">
                <div class="icon">🚚</div>
                <h3>Fast Installation</h3>
                <p>Quick and professional installation support with reliable after-sales service.</p>
            </div>
            <div class="alkin-why-card">
                <div class="icon">🌍</div>
                <h3>Trusted Quality</h3>
                <p>ALKIN purifiers are built for long-lasting performance and trusted by thousands of customers.</p>
            </div>
        </div>
    </div>
</section>

<style>
.alkin-why { padding: 80px 20px; background: #f8fbff; }
.alkin-why-header { text-align: center; max-width: 700px; margin: auto; margin-bottom: 60px; }
.alkin-why-header h2 { font-size: 38px; font-weight: 700; margin-bottom: 10px; color: #1a1a1a; }
.alkin-why-header span { color: #76a33a; }
.alkin-why-header p { color: #666; font-size: 16px; line-height: 1.6; }
.alkin-why-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 25px;
    max-width: 1200px;
    margin: auto;
}
.alkin-why-card {
    background: #fff;
    padding: 30px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
    transition: 0.3s;
}
.alkin-why-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
.alkin-why-card .icon { font-size: 36px; margin-bottom: 15px; }
.alkin-why-card h3 { font-size: 18px; margin-bottom: 10px; color: #1a1a1a; }
.alkin-why-card p { font-size: 14px; color: #666; line-height: 1.6; }
@media(max-width: 768px) { .alkin-why-header h2 { font-size: 28px; } }
</style>

<!-- ==================== PROCESS SECTION ==================== -->
<section class="alkin-process">
    <div class="container">
        <div class="process-header">
            <h2>Water Purification <span>Process</span></h2>
            <p>ALKIN multi-stage purification technology removes impurities and delivers safe, healthy drinking water.</p>
        </div>
        <div class="process-steps">
            <div class="process-card">
                <div class="process-icon">💧</div>
                <h3>Sediment Filter</h3>
                <p>Removes dust, sand and visible particles from water before purification.</p>
            </div>
            <div class="process-arrow">→</div>
            <div class="process-card">
                <div class="process-icon">⚙️</div>
                <h3>RO Membrane</h3>
                <p>Eliminates dissolved impurities, heavy metals and harmful chemicals.</p>
            </div>
            <div class="process-arrow">→</div>
            <div class="process-card">
                <div class="process-icon">🦠</div>
                <h3>UV Protection</h3>
                <p>Powerful UV light kills bacteria, viruses and harmful microorganisms.</p>
            </div>
            <div class="process-arrow">→</div>
            <div class="process-card">
                <div class="process-icon">⚗️</div>
                <h3>UF Filter</h3>
                <p>Additional filtration removes micro particles and improves water clarity.</p>
            </div>
            <div class="process-arrow">→</div>
            <div class="process-card">
                <div class="process-icon">✨</div>
                <h3>Mineral Boost</h3>
                <p>Essential minerals are added to improve taste and maintain healthy pH.</p>
            </div>
        </div>
    </div>
</section>

<style>
.alkin-process { padding: 90px 20px; background: #ffffff; }
.process-header { text-align: center; max-width: 700px; margin: auto; margin-bottom: 70px; }
.process-header h2 { font-size: 38px; font-weight: 700; color: #1a1a1a; }
.process-header span { color: #76a33a; }
.process-header p { margin-top: 10px; color: #666; font-size: 16px; }
.process-steps {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 20px;
    max-width: 1200px;
    margin: auto;
}
.process-card {
    width: 200px;
    background: #f8fbff;
    padding: 25px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: 0.3s;
}
.process-card:hover { transform: translateY(-6px); box-shadow: 0 15px 40px rgba(0,0,0,0.08); }
.process-icon { font-size: 40px; margin-bottom: 12px; }
.process-card h3 { font-size: 16px; margin-bottom: 8px; color: #1a1a1a; }
.process-card p { font-size: 13px; color: #666; line-height: 1.6; }
.process-arrow { font-size: 28px; color: #76a33a; font-weight: bold; }
@media(max-width: 768px) {
    .process-arrow { display: none; }
    .process-card { width: 100%; max-width: 300px; }
    .process-header h2 { font-size: 28px; }
}
</style>

    
    
    <!-- STEP WISE IMAGE SECTION -->
    <section class="livvra-steps">
    
      <div class="livvra-step">
        <img src="assets/images/banners/1.jpg (3).jpeg" alt="Step 01">
      </div>
    
      <div class="livvra-step">
        <img src="assets/images/banners/2 copy.jpg (3).jpeg" alt="Step 02">
      </div>
    
      <div class="livvra-step">
        <img src="assets/images/banners/3 copy.jpg (1).jpeg" alt="Step 03">
      </div>
    
    </section>
    <style>
        /* ===== LIVVRA VERTICAL STEPS ===== */
    .livvra-steps {
      width: 100%;
      display: flex;
      flex-direction: column;
      gap: 0; /* no space between steps */
      background: #fff;
    }
    
    /* Each step */
    .livvra-step {
      width: 100%;
      overflow: hidden;
    }
    
    /* Images */
    .livvra-step img {
      width: 100%;
      height: auto;
      display: block;
      object-fit: contain; /* 🔥 image poori dikhe */
    }
    
    /* Mobile safe */
    @media (max-width: 768px) {
      .livvra-step img {
        width: 100%;
        height: auto;
      }
    }
    
    </style>
<!-- ==================== FAQ SECTION ==================== -->
<section class="faq-section" style="padding: 60px 20px; background: #f8fbff;">
    <div class="max-w-[850px] mx-auto">
        <h2 style="text-align: center; font-size: 32px; font-weight: 700; margin-bottom: 40px; color: #1a1a1a;">Frequently Asked Questions</h2>
        
        <?php
        $faqs = [
            ['q' => 'What types of water purifiers does ALKIN offer?', 'a' => 'ALKIN offers a wide range of RO, UV, UF, and alkaline water purifiers designed for homes, offices, and commercial use.'],
            ['q' => 'Is ALKIN water purifier suitable for borewell water?', 'a' => 'Yes, ALKIN RO purifiers are designed to treat borewell, municipal, and tanker water by removing dissolved impurities and harmful contaminants.'],
            ['q' => 'How often should filters be replaced?', 'a' => 'Filter replacement usually depends on water quality and usage, but generally pre-filters and RO membranes should be checked every 6–12 months.'],
            ['q' => 'Does ALKIN purifier remove bacteria and viruses?', 'a' => 'Yes, ALKIN purifiers use advanced RO, UV, and UF purification technologies that effectively remove bacteria, viruses, heavy metals, and other impurities.'],
            ['q' => 'Is installation included with purchase?', 'a' => 'Yes, ALKIN provides professional installation and setup support through authorized service partners.'],
        ];
        
        foreach($faqs as $index => $faq): ?>
        <div class="faq1-item" onclick="toggleFAQ(this)">
            <div class="faq1-question">
                <h3><?php echo $faq['q']; ?></h3>
                <span class="faq1-toggle">+</span>
            </div>
            <div class="faq1-answer">
                <p><?php echo $faq['a']; ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<style>
.faq1-item {
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
    overflow: hidden;
    transition: all 0.35s ease;
    margin-bottom: 16px;
    cursor: pointer;
}
.faq1-question {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    background: linear-gradient(90deg, #f8fdfb, #ffffff);
}
.faq1-question h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #1f3d2b;
}
.faq1-toggle {
    font-size: 26px;
    font-weight: bold;
    color: #4A7C59;
    transition: transform 0.4s ease;
}
.faq1-answer {
    max-height: 0;
    overflow: hidden;
    padding: 0 24px;
    transition: all 0.4s ease;
}
.faq1-answer p {
    margin: 0;
    padding: 18px 0 22px;
    color: #555;
    line-height: 1.7;
    font-size: 15px;
}
.faq1-item.active .faq1-answer { max-height: 220px; }
.faq1-item.active .faq1-toggle { transform: rotate(45deg); }
</style>

<script>
function toggleFAQ(element) {
    const item = element;
    const isActive = item.classList.contains('active');
    document.querySelectorAll('.faq1-item').forEach(i => i.classList.remove('active'));
    if (!isActive) item.classList.add('active');
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>