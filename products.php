<?php
require_once 'config/database.php';

// Get website settings
$settings = [];
$stmt = $db->query("SELECT * FROM website_settings");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Get products from database
$products = $db->query("SELECT * FROM products WHERE status = 'active' ORDER BY display_order ASC, created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - <?php echo htmlspecialchars($settings['site_title'] ?? 'Balco Wall Padding'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($settings['site_description'] ?? 'Browse our range of high-quality sports arena wall padding products'); ?>">
    <meta name="keywords" content="wall padding products, sports padding, arena padding, safety products, UK">
    
    <!-- Open Graph -->
    <meta property="og:title" content="Products - <?php echo htmlspecialchars($settings['site_title'] ?? 'Balco Wall Padding'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($settings['site_description'] ?? 'Browse our range of high-quality sports arena wall padding products'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo ($settings['SITE_URL'] ?? '') . 'products.php'; ?>">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Products - <?php echo htmlspecialchars($settings['site_title'] ?? 'Balco Wall Padding'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($settings['site_description'] ?? 'Browse our range of high-quality sports arena wall padding products'); ?>">
    
    <link rel="canonical" href="<?php echo ($settings['SITE_URL'] ?? '') . 'products.php'; ?>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script src="common.js"></script>
    <style>
        :root {
            --primary-blue: #1e3a8a;
            --dark-blue: #1e293b;
            --accent-orange: #f97316;
            --light-gray: #f8fafc;
            --text-gray: #64748b;
            --white: #ffffff;
            --spacing-xs: 0.5rem;
            --spacing-sm: 1rem;
            --spacing-md: 2rem;
            --spacing-lg: 3rem;
            --spacing-xl: 4rem;
            --border-radius: 12px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--dark-blue);
            background-color: var(--white);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 var(--spacing-sm);
        }

        /* Header Styles */
        header {
            background: var(--white);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: var(--spacing-sm) 0;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 50px;
            width: auto;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: var(--spacing-md);
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark-blue);
            font-weight: 500;
            transition: var(--transition);
            position: relative;
        }

        .nav-links a:hover {
            color: var(--accent-orange);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent-orange);
            transition: var(--transition);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .cta-button {
            background: var(--accent-orange);
            color: var(--white);
            padding: var(--spacing-xs) var(--spacing-md);
            border-radius: var(--border-radius);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .cta-button:hover {
            background: #ea580c;
            transform: translateY(-2px);
        }

        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary-blue);
            cursor: pointer;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            color: var(--white);
            padding: calc(100px + var(--spacing-xl)) 0 var(--spacing-xl);
            text-align: center;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: var(--spacing-md);
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.25rem;
            margin-bottom: var(--spacing-lg);
            opacity: 0.9;
        }

        /* Products Section */
        .products-section {
            padding: var(--spacing-xl) 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: var(--spacing-xl);
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: var(--spacing-sm);
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: var(--text-gray);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-xl);
        }

        .product-card {
            background: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: var(--transition);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .product-image {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-content {
            padding: var(--spacing-lg);
        }

        .product-category {
            display: inline-block;
            background: var(--accent-orange);
            color: var(--white);
            padding: var(--spacing-xs) var(--spacing-sm);
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: var(--spacing-sm);
        }

        .product-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: var(--spacing-sm);
        }

        .product-description {
            color: var(--text-gray);
            margin-bottom: var(--spacing-md);
            line-height: 1.6;
        }

        .product-specs {
            background: var(--light-gray);
            padding: var(--spacing-sm);
            border-radius: var(--border-radius);
            margin-bottom: var(--spacing-md);
        }

        .product-specs h4 {
            color: var(--primary-blue);
            font-size: 0.9rem;
            margin-bottom: var(--spacing-xs);
        }

        .product-specs p {
            font-size: 0.9rem;
            color: var(--text-gray);
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--accent-orange);
        }

        .product-button {
            background: var(--primary-blue);
            color: var(--white);
            padding: var(--spacing-xs) var(--spacing-md);
            border-radius: var(--border-radius);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .product-button:hover {
            background: var(--dark-blue);
        }

        /* Features Section */
        .features-section {
            background: var(--light-gray);
            padding: var(--spacing-xl) 0;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--spacing-lg);
        }

        .feature-item {
            text-align: center;
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: var(--primary-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto var(--spacing-md);
            font-size: 2rem;
            color: var(--white);
        }

        .feature-item h3 {
            color: var(--primary-blue);
            margin-bottom: var(--spacing-sm);
        }

        .feature-item p {
            color: var(--text-gray);
        }

        /* CTA Section */
        .cta-section {
            background: var(--primary-blue);
            color: var(--white);
            padding: var(--spacing-xl) 0;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: var(--spacing-md);
        }

        .cta-section p {
            font-size: 1.2rem;
            margin-bottom: var(--spacing-lg);
            opacity: 0.9;
        }

        .cta-button-large {
            background: var(--accent-orange);
            color: var(--white);
            padding: var(--spacing-md) var(--spacing-lg);
            border-radius: var(--border-radius);
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: var(--transition);
            display: inline-block;
        }

        .cta-button-large:hover {
            background: #ea580c;
            transform: translateY(-2px);
        }

        /* Footer */
        footer {
            background: var(--dark-blue);
            color: var(--white);
            padding: var(--spacing-lg) 0 var(--spacing-md);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-md);
        }

        .footer-section h3 {
            margin-bottom: var(--spacing-sm);
            color: var(--accent-orange);
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section a {
            color: var(--white);
            text-decoration: none;
            opacity: 0.8;
            transition: var(--transition);
        }

        .footer-section a:hover {
            opacity: 1;
            color: var(--accent-orange);
        }

        .footer-bottom {
            text-align: center;
            padding-top: var(--spacing-md);
            border-top: 1px solid rgba(255,255,255,0.1);
            opacity: 0.8;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: var(--white);
                flex-direction: column;
                padding: var(--spacing-md);
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            }

            .nav-links.active {
                display: flex;
            }

            .mobile-menu-toggle {
                display: block;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php require_once 'navbar.php'; ?>

    <section class="hero">
        <div class="container">
            <h1>Our Products</h1>
            <p>High-quality wall padding solutions designed for maximum safety and durability</p>
        </div>
    </section>

    <section class="products-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Wall Padding Solutions</h2>
                <p class="section-subtitle">British-made, certified, and built to last in demanding sports environments</p>
            </div>

            <?php if (!empty($products)): ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image_path'] ?? 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="product-content">
                        <span class="product-category"><?php echo htmlspecialchars($product['category'] ?? 'Wall Padding'); ?></span>
                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                        
                        <?php if (!empty($product['specifications'])): ?>
                        <div class="product-specs">
                            <h4>Specifications</h4>
                            <p><?php echo htmlspecialchars($product['specifications']); ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <div class="product-footer">
                            <span class="product-price"><?php echo htmlspecialchars($product['price_range'] ?? 'Contact for pricing'); ?></span>
                            <a href="index.php#contact" class="product-button">Get Quote</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <!-- Default products if database is empty -->
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Standard Wall Padding">
                    </div>
                    <div class="product-content">
                        <span class="product-category">Standard Padding</span>
                        <h3 class="product-title">Standard Wall Padding</h3>
                        <p class="product-description">High-density foam core with durable PVC covering, perfect for general sports facilities and schools.</p>
                        <div class="product-specs">
                            <h4>Specifications</h4>
                            <p>Thickness: 25mm-100mm | Fire-retardant | Anti-microbial</p>
                        </div>
                        <div class="product-footer">
                            <span class="product-price">From £150/m²</span>
                            <a href="index.php#contact" class="product-button">Get Quote</a>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1544620347-c4fd0a8d9f1b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Premium Wall Padding">
                    </div>
                    <div class="product-content">
                        <span class="product-category">Premium Padding</span>
                        <h3 class="product-title">Premium Wall Padding</h3>
                        <p class="product-description">Enhanced impact absorption with fabric covering, ideal for professional sports venues and high-impact areas.</p>
                        <div class="product-specs">
                            <h4>Specifications</h4>
                            <p>Thickness: 50mm-150mm | Premium fabric | Enhanced durability</p>
                        </div>
                        <div class="product-footer">
                            <span class="product-price">From £250/m²</span>
                            <a href="index.php#contact" class="product-button">Get Quote</a>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1579952363873-27d3bfad9c0d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Custom Wall Padding">
                    </div>
                    <div class="product-content">
                        <span class="product-category">Custom Solutions</span>
                        <h3 class="product-title">Custom Wall Padding</h3>
                        <p class="product-description">Tailored solutions with custom colours, logos, and designs to match your facility's branding.</p>
                        <div class="product-specs">
                            <h4>Specifications</h4>
                            <p>Custom thickness | Branding options | Bespoke designs</p>
                        </div>
                        <div class="product-footer">
                            <span class="product-price">Contact for pricing</span>
                            <a href="index.php#contact" class="product-button">Get Quote</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="features-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Why Choose Our Products</h2>
                <p class="section-subtitle">Industry-leading features that set our wall padding apart</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Safety Certified</h3>
                    <p>All products exceed British safety standards and come with full certification</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-fire"></i>
                    </div>
                    <h3>Fire Retardant</h3>
                    <p>Fire-retardant materials meet all UK fire safety regulations</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-bacteria"></i>
                    </div>
                    <h3>Anti-Microbial</h3>
                    <p>Built-in anti-microbial protection for hygienic sports environments</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <h3>Premium Quality</h3>
                    <p>British-made with the finest materials for maximum durability</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <h2>Need a Custom Solution?</h2>
            <p>Our team can create bespoke wall padding systems tailored to your specific requirements</p>
            <a href="index.php#contact" class="cta-button-large">Get Custom Quote</a>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>About Balco</h3>
                    <p>Leading provider of sports arena wall padding solutions in the UK, committed to safety and quality.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="products.php">Products</a></li>
                        <li><a href="faq.php">FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact</h3>
                    <p>Email: <?php echo htmlspecialchars($settings['contact_email'] ?? 'info@balco-global.co.uk'); ?></p>
                    <p>Phone: <?php echo htmlspecialchars($settings['contact_phone'] ?? '+44 20 1234 5678'); ?></p>
                </div>
                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div style="display: flex; gap: 1rem; margin-top: 0.5rem;">
                        <a href="#" style="font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="font-size: 1.5rem;"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Balco Wall Padding. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const headerOffset = 100;
                    const elementPosition = target.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>
