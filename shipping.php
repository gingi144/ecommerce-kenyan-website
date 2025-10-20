<?php
include 'includes/config.php';
include 'includes/functions.php';

// Calculate cart count for header
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Information - STARA STORE</title>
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
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .hero p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        /* Shipping Content */
        .shipping-content {
            background: white;
            border-radius: 16px;
            padding: 3rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            margin: 2rem 0;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid #f1f5f9;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .info-card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 2rem;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-color: #5c3a27ff;
        }

        .info-card h3 {
            font-size: 1.3rem;
            color: #5c3a27ff;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-card p {
            color: #64748b;
            margin-bottom: 1rem;
        }

        .info-card ul {
            list-style: none;
            padding-left: 0;
        }

        .info-card li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #e2e8f0;
            color: #64748b;
        }

        .info-card li:last-child {
            border-bottom: none;
        }

        .info-card li strong {
            color: #374151;
        }

        /* Pricing Table */
        .pricing-table {
            background: #f8fafc;
            border-radius: 12px;
            padding: 2rem;
            margin: 2rem 0;
            border: 1px solid #e2e8f0;
        }

        .pricing-table h3 {
            color: #5c3a27ff;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1.4rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #5c3a27ff;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background: #f8fafc;
        }

        /* FAQ Section */
        .faq-section {
            margin-top: 3rem;
        }

        .faq-item {
            background: #f8fafc;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
        }

        .faq-question {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .faq-answer {
            color: #64748b;
        }

        /* Alert Styles */
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            border: 1px solid;
            animation: slideDown 0.3s ease-out;
        }

        .alert-info {
            background: rgba(59, 130, 246, 0.1);
            color: #1d4ed8;
            border-color: #93c5fd;
        }

        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            color: #d97706;
            border-color: #fed7aa;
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
        @media (max-width: 768px) {
            .shipping-content {
                padding: 2rem;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            table {
                font-size: 0.9rem;
            }
            
            th, td {
                padding: 0.75rem 0.5rem;
            }
            
            nav {
                flex-direction: column;
                gap: 1rem;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 15px;
            }
            
            .hero {
                padding: 2rem 1rem;
            }
            
            .shipping-content {
                padding: 1.5rem;
            }
            
            .section-title {
                font-size: 1.5rem;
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
        <section class="hero">
            <div class="container">
                <h1>Shipping Information</h1>
                <p>Fast and reliable delivery across Kenya and beyond</p>
            </div>
        </section>

        <div class="shipping-content">
            <!-- Alert Messages -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <div class="alert alert-info">
                <strong>🚚 Free Shipping Alert!</strong> Enjoy free shipping on all orders over KSh 5,000 within Nairobi County.
            </div>

            <h2 class="section-title">Our Shipping Services</h2>

            <div class="info-grid">
                <div class="info-card">
                    <h3>📦 Standard Shipping</h3>
                    <p>Reliable delivery within major urban centers</p>
                    <ul>
                        <li><strong>Delivery Time:</strong> 3-5 business days</li>
                        <li><strong>Cost:</strong> KSh 200</li>
                        <li><strong>Areas:</strong> Nairobi, Mombasa, Kisumu, Nakuru</li>
                        <li><strong>Tracking:</strong> Available</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>⚡ Express Shipping</h3>
                    <p>Faster delivery for urgent orders</p>
                    <ul>
                        <li><strong>Delivery Time:</strong> 1-2 business days</li>
                        <li><strong>Cost:</strong> KSh 500</li>
                        <li><strong>Areas:</strong> Major cities only</li>
                        <li><strong>Tracking:</strong> Real-time updates</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>🏠 Free Shipping</h3>
                    <p>Complimentary delivery for qualifying orders</p>
                    <ul>
                        <li><strong>Minimum Order:</strong> KSh 5,000</li>
                        <li><strong>Delivery Time:</strong> 3-5 business days</li>
                        <li><strong>Areas:</strong> Nairobi County only</li>
                        <li><strong>Conditions:</strong> Applies automatically</li>
                    </ul>
                </div>
            </div>

            <div class="pricing-table">
                <h3>Shipping Rates & Delivery Times</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Region</th>
                            <th>Standard Shipping</th>
                            <th>Express Shipping</th>
                            <th>Free Shipping</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Nairobi County</strong></td>
                            <td>KSh 200 (3-5 days)</td>
                            <td>KSh 500 (1-2 days)</td>
                            <td>Free (over KSh 5,000)</td>
                        </tr>
                        <tr>
                            <td><strong>Other Major Cities</strong></td>
                            <td>KSh 300 (4-6 days)</td>
                            <td>KSh 600 (2-3 days)</td>
                            <td>Not Available</td>
                        </tr>
                        <tr>
                            <td><strong>Rural Areas</strong></td>
                            <td>KSh 400 (5-7 days)</td>
                            <td>KSh 800 (3-4 days)</td>
                            <td>Not Available</td>
                        </tr>
                        <tr>
                            <td><strong>International</strong></td>
                            <td>Calculated at checkout</td>
                            <td>Calculated at checkout</td>
                            <td>Not Available</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="info-grid">
                <div class="info-card">
                    <h3>📋 Order Processing</h3>
                    <p>How we handle your orders</p>
                    <ul>
                        <li><strong>Processing Time:</strong> 1-2 business days</li>
                        <li><strong>Order Verification:</strong> Phone call confirmation</li>
                        <li><strong>Packaging:</strong> Eco-friendly materials</li>
                        <li><strong>Dispatch:</strong> Monday - Friday</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>📍 Delivery Areas</h3>
                    <p>Where we currently deliver</p>
                    <ul>
                        <li><strong>Nairobi:</strong> All areas</li>
                        <li><strong>Mombasa:</strong> Island and mainland</li>
                        <li><strong>Kisumu:</strong> City and surrounding</li>
                        <li><strong>Nakuru:</strong> Town and estates</li>
                        <li><strong>Other Areas:</strong> Case by case basis</li>
                    </ul>
                </div>
            </div>

            <div class="alert alert-warning">
                <strong>📞 Important:</strong> Please ensure your phone number is correct as our delivery team will call you before delivery.
            </div>

            <div class="faq-section">
                <h2 class="section-title">Frequently Asked Questions</h2>
                
                <div class="faq-item">
                    <div class="faq-question">How can I track my order?</div>
                    <div class="faq-answer">
                        Once your order is shipped, you'll receive a tracking number via SMS and email. You can use this to track your package in real-time.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What if I'm not available during delivery?</div>
                    <div class="faq-answer">
                        Our delivery team will call you to schedule a convenient time. If unavailable, they'll attempt delivery 2 more times before returning the package to our warehouse.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Do you deliver on weekends?</div>
                    <div class="faq-answer">
                        Yes! We offer weekend delivery for express shipping orders at an additional cost of KSh 200. Standard shipping deliveries occur on weekdays only.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Can I change my delivery address after ordering?</div>
                    <div class="faq-answer">
                        Yes, but only if the order hasn't been shipped yet. Contact us immediately at +254 799 428 420 or email sarahsila3846@gmail.com to request changes.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What's your international shipping policy?</div>
                    <div class="faq-answer">
                        We ship to Uganda, Tanzania, and Rwanda. Shipping costs are calculated at checkout based on weight and destination. Delivery typically takes 7-14 business days.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Are there items with special shipping requirements?</div>
                    <div class="faq-answer">
                        Large or fragile crochetted items may require special packaging and handling. Additional charges may apply, and we'll contact you if this affects your order.
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 3rem; padding: 2rem; background: #f8fafc; border-radius: 12px;">
                <h3 style="color: #5c3a27ff; margin-bottom: 1rem;">Need Help With Shipping?</h3>
                <p style="color: #64748b; margin-bottom: 1.5rem;">Our customer service team is here to assist you with any shipping questions.</p>
                <a href="<?php echo url('contact.php'); ?>" class="btn" style="display: inline-flex; align-items: center; gap: 0.5rem; background: linear-gradient(135deg, #4b2e18ff 0%, #5c3a27ff 100%); color: white; padding: 0.8rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; font-weight: 600;">
                    📞 Contact Us
                </a>
            </div>
        </div>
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
                        <li>📍 Location: Nairobi, Kenya</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 Stara Crochetting Store. All rights reserved.</p>
                <p>Secure payments with Paystack Kenya • Proudly Kenyan</p>
            </div>
        </div>
    </footer>

    <script>
        // Simple animation for FAQ items
        document.querySelectorAll('.faq-item').forEach(item => {
            item.addEventListener('click', function() {
                this.classList.toggle('active');
            });
        });

        // Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>