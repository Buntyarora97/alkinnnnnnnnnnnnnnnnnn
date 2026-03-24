<?php
require_once 'includes/config.php';
require_once 'includes/models/ContactInquiry.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            ContactInquiry::create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'subject' => $subject,
                'message' => $message
            ]);
            $success = true;
        } catch (Exception $e) {
            $error = 'Failed to submit your inquiry. Please try again.';
        }
    }
}

$pageTitle = 'Contact Us';
require_once 'includes/header.php';
?>

<section class="simple-page-header">
  <h1>Contact Us</h1>

  <div class="breadcrumb">
    <a href="index.php">
      <i class="fas fa-home"></i> Home
    </a>
    <span>/</span>
    <span>Contact Us</span>
  </div>
</section>
<style>
        .simple-page-header {
  padding: 60px 20px 40px;
  text-align: center;
  background: #f7f5ee;
}

.simple-page-header h1 {
  font-size: 42px;
  font-weight: 800;
  margin-bottom: 12px;
  color: #1e1e1e;
}

.breadcrumb {
  display: flex;
  justify-content: center;
  gap: 8px;
  font-size: 14px;
}

.breadcrumb a {
  color: #6a8f2d;
  text-decoration: none;
  font-weight: 500;
}

.breadcrumb span {
  color: #555;
}

/* Responsive */
@media (max-width: 768px) {
  .simple-page-header h1 {
    font-size: 32px;
  }
}
</style>
<!-- Contact Section -->
<section class="contact-section">
    <div class="container">
        <div class="contact-grid">

            <!-- Contact Form -->
            <div class="contact-form-wrapper reveal-left">
                <h3>Send Us a Message</h3>

                <p style="color: var(--text-light); margin-bottom: 25px;">
                    Have a question about Alkin Water Purifiers, Water Ionizers or Commercial RO Systems? 
                    Fill out the form and our team will get back to you shortly.
                </p>

                <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>Thank you for contacting Alkin Water. Our team will reach you soon.</span>
                </div>
                <?php endif; ?>

                <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
                <?php endif; ?>

                <form action="contact.php" method="post">

                    <div class="form-row">

                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" placeholder="Enter your name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" placeholder="Enter your email" required>
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" placeholder="Enter your phone number">
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <select id="subject" name="subject">
                                <option value="">Select a subject</option>
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Product Information">Product Information</option>
                                <option value="Dealer Inquiry">Dealer / Distributor Inquiry</option>
                                <option value="Service Request">Service Request</option>
                                <option value="Complaint">Complaint</option>
                                <option value="Business Partnership">Business Partnership</option>
                            </select>
                        </div>

                    </div>

                    <div class="form-group">
                        <label for="message">Your Message *</label>
                        <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>
                    </div>

                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>

                </form>
            </div>



            <!-- Contact Info -->
            <div class="contact-info-wrapper reveal-right">

                <h3>Get In Touch</h3>

                <p style="color: var(--text-light); margin-bottom: 25px;">
                    Reach out to Alkin Water for product inquiries, dealership opportunities, 
                    installation support or service requests.
                </p>

                <div class="contact-info-cards">

                    <!-- India Office -->
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h4>India Office</h4>
                            <p>
                                A-130, A Block, Sector 63<br>
                                Noida – 201301, Uttar Pradesh (India)
                            </p>
                        </div>
                    </div>

                    <!-- US Office -->
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="contact-text">
                            <h4>US Office</h4>
                            <p>
                                220 – D Street<br>
                                California, United States
                            </p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Toll Free Support</h4>
                            <a href="tel:18001802180">1800-180-2180</a>
                            <p>Mon – Sat : 9:00 AM – 7:00 PM</p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Email Us</h4>
                            <a href="mailto:info@alkinwater.co.in">info@alkinwater.co.in</a>
                            <p>We reply within 24 hours</p>
                        </div>
                    </div>

                    <!-- Social -->
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fab fa-instagram"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Instagram</h4>
                            <a href="https://instagram.com/alkinwater" target="_blank">@alkinwater</a>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fab fa-facebook"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Facebook</h4>
                            <a href="https://facebook.com/AlkinWaterPurifier" target="_blank">
                                @AlkinWaterPurifier
                            </a>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>


<style>

/* ==============================
ALKIN BRAND COLORS
================================ */

