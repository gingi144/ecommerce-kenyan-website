<?php
include 'includes/config.php';
include 'includes/functions.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    $errors = [];
    
    // Basic validation
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($subject)) $errors[] = "Subject is required";
    if (empty($message)) $errors[] = "Message is required";
    
    if (empty($errors)) {
        try {
            // Save contact message to database
            $stmt = $pdo->prepare("
                INSERT INTO contact_messages (name, email, subject, message, status) 
                VALUES (?, ?, ?, ?, 'unread')
            ");
            $stmt->execute([$name, $email, $subject, $message]);
            
            // Set success message
            $_SESSION['success'] = "📨 Thank you for your message! We'll get back to you within 24 hours.";
            
            // Clear form
            $name = $email = $subject = $message = '';
            
        } catch (Exception $e) {
            $errors[] = "Error sending message: " . $e->getMessage();
        }
    }
}

// Calculate cart count
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - STARA STORE</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            line-height: 1.6;
            color: #2d3748;
            background-color: #F5F5DC;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            background: linear-gradient(135deg, #F5F5DC 0%, #F5F5DC 100%);
            color: #522e2eff;
            padding: 1rem 0;
            box-shadow: 0 2px 20px rgba(82, 46, 46, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #522e2eff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-links a {
            color: #522e2eff;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .nav-links a:hover {
            background: rgba(82, 46, 46, 0.1);
            border-color: rgba(82, 46, 46, 0.2);
            transform: translateY(-2px);
        }

        .cart-count {
            background: #ef4444;
            color: white;
            border-radius: 50%;
            padding: 0.3rem 0.6rem;
            font-size: 0.8rem;
            font-weight: bold;
            margin-left: 0.5rem;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #5c3a27ff 0%, #835d51ff 100%);
            color: white;
            text-align: center;
            padding: 3rem 2rem;
            margin-bottom: 2rem;
            border-radius: 0 0 30px 30px;
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .hero p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Contact Layout */
        .contact-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            margin: 3rem 0;
        }

        /* Contact Info */
        .contact-info {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            height: fit-content;
        }

        .contact-info h2 {
            font-size: 2rem;
            color: #5c3a27ff;
            margin-bottom: 2rem;
            font-weight: 600;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .info-item:hover {
            transform: translateX(5px);
            background: #f1f5f9;
        }

        .info-icon {
            font-size: 1.5rem;
            background: linear-gradient(135deg, #5c3a27ff 0%, #835d51ff 100%);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .info-content h3 {
            font-size: 1.2rem;
            color: #5c3a27ff;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .info-content p {
            color: #64748b;
            line-height: 1.6;
        }

        /* Social Links */
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .social-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: #5c3a27ff;
            color: white;
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }

        .social-link:hover {
            transform: translateY(-3px);
            background: #4b2e18ff;
            box-shadow: 0 5px 15px rgba(92, 58, 39, 0.3);
        }

        /* Contact Form */
        .contact-form {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .contact-form h2 {
            font-size: 2rem;
            color: #5c3a27ff;
            margin-bottom: 2rem;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #374151;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: #5c3a27ff;
            box-shadow: 0 0 0 3px rgba(92, 58, 39, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        /* Map Section */
        .map-section {
            margin: 4rem 0;
        }

        .map-section h2 {
            text-align: center;
            font-size: 2.2rem;
            color: #5c3a27ff;
            margin-bottom: 2rem;
            font-weight: 600;
        }

        .map-container {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .map-wrapper {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* FAQ Section */
        .faq-section {
            margin: 4rem 0;
        }

        .faq-section h2 {
            text-align: center;
            font-size: 2.2rem;
            color: #5c3a27ff;
            margin-bottom: 2rem;
            font-weight: 600;
        }

        .faq-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .faq-item {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .faq-item h3 {
            font-size: 1.3rem;
            color: #5c3a27ff;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .faq-item p {
            color: #64748b;
            line-height: 1.6;
        }

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #4b2e18ff 0%, #5c3a27ff 100%);
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            font-size: 1rem;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(92, 58, 39, 0.3);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(92, 58, 39, 0.4);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-block {
            display: block;
            width: 100%;
        }

        /* Alert Messages */
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            border: 1px solid;
            animation: slideDown 0.3s ease-out;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
            border-color: #a7f3d0;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border-color: #fecaca;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #5c3a27ff 0%, #835d51ff 100%);
            color: white;
            padding: 3rem 0;
            margin-top: 4rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section h3 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: #F5F5DC;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-links a {
            color: #e2e8f0;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #F5F5DC;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #cbd5e1;
        }

        /* Responsive Design */
        @media (max-width: 968px) {
            .contact-layout {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                gap: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero {
                padding: 2rem 1rem;
            }
            
            .contact-info,
            .contact-form {
                padding: 2rem;
            }
            
            .faq-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 15px;
            }
            
            nav {
                flex-direction: column;
                gap: 1rem;
            }
            
            .info-item {
                flex-direction: column;
                text-align: center;
            }
            
            .social-links {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="<?php echo url('index.php'); ?>" class="logo">Stara Crochetting Store</a>
                <ul class="nav-links">
                    <li><a href="<?php echo url('index.php'); ?>">🏠 Home</a></li>
                    <li><a href="<?php echo url('products.php'); ?>">📦 Products</a></li>
                    <li><a href="<?php echo url('about.php'); ?>">ℹ️ About</a></li>
                    <li><a href="<?php echo url('contact.php'); ?>">📞 Contact</a></li>
                    
                    <li>
                        <a href="<?php echo url('checkout.php'); ?>">
                            🛒 Cart <span class="cart-count"><?php echo $cartCount; ?></span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <!-- Success/Error Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <strong>Please fix the following errors:</strong>
                <ul style="margin-top: 0.5rem; margin-left: 1.5rem;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <section class="hero">
            <div class="container">
                <h1>Get In Touch</h1>
                <p>We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            </div>
        </section>

        <div class="contact-layout">
            <!-- Contact Information -->
            <div class="contact-info">
                <h2>Contact Information</h2>
                
                <div class="info-item">
                    <div class="info-icon">📧</div>
                    <div class="info-content">
                        <h3>Email Address</h3>
                        <p>sarahsila3846@gmail.com</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">📞</div>
                    <div class="info-content">
                        <h3>Phone Number</h3>
                        <p>+254 799 428 420</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div class="info-content">
                        <h3>Our Location</h3>
                        <p>Juja, Kiambu County<br>Kenya</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">🕒</div>
                    <div class="info-content">
                        <h3>Business Hours</h3>
                        <p>Monday - Friday: 8:00 AM - 6:00 PM<br>Saturday: 9:00 AM - 4:00 PM<br>Sunday: Closed</p>
                    </div>
                </div>

                <div class="social-links">
                    <a href="#" class="social-link" title="Facebook">📘</a>
                    <a href="#" class="social-link" title="Instagram">📷</a>
                    <a href="#" class="social-link" title="Twitter">🐦</a>
                    <a href="#" class="social-link" title="WhatsApp">💬</a>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <h2>Send Us a Message</h2>
                <form method="POST" id="contact-form">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" name="name" id="name" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                               required placeholder="Your full name">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" name="email" id="email" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                               required placeholder="your@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" name="subject" id="subject" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>" 
                               required placeholder="What is this regarding?">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea name="message" id="message" class="form-control" 
                                  required placeholder="Tell us how we can help you..." 
                                  rows="5"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" name="send_message" class="btn btn-block">
                        📨 Send Message
                    </button>
                </form>
            </div>
        </div>

        <!-- Map Section -->
        <section class="map-section">
            <h2>Find Us</h2>
            <div class="map-container">
                <div class="map-wrapper">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63838.85757705932!2d36.99499945!3d-1.1016669499999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f04fd9658b6c9%3A0x5c35c3b7f0b7e9f1!2sJuja%2C%20Kenya!5e0!3m2!1sen!2ske!4v1698765432100!5m2!1sen!2ske" 
                        width="100%" 
                        height="400" 
                        style="border:0; border-radius: 12px;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <div style="text-align: center; margin-top: 1.5rem; color: #64748b;">
                    <p>📍 <strong>Stara Crochetting Store</strong><br>Juja, Kiambu County, Kenya</p>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="faq-section">
            <h2>Frequently Asked Questions</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <h3>How long does shipping take?</h3>
                    <p>We deliver across Kenya within 3-5 business days. Express delivery options are available for Nairobi within 24 hours.</p>
                </div>
                
                <div class="faq-item">
                    <h3>Do you offer custom orders?</h3>
                    <p>Yes! We love creating custom crochetted items. Contact us with your ideas and we'll work with you to bring them to life.</p>
                </div>
                
                <div class="faq-item">
                    <h3>What payment methods do you accept?</h3>
                    <p>We accept Paystack (credit/debit cards), M-Pesa, and cash on delivery for your convenience.</p>
                </div>
                
                <div class="faq-item">
                    <h3>Can I return or exchange items?</h3>
                    <p>We accept returns within 7 days for defective items. Custom orders are final sale unless there's a manufacturing defect.</p>
                </div>
                
                <div class="faq-item">
                    <h3>Do you ship internationally?</h3>
                    <p>Currently, we only ship within Kenya. We're working on expanding our delivery to other East African countries soon.</p>
                </div>
                
                <div class="faq-item">
                    <h3>How do I care for my crochetted items?</h3>
                    <p>Hand wash in cold water with mild detergent. Lay flat to dry. Avoid wringing or machine washing to maintain quality.</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Stara Crochetting Store</h3>
                    <p style="color: #e2e8f0;">Beautiful handmade crochetted items with love and care.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo url('index.php'); ?>">Home</a></li>
                        <li><a href="<?php echo url('products.php'); ?>">All Products</a></li>
                        <li><a href="<?php echo url('about.php'); ?>">About Us</a></li>
                        <li><a href="<?php echo url('contact.php'); ?>">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Customer Service</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo url('shipping.php'); ?>">Shipping Info</a></li>
                        <li><a href="<?php echo url('returns.php'); ?>">Returns</a></li>
                        <li><a href="<?php echo url('faq.php'); ?>">FAQ</a></li>
                        <li><a href="<?php echo url('privacy.php'); ?>">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <ul class="footer-links">
                        <li>📧 Email: sarahsila3846@gmail.com</li>
                        <li>📞 Phone: +254 799 428 420</li>
                        <li>📍 Location: Juja, Kenya</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 Stara Crochetting Store. All rights reserved.</p>
                <p>Handmade with ❤️ in Kenya</p>
            </div>
        </div>
    </footer>

    <script>
        // Form validation
        document.getElementById('contact-form').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let valid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.style.borderColor = '#ef4444';
                } else {
                    field.style.borderColor = '#e2e8f0';
                }
            });

            if (!valid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });

        // Clear error styles on input
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.style.borderColor = '#e2e8f0';
                }
            });
        });
    </script>
</body>
</html>