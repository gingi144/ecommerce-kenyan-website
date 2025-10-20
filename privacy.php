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
    <title>Privacy Policy - STARA STORE</title>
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

        /* Privacy Content */
        .privacy-content {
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

        /* Table of Contents */
        .toc-container {
            background: #f8fafc;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 3rem;
            border: 1px solid #e2e8f0;
        }

        .toc-title {
            font-size: 1.3rem;
            color: #5c3a27ff;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .toc-list {
            list-style: none;
            columns: 2;
            column-gap: 2rem;
        }

        .toc-item {
            margin-bottom: 0.75rem;
            break-inside: avoid;
        }

        .toc-link {
            color: #64748b;
            text-decoration: none;
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .toc-link:hover {
            color: #5c3a27ff;
        }

        .toc-link:before {
            content: "📄";
            font-size: 0.9rem;
        }

        /* Policy Sections */
        .policy-section {
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .policy-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .policy-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .policy-icon {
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

        .policy-title {
            font-size: 1.5rem;
            color: #1e293b;
            font-weight: 600;
        }

        .policy-content {
            color: #64748b;
            line-height: 1.7;
        }

        .policy-content h3 {
            color: #374151;
            margin: 1.5rem 0 0.5rem 0;
            font-size: 1.2rem;
        }

        .policy-content p {
            margin-bottom: 1rem;
        }

        .policy-content ul, .policy-content ol {
            margin: 1rem 0;
            padding-left: 1.5rem;
        }

        .policy-content li {
            margin-bottom: 0.5rem;
            color: #64748b;
        }

        .policy-content strong {
            color: #374151;
        }

        /* Highlight Boxes */
        .highlight-box {
            background: #f8fafc;
            border-left: 4px solid #5c3a27ff;
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-radius: 0 8px 8px 0;
        }

        .highlight-box.warning {
            border-left-color: #f59e0b;
            background: rgba(245, 158, 11, 0.05);
        }

        .highlight-box.info {
            border-left-color: #3b82f6;
            background: rgba(59, 130, 246, 0.05);
        }

        .highlight-box.success {
            border-left-color: #10b981;
            background: rgba(16, 185, 129, 0.05);
        }

        /* Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .data-table th, .data-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .data-table th {
            background: #5c3a27ff;
            color: white;
            font-weight: 600;
        }

        .data-table tr:hover {
            background: #f8fafc;
        }

        /* Contact Section */
        .contact-section {
            background: linear-gradient(135deg, #5c3a27ff 0%, #835d51ff 100%);
            color: white;
            padding: 3rem;
            border-radius: 16px;
            margin-top: 3rem;
            text-align: center;
        }

        .contact-section h3 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: #F5F5DC;
        }

        .contact-section p {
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

        /* Last Updated */
        .last-updated {
            text-align: center;
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 8px;
            margin: 2rem 0;
            color: #64748b;
            border: 1px solid #e2e8f0;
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
            .privacy-content {
                padding: 2rem;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .toc-list {
                columns: 1;
            }
            
            .policy-header {
                flex-direction: column;
                text-align: center;
                gap: 0.5rem;
            }
            
            .contact-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .data-table {
                font-size: 0.9rem;
            }
            
            .data-table th, .data-table td {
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
            
            .privacy-content {
                padding: 1.5rem;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
            
            .contact-section {
                padding: 2rem 1rem;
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
                <h1>Privacy Policy</h1>
                <p>Your privacy is important to us. Learn how we protect your information.</p>
            </div>
        </section>

        <div class="privacy-content">
            <div class="last-updated">
                <strong>Last Updated:</strong> January 2025
            </div>

            <!-- Table of Contents -->
            <div class="toc-container">
                <h3 class="toc-title">📑 Table of Contents</h3>
                <ul class="toc-list">
                    <li class="toc-item"><a href="#information-collection" class="toc-link">Information We Collect</a></li>
                    <li class="toc-item"><a href="#information-use" class="toc-link">How We Use Your Information</a></li>
                    <li class="toc-item"><a href="#information-sharing" class="toc-link">Information Sharing</a></li>
                    <li class="toc-item"><a href="#data-security" class="toc-link">Data Security</a></li>
                    <li class="toc-item"><a href="#cookies" class="toc-link">Cookies & Tracking</a></li>
                    <li class="toc-item"><a href="#user-rights" class="toc-link">Your Rights</a></li>
                    <li class="toc-item"><a href="#children-privacy" class="toc-link">Children's Privacy</a></li>
                    <li class="toc-item"><a href="#policy-changes" class="toc-link">Policy Changes</a></li>
                    <li class="toc-item"><a href="#contact" class="toc-link">Contact Us</a></li>
                </ul>
            </div>

            <!-- Policy Sections -->
            <div class="policy-section" id="information-collection">
                <div class="policy-header">
                    <div class="policy-icon">📋</div>
                    <h2 class="policy-title">Information We Collect</h2>
                </div>
                <div class="policy-content">
                    <p>We collect information to provide better services to our customers. The types of information we collect include:</p>
                    
                    <h3>Personal Information</h3>
                    <ul>
                        <li><strong>Contact Details:</strong> Name, email address, phone number</li>
                        <li><strong>Shipping Information:</strong> Delivery address, city, county, location</li>
                        <li><strong>Payment Information:</strong> Processed securely through Paystack (we don't store payment details)</li>
                        <li><strong>Account Information:</strong> If you create an account with us</li>
                    </ul>

                    <h3>Automatically Collected Information</h3>
                    <ul>
                        <li><strong>Device Information:</strong> IP address, browser type, device type</li>
                        <li><strong>Usage Data:</strong> Pages visited, time spent on site, products viewed</li>
                        <li><strong>Location Data:</strong> General location based on IP address</li>
                    </ul>

                    <div class="highlight-box info">
                        <strong>💡 Note:</strong> We only collect information necessary to process your orders and improve your shopping experience.
                    </div>
                </div>
            </div>

            <div class="policy-section" id="information-use">
                <div class="policy-header">
                    <div class="policy-icon">🎯</div>
                    <h2 class="policy-title">How We Use Your Information</h2>
                </div>
                <div class="policy-content">
                    <p>We use the information we collect for the following purposes:</p>
                    
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Purpose</th>
                                <th>Information Used</th>
                                <th>Legal Basis</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Order Processing</td>
                                <td>Contact details, shipping address, payment info</td>
                                <td>Contract fulfillment</td>
                            </tr>
                            <tr>
                                <td>Customer Support</td>
                                <td>Contact details, order history</td>
                                <td>Legitimate interest</td>
                            </tr>
                            <tr>
                                <td>Shipping & Delivery</td>
                                <td>Shipping address, phone number</td>
                                <td>Contract fulfillment</td>
                            </tr>
                            <tr>
                                <td>Marketing Communications</td>
                                <td>Email address (with consent)</td>
                                <td>Consent</td>
                            </tr>
                            <tr>
                                <td>Website Improvement</td>
                                <td>Usage data, device information</td>
                                <td>Legitimate interest</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="highlight-box">
                        <strong>📞 Communication:</strong> We may contact you via phone or email regarding your orders, delivery updates, or important service changes.
                    </div>
                </div>
            </div>

            <div class="policy-section" id="information-sharing">
                <div class="policy-header">
                    <div class="policy-icon">🤝</div>
                    <h2 class="policy-title">Information Sharing</h2>
                </div>
                <div class="policy-content">
                    <p>We value your privacy and do not sell your personal information. We may share your information with:</p>
                    
                    <h3>Service Providers</h3>
                    <ul>
                        <li><strong>Payment Processors:</strong> Paystack for secure payment processing</li>
                        <li><strong>Shipping Partners:</strong> Delivery services to fulfill your orders</li>
                        <li><strong>IT Services:</strong> Website hosting and maintenance providers</li>
                    </ul>

                    <h3>Legal Requirements</h3>
                    <p>We may disclose your information if required by law or in response to valid legal processes.</p>

                    <div class="highlight-box warning">
                        <strong>🔒 Limited Sharing:</strong> We only share information necessary for service providers to perform their functions, and they are contractually obligated to protect your data.
                    </div>
                </div>
            </div>

            <div class="policy-section" id="data-security">
                <div class="policy-header">
                    <div class="policy-icon">🔒</div>
                    <h2 class="policy-title">Data Security</h2>
                </div>
                <div class="policy-content">
                    <p>We implement appropriate security measures to protect your personal information:</p>
                    
                    <ul>
                        <li><strong>Encryption:</strong> SSL encryption for data transmission</li>
                        <li><strong>Secure Payments:</strong> Payment processing through PCI-compliant providers</li>
                        <li><strong>Access Controls:</strong> Limited access to personal information</li>
                        <li><strong>Regular Monitoring:</strong> Security systems and monitoring</li>
                        <li><strong>Data Minimization:</strong> Only collecting necessary information</li>
                    </ul>

                    <div class="highlight-box">
                        <strong>🛡️ Your Role:</strong> Please keep your account credentials confidential and use strong passwords. Notify us immediately if you suspect any unauthorized access.
                    </div>
                </div>
            </div>

            <div class="policy-section" id="cookies">
                <div class="policy-header">
                    <div class="policy-icon">🍪</div>
                    <h2 class="policy-title">Cookies & Tracking</h2>
                </div>
                <div class="policy-content">
                    <p>We use cookies and similar technologies to enhance your shopping experience:</p>
                    
                    <h3>Types of Cookies We Use</h3>
                    <ul>
                        <li><strong>Essential Cookies:</strong> Required for website functionality and order processing</li>
                        <li><strong>Preference Cookies:</strong> Remember your settings and preferences</li>
                        <li><strong>Analytics Cookies:</strong> Help us understand how visitors use our site</li>
                        <li><strong>Marketing Cookies:</strong> Used to show relevant advertisements (with consent)</li>
                    </ul>

                    <h3>Managing Cookies</h3>
                    <p>You can control cookie settings through your browser. However, disabling essential cookies may affect website functionality.</p>

                    <div class="highlight-box info">
                        <strong>🌐 Third-Party Services:</strong> We use Google Analytics to understand website traffic and shopping behavior. This helps us improve our services.
                    </div>
                </div>
            </div>

            <div class="policy-section" id="user-rights">
                <div class="policy-header">
                    <div class="policy-icon">📝</div>
                    <h2 class="policy-title">Your Rights</h2>
                </div>
                <div class="policy-content">
                    <p>You have the following rights regarding your personal information:</p>
                    
                    <ul>
                        <li><strong>Access:</strong> Request a copy of your personal data</li>
                        <li><strong>Correction:</strong> Update or correct inaccurate information</li>
                        <li><strong>Deletion:</strong> Request deletion of your personal data</li>
                        <li><strong>Objection:</strong> Object to certain processing activities</li>
                        <li><strong>Restriction:</strong> Request restriction of processing</li>
                        <li><strong>Portability:</strong> Request transfer of your data to another service</li>
                        <li><strong>Withdraw Consent:</strong> Withdraw previously given consent</li>
                    </ul>

                    <h3>Exercising Your Rights</h3>
                    <p>To exercise any of these rights, please contact us using the information below. We will respond to your request within 30 days.</p>

                    <div class="highlight-box success">
                        <strong>✅ No Fees:</strong> We do not charge fees for exercising your privacy rights, unless requests are manifestly unfounded or excessive.
                    </div>
                </div>
            </div>

            <div class="policy-section" id="children-privacy">
                <div class="policy-header">
                    <div class="policy-icon">👶</div>
                    <h2 class="policy-title">Children's Privacy</h2>
                </div>
                <div class="policy-content">
                    <p>Our services are not directed to individuals under the age of 16. We do not knowingly collect personal information from children.</p>
                    
                    <p>If you are a parent or guardian and believe your child has provided us with personal information, please contact us immediately. We will take steps to remove such information from our records.</p>

                    <div class="highlight-box warning">
                        <strong>👨‍👩‍👧‍👦 Parental Consent:</strong> For orders involving children's items, we assume the order is placed by a parent or guardian.
                    </div>
                </div>
            </div>

            <div class="policy-section" id="policy-changes">
                <div class="policy-header">
                    <div class="policy-icon">🔄</div>
                    <h2 class="policy-title">Policy Changes</h2>
                </div>
                <div class="policy-content">
                    <p>We may update this Privacy Policy from time to time to reflect changes in our practices or legal requirements.</p>
                    
                    <p>When we make changes, we will:</p>
                    <ul>
                        <li>Update the "Last Updated" date at the top of this policy</li>
                        <li>Post a notice on our website for significant changes</li>
                        <li>Where required by law, obtain your consent for material changes</li>
                    </ul>

                    <p>We encourage you to review this policy periodically to stay informed about how we protect your information.</p>
                </div>
            </div>

            <!-- Contact Section -->
            <div class="contact-section" id="contact">
                <h3>Questions About Our Privacy Policy?</h3>
                <p>We're here to help you understand how we protect and use your information.</p>
                <div class="contact-buttons">
                    <a href="<?php echo url('contact.php'); ?>" class="btn">
                        📞 Contact Support
                    </a>
                    <a href="mailto:sarahsila3846@gmail.com" class="btn btn-outline">
                        ✉️ Email Privacy Team
                    </a>
                </div>
                <p style="margin-top: 1.5rem; opacity: 0.8; font-size: 0.9rem;">
                    📞 +254 799 428 420 | ✉️ sarahsila3846@gmail.com<br>
                    ⏰ Response Time: Within 48 hours
                </p>
            </div>

            <div class="last-updated">
                <p><strong>Data Protection Officer:</strong> Sarah Sila</p>
                <p><strong>Supervisory Authority:</strong> If you have concerns about our data practices, you have the right to lodge a complaint with the Office of the Data Protection Commissioner, Kenya.</p>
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
        // Smooth scrolling for table of contents links
        document.querySelectorAll('.toc-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    const offsetTop = targetElement.offsetTop - 100;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Highlight current section in table of contents
        const sections = document.querySelectorAll('.policy-section');
        const tocLinks = document.querySelectorAll('.toc-link');

        function highlightTocLink() {
            let currentSection = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (window.scrollY >= sectionTop - 150) {
                    currentSection = section.getAttribute('id');
                }
            });

            tocLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${currentSection}`) {
                    link.classList.add('active');
                    link.style.color = '#5c3a27ff';
                    link.style.fontWeight = '600';
                }
            });
        }

        window.addEventListener('scroll', highlightTocLink);
        highlightTocLink(); // Initial call

        // Add animation to policy sections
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

        // Observe policy sections
        document.querySelectorAll('.policy-section').forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(section);
        });

        // Print-friendly version
        function printPolicy() {
            window.print();
        }

        // Add print button functionality if needed
        const printButton = document.createElement('button');
        printButton.textContent = '🖨️ Print Policy';
        printButton.className = 'btn';
        printButton.style.marginBottom = '2rem';
        printButton.onclick = printPolicy;
        
        // Uncomment the line below if you want to add a print button
        // document.querySelector('.privacy-content').prepend(printButton);
    </script>
</body>
</html>