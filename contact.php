<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session properly
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'functions.php';

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($message)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Verify captcha (only if keys are configured)
        $captcha_valid = true;
        if (defined('RECAPTCHA_SECRET_KEY') && RECAPTCHA_SECRET_KEY !== 'YOUR_SECRET_KEY' && RECAPTCHA_SECRET_KEY !== '') {
            $captcha_valid = verifyRecaptcha($_POST['g-recaptcha-response'] ?? '');
            if (!$captcha_valid) {
                $error = "Please complete the captcha verification.";
            }
        }
        
        if (empty($error)) {
            // Prepare email
            $to = SMTP_TO; // Send to shop email
            $subject = "Contact Form Message from $name";
            $email_body = "<h3>New Contact Form Message</h3>
                          <p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>
                          <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
                          <p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>";
            
            // Send email
            if (sendEmail($to, $subject, $email_body)) {
                // Send auto-reply to customer
                $auto_reply = "<h3>Thank you for contacting us!</h3>
                              <p>Dear $name,</p>
                              <p>We have received your message and will get back to you within 24 hours.</p>
                              <p>Here's a copy of your message:</p>
                              <hr>
                              <p>" . nl2br(htmlspecialchars($message)) . "</p>
                              <hr>
                              <small>Spiral Mixers Customer Support</small>";
                //sendEmail($email, "We received your message", $auto_reply);
                 //sendEmail($email, "We received your message");
                
                $success = "Message sent successfully! We'll respond within 24 hours.";
                
                // Clear form via redirect after 2 seconds
                echo "<script>setTimeout(function(){ window.location.href = 'contact.php?success=1'; }, 2000);</script>";
            } else {
                $error = "Failed to send message. Please try again later.";
                error_log("Contact form email failed to send to $to");
            }
        }
    }
}

// Check for success parameter
if (isset($_GET['success'])) {
    $success = "Message sent successfully! We'll respond within 24 hours.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Spiral Mixers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php if (!defined('RECAPTCHA_SECRET_KEY') || RECAPTCHA_SECRET_KEY === 'YOUR_SECRET_KEY'): ?>
        <!-- reCAPTCHA skipped - no keys configured -->
    <?php else: ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php endif; ?>
    <style>
        .contact-info-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            height: 100%;
        }
        .contact-info-box a {
            color: white;
            text-decoration: none;
        }
        .contact-info-box a:hover {
            text-decoration: underline;
        }
        .social-icon {
            display: inline-block;
            margin: 10px 15px 0 0;
            font-size: 24px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">🥖 Spiral Mixers</a>
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-light">🏠 Home</a>
                <a href="cart.php" class="btn btn-outline-light">🛒 Cart</a>
                <a href="support.php" class="btn btn-info ms-2">❓ Support</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-info">
                    <h4 class="alert-heading">📧 Contact Us</h4>
                    <p>Have questions about our spiral mixers? Need help with an order? Reach out to us using the form below.</p>
                </div>
            </div>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>✓ <?php echo htmlspecialchars($success); ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>✗ <?php echo htmlspecialchars($error); ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <!-- Contact Form -->
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">📝 Send us a Message</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Your Name *</label>
                                <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message *</label>
                                <textarea name="message" class="form-control" rows="6" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                            </div>
                            
                            <?php if (defined('RECAPTCHA_SITE_KEY') && RECAPTCHA_SITE_KEY !== 'YOUR_SITE_KEY' && RECAPTCHA_SITE_KEY !== ''): ?>
                            <div class="mb-3">
                                <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
                            </div>
                            <?php endif; ?>
                            
                            <button type="submit" class="btn btn-primary w-100">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="col-md-5">
                <div class="contact-info-box shadow">
                    <h4>📞 Get in Touch</h4>
                    <hr style="background: white;">
                    <p><strong>📍 Address:</strong><br>
                    Spiral Mixers Ltd.<br>
                    123 Bakery Street<br>
                    London, UK, EC1A 1BB</p>
                    
                    <p><strong>📧 Email:</strong><br>
                    <a href="mailto:sales@spiralmixers.com">sales@spiralmixers.com</a><br>
                    <a href="mailto:support@spiralmixers.com">support@spiralmixers.com</a></p>
                    
                    <p><strong>📞 Phone:</strong><br>
                    +1 (555) 123-4567<br>
                    +44 20 1234 5678</p>
                    
                    <p><strong>🕒 Business Hours:</strong><br>
                    Monday - Friday: 9:00 AM - 6:00 PM GMT<br>
                    Saturday: 10:00 AM - 2:00 PM GMT<br>
                    Sunday: Closed</p>
                    
                    <hr style="background: white;">
                    <div class="text-center">
                        <a href="#" class="social-icon">📘</a>
                        <a href="#" class="social-icon">🐦</a>
                        <a href="#" class="social-icon">📸</a>
                        <a href="#" class="social-icon">💼</a>
                    </div>
                </div>
                
                <div class="card mt-3 shadow">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0">⏱️ Response Time</h5>
                    </div>
                    <div class="card-body">
                        <p>We aim to respond to all inquiries within:</p>
                        <ul>
                            <li><strong>Sales questions:</strong> 4 business hours</li>
                            <li><strong>Technical support:</strong> 24 hours</li>
                            <li><strong>Order status:</strong> 12 hours</li>
                        </ul>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: 95%">95%</div>
                        </div>
                        <small class="text-muted">Of messages replied within 24 hours</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Map Section -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">📍 Find Us</h5>
                    </div>
                    <div class="card-body p-0">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2483.123456789!2d-0.123456!3d51.123456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNTHCsDA3JzI0LjQiTiAwwrAwNyc0OC4wIkc!5e0!3m2!1sen!2suk!4v1234567890" 
                            width="100%" 
                            height="300" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="bg-dark text-white text-center py-3 mt-4">
        <small>&copy; 2024 Spiral Mixers Shop. All rights reserved.</small>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>