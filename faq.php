<?php
require_once 'config/database.php';

// Get website settings
$settings = [];
$stmt = $db->query("SELECT * FROM website_settings");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Get FAQs from database
$faqs = $db->query("SELECT * FROM faqs WHERE status = 'active' ORDER BY display_order ASC, created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - <?php echo htmlspecialchars($settings['site_title'] ?? 'Balco Wall Padding'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($settings['site_description'] ?? 'Frequently asked questions about Balco Wall Padding products and services'); ?>">
    <meta name="keywords" content="FAQ, wall padding questions, sports padding FAQ, safety questions, UK">
    
    <!-- Open Graph -->
    <meta property="og:title" content="FAQ - <?php echo htmlspecialchars($settings['site_title'] ?? 'Balco Wall Padding'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($settings['site_description'] ?? 'Frequently asked questions about Balco Wall Padding'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo ($settings['SITE_URL'] ?? '') . 'faq.php'; ?>">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="FAQ - <?php echo htmlspecialchars($settings['site_title'] ?? 'Balco Wall Padding'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($settings['site_description'] ?? 'Frequently asked questions about Balco Wall Padding'); ?>">
    
    <link rel="canonical" href="<?php echo ($settings['SITE_URL'] ?? '') . 'faq.php'; ?>">
    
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
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 var(--spacing-sm);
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

        /* FAQ Section */
        .faq-section {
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

        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-item {
            background: var(--white);
            border: 1px solid #e2e8f0;
            border-radius: var(--border-radius);
            margin-bottom: var(--spacing-sm);
            overflow: hidden;
            transition: var(--transition);
        }

        .faq-item:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .faq-question {
            padding: var(--spacing-md);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--white);
            transition: var(--transition);
        }

        .faq-question:hover {
            background: var(--light-gray);
        }

        .faq-question h3 {
            color: var(--primary-blue);
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0;
            flex: 1;
        }

        .faq-icon {
            width: 30px;
            height: 30px;
            background: var(--accent-orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            transition: var(--transition);
            margin-left: var(--spacing-sm);
        }

        .faq-item.active .faq-icon {
            background: var(--primary-blue);
            transform: rotate(180deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .faq-item.active .faq-answer {
            max-height: 500px;
        }

        .faq-answer-content {
            padding: 0 var(--spacing-md) var(--spacing-md);
            color: var(--text-gray);
            line-height: 1.8;
        }

        /* Categories */
        .faq-categories {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: var(--spacing-sm);
            margin-bottom: var(--spacing-lg);
        }

        .category-btn {
            background: var(--light-gray);
            color: var(--text-gray);
            border: none;
            padding: var(--spacing-xs) var(--spacing-md);
            border-radius: 20px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
        }

        .category-btn:hover,
        .category-btn.active {
            background: var(--accent-orange);
            color: var(--white);
        }

        /* Search */
        .faq-search {
            max-width: 600px;
            margin: 0 auto var(--spacing-lg);
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: var(--spacing-md) var(--spacing-md) var(--spacing-md) 3rem;
            border: 2px solid #e2e8f0;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--accent-orange);
        }

        .search-icon {
            position: absolute;
            left: var(--spacing-md);
            top: 50%;
            transform: translateY(-50%);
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

        /* No Results */
        .no-results {
            text-align: center;
            padding: var(--spacing-lg);
            color: var(--text-gray);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .faq-question h3 {
                font-size: 1.1rem;
            }

            .faq-categories {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <?php require_once 'navbar.php'; ?>

    <section class="hero">
        <div class="container">
            <h1>Frequently Asked Questions</h1>
            <p>Everything you need to know about our wall padding solutions</p>
        </div>
    </section>

    <section class="faq-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Common Questions</h2>
                <p class="section-subtitle">Find answers to frequently asked questions about our products and services</p>
            </div>

            <div class="faq-search">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Search FAQs..." id="faqSearch">
            </div>

            <div class="faq-categories">
                <button class="category-btn active" data-category="all">All</button>
                <button class="category-btn" data-category="general">General</button>
                <button class="category-btn" data-category="products">Products</button>
                <button class="category-btn" data-category="installation">Installation</button>
                <button class="category-btn" data-category="safety">Safety</button>
            </div>

            <div class="faq-container" id="faqContainer">
                <?php if (!empty($faqs)): ?>
                    <?php foreach ($faqs as $faq): ?>
                    <div class="faq-item" data-category="<?php echo htmlspecialchars($faq['category'] ?? 'general'); ?>">
                        <div class="faq-question">
                            <h3><?php echo htmlspecialchars($faq['question']); ?></h3>
                            <div class="faq-icon">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-content">
                                <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default FAQs if database is empty -->
                    <div class="faq-item" data-category="general">
                        <div class="faq-question">
                            <h3>What materials are used in your wall padding?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-content">
                                Our wall padding systems use high-density foam cores ranging from 25mm to 100mm thickness, covered with durable PVC or fabric materials. All materials are fire-retardant, anti-microbial, and designed for high-impact facility environments. We use only UK-sourced materials that meet or exceed British safety standards.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item" data-category="products">
                        <div class="faq-question">
                            <h3>What thickness options are available?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-content">
                                We offer wall padding in various thicknesses from 25mm to 150mm, depending on your specific requirements and impact protection needs. The thickness required depends on the sport, facility type, and expected impact levels. Our team can recommend the appropriate thickness for your specific application.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item" data-category="installation">
                        <div class="faq-question">
                            <h3>How long does installation take?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-content">
                                Installation time varies depending on the facility size and complexity. Typically, a standard sports hall can be completed in 2-3 days, while larger facilities may take up to a week. We work efficiently to minimize disruption to your facility operations and can schedule installation during off-peak hours if required.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item" data-category="safety">
                        <div class="faq-question">
                            <h3>Are your products certified?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-content">
                                Yes, all our wall padding products are fully certified and exceed British safety standards. We hold certifications for fire retardancy, impact absorption, and material safety. Our products are regularly tested by independent laboratories to ensure they meet and exceed all relevant UK and European safety regulations.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item" data-category="general">
                        <div class="faq-question">
                            <h3>Do you offer custom designs and colours?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-content">
                                Absolutely! We offer custom design solutions including facility logos, team colours, and bespoke patterns. Our design team can work with your branding guidelines to create wall padding that complements your facility's aesthetic while maintaining safety standards. Custom options are available for both PVC and fabric coverings.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item" data-category="products">
                        <div class="faq-question">
                            <h3>What is the warranty period?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-content">
                                We offer comprehensive warranties on all our products. Standard wall padding comes with a 5-year warranty covering manufacturing defects and material failure. Premium products may have extended warranty periods up to 10 years. All warranties cover normal wear and tear in sports facility environments.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item" data-category="installation">
                        <div class="faq-question">
                            <h3>Do you provide installation services?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-content">
                                Yes, we provide professional installation services across the UK. Our experienced installation team ensures proper fitting and secure mounting. We also provide detailed installation guides for facilities that prefer to handle installation internally. Installation training is available for maintenance staff.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item" data-category="safety">
                        <div class="faq-question">
                            <h3>How do I clean and maintain the wall padding?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-content">
                                Our wall padding is designed for easy maintenance. PVC-covered padding can be cleaned with mild soap and water, while fabric-covered options can be vacuumed or spot cleaned. We provide detailed maintenance guidelines and can recommend appropriate cleaning products. Regular inspection and cleaning will extend the life of your wall padding.
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="no-results" id="noResults" style="display: none;">
                <i class="fas fa-search" style="font-size: 3rem; margin-bottom: var(--spacing-md); opacity: 0.5;"></i>
                <h3>No FAQs Found</h3>
                <p>Try adjusting your search or browse our categories above.</p>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <h2>Still Have Questions?</h2>
            <p>Our team is here to help with any additional questions you may have</p>
            <a href="index.php#contact" class="cta-button-large">Contact Us</a>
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
        // Mobile menu toggle
        document.querySelector('.mobile-menu-toggle').addEventListener('click', function() {
            document.querySelector('.nav-links').classList.toggle('active');
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelector('.nav-links').classList.remove('active');
            });
        });

        // FAQ Accordion
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', function() {
                const faqItem = this.parentElement;
                const isActive = faqItem.classList.contains('active');
                
                // Close all FAQ items
                document.querySelectorAll('.faq-item').forEach(item => {
                    item.classList.remove('active');
                });
                
                // Open clicked item if it wasn't active
                if (!isActive) {
                    faqItem.classList.add('active');
                }
            });
        });

        // Category Filter
        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const category = this.dataset.category;
                
                // Update active button
                document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                // Filter FAQs
                const faqItems = document.querySelectorAll('.faq-item');
                let visibleCount = 0;
                
                faqItems.forEach(item => {
                    if (category === 'all' || item.dataset.category === category) {
                        item.style.display = 'block';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });
                
                // Show/hide no results message
                const noResults = document.getElementById('noResults');
                if (visibleCount === 0) {
                    noResults.style.display = 'block';
                } else {
                    noResults.style.display = 'none';
                }
                
                // Reset search
                document.getElementById('faqSearch').value = '';
            });
        });

        // Search Functionality
        document.getElementById('faqSearch').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const faqItems = document.querySelectorAll('.faq-item');
            let visibleCount = 0;
            
            faqItems.forEach(item => {
                const question = item.querySelector('h3').textContent.toLowerCase();
                const answer = item.querySelector('.faq-answer-content').textContent.toLowerCase();
                
                if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Show/hide no results message
            const noResults = document.getElementById('noResults');
            if (visibleCount === 0 && searchTerm !== '') {
                noResults.style.display = 'block';
            } else {
                noResults.style.display = 'none';
            }
            
            // Reset category filter
            document.querySelectorAll('.category-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelector('.category-btn[data-category="all"]').classList.add('active');
        });
    </script>
</body>
</html>
