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
    <title>Frequently Asked Questions - STARA STORE</title>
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

        /* FAQ Content */
        .faq-content {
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

        /* Search Bar */
        .search-container {
            margin-bottom: 3rem;
        }

        .search-box {
            position: relative;
            max-width: 500px;
            margin: 0 auto;
        }

        .search-input {
            width: 100%;
            padding: 1rem 3rem 1rem 1.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .search-input:focus {
            outline: none;
            border-color: #5c3a27ff;
            box-shadow: 0 0 0 3px rgba(92, 58, 39, 0.1);
            background: white;
        }

        .search-icon {
            position: absolute;
            right: 1.5rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }

        /* Category Tabs */
        .category-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 2rem;
            justify-content: center;
        }

        .category-tab {
            padding: 0.75rem 1.5rem;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            color: #64748b;
        }

        .category-tab:hover {
            border-color: #5c3a27ff;
            color: #5c3a27ff;
        }

        .category-tab.active {
            background: #5c3a27ff;
            border-color: #5c3a27ff;
            color: white;
        }

        /* FAQ Sections */
        .faq-category {
            margin-bottom: 3rem;
        }

        .category-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .category-icon {
            width: 50px;
            height: 50px;
            background: #5c3a27ff;
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .category-title {
            font-size: 1.5rem;
            color: #1e293b;
            font-weight: 600;
        }

        /* FAQ Items */
        .faq-item {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            border-color: #5c3a27ff;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .faq-item.active {
            border-color: #5c3a27ff;
            background: rgba(92, 58, 39, 0.05);
        }

        .faq-question {
            font-weight: 600;
            color: #1e293b;
            font-size: 1.1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .faq-question:after {
            content: "➕";
            font-size: 1.2rem;
            color: #5c3a27ff;
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-question:after {
            content: "➖";
            transform: rotate(180deg);
        }

        .faq-answer {
            color: #64748b;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, margin-top 0.3s ease;
            line-height: 1.7;
        }

        .faq-item.active .faq-answer {
            max-height: 500px;
            margin-top: 1rem;
        }

        .faq-answer p {
            margin-bottom: 1rem;
        }

        .faq-answer p:last-child {
            margin-bottom: 0;
        }

        .faq-answer ul {
            margin: 0.5rem 0;
            padding-left: 1.5rem;
        }

        .faq-answer li {
            margin-bottom: 0.5rem;
            color: #64748b;
        }

        /* Contact CTA */
        .contact-cta {
            text-align: center;
            margin-top: 4rem;
            padding: 3rem 2rem;
            background: linear-gradient(135deg, #5c3a27ff 0%, #835d51ff 100%);
            color: white;
            border-radius: 16px;
        }

        .contact-cta h3 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: #F5F5DC;
        }

        .contact-cta p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .contact-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #F5F5DC;
            color: #5c3a27ff;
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
            box-shadow: 0 4px 15px rgba(245, 245, 220, 0.3);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #F5F5DC;
            color: #F5F5DC;
        }

        .btn-outline:hover {
            background: #F5F5DC;
            color: #5c3a27ff;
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

        /* Quick Links */
        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 3rem 0;
        }

        .quick-link-card {
            background: #f8fafc;
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
        }

        .quick-link-card:hover {
            transform: translateY(-5px);
            border-color: #5c3a27ff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .quick-link-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .quick-link-title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .quick-link-desc {
            color: #64748b;
            font-size: 0.9rem;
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
            .faq-content {
                padding: 2rem;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .category-tabs {
                justify-content: flex-start;
                overflow-x: auto;
                padding-bottom: 0.5rem;
            }
            
            .category-header {
                flex-direction: column;
                text-align: center;
                gap: 0.5rem;
            }
            
            .contact-buttons {
                flex-direction: column;
                align-items: center;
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
            
            .faq-content {
                padding: 1.5rem;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
            
            .faq-item {
                padding: 1rem;
            }
            
            .faq-question {
                font-size: 1rem;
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
                <h1>Frequently Asked Questions</h1>
                <p>Find quick answers to common questions about our products and services</p>
            </div>
        </section>

        <div class="faq-content">
            <div class="alert alert-info">
                <strong>💡 Quick Tip:</strong> Use the search bar below to quickly find answers to your questions.
            </div>

            <!-- Search Bar -->
            <div class="search-container">
                <div class="search-box">
                    <input type="text" class="search-input" placeholder="Search for questions...">
                    <span class="search-icon">🔍</span>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="quick-links">
                <a href="<?php echo url('shipping.php'); ?>" class="quick-link-card">
                    <div class="quick-link-icon">🚚</div>
                    <div class="quick-link-title">Shipping Info</div>
                    <div class="quick-link-desc">Delivery times, costs & tracking</div>
                </a>
                <a href="<?php echo url('returns.php'); ?>" class="quick-link-card">
                    <div class="quick-link-icon">🔄</div>
                    <div class="quick-link-title">Returns & Refunds</div>
                    <div class="quick-link-desc">Return policy & refund process</div>
                </a>
                <a href="<?php echo url('products.php'); ?>" class="quick-link-card">
                    <div class="quick-link-icon">📦</div>
                    <div class="quick-link-title">Our Products</div>
                    <div class="quick-link-desc">Browse our crochetted items</div>
                </a>
                <a href="<?php echo url('contact.php'); ?>" class="quick-link-card">
                    <div class="quick-link-icon">📞</div>
                    <div class="quick-link-title">Contact Us</div>
                    <div class="quick-link-desc">Get in touch with our team</div>
                </a>
            </div>

            <!-- Category Tabs -->
            <div class="category-tabs">
                <div class="category-tab active" data-category="all">All Questions</div>
                <div class="category-tab" data-category="orders">Orders & Shipping</div>
                <div class="category-tab" data-category="products">Products & Care</div>
                <div class="category-tab" data-category="payments">Payments</div>
                <div class="category-tab" data-category="returns">Returns & Refunds</div>
                <div class="category-tab" data-category="custom">Custom Orders</div>
            </div>

            <!-- FAQ Sections -->
            <div class="faq-category" data-category="orders">
                <div class="category-header">
                    <div class="category-icon">📦</div>
                    <h2 class="category-title">Orders & Shipping</h2>
                </div>

                <div class="faq-item">
                    <div class="faq-question">How long does shipping take?</div>
                    <div class="faq-answer">
                        <p>Shipping times vary depending on your location:</p>
                        <ul>
                            <li><strong>Nairobi County:</strong> 3-5 business days (Standard), 1-2 days (Express)</li>
                            <li><strong>Other Major Cities:</strong> 4-6 business days (Standard), 2-3 days (Express)</li>
                            <li><strong>Rural Areas:</strong> 5-7 business days (Standard), 3-4 days (Express)</li>
                            <li><strong>International:</strong> 7-14 business days</li>
                        </ul>
                        <p>We process orders within 1-2 business days before shipping.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Do you offer free shipping?</div>
                    <div class="faq-answer">
                        <p>Yes! We offer free standard shipping on all orders over <strong>KSh 5,000</strong> within Nairobi County. For orders below this amount, standard shipping is KSh 200 within Nairobi.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">How can I track my order?</div>
                    <div class="faq-answer">
                        <p>Once your order is shipped, you'll receive a tracking number via SMS and email. You can use this number to track your package through our delivery partner's website. If you need help tracking your order, contact us at +254 799 428 420.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Can I change my delivery address after ordering?</div>
                    <div class="faq-answer">
                        <p>Yes, but only if your order hasn't been shipped yet. Contact us immediately at <strong>+254 799 428 420</strong> or email <strong>sarahsila3846@gmail.com</strong> with your order number and the correct address. Once shipped, address changes may not be possible.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What if I'm not available during delivery?</div>
                    <div class="faq-answer">
                        <p>Our delivery team will call you before delivery to schedule a convenient time. If you're unavailable, they'll attempt delivery 2 more times. After 3 failed attempts, the package will be returned to our warehouse, and additional shipping fees may apply for redelivery.</p>
                    </div>
                </div>
            </div>

            <div class="faq-category" data-category="products">
                <div class="category-header">
                    <div class="category-icon">🧵</div>
                    <h2 class="category-title">Products & Care</h2>
                </div>

                <div class="faq-item">
                    <div class="faq-question">How do I care for my crochetted items?</div>
                    <div class="faq-answer">
                        <p>To ensure your crochetted items last long:</p>
                        <ul>
                            <li><strong>Hand wash</strong> in cold water with mild detergent</li>
                            <li><strong>Lay flat to dry</strong> - never tumble dry</li>
                            <li><strong>Avoid direct sunlight</strong> during drying</li>
                            <li><strong>Store folded</strong> rather than hanging</li>
                            <li><strong>Keep away from sharp objects</strong> that could snag the yarn</li>
                        </ul>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Are your products handmade?</div>
                    <div class="faq-answer">
                        <p>Yes! All our crochetted items are handmade with love and care. Each piece is unique and may have slight variations that add to its charm and character.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What materials do you use?</div>
                    <div class="faq-answer">
                        <p>We use high-quality materials including:</p>
                        <ul>
                            <li>100% Cotton yarn</li>
                            <li>Acrylic blends</li>
                            <li>Wool blends (for winter items)</li>
                            <li>Eco-friendly and hypoallergenic options available</li>
                        </ul>
                        <p>Specific material information is provided with each product listing.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Do you offer different sizes?</div>
                    <div class="faq-answer">
                        <p>Yes, many of our items come in different sizes. Please check the product description for available sizes. For clothing items, we provide detailed size charts to help you choose the perfect fit.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Can items be customized for allergies?</div>
                    <div class="faq-answer">
                        <p>Absolutely! If you have specific material allergies or sensitivities, contact us before ordering. We can often substitute materials or use hypoallergenic options for custom orders.</p>
                    </div>
                </div>
            </div>

            <div class="faq-category" data-category="payments">
                <div class="category-header">
                    <div class="category-icon">💳</div>
                    <h2 class="category-title">Payments</h2>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What payment methods do you accept?</div>
                    <div class="faq-answer">
                        <p>We accept the following payment methods:</p>
                        <ul>
                            <li><strong>Paystack:</strong> Credit/Debit cards and bank transfers</li>
                            <li><strong>M-Pesa:</strong> Coming soon</li>
                            <li><strong>Cash on Delivery:</strong> Available within Nairobi</li>
                        </ul>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Is it safe to pay online?</div>
                    <div class="faq-answer">
                        <p>Yes! We use Paystack, a secure payment gateway that encrypts all your payment information. We never store your credit card details on our servers.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">When will my payment be processed?</div>
                    <div class="faq-answer">
                        <p>Payments are processed immediately for online transactions. For cash on delivery, payment is collected when you receive your order.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Do you offer payment plans?</div>
                    <div class="faq-answer">
                        <p>Currently, we don't offer payment plans for standard orders. However, for large custom orders, we may consider installment payments. Contact us to discuss options.</p>
                    </div>
                </div>
            </div>

            <div class="faq-category" data-category="returns">
                <div class="category-header">
                    <div class="category-icon">🔄</div>
                    <h2 class="category-title">Returns & Refunds</h2>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What is your return policy?</div>
                    <div class="faq-answer">
                        <p>We offer a 14-day return policy for most items. Items must be:</p>
                        <ul>
                            <li>In original condition</li>
                            <li>Unused and unwashed</li>
                            <li>With all tags attached</li>
                            <li>In original packaging</li>
                        </ul>
                        <p>Custom items and personalized products cannot be returned unless defective.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">How long do refunds take?</div>
                    <div class="faq-answer">
                        <p>Refunds are processed within 5-7 business days after we receive and inspect the returned item. The time it takes for the refund to appear in your account depends on your payment method:</p>
                        <ul>
                            <li>Credit/Debit cards: 1-2 billing cycles</li>
                            <li>M-Pesa: Instant to 24 hours</li>
                            <li>Bank transfer: 3-5 business days</li>
                        </ul>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What if my item arrives damaged?</div>
                    <div class="faq-answer">
                        <p>Contact us immediately at <strong>+254 799 428 420</strong> or email <strong>sarahsila3846@gmail.com</strong>. Take photos of the damage and we'll arrange a free return and replacement at no cost to you.</p>
                    </div>
                </div>
            </div>

            <div class="faq-category" data-category="custom">
                <div class="category-header">
                    <div class="category-icon">🎨</div>
                    <h2 class="category-title">Custom Orders</h2>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Do you accept custom orders?</div>
                    <div class="faq-answer">
                        <p>Yes! We love creating custom crochetted items. Whether it's a specific color, size, or design, we can work with you to create something unique. Contact us with your ideas and requirements.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">How long do custom orders take?</div>
                    <div class="faq-answer">
                        <p>Custom order timelines vary depending on complexity:</p>
                        <ul>
                            <li>Simple modifications: 1-2 weeks</li>
                            <li>Medium complexity: 2-3 weeks</li>
                            <li>Complex designs: 3-4 weeks</li>
                        </ul>
                        <p>We'll provide a specific timeline when you place your custom order.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">Can I see a sample before ordering?</div>
                    <div class="faq-answer">
                        <p>For complex custom orders, we can create a small sample or provide photos of similar work. Sample costs may apply but are deductible from your final order.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">What's your policy on custom order cancellations?</div>
                    <div class="faq-answer">
                        <p>Custom orders can be cancelled within 24 hours of placement for a full refund. After work has begun, a cancellation fee may apply based on materials used and work completed.</p>
                    </div>
                </div>
            </div>

            <!-- Contact CTA -->
            <div class="contact-cta">
                <h3>Still Have Questions?</h3>
                <p>Our friendly customer service team is here to help you!</p>
                <div class="contact-buttons">
                    <a href="<?php echo url('contact.php'); ?>" class="btn">
                        📞 Contact Support
                    </a>
                    <a href="tel:+254799428420" class="btn btn-outline">
                        📱 Call Now
                    </a>
                    <a href="mailto:sarahsila3846@gmail.com" class="btn btn-outline">
                        ✉️ Email Us
                    </a>
                </div>
                <p style="margin-top: 1.5rem; opacity: 0.8; font-size: 0.9rem;">
                    📞 +254 799 428 420 | ✉️ sarahsila3846@gmail.com<br>
                    ⏰ Mon-Sat: 8:00 AM - 6:00 PM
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
            const question = item.querySelector('.faq-question');
            question.addEventListener('click', () => {
                // Close all other FAQ items in the same category
                const category = item.closest('.faq-category');
                category.querySelectorAll('.faq-item').forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });
                
                // Toggle current item
                item.classList.toggle('active');
            });
        });

        // Category tab functionality
        document.querySelectorAll('.category-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                const category = tab.getAttribute('data-category');
                
                // Update active tab
                document.querySelectorAll('.category-tab').forEach(t => {
                    t.classList.remove('active');
                });
                tab.classList.add('active');
                
                // Show/hide categories
                document.querySelectorAll('.faq-category').forEach(cat => {
                    if (category === 'all' || cat.getAttribute('data-category') === category) {
                        cat.style.display = 'block';
                    } else {
                        cat.style.display = 'none';
                    }
                });
            });
        });

        // Search functionality
        const searchInput = document.querySelector('.search-input');
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            
            document.querySelectorAll('.faq-item').forEach(item => {
                const question = item.querySelector('.faq-question').textContent.toLowerCase();
                const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
                
                if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                    item.style.display = 'block';
                    // Highlight the parent category
                    const category = item.closest('.faq-category');
                    category.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            
            // If search is empty, show all items
            if (!searchTerm) {
                document.querySelectorAll('.faq-item').forEach(item => {
                    item.style.display = 'block';
                });
                // Show categories based on active tab
                const activeTab = document.querySelector('.category-tab.active');
                if (activeTab) {
                    activeTab.click();
                }
            }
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

        // Add animation to FAQ items when they come into view
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe FAQ items
        document.querySelectorAll('.faq-item').forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(item);
        });
    </script>
</body>
</html>