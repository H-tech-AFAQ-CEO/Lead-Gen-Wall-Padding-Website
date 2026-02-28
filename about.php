<?php
require_once 'config/database.php';

// Get website settings
$settings = [];
$stmt = $db->query("SELECT * FROM website_settings");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Get testimonials for about page
$testimonials = $db->query("SELECT * FROM testimonials WHERE status = 'active' ORDER BY display_order ASC, created_at DESC LIMIT 6")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?php echo htmlspecialchars($settings['site_title'] ?? 'Balco Wall Padding'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($settings['site_description'] ?? 'Learn about Balco Wall Padding - Leading provider of sports arena wall padding solutions in the UK'); ?>">
    <meta name="keywords" content="about balco, sports padding, wall padding company, UK sports safety">
    
    <!-- Open Graph -->
    <meta property="og:title" content="About Us - <?php echo htmlspecialchars($settings['site_title'] ?? 'Balco Wall Padding'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($settings['site_description'] ?? 'Learn about Balco Wall Padding'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo ($settings['SITE_URL'] ?? '') . 'about.php'; ?>">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="About Us - <?php echo htmlspecialchars($settings['site_title'] ?? 'Balco Wall Padding'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($settings['site_description'] ?? 'Learn about Balco Wall Padding'); ?>">
    
    <link rel="canonical" href="<?php echo ($settings['SITE_URL'] ?? '') . 'about.php'; ?>">
    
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

        /* About Content */
        .about-content {
            padding: var(--spacing-xl) 0;
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--spacing-lg);
            align-items: center;
            margin-bottom: var(--spacing-xl);
        }

        .about-text h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: var(--spacing-md);
        }

        .about-text p {
            font-size: 1.1rem;
            color: var(--text-gray);
            margin-bottom: var(--spacing-md);
        }

        .about-image {
            position: relative;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .about-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* Values Section */
        .values-section {
            background: var(--light-gray);
            padding: var(--spacing-xl) 0;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--spacing-lg);
        }

        .value-card {
            background: var(--white);
            padding: var(--spacing-lg);
            border-radius: var(--border-radius);
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: var(--transition);
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .value-icon {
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

        .value-card h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: var(--spacing-sm);
        }

        .value-card p {
            color: var(--text-gray);
        }

        /* Testimonials */
        .testimonials-section {
            padding: var(--spacing-xl) 0;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: var(--spacing-lg);
        }

        .testimonial-card {
            background: var(--white);
            padding: var(--spacing-lg);
            border-radius: var(--border-radius);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
        }

        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: -20px;
            left: var(--spacing-md);
            font-size: 4rem;
            color: var(--accent-orange);
            opacity: 0.3;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: var(--spacing-md);
            color: var(--text-gray);
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
        }

        .author-image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }

        .author-info h4 {
            color: var(--primary-blue);
            font-weight: 600;
        }

        .author-info p {
            color: var(--text-gray);
            font-size: 0.9rem;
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

            .about-grid {
                grid-template-columns: 1fr;
            }

            .values-grid {
                grid-template-columns: 1fr;
            }

            .testimonials-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php require_once 'navbar.php'; ?>

    <section class="hero">
        <div class="container">
            <h1>About Balco Wall Padding</h1>
            <p>Leading the UK in sports arena safety solutions with British-made, certified wall padding systems</p>
        </div>
    </section>

    <section class="about-content">
        <div class="container">
            <div class="about-grid">
                <div class="about-text">
                    <h2>Our Story</h2>
                    <p>For over two decades, Balco has been at the forefront of sports safety innovation in the United Kingdom. We specialise in designing, manufacturing, and installing high-performance wall padding systems for sports facilities, schools, and recreational centres across the country.</p>
                    <p>Our commitment to excellence has made us the trusted partner for hundreds of institutions, from local community centres to premier league training facilities. Every product we create is manufactured in Britain using the finest materials and adheres to the strictest British safety standards.</p>
                    <p>We understand that safety is paramount in sports environments. That's why our wall padding systems are engineered to provide maximum protection while maintaining aesthetic appeal and durability that stands the test of time.</p>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Sports facility with wall padding">
                </div>
            </div>
        </div>
    </section>

    <section class="values-section">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: var(--spacing-lg); color: var(--primary-blue);">Our Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Safety First</h3>
                    <p>Every product is designed with athlete safety as our top priority, exceeding British safety standards.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3>Quality Craftsmanship</h3>
                    <p>British-made with premium materials, ensuring durability and performance in demanding environments.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Customer Focus</h3>
                    <p>We work closely with clients to deliver tailored solutions that meet their specific needs and requirements.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Sustainability</h3>
                    <p>Committed to environmentally responsible manufacturing processes and sustainable material sourcing.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3>Innovation</h3>
                    <p>Continuously researching and developing new technologies to enhance sports safety and performance.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3>Certified Excellence</h3>
                    <p>All our products meet or exceed UK safety standards and come with comprehensive warranties.</p>
                </div>
            </div>
        </div>
    </section>

    <?php if (!empty($testimonials)): ?>
    <section class="testimonials-section">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: var(--spacing-lg); color: var(--primary-blue);">What Our Clients Say</h2>
            <div class="testimonials-grid">
                <?php foreach ($testimonials as $testimonial): ?>
                <div class="testimonial-card">
                    <p class="testimonial-text"><?php echo htmlspecialchars($testimonial['testimonial']); ?></p>
                    <div class="testimonial-author">
                        <?php if (!empty($testimonial['image_path'])): ?>
                        <img src="<?php echo htmlspecialchars($testimonial['image_path']); ?>" alt="<?php echo htmlspecialchars($testimonial['client_name']); ?>" class="author-image">
                        <?php endif; ?>
                        <div class="author-info">
                            <h4><?php echo htmlspecialchars($testimonial['client_name']); ?></h4>
                            <p><?php echo htmlspecialchars($testimonial['company'] ?? 'Client'); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="cta-section">
        <div class="container">
            <h2>Ready to Enhance Your Sports Facility?</h2>
            <p>Get in touch with our team to discuss your wall padding requirements</p>
            <a href="index.php#contact" class="cta-button-large">Contact Us Today</a>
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
