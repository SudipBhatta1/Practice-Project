<?php
// Newsletter subscription backend removed (frontend-only version).
// The form below is preserved exactly as in the original design.
?>
    <footer class="site-footer">
        <div class="footer-top">

            <div class="footer-brand">
                <p class="footer-tagline">"<?php echo SITE_TAGLINE; ?>"</p>
                <p class="footer-license">Licensed by Nepal Tourism Board<br>Trekking Agencies' Association of Nepal (TAAN)</p>
                <div class="social-links">
                    <a href="#" class="social-btn" aria-label="Facebook">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="#" class="social-btn" aria-label="Instagram">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                    <a href="#" class="social-btn" aria-label="WhatsApp">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                    </a>
                    <a href="#" class="social-btn" aria-label="YouTube">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 0 0-1.95 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.95A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="currentColor" stroke="none"/></svg>
                    </a>
                </div>
            </div>

            <div class="footer-links">
                <div class="footer-col">
                    <h4>Destinations</h4>
                    <ul>
                        <li><a href="/sudip/blog.php?category=trekking">Trekking</a></li>
                        <li><a href="/sudip/blog.php?category=mountaineering">Mountaineering</a></li>
                        <li><a href="/sudip/blog.php?category=cultural-tours">Cultural Tours</a></li>
                        <li><a href="/sudip/blog.php?category=wildlife">Wildlife</a></li>
                        <li><a href="/sudip/blog.php?category=adventure">Adventure</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="/sudip/blog.php">Travel Blog</a></li>
                        <li><a href="/sudip/gallery.php">Photo Gallery</a></li>
                        <li><a href="/sudip/destinations.php">All Destinations</a></li>
                        <li><a href="/sudip/about.php">About Us</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <ul>
                        <li><a href="/sudip/contact.php">Get In Touch</a></li>
                        <li><a href="tel:<?php echo SITE_PHONE; ?>"><?php echo SITE_PHONE; ?></a></li>
                        <li><a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a></li>
                        <li><a href="/sudip/about.php">Our Team</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-newsletter">
                <h4>Travel Inspiration Weekly</h4>
                <p>Nepal tips, seasonal guides and exclusive deals — every Sunday.</p>
                <form class="newsletter-form" method="POST">
                    <input type="email" name="footer_email" placeholder="your@email.com" required>
                    <button type="submit" name="footer_subscribe">Subscribe</button>
                </form>
                <p class="newsletter-note">No spam. Unsubscribe anytime.</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
            <p>Made with <span style="color:#e67e22">♥</span> in Kathmandu, Nepal</p>
        </div>
    </footer>

    <script src="/sudip/js/main.js"></script>
</body>
</html>
