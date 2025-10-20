<?php
include 'includes/config.php';
include 'includes/functions.php';

// Calculate cart count
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - STARA STORE</title>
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
            padding: 4rem 2rem;
            margin-bottom: 2rem;
            border-radius: 0 0 30px 30px;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .hero p {
            font-size: 1.3rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* About Content */
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            margin: 4rem 0;
            align-items: center;
        }

        .about-text h2 {
            font-size: 2.5rem;
            color: #5c3a27ff;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .about-text p {
            font-size: 1.1rem;
            color: #4a5568;
            margin-bottom: 1.5rem;
            line-height: 1.8;
        }

        .about-image {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .about-image:hover {
            transform: translateY(-10px);
        }

        .about-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            display: block;
        }

        /* Features Section */
        .features {
            background: white;
            border-radius: 20px;
            padding: 4rem 2rem;
            margin: 4rem 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .features h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #5c3a27ff;
            margin-bottom: 3rem;
            font-weight: 600;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: #f8fafc;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border-color: #5c3a27ff;
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }

        .feature-card h3 {
            font-size: 1.4rem;
            color: #5c3a27ff;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .feature-card p {
            color: #64748b;
            line-height: 1.6;
        }

        /* Story Section */
        .story-section {
            margin: 4rem 0;
        }

        .story-content {
            background: linear-gradient(135deg, #5c3a27ff 0%, #835d51ff 100%);
            color: white;
            padding: 4rem;
            border-radius: 20px;
            text-align: center;
        }

        .story-content h2 {
            font-size: 2.5rem;
            margin-bottom: 2rem;
            font-weight: 600;
        }

        .story-content p {
            font-size: 1.2rem;
            line-height: 1.8;
            max-width: 800px;
            margin: 0 auto 2rem;
            opacity: 0.9;
        }

        /* Team Section */
        .team-section {
            margin: 4rem 0;
        }

        .team-section h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #5c3a27ff;
            margin-bottom: 3rem;
            font-weight: 600;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .team-member {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .team-member:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .member-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #5c3a27ff 0%, #835d51ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 4px solid white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .member-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .member-image.fallback {
            font-size: 2.5rem;
            color: white;
        }

        .team-member h3 {
            font-size: 1.3rem;
            color: #5c3a27ff;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .team-member .role {
            color: #64748b;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .team-member p {
            color: #4a5568;
            line-height: 1.6;
        }

        /* Values Section */
        .values-section {
            margin: 4rem 0;
        }

        .values-section h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #5c3a27ff;
            margin-bottom: 3rem;
            font-weight: 600;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .value-card {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 4px solid #5c3a27ff;
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .value-icon {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            display: block;
            color: #5c3a27ff;
        }

        .value-card h3 {
            font-size: 1.4rem;
            color: #5c3a27ff;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .value-card p {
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

        .btn-outline {
            background: transparent;
            border: 2px solid #5c3a27ff;
            color: #5c3a27ff;
            box-shadow: none;
        }

        .btn-outline:hover {
            background: #5c3a27ff;
            color: white;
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
            .about-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .about-text h2,
            .features h2,
            .story-content h2,
            .team-section h2,
            .values-section h2 {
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
                padding: 3rem 1rem;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .about-content,
            .features,
            .story-content,
            .team-section,
            .values-section {
                padding: 2rem 1rem;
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
            
            .features-grid,
            .team-grid,
            .values-grid {
                grid-template-columns: 1fr;
            }
            
            .feature-card,
            .team-member,
            .value-card {
                padding: 1.5rem;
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
                <h1>Our Story</h1>
                <p>Handcrafted with love, delivered with passion. Discover the artistry behind every stitch.</p>
            </div>
        </section>

        <!-- About Content Section -->
        <section class="about-content">
            <div class="about-text">
                <h2>Welcome to Stara Crochetting Store</h2>
                <p>
                    Founded with a passion for traditional craftsmanship and modern design, Stara Crochetting Store 
                    brings you the finest handmade crochetted items. Each piece is carefully crafted with love, 
                    attention to detail, and a commitment to quality that you can feel in every stitch.
                </p>
                <p>
                    Our journey began in the heart of Kenya, where we discovered the beauty of combining traditional 
                    crochetting techniques with contemporary designs. Today, we're proud to share our creations with 
                    customers who appreciate the warmth and uniqueness of handmade products.
                </p>
                <p>
                    Every item in our collection tells a story - a story of dedication, creativity, and the loving 
                    hands that brought it to life. We believe that in a world of mass production, there's still room 
                    for the personal touch that only handmade items can provide.
                </p>
                <a href="<?php echo url('products.php'); ?>" class="btn">Explore Our Products</a>
            </div>
            <div class="about-image">
                <img src="<?php echo url('assets/images/about-hero.jpg'); ?>" 
                     alt="Stara Crochetting Store" 
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div style="display: none; width: 100%; height: 400px; background: linear-gradient(135deg, #5c3a27ff 0%, #835d51ff 100%); align-items: center; justify-content: center; color: white; font-size: 3rem;">
                    🧶
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features">
            <h2>Why Choose Stara?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <span class="feature-icon">🎨</span>
                    <h3>Handmade Quality</h3>
                    <p>Every item is individually crafted by skilled artisans, ensuring unique, high-quality products that stand the test of time.</p>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">🌿</span>
                    <h3>Eco-Friendly Materials</h3>
                    <p>We use sustainable, natural materials that are gentle on the environment and safe for your family.</p>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">💝</span>
                    <h3>Made with Love</h3>
                    <p>Each stitch carries the care and dedication of our artisans, creating products filled with positive energy.</p>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">🚚</span>
                    <h3>Nationwide Delivery</h3>
                    <p>We deliver across Kenya, bringing our beautiful crochetted items right to your doorstep.</p>
                </div>
            </div>
        </section>

        <!-- Story Section -->
        <section class="story-section">
            <div class="story-content">
                <h2>Our Craftsmanship</h2>
                <p>
                    At Stara, we preserve the ancient art of crochetting while infusing it with modern aesthetics. 
                    Our artisans undergo rigorous training to master traditional techniques, ensuring that every 
                    product meets our high standards of excellence.
                </p>
                <p>
                    We work closely with local communities, providing fair wages and supporting sustainable 
                    livelihoods. When you purchase from Stara, you're not just buying a product - you're 
                    supporting a tradition and empowering artisans.
                </p>
                <a href="<?php echo url('contact.php'); ?>" class="btn btn-outline">Get In Touch</a>
            </div>
        </section>

        <!-- Values Section -->
        <section class="values-section">
            <h2>Our Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <span class="value-icon">🤝</span>
                    <h3>Community First</h3>
                    <p>We believe in building strong communities by supporting local artisans and creating sustainable employment opportunities.</p>
                </div>
                <div class="value-card">
                    <span class="value-icon">✨</span>
                    <h3>Quality Craftsmanship</h3>
                    <p>We never compromise on quality. Every product undergoes strict quality checks before it reaches you.</p>
                </div>
                <div class="value-card">
                    <span class="value-icon">🌍</span>
                    <h3>Sustainability</h3>
                    <p>We're committed to eco-friendly practices, from sourcing materials to packaging and delivery.</p>
                </div>
                <div class="value-card">
                    <span class="value-icon">💫</span>
                    <h3>Innovation</h3>
                    <p>While honoring traditions, we continuously innovate to bring you fresh, contemporary designs.</p>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="team-section">
            <h2>Meet Our Founders</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-image">
                        <?php
                        $sarah_image = url('assets/images/sarap.jpg');
                        if (file_exists($_SERVER['DOCUMENT_ROOT'] . parse_url($sarah_image, PHP_URL_PATH))): ?>
                            <img src="<?php echo $sarah_image; ?>" alt="Sarah Mwangi">
                        <?php else: ?>
                            <div class="fallback">👩‍🎨</div>
                        <?php endif; ?>
                    </div>
                    <h3>Sarah Sila</h3>
                    <div class="role">Head Artisan & Founder</div>
                    <p>With over 5 years of crochetting experience, Sarah leads our creative team and ensures every product meets our quality standards.</p>
                </div>
                <div class="team-member">
                    <div class="member-image">
                        <?php
                        $mambo_stallone = url('assets/images/gings.jpg');
                        if (file_exists($_SERVER['DOCUMENT_ROOT'] . parse_url($mambo_stallone, PHP_URL_PATH))): ?>
                            <img src="<?php echo $mambo_stallone; ?>" alt="Mambo Stallone">
                        <?php else: ?>
                            <div class="fallback">👨‍💼</div>
                        <?php endif; ?>
                    </div>
                    <h3>Mambo Stallone</h3>
                    <div class="role">Operations Manager</div>
                    <p>Mambo manages our operations and ensures smooth delivery of your favorite crochetted items across Kenya.</p>
                </div>
                <div class="team-member">
                    <div class="member-image">
                        <?php
                        $grace_image = url('assets/images/team/grace.jpg');
                        if (file_exists($_SERVER['DOCUMENT_ROOT'] . parse_url($grace_image, PHP_URL_PATH))): ?>
                            <img src="<?php echo $grace_image; ?>" alt="Grace Wambui">
                        <?php else: ?>
                            <div class="fallback">👩‍💻</div>
                        <?php endif; ?>
                    </div>
                    <h3>Katunge Gingi</h3>
                    <div class="role">Customer Experience</div>
                    <p>Katunge is dedicated to ensuring every customer has a wonderful shopping experience with Stara.</p>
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
                        <li>📍 Location: Nairobi, Kenya</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 Stara Crochetting Store. All rights reserved.</p>
                <p>Handmade with ❤️ in Kenya</p>
            </div>
        </div>
    </footer>
</body>
</html>