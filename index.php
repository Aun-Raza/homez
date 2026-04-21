<!DOCTYPE html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>" >
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  </head>
<body>

<section class="hero">
  <div class="hero-bg"></div>

  <nav>
    <a class="nav-logo" href="#">
      <div class="nav-logo-icon">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z"/>
          <polyline points="9 21 9 12 15 12 15 21"/>
        </svg>
      </div>
      <span class="nav-logo-text">homez</span>
    </a>

    <ul class="nav-links">
      <li><a href="#">Home
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
      </a></li>
      <li><a href="#">Listings
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
      </a></li>
      <li><a href="#">Members
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
      </a></li>
      <li><a href="#">Blog
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
      </a></li>
      <li><a href="#">Pages
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
      </a></li>
    </ul>

    <div class="nav-sep"></div>

    <div class="nav-actions">
      <a class="nav-login" href="#">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
          <circle cx="12" cy="7" r="4"/>
        </svg>
        Login / Register
      </a>
      <button class="btn-add">
        Add Property
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>
        </svg>
      </button>
      <div class="nav-hamburger">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="3" y1="6" x2="21" y2="6"/>
          <line x1="3" y1="12" x2="21" y2="12"/>
          <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
      </div>
    </div>
  </nav>

  <div class="hero-content">
    <p class="hero-eyebrow">The Best Way To</p>
    <h1 class="hero-title">Find Your Dream Home</h1>
    <p class="hero-subtitle">We've more than 745,000 apartments, place &amp; plot.</p>

    <div class="search-card">
      <div class="search-tabs">
        <div class="tab active" onclick="setTab(this)">All</div>
        <div class="tab" onclick="setTab(this)">For Sale</div>
        <div class="tab" onclick="setTab(this)">For Rent</div>
      </div>
      <div class="search-bar">
        <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
          <circle cx="12" cy="10" r="3"/>
        </svg>
        <input class="search-input" type="text" placeholder="Enter an address, neighborhood, city, or ZIP code" />
        <div class="divider-v"></div>
        <button class="advanced-btn">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="4" y1="6" x2="20" y2="6"/>
            <line x1="8" y1="12" x2="20" y2="12"/>
            <line x1="12" y1="18" x2="20" y2="18"/>
            <circle cx="4" cy="6" r="2" fill="currentColor" stroke="none"/>
            <circle cx="8" cy="12" r="2" fill="currentColor" stroke="none"/>
            <circle cx="12" cy="18" r="2" fill="currentColor" stroke="none"/>
          </svg>
          Advanced
        </button>
        <button class="search-submit">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
        </button>
      </div>
    </div>
  </div>

  <div class="hero-stats">
    <div class="stat">
      <div class="stat-num">50K+</div>
      <div class="stat-label">Properties Listed</div>
    </div>
    <div class="stat-divider"></div>
    <div class="stat">
      <div class="stat-num">28K+</div>
      <div class="stat-label">Happy Clients</div>
    </div>
    <div class="stat-divider"></div>
    <div class="stat">
      <div class="stat-num">15+</div>
      <div class="stat-label">Years Experience</div>
    </div>
  </div>
</section>

<script>
  function setTab(el) {
    document.querySelectorAll('.tab').forEach(function(t) { t.classList.remove('active'); });
    el.classList.add('active');
  }
</script>

</body>
</html>