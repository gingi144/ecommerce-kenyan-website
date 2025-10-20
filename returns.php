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
    <title>Returns & Refunds Policy - STARA STORE</title>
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

        /* Returns Content */
        .returns-content {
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

        .policy-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .policy-card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 2rem;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .policy-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-color: #5c3a27ff;
        }

        .policy-card h3 {
            font-size: 1.3rem;
            color: #5c3a27ff;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .policy-card p {
            color: #64748b;
            margin-bottom: 1rem;
        }

        .policy-card ul {
            list-style: none;
            padding-left: 0;
        }

        .policy-card li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #e2e8f0;
            color: #64748b;
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .policy-card li:last-child {
            border-bottom: none;
        }

        .policy-card li:before {
            content: "✓";
            color: #10b981;
            font-weight: bold;
        }

        .policy-card.warning li:before {
            content: "⚠";
            color: #f59e0b;
        }

        /* Process Steps */
        .process-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 3rem 0;
        }

        .step {
            text-align: center;
            padding: 2rem 1rem;
            background: #f8fafc;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            position: relative;
        }

        .step-number {
            width: 40px;
            height: 40px;
            background: #5c3a27ff;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        .step h4 {
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .step p {
            color: #64748b;
            font-size: 0.9rem;
        }

        /* Alert Styles */
        .alert {
            padding: 1.5rem;
            border-radius: 12px;
            margin: 2rem 0;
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

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
            border-color: #a7f3d0;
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

        /* Timeline */
        .timeline {
            margin: 3rem 0;
            position: relative;
        }

        .timeline:before {
            content: '';
            position: absolute;
            left: 30px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e2e8f0;
        }

        .timeline-item {
            display: flex;
            margin-bottom: 2rem;
            position: relative;
        }

        .timeline-marker {
            width: 60px;
            height: 60px;
            background: #5c3a27ff;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 2rem;
            flex-shrink: 0;
            z-index: 1;
        }

        .timeline-content {
            flex: 1;
            background: #f8fafc;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .timeline-content h4 {
            color: #1e293b;
            margin-bottom: 0.5rem;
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
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            border-color: #5c3a27ff;
        }

        .faq-question {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .faq-question:after {
            content: "➕";
            font-size: 1.2rem;
        }

        .faq-item.active .faq-question:after {
            content: "➖";
        }

        .faq-answer {
            color: #64748b;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .faq-item.active .faq-answer {
            max-height: 500px;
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

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #4b2e18ff 0%, #5c3a27ff 100%);
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(92, 58, 39, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .returns-content {
                padding: 2rem;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .policy-grid {
                grid-template-columns: 1fr;
            }
            
            .process-steps {
                grid-template-columns: 1fr;
            }
            
            .timeline:before {
                left: 20px;
            }
            
            .timeline-marker {
                width: 40px;
                height: 40px;
                margin-right: 1rem;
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
            
            .returns-content {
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
                <h1>Returns & Refunds Policy</h1>
                <p>Hassle-free returns and quick refunds for your peace of mind</p>
            </div>
        </section>

        <div class="returns-content">
            <div class="alert alert-info">
                <strong>🔄 Easy Returns:</strong> We offer a 14-day return policy for most items. Your satisfaction is our priority!
            </div>

            <h2 class="section-title">Return Policy Overview</h2>

            <div class="policy-grid">
                <div class="policy-card">
                    <h3>✅ Eligible for Return</h3>
                    <p>Items that can be returned within 14 days:</p>
                    <ul>
                        <li>Damaged during shipping</li>
                        <li>Wrong item received</li>
                        <li>Manufacturing defects</li>
                        <li>Size issues (where applicable)</li>
                        <li>Unopened and unused items</li>
                    </ul>
                </div>

                <div class="policy-card warning">
                    <h3>❌ Not Eligible for Return</h3>
                    <p>Items that cannot be returned:</p>
                    <ul>
                        <li>Custom-made crochetted items</li>
                        <li>Personalized products</li>
                        <li>Used or worn items</li>
                        <li>Items without original packaging</li>
                        <li>Sale or clearance items</li>
                    </ul>
                </div>

                <div class="policy-card">
                    <h3>💰 Refund Policy</h3>
                    <p>What to expect when returning items:</p>
                    <ul>
                        <li>Full refund for eligible returns</li>
                        <li>Refund processed within 5-7 business days</li>
                        <li>Original shipping costs non-refundable</li>
                        <li>Return shipping paid by customer</li>
                        <li>Refund to original payment method</li>
                    </ul>
                </div>
            </div>

            <div class="alert alert-warning">
                <strong>📝 Important:</strong> Custom crochetted items are made specifically for you and cannot be returned unless defective.
            </div>

            <h2 class="section-title">Return Process Timeline</h2>

            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-marker">1</div>
                    <div class="timeline-content">
                        <h4>Contact Us</h4>
                        <p>Email us at sarahsila3846@gmail.com or call +254 799 428 420 within 14 days of receipt. Provide your order number and reason for return.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker">2</div>
                    <div class="timeline-content">
                        <h4>Return Authorization</h4>
                        <p>We'll provide a Return Authorization Number and instructions. Do not send items without this authorization.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker">3</div>
                    <div class="timeline-content">
                        <h4>Package Item</h4>
                        <p>Pack the item in its original packaging with all tags attached. Include a copy of your order confirmation.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker">4</div>
                    <div class="timeline-content">
                        <h4>Ship Return</h4>
                        <p>Ship to: Stara Crochetting Store, Nairobi, Kenya. Use a trackable shipping service and keep the receipt.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker">5</div>
                    <div class="timeline-content">
                        <h4>Receive Refund</h4>
                        <p>Once we receive and inspect the item, we'll process your refund within 5-7 business days.</p>
                    </div>
                </div>
            </div>

            <div class="process-steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h4>Contact Support</h4>
                    <p>Reach out within 14 days of delivery</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h4>Get Approval</h4>
                    <p>Receive return authorization</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h4>Ship Item</h4>
                    <p>Send with original packaging</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h4>Get Refund</h4>
                    <p>Receive refund in 5-7 days</p>
                </div>
            </div>

            <div class="alert alert-success">
                <strong>🚚 Free Return Shipping:</strong> If we made an error (wrong item, damaged product), we'll cover return shipping costs!
            </div>

            <h2 class="section-title">Refund Details</h2>

            <div class="policy-grid">
                <div class="policy-card">
                    <h3>⏱️ Processing Time</h3>
                    <ul>
                        <li>Refunds processed: 5-7 business days</li>
                        <li>Bank processing: Additional 3-5 days</li>
                        <li>Credit card refunds: 1-2 billing cycles</li>
                        <li>M-Pesa refunds: Instant to 24 hours</li>
                        <li>Paystack refunds: 3-5 business days</li>
                    </ul>
                </div>

                <div class="policy-card">
                    <h3>💳 Refund Methods</h3>
                    <ul>
                        <li>Original payment method</li>
                        <li>M-Pesa (for Kenyan customers)</li>
                        <li>Bank transfer</li>
                        <li>Store credit (optional)</li>
                        <li>Paystack refunds</li>
                    </ul>
                </div>
            </div>

            <div class="faq-section">
                <h2 class="section-title">Frequently Asked Questions</h2>
                
                <div class="faq-item">
                    <div class="faq-question">How long do I have to return an item?</div>
                    <div class="faq-answer">
                        You have 14 days from the date of delivery to initiate a return for eligible items. Custom items have different policies.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What if my item arrives damaged?</div>
                    <div class="faq-answer">
                        Contact us immediately at +254 799 428 420 or email sarahsila3846@gmail.com. Take photos of the damage and we'll arrange a free return and replacement.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Can I exchange an item instead of returning?</div>
                    <div class="faq-answer">
                        Yes! We're happy to exchange items for different sizes or colors when available. Contact us to arrange an exchange.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Do I need to include the original packaging?</div>
                    <div class="faq-answer">
                        Yes, please return items in their original packaging with all tags attached. This helps us process your return faster.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What about custom-made crochetted items?</div>
                    <div class="faq-answer">
                        Custom items are made specifically for you and generally cannot be returned. However, if there's a manufacturing defect, we'll make it right.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">How will I know when my refund is processed?</div>
                    <div class="faq-answer">
                        You'll receive an email confirmation when we process your refund. The time it takes to appear in your account depends on your payment method.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What if I received the wrong item?</div>
                    <div class="faq-answer">
                        We apologize for the error! Contact us immediately and we'll arrange for the correct item to be shipped to you at no additional cost, plus free return shipping for the wrong item.
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 3rem; padding: 2rem; background: #f8fafc; border-radius: 12px;">
                <h3 style="color: #5c3a27ff; margin-bottom: 1rem;">Need Help With a Return?</h3>
                <p style="color: #64748b; margin-bottom: 1.5rem;">Our customer service team is here to help you with returns and exchanges.</p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="<?php echo url('contact.php'); ?>" class="btn">
                        📞 Contact Support
                    </a>
                    <a href="mailto:sarahsila3846@gmail.com" class="btn" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                        ✉️ Email Us
                    </a>
                </div>
                <p style="margin-top: 1rem; color: #64748b; font-size: 0.9rem;">
                    📞 Call: +254 799 428 420 | ✉️ Email: sarahsila3846@gmail.com
                </p>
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
        // FAQ toggle functionality
        document.querySelectorAll('.faq-item').forEach(item => {
            item.addEventListener('click', function() {
                this.classList.toggle('active');
            });
        });

        // Smooth scrolling for anchor links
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

        // Add animation to timeline items
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateX(0)';
                }
            });
        }, observerOptions);

        // Observe timeline items
        document.querySelectorAll('.timeline-item').forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateX(-20px)';
            item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(item);
        });
    </script>
</body>
</html>