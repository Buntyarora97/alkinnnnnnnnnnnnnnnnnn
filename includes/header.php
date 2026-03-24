<?php

// CONFIG
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';

// SITE CONSTANTS
if (!defined('SITE_NAME')) define('SITE_NAME', 'ALKIN');
if (!defined('SITE_TAGLINE')) define('SITE_TAGLINE', 'Alkaline Water Purifier');

// CART COUNT
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;


// ----------------------------
// MEGA MENU DATA
// ----------------------------

$megaMenu = null;
$megaItems = [];

try {

    $stmt = db()->query("SELECT * FROM mega_menus WHERE status = 1 LIMIT 1");

    $megaMenu = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($megaMenu) {

        $stmt = db()->prepare("
            SELECT *
            FROM mega_menu_items
            WHERE menu_id = ?
            ORDER BY column_number ASC, position ASC
        ");

        $stmt->execute([$megaMenu['id']]);

        $megaItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

} catch (Exception $e) {

    $megaMenu = null;
    $megaItems = [];

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        alkin: {
                            black: '#1a1a1a',
                            dark: '#2d2d2d',
                            gray: '#4a4a4a',
                            light: '#f5f5f5',
                            white: '#ffffff'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Dropdown animations */
        .dropdown-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }
        
        .group:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        /* Mobile menu slide */
        #mobile-menu {
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
        }
        
        #mobile-menu.open {
            transform: translateX(0);
        }
        
        /* Mega menu grid animation */
        .mega-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }
        
        .group:hover .mega-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
    
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #ddd; border-radius: 3px; }
        
        /* MEGA MENU FIX */
        .mega-parent {
            position: static;
        }

        .mega-dropdown {
            position: absolute;
            left: 0;
            top: 100%;
            width: 100%;
            background: #fff;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: .25s;
            z-index: 999;
        }

        .mega-parent:hover .mega-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* CONTAINER */
        .mega-container {
            max-width: 1400px;
            margin: auto;
            padding: 40px 20px;
        }

        /* GRID */
        .mega-grid {
            display: grid;
            grid-template-columns: 320px 1fr 1fr 1fr;
            gap: 40px;
        }

        /* Responsive Mega Menu */
        @media (max-width: 1024px) {
            .mega-grid {
                grid-template-columns: 1fr 1fr;
                gap: 20px;
                padding: 20px;
            }
            .mega-image {
                display: none;
            }
            .mega-container {
                padding: 20px;
            }
        }

        @media (max-width: 640px) {
            .mega-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            .mega-dropdown {
                position: static;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                border-top: 1px solid #eee;
                display: none;
            }
            .mega-parent.active .mega-dropdown {
                display: block;
            }
        }

        /* IMAGE */
        .mega-image img {
            width: 100%;
            border-radius: 8px;
        }

        /* COLUMN */
        .mega-col h4 {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #1a1a1a;
        }

        .mega-col ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .mega-col li {
            margin-bottom: 10px;
        }

        .mega-col a {
            text-decoration: none;
            font-size: 14px;
            color: #666;
            transition: .2s;
        }

        .mega-col a:hover {
            color: #000;
        }

        /* Logo Responsive Sizes */
        .logo-img {
            height: 6rem; /* 96px - Default large */
            width: auto;
            max-width: 100%;
            transition: all 0.3s ease;
        }

        @media (max-width: 1280px) {
            .logo-img {
                height: 5rem; /* 80px */
            }
        }

        @media (max-width: 1024px) {
            .logo-img {
                height: 4.5rem; /* 72px */
            }
        }

        @media (max-width: 768px) {
            .logo-img {
                height: 4rem; /* 64px */
            }
        }

        @media (max-width: 640px) {
            .logo-img {
                height: 3.5rem; /* 56px */
            }
        }

        @media (max-width: 480px) {
            .logo-img {
                height: 3rem; /* 48px */
            }
        }

        /* Navigation Responsive */
        @media (max-width: 1200px) {
            .nav-links {
                gap: 0.25rem;
            }
            .nav-links a {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
                font-size: 0.875rem;
            }
        }

        /* Search Bar Responsive */
        @media (max-width: 768px) {
            .search-container {
                max-width: 100%;
            }
        }

        /* Cart Badge Responsive */
        @media (max-width: 640px) {
            .cart-badge {
                width: 1.25rem;
                height: 1.25rem;
                font-size: 0.625rem;
            }
        }
    </style>
