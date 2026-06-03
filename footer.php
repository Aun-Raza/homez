<?php wp_footer(); ?>
<!-- Footer -->
<footer class="site-footer">
  <div class="footer-inner">

    <!-- Brand + contacts -->
    <div class="footer-brand">
      <a href="<?php echo esc_url( home_url('/') ); ?>" class="footer-logo">
        <span class="footer-logo-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z"/>
            <polyline points="9 21 9 12 15 12 15 21"/>
          </svg>
        </span>
        <span class="footer-logo-text">homez</span>
      </a>

      <div class="footer-contacts">
        <div class="footer-contact">
          <div class="footer-contact-label">Total Free Customer Care</div>
          <a href="tel:0881234567890" class="footer-contact-value">+(088) 123 456 789</a>
        </div>
        <div class="footer-contact">
          <div class="footer-contact-label">Live Support?</div>
          <a href="mailto:hi@homez.com" class="footer-contact-value">hi@homez.com</a>
        </div>
      </div>
    </div>

    <!-- Popular Search -->
    <div class="footer-col">
      <h4 class="footer-col-title">Popular Search</h4>
      <ul class="footer-links">
        <li><a href="#">Apartment for Sale</a></li>
        <li><a href="#">Apartment for Rent</a></li>
        <li><a href="#">Offices for Sale</a></li>
        <li><a href="#">Offices for Rent</a></li>
      </ul>
    </div>

    <!-- Quick Links -->
    <div class="footer-col">
      <h4 class="footer-col-title">Quick Links</h4>
      <ul class="footer-links">
        <li><a href="#">Terms of Use</a></li>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Pricing Plans</a></li>
        <li><a href="#">Our Services</a></li>
        <li><a href="#">Contact</a></li>
        <li><a href="#">Careers</a></li>
        <li><a href="#">FAQs</a></li>
      </ul>
    </div>

    <!-- Discovery -->
    <div class="footer-col">
      <h4 class="footer-col-title">Discovery</h4>
      <ul class="footer-links">
        <li><a href="#">Chicago</a></li>
        <li><a href="#">Los Angeles</a></li>
        <li><a href="#">New Jersey</a></li>
        <li><a href="#">New York</a></li>
        <li><a href="#">California</a></li>
      </ul>
    </div>

  </div>
  <div class="footer-bottom">
  <div class="footer-bottom-inner">
    <div class="footer-copyright">
      &copy; <?php echo esc_html( get_bloginfo('name') ); ?> &mdash; All rights reserved
    </div>
    <ul class="footer-legal">
      <li><a href="<?php echo esc_url( home_url('/privacy') ); ?>">Privacy</a></li>
      <li class="footer-legal-dot">&bull;</li>
      <li><a href="<?php echo esc_url( home_url('/terms') ); ?>">Terms</a></li>
      <li class="footer-legal-dot">&bull;</li>
      <li><a href="<?php echo esc_url( home_url('/sitemap') ); ?>">Sitemap</a></li>
    </ul>
  </div>
</div>
</footer>
  </body>
</html>