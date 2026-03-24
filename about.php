<?php
require_once 'includes/config.php';
$pageTitle = 'About Us';
require_once 'includes/header.php';
?>

<!-- HERO -->
<section class="about-hero">
<div class="container">
<h1>About Alkin Water</h1>
<p>India’s Most Trusted Alkaline Water Purifiers & Water Ionizers Brand</p>
</div>
</section>


<!-- ABOUT -->
<section class="about-section">
<div class="container about-grid">

<div class="about-text">

<h2>About Alkin Water</h2>

<p>
Alkin Water is one of India’s fastest growing brands in alkaline water purifiers,
water ionizers, water dispensers, industrial RO plants and water softeners.
With years of industry expertise and advanced purification technology,
Alkin delivers smart and sustainable water solutions for homes, businesses
and industries across India.
</p>

<p>
At Alkin, we believe that access to clean water is essential for life.
Our goal is to make safe drinking water available for everyone while
promoting responsible water management and environmental sustainability.
</p>

</div>

<div class="about-image">
<img src="assets/images/about-water.jpg" alt="About Alkin Water">
</div>

</div>
</section>


<!-- MISSION VISION -->
<section class="mission-section">

<div class="container mission-grid">

<div class="mission-box">
<h3>Our Mission</h3>
<p>
To make clean, safe and alkaline water accessible to every home,
business and industry while promoting responsible water conservation
and environmental sustainability.
</p>
</div>

<div class="mission-box">
<h3>Our Vision</h3>
<p>
We envision a world where clean drinking water is available to
everyone and sustainable water management becomes a global priority.
</p>
</div>

</div>

</section>


<!-- WHY CHOOSE -->
<section class="why-section">

<div class="container">

<h2 class="section-title">Why Choose Alkin Water</h2>

<div class="why-grid">

<div class="why-card">
<h4>Industry Expertise</h4>
<p>Years of experience in water purification technologies.</p>
</div>

<div class="why-card">
<h4>Advanced Technology</h4>
<p>RO, UV, UF and Alkaline Ionization purification systems.</p>
</div>

<div class="why-card">
<h4>Sustainable Solutions</h4>
<p>Designed to reduce water wastage and improve water efficiency.</p>
</div>

<div class="why-card">
<h4>Customer First</h4>
<p>Reliable products backed with strong customer support.</p>
</div>

</div>

</div>

</section>


<!-- PRODUCT CATEGORIES -->
<section class="products-section">

<div class="container">

<h2 class="section-title">Our Product Categories</h2>

<div class="product-grid">

<div class="product-box">
<h4>Domestic Solutions</h4>
<ul>
<li>Alkaline Water Purifiers</li>
<li>RO + UV + UF Systems</li>
<li>Water Ionizers</li>
<li>Water Dispensers</li>
<li>Under Sink Purifiers</li>
</ul>
</div>

<div class="product-box">
<h4>Commercial Solutions</h4>
<ul>
<li>RO Water Coolers</li>
<li>Water ATM Machines</li>
<li>Commercial RO Plants</li>
<li>Water Treatment Systems</li>
</ul>
</div>

<div class="product-box">
<h4>Industrial Solutions</h4>
<ul>
<li>Industrial RO Systems</li>
<li>ETP Plants</li>
<li>STP Plants</li>
<li>Water Softeners</li>
</ul>
</div>

</div>

</div>

</section>


<style>

.about-hero{
padding:100px 20px;
text-align:center;
background:#f4f7f6;
}

.about-hero h1{
font-size:48px;
color:#2C3E50;
margin-bottom:10px;
}

.about-section{
padding:80px 20px;
}

.about-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:50px;
align-items:center;
}

.about-text p{
margin-bottom:15px;
line-height:1.7;
}

.about-image img{
width:100%;
border-radius:15px;
}

.mission-section{
padding:80px 20px;
background:#f4f7f6;
}

.mission-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:30px;
}

.mission-box{
background:#fff;
padding:40px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.why-section{
padding:80px 20px;
}

.section-title{
text-align:center;
font-size:36px;
margin-bottom:50px;
}

.why-grid{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:30px;
}

.why-card{
background:#fff;
padding:30px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.products-section{
padding:80px 20px;
background:#f4f7f6;
}

.product-grid{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:30px;
}

.product-box{
background:#fff;
padding:30px;
border-radius:10px;
}

.product-box ul{
padding-left:18px;
}

@media(max-width:900px){

.about-grid,
.mission-grid,
.why-grid,
.product-grid{
grid-template-columns:1fr;
}

}

</style>


<?php require_once 'includes/footer.php'; ?>