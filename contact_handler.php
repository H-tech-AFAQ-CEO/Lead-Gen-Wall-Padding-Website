<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Basic validation
    if (empty($name) || empty($email) || empty($message)) {
        die('Please fill in all required fields.');
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Please enter a valid email address.');
    }
    
    try {
        // Insert into database
        $stmt = $db->query("INSERT INTO contact_submissions (name, email, phone, message, status) VALUES (?, ?, ?, ?, 'new')", [
            $name,
            $email,
            $phone,
            $message
        ]);
        
        // Get website settings for email
        $settings = [];
        $settingsStmt = $db->query("SELECT * FROM website_settings WHERE setting_key IN ('contact_email', 'site_title', 'company_name')");
        while ($row = $settingsStmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        
        $toEmail = $settings['contact_email'] ?? 'info@balco-global.co.uk';
        $siteTitle = $settings['site_title'] ?? 'Balco Wall Padding';
        $companyName = $settings['company_name'] ?? 'Balco';
        
        // Send email notification
        $subject = "New Contact Form Submission from {$name}";
        $emailBody = "
        <html>
        <head>
            <title>New Contact Form Submission</title>
        </head>
        <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
                <h2 style='color: #1e3a8a; border-bottom: 2px solid #f97316; padding-bottom: 10px;'>New Contact Form Submission</h2>
                
                <div style='background: #f8fafc; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                    <p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>
                    <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
                    <p><strong>Phone:</strong> " . htmlspecialchars($phone) . "</p>
                </div>
                
                <div style='background: #fff; padding: 15px; border-left: 4px solid #f97316; margin: 20px 0;'>
                    <h3 style='margin-top: 0; color: #1e3a8a;'>Message:</h3>
                    <p>" . nl2br(htmlspecialchars($message)) . "</p>
                </div>
                
                <div style='text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; font-size: 12px;'>
                    <p>This message was sent from the " . htmlspecialchars($siteTitle) . " contact form.</p>
                    <p>Timestamp: " . date('Y-m-d H:i:s') . "</p>
                </div>
            </div>
        </body>
        </html>";
        
        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . $companyName . ' <' . $toEmail . '>',
            'Reply-To: ' . $name . ' <' . $email . '>',
            'X-Mailer: PHP/' . phpversion()
        ];
        
        mail($toEmail, $subject, $emailBody, implode("\r\n", $headers));
        
        // Send auto-reply to customer
        $autoReplySubject = "Thank you for contacting " . $companyName;
        $autoReplyBody = "
        <html>
        <head>
            <title>Thank you for contacting us</title>
        </head>
        <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
                <h2 style='color: #1e3a8a; text-align: center;'>Thank You for Contacting " . htmlspecialchars($companyName) . "</h2>
                
                <p>Dear " . htmlspecialchars($name) . ",</p>
                
                <p>Thank you for your interest in our sports arena wall padding solutions. We have received your message and will get back to you within 24 hours.</p>
                
                <div style='background: #f8fafc; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                    <h3 style='color: #1e3a8a; margin-top: 0;'>What happens next?</h3>
                    <ul>
                        <li>Our team will review your inquiry</li>
                        <li>We'll prepare a personalized response</li>
                        <li>You'll hear from us within one business day</li>
                    </ul>
                </div>
                
                <div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #f59e0b;'>
                    <p><strong>Need immediate assistance?</strong></p>
                    <p>Call us at: " . htmlspecialchars($settings['contact_phone'] ?? '+44 20 1234 5678') . "</p>
                    <p>Email us at: " . htmlspecialchars($toEmail) . "</p>
                </div>
                
                <div style='text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; font-size: 12px;'>
                    <p>" . htmlspecialchars($companyName) . "</p>
                    <p>" . htmlspecialchars($settings['company_address'] ?? 'London, UK') . "</p>
                </div>
            </div>
        </body>
        </html>";
        
        $autoReplyHeaders = [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . $companyName . ' <' . $toEmail . '>',
            'Reply-To: ' . $toEmail,
            'X-Mailer: PHP/' . phpversion()
        ];
        
        mail($email, $autoReplySubject, $autoReplyBody, implode("\r\n", $autoReplyHeaders));
        
        // Redirect to success page or show success message
        header('Location: index.php?contact=success#contact');
        exit();
        
    } catch (Exception $e) {
        die('An error occurred while processing your request. Please try again later.');
    }
} else {
    // Redirect to contact form if accessed directly
    header('Location: index.php#contact');
    exit();
}
?>