</head>
<body class="bg-white">

    <!-- Mobile Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-black/50 z-40 hidden" onclick="closeMobileMenu()"></div>

    <!-- Mobile Menu (Left Side) -->
    <div id="mobile-menu" class="fixed top-0 left-0 h-full w-[85%] max-w-[350px] bg-white z-50 overflow-y-auto shadow-2xl">
        <!-- Mobile Menu Header -->
        <div class="bg-alkin-black p-4 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg width="32" height="32" viewBox="0 0 100 100" fill="none">
                    <path d="M50 10 C30 10, 15 25, 15 45 C15 65, 35 85, 50 95 C65 85, 85 65, 85 45 C85 25, 70 10, 50 10 Z" fill="white"/>
                    <path d="M50 20 C55 25, 60 35, 60 45 C60 55, 55 65, 50 70 C45 65, 40 55, 40 45 C40 35, 45 25, 50 20 Z" fill="#1a1a1a"/>
                    <text x="50" y="50" text-anchor="middle" fill="white" font-size="20" font-weight="bold" dy=".3em">a</text>
                </svg>
                <span class="text-white font-bold text-lg">ALKIN</span>
            </div>
            <button onclick="closeMobileMenu()" class="text-white hover:text-gray-300">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Mobile Login Section -->
        <div class="p-4 border-b border-gray-100">
            <a href="/login.php" class="flex items-center gap-3 text-gray-700 hover:text-alkin-black">
                <i class="fas fa-user-circle text-2xl"></i>
                <div>
                    <p class="font-semibold">Login / Register</p>
                    <p class="text-xs text-gray-500">Access your account</p>
                </div>
            </a>
        </div>

        <!-- Mobile Categories -->
        <div class="p-4">
            <h3 class="font-bold text-gray-900 mb-3 text-sm uppercase tracking-wider">Categories</h3>
            <div class="space-y-1">
                <a href="/products.php?category=domestic" class="flex items-center justify-between py-3 px-2 hover:bg-gray-50 rounded-lg">
                    <span class="text-gray-700">Domestic RO</span>
                    <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                </a>
                <a href="/products.php?category=commercial" class="flex items-center justify-between py-3 px-2 hover:bg-gray-50 rounded-lg">
                    <span class="text-gray-700">Commercial RO</span>
                    <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                </a>
                <a href="/products.php?category=coolers" class="flex items-center justify-between py-3 px-2 hover:bg-gray-50 rounded-lg">
                    <span class="text-gray-700">Water Coolers</span>
                    <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                </a>
                <a href="/products.php?category=ionizers" class="flex items-center justify-between py-3 px-2 hover:bg-gray-50 rounded-lg">
                    <span class="text-gray-700">Water Ionizers</span>
                    <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                </a>
                <a href="/products.php?category=industrial" class="flex items-center justify-between py-3 px-2 hover:bg-gray-50 rounded-lg">
                    <span class="text-gray-700">Industrial Plants</span>
                    <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                </a>
                <a href="/products.php?category=softeners" class="flex items-center justify-between py-3 px-2 hover:bg-gray-50 rounded-lg">
                    <span class="text-gray-700">Water Softeners</span>
                    <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                </a>
            </div>
        </div>

        <!-- Mobile Links -->
        <div class="p-4 border-t border-gray-100">
            <h3 class="font-bold text-gray-900 mb-3 text-sm uppercase tracking-wider">Quick Links</h3>
            <div class="space-y-1">
                <a href="/index.php" class="block py-2 px-2 text-gray-700 hover:text-alkin-black hover:bg-gray-50 rounded-lg">Home</a>
                <a href="/about.php" class="block py-2 px-2 text-gray-700 hover:text-alkin-black hover:bg-gray-50 rounded-lg">About Us</a>
                <a href="/why-alkaline.php" class="block py-2 px-2 text-gray-700 hover:text-alkin-black hover:bg-gray-50 rounded-lg">Why Alkaline?</a>
                <a href="/blog.php" class="block py-2 px-2 text-gray-700 hover:text-alkin-black hover:bg-gray-50 rounded-lg">Blog</a>
                <a href="/contact.php" class="block py-2 px-2 text-gray-700 hover:text-alkin-black hover:bg-gray-50 rounded-lg">Contact</a>
            </div>
        </div>

        <!-- Mobile Contact -->
        <div class="p-4 bg-gray-50 mt-4">
            <p class="text-sm text-gray-600 mb-2">Need Help?</p>
            <a href="tel:18001802180" class="flex items-center gap-2 text-alkin-black font-bold">
                <i class="fas fa-phone-alt"></i>
                1800-180-2180
            </a>
        </div>
    </div>

    <!-- TOP BAR (Dark) -->
    <div class="bg-alkin-black text-white text-xs py-2.5 hidden md:block">
        <div class="max-w-[1400px] mx-auto px-4 flex items-center justify-between flex-wrap gap-2">
            <!-- Left: Support -->
            <div class="flex items-center gap-4 lg:gap-6">
                <div class="flex items-center gap-2">
                    <i class="fas fa-headset text-gray-400"></i>
                    <span class="text-gray-300 hidden sm:inline">Need Support?</span>
                    <a href="tel:18001802180" class="text-yellow-400 font-semibold hover:text-yellow-300">1800-180-2180</a>
                </div>
                <div class="flex items-center gap-2 text-gray-300 hidden lg:flex">
                    <i class="fas fa-envelope text-gray-400"></i>
                    <span>info@alkinwater.com</span>
                </div>
            </div>

            <!-- Right: Links -->
            <div class="flex items-center gap-4 lg:gap-6">
                <a href="/track-order.php" class="text-gray-300 hover:text-white flex items-center gap-1">
                    <i class="fas fa-truck text-xs"></i> <span class="hidden sm:inline">Order Tracking</span>
                </a>
                <a href="/wishlist.php" class="text-gray-300 hover:text-white flex items-center gap-1">
                    <i class="fas fa-heart text-xs"></i> <span class="hidden sm:inline">Wishlist</span>
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN HEADER -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-[1400px] mx-auto px-4 py-3 md:py-4">
            <div class="flex items-center justify-between gap-4 md:gap-8">
                
                <!-- Left: Logo + Mobile Menu -->
                <div class="flex items-center gap-3 md:gap-4">
                    <!-- Mobile Menu Button -->
                    <button onclick="openMobileMenu()" class="md:hidden p-2 hover:bg-gray-100 rounded-lg -ml-2">
                        <i class="fas fa-bars text-xl text-gray-700"></i>
                    </button>

                    <!-- ALKIN Logo - BIGGER & RESPONSIVE -->
                    <a href="index.php" class="flex items-center gap-3">
                        <img src="assets/images/logo/logo.png"
                             alt="ALKIN Water Purifier"
                             class="logo-img flex-shrink-0">
                    </a>
                </div>

                <!-- Center: Search Bar -->
                <div class="flex-1 max-w-2xl hidden md:block search-container">
                    <div class="relative">
                        <input type="text" 
                               placeholder='Search for "Alkaline RO Purifier", "Water Cooler"...'
                               class="w-full bg-gray-100 border border-gray-200 rounded-full py-2.5 lg:py-3 pl-4 lg:pl-5 pr-12 text-sm focus:outline-none focus:border-alkin-black focus:ring-1 focus:ring-alkin-black transition-all">
                        <button class="absolute right-1 top-1/2 -translate-y-1/2 bg-alkin-black text-white w-8 h-8 lg:w-10 lg:h-10 rounded-full flex items-center justify-center hover:bg-gray-800 transition-colors">
                            <i class="fas fa-search text-xs lg:text-sm"></i>
                        </button>
                    </div>
                </div>

                <!-- Right: Actions -->
                <div class="flex items-center gap-2 sm:gap-4 lg:gap-6">
                    
                    <!-- Account -->
                    <div class="relative group hidden sm:block">
                        <a href="/login.php" class="flex items-center gap-2 lg:gap-3 hover:bg-gray-50 p-2 rounded-lg transition-colors">
                            <div class="w-8 h-8 lg:w-10 lg:h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-alkin-black text-sm lg:text-base"></i>
                            </div>
                            <div class="hidden lg:block text-left">
                                <p class="text-xs text-gray-500">Welcome</p>
                                <p class="text-sm font-semibold text-gray-900">Login / Register</p>
                            </div>
                        </a>
                    </div>

                    <!-- Cart -->
                    <a href="/cart.php" class="relative flex items-center gap-2 lg:gap-3 hover:bg-gray-50 p-2 rounded-lg transition-colors">
                        <div class="w-8 h-8 lg:w-10 lg:h-10 bg-gray-100 rounded-full flex items-center justify-center relative">
                            <i class="fas fa-shopping-cart text-alkin-black text-sm lg:text-base"></i>
                            <span id="cart-count" class="cart-badge absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold w-4 h-4 lg:w-5 lg:h-5 rounded-full flex items-center justify-center"><?php echo $cart_count; ?></span>
                        </div>
                        <div class="hidden lg:block text-left">
                            <p class="text-xs text-gray-500">My Cart</p>
                            <p class="text-sm font-semibold text-gray-900">₹<span id="cart-total">0.00</span></p>
                        </div>
                    </a>

                    <!-- 24/7 Support (Desktop) -->
                    <div class="hidden xl:flex items-center gap-3 pl-4 border-l border-gray-200">
                        <div class="w-10 h-10 bg-green-50 rounded-full flex items-center justify-center">
                            <i class="fas fa-headset text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">24/7 Support</p>
                            <p class="text-sm font-bold text-alkin-black">1800-180-2180</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Search (Visible only on mobile) -->
            <div class="mt-3 md:hidden">
                <div class="relative">
                    <input type="text" 
                           placeholder="Search products..."
                           class="w-full bg-gray-100 border border-gray-200 rounded-lg py-2.5 pl-4 pr-10 text-sm focus:outline-none focus:border-alkin-black">
                    <button class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- NAVIGATION BAR -->
    <nav class="bg-white border-b border-gray-200 hidden md:block">
        <div class="max-w-[1400px] mx-auto px-4">
            <div class="flex items-center justify-between relative">
                
                <!-- Left: All Categories Button -->
                <div class="relative group">
                    <button class="bg-alkin-black text-white px-4 lg:px-6 py-3 lg:py-3.5 flex items-center gap-2 lg:gap-3 font-semibold hover:bg-gray-800 transition-colors text-sm lg:text-base">
                        <i class="fas fa-th-large"></i>
                        <span class="hidden lg:inline">Explore All Categories</span>
                        <span class="lg:hidden">Categories</span>
                        <i class="fas fa-chevron-down text-xs ml-1"></i>
                    </button>
                    
                    <!-- Categories Dropdown -->
                    <div class="absolute top-full left-0 w-[260px] lg:w-[280px] bg-white shadow-xl border border-gray-100 hidden group-hover:block z-50">
                        <div class="py-2">
                            <a href="/products.php?category=domestic" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 border-b border-gray-50 group/item">
                                <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-home text-blue-600 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800 text-sm">Domestic RO</p>
                                    <p class="text-xs text-gray-500">For Home Use</p>
                                </div>
                                <i class="fas fa-chevron-right text-gray-300 text-xs group-hover/item:text-alkin-black"></i>
                            </a>
                            
                            <a href="/products.php?category=commercial" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 border-b border-gray-50 group/item">
                                <div class="w-8 h-8 bg-green-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-building text-green-600 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800 text-sm">Commercial RO</p>
                                    <p class="text-xs text-gray-500">Office & Shops</p>
                                </div>
                                <i class="fas fa-chevron-right text-gray-300 text-xs group-hover/item:text-alkin-black"></i>
                            </a>
                            
                            <a href="/products.php?category=coolers" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 border-b border-gray-50 group/item">
                                <div class="w-8 h-8 bg-cyan-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-snowflake text-cyan-600 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800 text-sm">Water Coolers</p>
                                    <p class="text-xs text-gray-500">Hot & Cold</p>
                                </div>
                                <i class="fas fa-chevron-right text-gray-300 text-xs group-hover/item:text-alkin-black"></i>
                            </a>
                            
                            <a href="/products.php?category=ionizers" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 border-b border-gray-50 group/item">
                                <div class="w-8 h-8 bg-purple-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-bolt text-purple-600 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800 text-sm">Water Ionizers</p>
                                    <p class="text-xs text-gray-500">pH Control</p>
                                </div>
                                <i class="fas fa-chevron-right text-gray-300 text-xs group-hover/item:text-alkin-black"></i>
                            </a>
                            
                            <a href="/products.php?category=industrial" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 border-b border-gray-50 group/item">
                                <div class="w-8 h-8 bg-orange-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-industry text-orange-600 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800 text-sm">Industrial Plants</p>
                                    <p class="text-xs text-gray-500">Large Scale</p>
                                </div>
                                <i class="fas fa-chevron-right text-gray-300 text-xs group-hover/item:text-alkin-black"></i>
                            </a>
                            
                            <a href="/products.php?category=softeners" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 group/item">
                                <div class="w-8 h-8 bg-teal-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-water text-teal-600 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800 text-sm">Water Softeners</p>
                                    <p class="text-xs text-gray-500">Hard Water Solution</p>
                                </div>
                                <i class="fas fa-chevron-right text-gray-300 text-xs group-hover/item:text-alkin-black"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Center: Main Navigation -->
                <div class="flex items-center gap-0 lg:gap-1 nav-links">
                    
                    <a href="index.php" class="flex items-center gap-1 px-2 lg:px-4 py-3.5 text-alkin-black font-semibold hover:text-gray-600 transition-colors text-sm lg:text-base">
                        Home 
                    </a>

                    <a href="/about.php" class="px-2 lg:px-4 py-3.5 text-gray-700 font-medium hover:text-alkin-black transition-colors text-sm lg:text-base">About Us</a>

                    <div class="relative group">
                        <a href="/products.php" class="flex items-center gap-1 px-2 lg:px-4 py-3.5 text-gray-700 font-medium hover:text-alkin-black transition-colors text-sm lg:text-base">
                            Shop <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu absolute top-full left-0 w-48 bg-white shadow-xl border border-gray-100 rounded-b-lg py-2 z-50">
                            <a href="/products.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-alkin-black">All Products</a>
                            <a href="/products.php?type=new" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-alkin-black">New Arrivals</a>
                            <a href="/products.php?type=bestseller" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-alkin-black">Best Sellers</a>
                            <a href="/products.php?type=offer" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-alkin-black">Special Offers</a>
                        </div>
                    </div>

                    <div class="relative group">
                        <a href="/solutions.php" class="flex items-center gap-1 px-2 lg:px-4 py-3.5 text-gray-700 font-medium hover:text-alkin-black transition-colors text-sm lg:text-base">
                            Solutions <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu absolute top-full left-0 w-48 bg-white shadow-xl border border-gray-100 rounded-b-lg py-2 z-50">
                            <a href="/residential.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-alkin-black">Residential</a>
                            <a href="/commercial.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-alkin-black">Commercial</a>
                            <a href="/industrial.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-alkin-black">Industrial</a>
                        </div>
                    </div>

                    <!--mega menu-->
                    <?php if($megaMenu): ?>

                    <div class="relative mega-parent">

                        <button class="flex items-center gap-1 px-2 lg:px-4 py-3.5 text-gray-700 font-medium hover:text-alkin-black transition-colors text-sm lg:text-base">
                            <?php echo $megaMenu['title']; ?>
                            <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                        </button>

                        <div class="mega-dropdown">
                            <div class="mega-container">
                                <div class="mega-grid">
                                    <!-- IMAGE -->
                                    <div class="mega-image">
                                        <img src="/uploads/mega/<?php echo $megaMenu['image']; ?>" alt="Mega Menu">
                                    </div>

                                    <?php
                                    $columns = [];
                                    foreach($megaItems as $item){
                                        $columns[$item['column_number']][] = $item;
                                    }
                                    for($i=1;$i<=3;$i++):
                                    ?>
                                    <div class="mega-col">
                                        <ul>
                                            <?php if(isset($columns[$i])): ?>
                                                <?php foreach($columns[$i] as $item): ?>
                                                <li>
                                                    <a href="<?php echo $item['url']; ?>">
                                                        <?php echo $item['title']; ?>
                                                    </a>
                                                </li>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php endif; ?>

                    <!-- MEGA MENU -->
                    <div class="relative mega-parent hidden lg:block">
                        <button class="flex items-center gap-1 px-2 lg:px-4 py-3.5 text-gray-700 font-medium hover:text-alkin-black transition-colors text-sm lg:text-base">
                            Mega Menu
                            <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                        </button>

                        <!-- MEGA DROPDOWN -->
                        <div class="mega-dropdown">
                            <div class="mega-container">
                                <div class="mega-grid">
                                    <!-- IMAGE COLUMN -->
                                    <div class="mega-image">
                                        <img src="/assets/images/banner/mega-banner.jpg" alt="Mega Banner">
                                    </div>

                                    <!-- COLUMN 1 -->
                                    <div class="mega-col">
                                        <h4>Domestic</h4>
                                        <ul>
                                            <li><a href="#">Super 30</a></li>
                                            <li><a href="#">Super 60</a></li>
                                            <li><a href="#">Super 100</a></li>
                                            <li><a href="#">Elegant Series</a></li>
                                        </ul>
                                    </div>

                                    <!-- COLUMN 2 -->
                                    <div class="mega-col">
                                        <h4>Commercial</h4>
                                        <ul>
                                            <li><a href="#">Cloud Series</a></li>
                                            <li><a href="#">Sparkle UV</a></li>
                                            <li><a href="#">Alex UV</a></li>
                                            <li><a href="#">Vogue</a></li>
                                        </ul>
                                    </div>

                                    <!-- COLUMN 3 -->
                                    <div class="mega-col">
                                        <h4>Coolers</h4>
                                        <ul>
                                            <li><a href="#">Chill Pure 100</a></li>
                                            <li><a href="#">Chill Pure 200</a></li>
                                            <li><a href="#">Chill Pure 400</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="/blog.php" class="flex items-center gap-1 px-2 lg:px-4 py-3.5 text-gray-700 font-medium hover:text-alkin-black transition-colors text-sm lg:text-base">
                        Blog 
                    </a>

                    <div class="relative group">
                        <a href="/pages.php" class="flex items-center gap-1 px-2 lg:px-4 py-3.5 text-gray-700 font-medium hover:text-alkin-black transition-colors text-sm lg:text-base">
                            Pages <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu absolute top-full left-0 w-48 bg-white shadow-xl border border-gray-100 rounded-b-lg py-2 z-50">
                            <a href="/faq.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-alkin-black">FAQ</a>
                            <a href="/warranty.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-alkin-black">Warranty Info</a>
                            <a href="/shipping-policy.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-alkin-black">Shipping Policy</a>
                            <a href="/terms.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-alkin-black">Terms & Conditions</a>
                        </div>
                    </div>

                    <a href="/contact.php" class="px-2 lg:px-4 py-3.5 text-gray-700 font-medium hover:text-alkin-black transition-colors text-sm lg:text-base">Contact</a>
                </div>

                <!-- Right: Special Offer -->
                <div class="hidden lg:flex items-center gap-2 text-sm">
                    <span class="text-gray-500">Summer Sale:</span>
                    <span class="text-red-500 font-bold">20% OFF</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Bottom Bar (Fixed) -->
    <div class="md:hidden fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 z-40 px-2 sm:px-4 py-2 safe-area-pb">
        <div class="flex items-center justify-around">
            <a href="/index.php" class="flex flex-col items-center gap-1 text-alkin-black min-w-[50px]">
                <i class="fas fa-home text-lg"></i>
                <span class="text-[10px]">Home</span>
            </a>
            <a href="/products.php" class="flex flex-col items-center gap-1 text-gray-500 min-w-[50px]">
                <i class="fas fa-th-large text-lg"></i>
                <span class="text-[10px]">Shop</span>
            </a>
            <a href="/track-order.php" class="flex flex-col items-center gap-1 text-gray-500 min-w-[50px]">
                <i class="fas fa-truck text-lg"></i>
                <span class="text-[10px]">Track</span>
            </a>
            <a href="/account.php" class="flex flex-col items-center gap-1 text-gray-500 min-w-[50px]">
                <i class="fas fa-user text-lg"></i>
                <span class="text-[10px]">Account</span>
            </a>
            <a href="/cart.php" class="flex flex-col items-center gap-1 text-gray-500 relative min-w-[50px]">
                <i class="fas fa-shopping-cart text-lg"></i>
                <span class="text-[10px]">Cart</span>
                <?php if($cart_count > 0): ?>
                <span class="absolute -top-1 right-2 bg-red-500 text-white text-[8px] w-4 h-4 rounded-full flex items-center justify-center"><?php echo $cart_count; ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>

    <!-- Spacer for mobile bottom bar -->
    <div class="md:hidden h-16"></div>

    <script>
        // Mobile Menu Functions
        function openMobileMenu() {
            document.getElementById('mobile-menu').classList.add('open');
            document.getElementById('mobile-overlay').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            document.getElementById('mobile-menu').classList.remove('open');
            document.getElementById('mobile-overlay').classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Mega Menu Mobile Toggle
        document.querySelectorAll('.mega-parent').forEach(parent => {
            parent.addEventListener('click', function(e) {
                if (window.innerWidth <= 640) {
                    e.preventDefault();
                    this.classList.toggle('active');
                }
            });
        });

        // Update cart total (example function)
        function updateCartTotal() {
            // This would typically fetch from your backend/session
            const total = 0; // Replace with actual total
            document.getElementById('cart-total').textContent = total.toFixed(2);
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            updateCartTotal();
        });

        // Sticky header shadow on scroll
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 10) {
                header.classList.add('shadow-md');
            } else {
                header.classList.remove('shadow-md');
            }
        });

        // Close mobile menu on window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) {
                closeMobileMenu();
            }
        });
    </script>

</body>
</html>