:root{

--alkin-black:#1a1a1a;
--alkin-dark:#2d2d2d;
--alkin-gray:#6b7280;
--alkin-light:#f5f5f5;
--alkin-border:#e5e7eb;
--alkin-accent:#0ea5e9;

}

/* ==============================
CONTACT SECTION
================================ */

.contact-section{

padding:90px 0;
background:#fafafa;

}

.contact-grid{

display:grid;
grid-template-columns:1.1fr .9fr;
gap:60px;

}

/* ==============================
FORM WRAPPER
================================ */

.contact-form-wrapper{

background:#fff;
padding:48px;

border-radius:16px;

box-shadow:0 20px 45px rgba(0,0,0,.05);

}

.contact-form-wrapper h3{

font-size:30px;
margin-bottom:10px;
color:var(--alkin-black);

}

.contact-form-wrapper p{

color:var(--alkin-gray);
font-size:15px;
line-height:1.7;

}

/* ==============================
FORM
================================ */

.form-row{

display:grid;
grid-template-columns:1fr 1fr;
gap:20px;

}

.form-group{

display:flex;
flex-direction:column;
margin-bottom:20px;

}

.form-group label{

font-size:14px;
font-weight:500;
margin-bottom:8px;

color:var(--alkin-dark);

}

.form-group input,
.form-group select,
.form-group textarea{

padding:14px 16px;

border-radius:8px;
border:1px solid var(--alkin-border);

font-size:15px;
outline:none;

transition:.25s;

}

.form-group textarea{

resize:none;
min-height:130px;

}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{

border-color:var(--alkin-black);
box-shadow:0 0 0 2px rgba(0,0,0,.05);

}

/* ==============================
BUTTON
================================ */

.submit-btn{

margin-top:10px;

background:var(--alkin-black);
color:#fff;

border:none;

padding:14px 26px;

border-radius:8px;

font-size:15px;
font-weight:600;

cursor:pointer;

display:inline-flex;
align-items:center;
gap:10px;

transition:.25s;

}

.submit-btn:hover{

background:var(--alkin-dark);

transform:translateY(-2px);

}

/* ==============================
ALERTS
================================ */

.alert{

padding:14px 18px;
border-radius:8px;

font-size:14px;

margin-bottom:20px;

display:flex;
align-items:center;
gap:10px;

}

.alert-success{

background:#ecfdf5;
color:#065f46;

}

.alert-error{

background:#fef2f2;
color:#991b1b;

}

/* ==============================
CONTACT INFO
================================ */

.contact-info-wrapper{

background:#fff;

padding:48px;

border-radius:16px;

box-shadow:0 20px 45px rgba(0,0,0,.05);

}

.contact-info-wrapper h3{

font-size:28px;
margin-bottom:10px;
color:var(--alkin-black);

}

.contact-info-cards{

display:grid;
gap:22px;
margin-top:30px;

}

.contact-info-card{

display:flex;
gap:18px;
align-items:flex-start;

padding:14px;

border-radius:10px;

transition:.2s;

}

.contact-info-card:hover{

background:var(--alkin-light);

}

/* ICON */

.contact-icon{

width:42px;
height:42px;

background:var(--alkin-black);

border-radius:8px;

display:flex;
align-items:center;
justify-content:center;

color:#fff;

font-size:16px;

flex-shrink:0;

}

/* TEXT */

.contact-text h4{

font-size:15px;
margin-bottom:4px;

color:var(--alkin-black);

}

.contact-text p,
.contact-text a{

font-size:14px;
color:var(--alkin-gray);
line-height:1.6;

text-decoration:none;

}

.contact-text a:hover{

color:var(--alkin-black);

}

/* ==============================
FAQ
================================ */

.section-light{

background:#fff;
padding:90px 0;

}

.section-title{

font-size:36px;
color:var(--alkin-black);

}

.section-title span{

color:var(--alkin-accent);

}

.why-choose-card{

background:#fafafa;

padding:22px 26px;

border-radius:12px;

border:1px solid var(--alkin-border);

}

/* ==============================
RESPONSIVE
================================ */

@media (max-width:992px){

.contact-grid{

grid-template-columns:1fr;
gap:40px;

}

}

@media (max-width:576px){

.contact-form-wrapper,
.contact-info-wrapper{

padding:30px;

}

.form-row{

grid-template-columns:1fr;

}

.section-title{

font-size:28px;

}

.contact-section{

padding:60px 0;

}

}

</style>
<?php require_once 'includes/footer.php'; ?>
