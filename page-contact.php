<?php 
  
get_header();
pageBanner(
  "Get in Touch",
  "Have a question about a property or need a hand getting started? Send us a message and our team will get back to you shortly.",
  [
    [ "name" => get_the_title(), "url" => get_the_permalink()]
  ]
); 

?>

<!-- CONTACT GRID -->
<div class="contact-wrap">
  <div class="contact-grid">

    <!-- Info -->
    <div class="contact-info">
      <h2>Contact Information</h2>
      <p>Reach out through any of the channels below, or fill out the form and we'll respond within one business day.</p>
      <div class="info-list">
        <div class="info-row">
          <div class="info-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
          <div>
            <div class="info-label">Office Address</div>
            <div class="info-value">128 Riverside Ave, Vancouver, BC</div>
          </div>
        </div>
        <div class="info-row">
          <div class="info-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.21h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6.29 6.29l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg></div>
          <div>
            <div class="info-label">Phone</div>
            <a href="tel:0881234567890" class="info-value">+(088) 123 456 789</a>
          </div>
        </div>
        <div class="info-row">
          <div class="info-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg></div>
          <div>
            <div class="info-label">Email</div>
            <a href="mailto:hi@homez.com" class="info-value">hi@homez.com</a>
          </div>
        </div>
        <div class="info-row">
          <div class="info-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
          <div>
            <div class="info-label">Working Hours</div>
            <div class="info-value">Mon–Fri, 9:00 AM – 6:00 PM</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Form -->
    <div class="contact-card">
      <?php if (is_user_logged_in()) { ?>
        <form onsubmit="return false">
          <div class="form-grid">
            <div class="field">
              <label for="c-name">Full Name</label>
              <input id="c-name" type="text" placeholder="Your name" />
            </div>
            <div class="field">
              <label for="c-email">Email</label>
              <input id="c-email" type="email" placeholder="you@example.com" />
            </div>
            <div class="field">
              <label for="c-phone">Phone</label>
              <input id="c-phone" type="tel" placeholder="(000) 000-0000" />
            </div>
            <div class="field">
              <label for="c-subject">Subject</label>
              <input id="c-subject" type="text" placeholder="How can we help?" />
            </div>
            <div class="field full">
              <label for="c-message">Message</label>
              <textarea id="c-message" rows="5" placeholder="Write your message..."></textarea>
            </div>
          </div>
          <button type="submit" class="form-submit">
            Send Message
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          </button>
        </form>
      <?php } else { ?>
        <div class="contact-locked">
          <div class="contact-locked-preview">
            <div class="form-grid">
              <div class="field">
                <label>Full Name</label>
                <input type="text" placeholder="Your name" disabled />
              </div>
              <div class="field">
                <label>Email</label>
                <input type="email" placeholder="you@example.com" disabled />
              </div>
              <div class="field">
                <label>Phone</label>
                <input type="tel" placeholder="(000) 000-0000" disabled />
              </div>
              <div class="field">
                <label>Subject</label>
                <input type="text" placeholder="How can we help?" disabled />
              </div>
              <div class="field full">
                <label>Message</label>
                <textarea rows="5" placeholder="Write your message..." disabled></textarea>
              </div>
            </div>
            <button class="form-submit" disabled>
              Send Message
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
          </div>
          <div class="contact-locked-overlay">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="11" rx="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            <p>Login to send a message</p>
            <a href="<?php echo esc_url(site_url('/login')); ?>" class="gallery-login-btn">
              Login
            </a>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</div>

<!-- MAP -->
<div class="contact-map">
  <div class="map-placeholder">
    <!-- Drop a real map iframe here:
    <iframe loading="lazy" allowfullscreen src="https://www.google.com/maps?q=...&output=embed"></iframe> -->
    <div class="map-pin">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5" fill="#fff"/></svg>
      <span>128 Riverside Ave, Vancouver</span>
    </div>
  </div>
</div>

<?php get_footer(); ?>