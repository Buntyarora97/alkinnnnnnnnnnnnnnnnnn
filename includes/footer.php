<footer class="bg-alkin-black text-gray-300 pt-24 pb-10 rounded-t-[22px]">

<div class="max-w-[1400px] mx-auto px-4">

<!-- TOP FOOTER -->
<div class="grid grid-cols-12 gap-8 pb-10">

<!-- LOGO + ABOUT -->
<div class="col-span-12 xl:col-span-3 flex flex-col gap-6">

<a href="index.php">
<h2 class="text-2xl font-bold text-white">ALKIN</h2>
</a>

<p class="text-gray-400 text-sm leading-relaxed">
Alkin Water is India’s trusted brand for alkaline water purifiers,
water ionizers, industrial RO plants and water softeners delivering
clean and safe water solutions for homes and businesses.
</p>

<div class="flex gap-3">
<a class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-gray-700" href="#"><i class="fab fa-facebook-f"></i></a>
<a class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-gray-700" href="#"><i class="fab fa-instagram"></i></a>
<a class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-gray-700" href="#"><i class="fab fa-linkedin"></i></a>
<a class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-gray-700" href="#"><i class="fab fa-youtube"></i></a>
</div>

</div>


<!-- ABOUT -->
<div class="col-span-12 md:col-span-6 xl:col-span-2">

<h5 class="text-white font-semibold pb-4 border-b border-gray-700">
About
</h5>

<ul class="pt-4 space-y-2 text-sm">

<li><a href="/about.php" class="hover:text-white">About Us</a></li>
<li><a href="/terms.php" class="hover:text-white">Terms & Conditions</a></li>
<li><a href="/blog.php" class="hover:text-white">Latest News</a></li>
<li><a href="/contact.php" class="hover:text-white">Contact Us</a></li>
<li><a href="/privacy-policy.php" class="hover:text-white">Privacy Policy</a></li>

</ul>

</div>


<!-- ACCOUNT -->
<div class="col-span-12 md:col-span-6 xl:col-span-2">

<h5 class="text-white font-semibold pb-4 border-b border-gray-700">
My Account
</h5>

<ul class="pt-4 space-y-2 text-sm">

<li><a href="/account.php" class="hover:text-white">Your Account</a></li>
<li><a href="/orders.php" class="hover:text-white">Order History</a></li>
<li><a href="/wishlist.php" class="hover:text-white">Wishlist</a></li>
<li><a href="/faq.php" class="hover:text-white">FAQs</a></li>
<li><a href="/support.php" class="hover:text-white">Support</a></li>

</ul>

</div>


<!-- CATEGORIES -->
<div class="col-span-12 md:col-span-6 xl:col-span-2">

<h5 class="text-white font-semibold pb-4 border-b border-gray-700">
Categories
</h5>

<ul class="pt-4 space-y-2 text-sm">

<li><a href="/products.php?category=domestic" class="hover:text-white">Domestic RO</a></li>
<li><a href="/products.php?category=commercial" class="hover:text-white">Commercial RO</a></li>
<li><a href="/products.php?category=coolers" class="hover:text-white">Water Coolers</a></li>
<li><a href="/products.php?category=ionizers" class="hover:text-white">Water Ionizers</a></li>
<li><a href="/products.php?category=industrial" class="hover:text-white">Industrial RO</a></li>

</ul>

</div>


<!-- CONTACT -->
<div class="col-span-12 md:col-span-6 xl:col-span-3">

<h5 class="text-white font-semibold pb-4 border-b border-gray-700">
Contact Information
</h5>

<ul class="pt-4 space-y-4 text-sm">

<li class="flex items-start gap-3">
<i class="fas fa-map-marker-alt mt-1"></i>
<span>A-130, Sector 63, Noida, Uttar Pradesh, India</span>
</li>

<li class="flex items-center gap-3">
<i class="fas fa-phone"></i>
<span>1800-180-2180</span>
</li>

<li class="flex items-center gap-3">
<i class="fas fa-envelope"></i>
<span>info@alkinwater.co.in</span>
</li>

</ul>

<div class="mt-6 flex gap-3 text-2xl">
<i class="fab fa-cc-visa"></i>
<i class="fab fa-cc-mastercard"></i>
<i class="fab fa-cc-paypal"></i>
<i class="fab fa-cc-amex"></i>
</div>

</div>

</div>


<!-- BOTTOM FOOTER -->

<div class="border-t border-gray-700 pt-6 text-center text-gray-400 text-sm">

© <?php echo date("Y"); ?> ALKIN Water. All Rights Reserved.

</div>

</div>

</footer>

<!-- Scripts -->
<script src="assets/js/main.js"></script>
<script src="assets/js/hero-slider.js"></script>
<script>
  // Initialize Lucide icons if not already initialized
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }
</script>

<script> function buyNow(productId) { const form = document.createElement('form'); form.method = 'POST'; form.action = 'cart.php'; const actionInput = document.createElement('input'); actionInput.type = 'hidden'; actionInput.name = 'action'; actionInput.value = 'add'; form.appendChild(actionInput); const idInput = document.createElement('input'); idInput.type = 'hidden'; idInput.name = 'product_id'; idInput.value = productId; form.appendChild(idInput); const qtyInput = document.createElement('input'); qtyInput.type = 'hidden'; qtyInput.name = 'quantity'; qtyInput.value = 1; form.appendChild(qtyInput); document.body.appendChild(form); form.submit(); } </script>