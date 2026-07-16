<?php 
  
get_header();
pageBanner(
  "Helping people find the right place to call home",
  "Since 2008, homez has connected thousands of families, first-time buyers, and investors with properties they love — backed by a team that treats every move like it's their own.",
  [
    [ "name" => get_the_title(), "url" => get_the_permalink()]
  ]
); 

?>

<!-- STORY -->
<section class="section story">
  <div class="story-text">
    <div class="eyebrow">Our Story</div>
    <h2>Built on trust, driven by people</h2>
    <p>What started as a small storefront brokerage has grown into one of the region's most trusted real estate platforms. We've stayed true to a simple idea: buying or renting a home should feel clear, calm, and genuinely supported.</p>
    <p>Today our agents combine deep local knowledge with modern tools, guiding clients through every step — from the first viewing to the keys in hand.</p>
    <ul class="story-list">
      <li><span class="story-check"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Local experts in every neighborhood</li>
      <li><span class="story-check"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Transparent pricing, no surprises</li>
      <li><span class="story-check"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Dedicated support from day one</li>
    </ul>
  </div>
  <div class="story-media">
    <img class="story-img-main" src="<?php echo get_template_directory_uri() . "/assets/images/team_office.jpg"; ?>" alt="Our office" />
    <img class="story-img-sub" src="<?php echo get_template_directory_uri() . "/assets/images/team_meeting.jpg"; ?>" alt="Team meeting" />
    <div class="story-badge">
      <div class="sb-num">16+</div>
      <div class="sb-label">Years in business</div>
    </div>
  </div>
</section>

<!-- STATS BAND -->
<div class="stats-band">
  <div class="stats-band-inner">
    <div class="stat"><div class="stat-num">12,500+</div><div class="stat-cap">Properties Sold</div></div>
    <div class="stat"><div class="stat-num">9,800+</div><div class="stat-cap">Happy Clients</div></div>
    <div class="stat"><div class="stat-num">120+</div><div class="stat-cap">Expert Agents</div></div>
    <div class="stat"><div class="stat-num">28</div><div class="stat-cap">Cities Covered</div></div>
  </div>
</div>

<!-- VALUES -->
<section class="section">
  <div class="values-head">
    <div class="eyebrow">What We Stand For</div>
    <h2>Our Core Values</h2>
    <p>The principles that shape how we work with every client, every day.</p>
  </div>
  <div class="values-grid">
    <div class="value-card">
      <div class="value-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg></div>
      <h3>Integrity First</h3>
      <p>We give honest advice even when it's not the easy answer — because trust is the foundation of every deal we close.</p>
    </div>
    <div class="value-card">
      <div class="value-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
      <h3>Client Obsessed</h3>
      <p>Every recommendation starts with your goals. We listen first, then tailor a plan around what matters most to you.</p>
    </div>
    <div class="value-card">
      <div class="value-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg></div>
      <h3>Moving Fast</h3>
      <p>Markets move quickly. Our tools and responsive team make sure you never miss the right opportunity.</p>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-about">
  <div class="cta-bar">
    <div class="cta-text">
      <h2>Ready to find your next home?</h2>
      <p>Talk to one of our agents or browse the latest listings today.</p>
    </div>
    <div class="cta-actions">
      <a href="<?php echo esc_url(site_url()) . "/listings"; ?>" class="cta-btn cta-btn-primary">
        Browse Listings
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
      </a>
      <a href="<?php echo esc_url(site_url()) . "/contact"; ?>" class="cta-btn cta-btn-ghost">Contact Us</a>
    </div>
  </div>
</section>

<?php get_footer(); ?>