<?php
require_once 'config/database.php';

// Get website settings
$settings = [];
$stmt = $db->query("SELECT * FROM website_settings");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Get gallery images
$galleryImages = $db->query("SELECT * FROM gallery_images WHERE status = 'active' ORDER BY display_order ASC, created_at DESC LIMIT 6")->fetchAll();

// Get projects
$projects = $db->query("SELECT * FROM projects WHERE status = 'active' ORDER BY display_order ASC, created_at DESC LIMIT 3")->fetchAll();

// Get testimonials
$testimonials = $db->query("SELECT * FROM testimonials WHERE status = 'active' ORDER BY display_order ASC, created_at DESC LIMIT 3")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['site_title'] ?? 'Balco Sports Arena Wall Padding'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($settings['site_description'] ?? 'Leading provider of sports arena wall padding solutions in the UK'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($settings['meta_keywords'] ?? 'sports arena wall padding, gym padding, arena protection, UK sports padding'); ?>">
    <meta name="author" content="Balco">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large">
    <meta name="language" content="English">
    <meta name="geo.region" content="GB">
    <meta name="geo.placename" content="United Kingdom">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($settings['site_title'] ?? 'Balco Sports Arena Wall Padding'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($settings['site_description'] ?? 'Leading provider of sports arena wall padding solutions in the UK'); ?>">
    <meta property="og:url" content="https://balco-global.co.uk">
    <meta property="og:site_name" content="Balco">
    <meta property="og:image" content="<?php echo !empty($settings['logo_path']) ? 'https://balco-global.co.uk/' . $settings['logo_path'] : 'https://balco-global.com/media/logo/websites/1/Balco_Logo_White_1.png'; ?>">
    <meta property="og:locale" content="en_GB">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($settings['site_title'] ?? 'Balco Sports Arena Wall Padding'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($settings['site_description'] ?? 'Leading provider of sports arena wall padding solutions in the UK'); ?>">
    <meta name="twitter:image" content="<?php echo !empty($settings['logo_path']) ? 'https://balco-global.co.uk/' . $settings['logo_path'] : 'https://balco-global.com/media/logo/websites/1/Balco_Logo_White_1.png'; ?>">
    <meta name="twitter:site" content="@BalcoGlobal">
    
    <!-- Performance & SEO -->
    <link rel="canonical" href="https://balco-global.co.uk">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://pexels.com">
    <link rel="dns-prefetch" href="https://balco-global.com">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo !empty($settings['logo_path']) ? $settings['logo_path'] : 'https://balco-global.com/media/logo/websites/1/Balco_Logo_White_1.png'; ?>">
    <link rel="apple-touch-icon" href="<?php echo !empty($settings['logo_path']) ? $settings['logo_path'] : 'https://balco-global.com/media/logo/websites/1/Balco_Logo_White_1.png'; ?>">
    
    <!-- Schema.org Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "<?php echo htmlspecialchars($settings['company_name'] ?? 'Balco'); ?>",
        "description": "<?php echo htmlspecialchars($settings['site_description'] ?? 'Leading provider of sports arena wall padding solutions in the UK'); ?>",
        "url": "https://balco-global.co.uk",
        "telephone": "<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>",
        "email": "<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "GB",
            "addressLocality": "<?php echo htmlspecialchars($settings['company_address'] ?? ''); ?>"
        },
        "sameAs": [
            "https://www.linkedin.com/company/balco",
            "https://twitter.com/BalcoGlobal"
        ]
    }
    </script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script src="common.js"></script>
    <style>
        :root {
            --primary-blue: #1e3a8a;
            --dark-blue: #1e293b;
            --accent-orange: #f97316;
            --light-gray: #f8fafc;
            --medium-gray: #e2e8f0;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --spacing-xs: 0.5rem;
            --spacing-sm: 1rem;
            --spacing-md: 2rem;
            --spacing-lg: 4rem;
            --spacing-xl: 6rem;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
            background: var(--light-gray);
            font-size: 16px;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .container-narrow {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        header {
            background: var(--dark-blue);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: 0;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            padding: 10px;
            background: var(--accent-orange);
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .logo img:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(249, 115, 22, 0.3);
        }

        nav ul {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s ease;
            letter-spacing: 0.3px;
        }

        nav a:hover {
            color: var(--accent-orange);
        }

        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .hero {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            color: white;
            padding: calc(100px + var(--spacing-xl)) 0 var(--spacing-xl);
            text-align: center;
            position: relative;
            overflow: hidden;
            margin-top: 0;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: pulse 8s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.5;
            }
            50% {
                transform: scale(1.2);
                opacity: 0.8;
            }
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-text h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            color: white;
        }

        .hero-text p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.6;
        }

        .cta-button {
            background: var(--accent-orange);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button:hover {
            background: #ea580c;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(249, 115, 22, 0.3);
        }

        .section {
            padding: var(--spacing-lg) 0;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 3rem;
            color: var(--text-dark);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .gallery-item {
            position: relative;
            height: 250px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .stat-card {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--accent-orange);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.1rem;
            color: var(--text-light);
        }

        .contact-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            color: white;
            padding: var(--spacing-lg) 0;
            text-align: center;
        }

        .contact-form {
            max-width: 600px;
            margin: 0 auto;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
            color: var(--text-dark);
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: var(--text-light);
        }

        .submit-button {
            background: var(--accent-orange);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-button:hover {
            background: #ea580c;
            transform: translateY(-2px);
        }

        footer {
            background: var(--dark-blue);
            color: white;
            padding: var(--spacing-md) 0;
            text-align: center;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
            color: var(--accent-orange);
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.5rem;
        }

        .footer-section a {
            color: white;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: var(--accent-orange);
        }

        .footer-bottom {
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Mobile responsive styles */
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }

            .logo img {
                width: 50px;
                height: 50px;
                padding: 8px;
            }

            nav ul {
                display: none;
            }

            .mobile-menu-toggle {
                display: none;
                background: none;
                border: none;
                color: white;
                font-size: 1.5rem;
                cursor: pointer;
            }

            .mobile-menu-toggle:hover {
                background: #ea580c;
                transform: scale(1.05);
            }

            .mobile-menu-toggle:active {
                transform: scale(0.95);
            }

            nav.mobile-active {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: var(--dark-blue);
                padding: 1.5rem;
                border-radius: 0 0 12px 12px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
                z-index: 999;
            }

            nav.mobile-active ul {
                flex-direction: column;
                gap: 1rem;
            }

            nav.mobile-active a {
                display: block;
                padding: 0.75rem 1rem;
                border-radius: 6px;
                transition: all 0.3s ease;
                text-align: center;
            }

            nav.mobile-active a:hover {
                background: rgba(255, 255, 255, 0.1);
            }

            .hero-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .hero-text h1 {
                font-size: 2rem;
            }

            .hero-text p {
                font-size: 1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .stat-number {
                font-size: 2rem;
            }

            .contact-form {
                padding: 1.5rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 0.75rem;
            }

            .hero-text h1 {
                font-size: 1.5rem;
                line-height: 1.2;
            }

            .hero-text p {
                font-size: 0.9rem;
            }

            .section-title {
                font-size: 1.3rem;
            }

            .contact-form {
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php require_once 'navbar.php'; ?>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1><?php echo htmlspecialchars($settings['hero_title'] ?? 'Premium Sports Arena Wall Padding'); ?></h1>
                    <p><?php echo htmlspecialchars($settings['hero_subtitle'] ?? 'Protecting athletes and facilities with British-made, safety-certified padding solutions'); ?></p>
                    <a href="#contact" class="cta-button">Enquire Now</a>
                </div>
                <div class="hero-image">
                    <img src="https://images.pexels.com/photos/3184290/pexels-photo-3184290.jpeg?w=800" alt="Sports Arena Wall Padding" style="width: 100%; height: auto; border-radius: 16px;">
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section-title">Our Gallery</h2>
            <div class="gallery-grid">
                <?php foreach ($galleryImages as $image): ?>
                    <div class="gallery-item">
                        <img src="<?php echo htmlspecialchars($image['image_path']); ?>" alt="<?php echo htmlspecialchars($image['alt_text']); ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section" style="background: white;">
        <div class="container">
            <h2 class="section-title">Why Choose Balco</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Projects Completed</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">25+</div>
                    <div class="stat-label">Years Experience</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">British Made</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Support Available</div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-section" id="contact">
        <div class="container">
            <h2 class="section-title" style="color: white;">Get in Touch</h2>
            <form class="contact-form" method="POST" action="contact_handler.php">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Your Email" required>
                </div>
                <div class="form-group">
                    <input type="tel" name="phone" placeholder="Your Phone">
                </div>
                <div class="form-group">
                    <textarea name="message" placeholder="Tell us about your project" rows="4" required></textarea>
                </div>
                <button type="submit" class="submit-button">Send Message</button>
            </form>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Balco Wall Padding</h3>
                    <p>Leading provider of sports arena wall padding solutions in the UK.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="products.php">Products</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="faq.php">FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact</h3>
                    <p>Email: <?php echo htmlspecialchars($settings['contact_email'] ?? 'info@balco-global.co.uk'); ?></p>
                    <p>Phone: <?php echo htmlspecialchars($settings['contact_phone'] ?? '+44 20 1234 5678'); ?></p>
                    <p><?php echo htmlspecialchars($settings['company_address'] ?? 'London, UK'); ?></p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($settings['company_name'] ?? 'Balco'); ?>. All rights reserved.</p>
                <p><a href="admin/login.php" style="color: var(--accent-orange);">Admin Portal</a></p>
            </div>
        </div>
    </footer>

    <?php if (!empty($settings['google_analytics_id'])): ?>
    <!-- Async Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo htmlspecialchars($settings['google_analytics_id']); ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', '<?php echo htmlspecialchars($settings['google_analytics_id']); ?>', {
            'anonymize_ip': true,
            'page_title': document.title,
            'page_location': window.location.href
        });
    </script>
    <?php endif; ?>

    <script>
        // Smooth scroll for anchor links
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
