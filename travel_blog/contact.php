<?php
require_once 'config.php';

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $message) {
        // Message storage backend removed (frontend-only version).
        $success = "Thank you, $name! Your message has been received. We'll reply within 24 hours.";
    } else {
        $error = "Please fill in all required fields with a valid email.";
    }
}

$page_title = 'Contact Us';
include 'container/header.php';
?>
<main class="main-content">
    <section class="page-hero">
        <div class="page-hero-inner">
            <span class="eyebrow">Get in Touch</span>
            <h1>Contact Us</h1>
            <p>Ready to trek Nepal? Have questions about a route? We reply within 24 hours — usually much faster.</p>
        </div>
    </section>

    <section class="contact-section">
        <div class="contact-inner">
            <div class="contact-info">
                <span class="eyebrow">Reach Out</span>
                <h2>We'd Love to Hear From You</h2>
                <p>Whether you're planning your first Nepal trek or your tenth expedition, our team is here to help you design the perfect adventure.</p>

                <div class="contact-items">
                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <div>
                            <h4>Our Office</h4>
                            <p>Thamel, Kathmandu<br>Bagmati Province, Nepal</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div>
                            <h4>Phone & WhatsApp</h4>
                            <p><a href="tel:+9779810101010" style="color:var(--orange);">+977 9810101010</a><br>
                            Available 6am – 9pm NPT (UTC+5:45)</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">✉️</div>
                        <div>
                            <h4>Email</h4>
                            <p><a href="mailto:info@sudipadventure.com" style="color:var(--orange);">info@sudipadventure.com</a><br>
                            We reply within 24 hours</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">🕐</div>
                        <div>
                            <h4>Office Hours</h4>
                            <p>Sunday–Friday: 9am – 6pm NPT<br>Saturday: Closed (Shabbat / Rest day)</p>
                        </div>
                    </div>
                </div>

                <div style="margin-top:36px;padding:24px;background:var(--light);border-radius:var(--radius-lg);border-left:4px solid var(--orange);">
                    <h4 style="color:var(--navy);font-size:15px;margin-bottom:8px;">✡️ Jewish Travelers</h4>
                    <p style="font-size:14px;color:var(--mid);line-height:1.7;">We specialise in kosher-friendly itineraries, Shabbat scheduling, and Chabad connections. Mention your requirements in your message and we'll tailor everything accordingly.</p>
                </div>
            </div>

            <div class="contact-form-wrap">
                <h3>Send a Message</h3>

                <?php if ($success): ?>
                <div class="alert-success" style="margin-bottom:20px;">✓ <?php echo e($success); ?></div>
                <?php elseif ($error): ?>
                <div style="background:rgba(192,57,43,0.1);border:1px solid rgba(192,57,43,0.3);color:#c0392b;padding:12px 20px;border-radius:8px;margin-bottom:20px;font-size:14px;">✗ <?php echo e($error); ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Your Name *</label>
                            <input type="text" name="name" value="<?php echo e($_POST['name'] ?? ''); ?>" placeholder="John Smith" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" value="<?php echo e($_POST['email'] ?? ''); ?>" placeholder="john@email.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <select name="subject">
                            <option value="">Choose a subject...</option>
                            <option value="EBC Trek Enquiry" <?php echo ($_POST['subject']??'')==='EBC Trek Enquiry'?'selected':''; ?>>Everest Base Camp Trek</option>
                            <option value="Annapurna Circuit Enquiry" <?php echo ($_POST['subject']??'')==='Annapurna Circuit Enquiry'?'selected':''; ?>>Annapurna Circuit</option>
                            <option value="Poon Hill Trek Enquiry" <?php echo ($_POST['subject']??'')==='Poon Hill Trek Enquiry'?'selected':''; ?>>Poon Hill Trek</option>
                            <option value="Wildlife Safari Enquiry" <?php echo ($_POST['subject']??'')==='Wildlife Safari Enquiry'?'selected':''; ?>>Wildlife Safari (Chitwan)</option>
                            <option value="Kosher Trekking Enquiry" <?php echo ($_POST['subject']??'')==='Kosher Trekking Enquiry'?'selected':''; ?>>Kosher / Jewish Friendly Trek</option>
                            <option value="Custom Itinerary" <?php echo ($_POST['subject']??'')==='Custom Itinerary'?'selected':''; ?>>Custom Itinerary Request</option>
                            <option value="General Enquiry" <?php echo ($_POST['subject']??'')==='General Enquiry'?'selected':''; ?>>General Enquiry</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Your Message *</label>
                        <textarea name="message" rows="6" placeholder="Tell us about your dream Nepal adventure — destination, number of people, preferred dates, fitness level, dietary requirements..." required><?php echo e($_POST['message'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" class="btn-submit">Send Message →</button>
                    <p style="font-size:12px;color:var(--mid);margin-top:12px;text-align:center;">We respond within 24 hours. Your information is never shared.</p>
                </form>
            </div>
        </div>
    </section>
</main>
<?php include 'container/footer.php'; ?>
