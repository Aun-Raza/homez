<?php get_header(); ?>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-bg"></div>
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
<!-- Explore Apartment Types -->
<section class="types-section">
  <div class="types-inner">
    <div class="types-header">
      <div class="types-header-left">
        <h2>Explore Apartment Types</h2>
        <p>Aliquam lacinia diam quis lacus euismod</p>
      </div>
      <a href="<?php echo esc_url( get_permalink( get_page_by_path('listings') ) ); ?>" class="types-all-link">
        All Types
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>
        </svg>
      </a>
    </div>

    <div class="types-track-wrapper">
      <div class="types-track" id="typesTrack">

        <!-- Houses -->
        <div class="type-card active">
          <div class="type-icon-wrap">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z"/>
              <polyline points="9 21 9 12 15 12 15 21"/>
            </svg>
          </div>
          <div class="type-name">Houses</div>
          <div class="type-count">7 Properties</div>
        </div>

        <!-- Apartments -->
        <div class="type-card">
          <div class="type-icon-wrap">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="18" height="18" rx="1"/>
              <path d="M3 9h18M3 15h18M9 3v18M15 3v18"/>
            </svg>
          </div>
          <div class="type-name">Apartments</div>
          <div class="type-count">3 Properties</div>
        </div>

        <!-- Office -->
        <div class="type-card">
          <div class="type-icon-wrap">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="7" width="20" height="15" rx="1"/>
              <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
              <line x1="12" y1="12" x2="12" y2="16"/>
              <line x1="10" y1="14" x2="14" y2="14"/>
            </svg>
          </div>
          <div class="type-name">Office</div>
          <div class="type-count">4 Properties</div>
        </div>

        <!-- Villa -->
        <div class="type-card">
          <div class="type-icon-wrap">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M2 20h20"/>
              <path d="M4 20V10l8-7 8 7v10"/>
              <rect x="9" y="14" width="6" height="6"/>
              <path d="M4 10h3M17 10h3"/>
            </svg>
          </div>
          <div class="type-name">Villa</div>
          <div class="type-count">4 Properties</div>
        </div>

        <!-- Townhome -->
        <div class="type-card">
          <div class="type-icon-wrap">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 20h22"/>
              <path d="M3 20V9l5-5 5 5v11"/>
              <path d="M13 20V9l5-5 5 5v11"/>
              <rect x="6" y="14" width="4" height="6"/>
              <rect x="16" y="14" width="4" height="6"/>
            </svg>
          </div>
          <div class="type-name">Townhome</div>
          <div class="type-count">2 Properties</div>
        </div>

        <!-- Bungalow -->
        <div class="type-card">
          <div class="type-icon-wrap">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M2 12L12 4l10 8"/>
              <path d="M4 12v8h16v-8"/>
              <rect x="8" y="15" width="8" height="5"/>
              <path d="M2 12h2M20 12h2"/>
            </svg>
          </div>
          <div class="type-name">Bungalow</div>
          <div class="type-count">1 Property</div>
        </div>

        <!-- Loft -->
        <div class="type-card">
          <div class="type-icon-wrap">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="18" height="18" rx="1"/>
              <path d="M3 13h18"/>
              <path d="M8 13v8"/>
              <path d="M8 3v4l4 3 4-3V3"/>
            </svg>
          </div>
          <div class="type-name">Loft</div>
          <div class="type-count">2 Properties</div>
        </div>

        <!-- Studio -->
        <div class="type-card">
          <div class="type-icon-wrap">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="5" width="18" height="14" rx="1"/>
              <path d="M7 19v2M17 19v2"/>
              <path d="M8 12h8M12 9v6"/>
            </svg>
          </div>
          <div class="type-name">Studio</div>
          <div class="type-count">5 Properties</div>
        </div>

      </div>
    </div>

    <div class="types-dots" id="typesDots"></div>

  </div>
</section>
<!-- See How Realtor Can Help -->
<section class="help-section">
  <div class="help-inner">

    <div class="help-header">
      <h2>See How Realtor Can Help</h2>
      <p>Aliquam lacinia diam quis lacus euismod</p>
    </div>

    <div class="help-cards">

      <!-- Buy -->
      <div class="help-card">
        <div class="help-card-icon">
          <svg width="130" height="110" viewBox="0 0 130 110" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="22" y="52" width="68" height="52" rx="1" fill="white" stroke="#1a1a1a" stroke-width="2.5"/>
            <polyline points="14,56 56,18 98,56" fill="white" stroke="#1a1a1a" stroke-width="2.5" stroke-linejoin="round"/>
            <rect x="68" y="22" width="10" height="18" fill="white" stroke="#1a1a1a" stroke-width="2.5"/>
            <rect x="44" y="74" width="18" height="30" rx="1" fill="white" stroke="#1a1a1a" stroke-width="2"/>
            <circle cx="56" cy="44" r="7" fill="white" stroke="#1a1a1a" stroke-width="2"/>
            <line x1="22" y1="60" x2="22" y2="70" stroke="#f05a28" stroke-width="2.5" stroke-linecap="round"/>
            <line x1="22" y1="70" x2="32" y2="70" stroke="#f05a28" stroke-width="2.5" stroke-linecap="round"/>
            <line x1="90" y1="52" x2="90" y2="62" stroke="#f05a28" stroke-width="2.5" stroke-linecap="round"/>
            <line x1="80" y1="52" x2="90" y2="52" stroke="#f05a28" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="100" cy="90" r="16" fill="white" stroke="#1a1a1a" stroke-width="2"/>
            <circle cx="100" cy="90" r="11" fill="white" stroke="#1a1a1a" stroke-width="1.5"/>
            <text x="100" y="95" font-size="12" font-weight="700" text-anchor="middle" fill="#1a1a1a" font-family="sans-serif">$</text>
          </svg>
        </div>
        <h3>Buy a property</h3>
        <p>Nullam sollicitudin blandit eros eu pretium. Nullam maximus ultricies auctor.</p>
        <a href="<?php echo esc_url( home_url('/buy') ); ?>" class="help-btn outlined">
          Find a home
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>
          </svg>
        </a>
      </div>

      <!-- Sell (featured) -->
      <div class="help-card featured">
        <div class="help-card-icon">
          <svg width="130" height="110" viewBox="0 0 130 110" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="22" y="52" width="62" height="52" rx="1" fill="white" stroke="#1a1a1a" stroke-width="2.5"/>
            <polyline points="14,56 53,18 92,56" fill="white" stroke="#1a1a1a" stroke-width="2.5" stroke-linejoin="round"/>
            <rect x="64" y="22" width="10" height="18" fill="white" stroke="#1a1a1a" stroke-width="2.5"/>
            <rect x="40" y="74" width="18" height="30" rx="1" fill="white" stroke="#1a1a1a" stroke-width="2"/>
            <circle cx="53" cy="44" r="7" fill="white" stroke="#1a1a1a" stroke-width="2"/>
            <line x1="22" y1="60" x2="22" y2="70" stroke="#f05a28" stroke-width="2.5" stroke-linecap="round"/>
            <line x1="22" y1="70" x2="32" y2="70" stroke="#f05a28" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="104" cy="82" r="20" fill="white" stroke="#1a1a1a" stroke-width="2.5"/>
            <circle cx="104" cy="82" r="2" fill="#1a1a1a"/>
            <line x1="104" y1="82" x2="104" y2="70" stroke="#1a1a1a" stroke-width="2" stroke-linecap="round"/>
            <line x1="104" y1="82" x2="113" y2="82" stroke="#f05a28" stroke-width="2" stroke-linecap="round"/>
            <line x1="84" y1="66" x2="88" y2="70" stroke="#1a1a1a" stroke-width="2" stroke-linecap="round"/>
          </svg>
        </div>
        <h3>Sell a property</h3>
        <p>Nullam sollicitudin blandit eros eu pretium. Nullam maximus ultricies auctor.</p>
        <a href="<?php echo esc_url( home_url('/sell') ); ?>" class="help-btn filled">
          Place an ad
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>
          </svg>
        </a>
      </div>

      <!-- Rent -->
      <div class="help-card">
        <div class="help-card-icon">
          <svg width="130" height="110" viewBox="0 0 130 110" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="18" y="52" width="68" height="52" rx="1" fill="white" stroke="#1a1a1a" stroke-width="2.5"/>
            <polyline points="10,56 52,18 94,56" fill="white" stroke="#1a1a1a" stroke-width="2.5" stroke-linejoin="round"/>
            <rect x="64" y="22" width="10" height="18" fill="white" stroke="#1a1a1a" stroke-width="2.5"/>
            <rect x="36" y="74" width="18" height="30" rx="1" fill="white" stroke="#1a1a1a" stroke-width="2"/>
            <circle cx="52" cy="44" r="7" fill="white" stroke="#1a1a1a" stroke-width="2"/>
            <line x1="18" y1="60" x2="18" y2="70" stroke="#f05a28" stroke-width="2.5" stroke-linecap="round"/>
            <line x1="18" y1="70" x2="28" y2="70" stroke="#f05a28" stroke-width="2.5" stroke-linecap="round"/>
            <line x1="86" y1="52" x2="86" y2="62" stroke="#f05a28" stroke-width="2.5" stroke-linecap="round"/>
            <line x1="76" y1="52" x2="86" y2="52" stroke="#f05a28" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="108" cy="80" r="14" fill="white" stroke="#1a1a1a" stroke-width="2.5"/>
            <circle cx="108" cy="80" r="6" fill="white" stroke="#1a1a1a" stroke-width="2"/>
            <line x1="118" y1="90" x2="126" y2="98" stroke="#1a1a1a" stroke-width="2.5" stroke-linecap="round"/>
            <line x1="122" y1="94" x2="122" y2="100" stroke="#1a1a1a" stroke-width="2" stroke-linecap="round"/>
            <line x1="119" y1="97" x2="125" y2="97" stroke="#1a1a1a" stroke-width="2" stroke-linecap="round"/>
          </svg>
        </div>
        <h3>Rent a property</h3>
        <p>Nullam sollicitudin blandit eros eu pretium. Nullam maximus ultricies auctor.</p>
        <a href="<?php echo esc_url( home_url('/rent') ); ?>" class="help-btn outlined">
          Find a rental
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>
          </svg>
        </a>
      </div>

    </div>
  </div>
</section>
<!-- Discover Our Featured Listings -->
<section class="listings-section">
  <div class="listings-inner">

    <div class="listings-header">
      <div class="listings-header-left">
        <h2>Discover Our Featured Listings</h2>
        <p>Aliquam lacinia diam quis lacus euismod</p>
      </div>
      <a href="<?php echo esc_url( home_url('/listings') ); ?>" class="listings-all-link">
        See All Properties
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>
        </svg>
      </a>
    </div>

    <div class="listings-track-wrapper">
      <div class="listings-track" id="listingsTrack">

        <!-- Card 1 -->
        <div class="listing-card">
          <div class="listing-img-wrap">
            <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&q=80" alt="House on the Hollywood" />
            <span class="listing-badge">Featured</span>
            <span class="listing-price-pill">$4,600</span>
          </div>
          <div class="listing-body">
            <div class="listing-title">House on the Hollywood</div>
            <div class="listing-address">374 Johnson Ave</div>
            <div class="listing-stats">
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M2 20v-6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v6"/>
                  <path d="M2 14V8a2 2 0 0 1 2-2h4V4h8v2h4a2 2 0 0 1 2 2v6"/>
                </svg>
                6 Beds
              </div>
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M9 6 C9 4.34 7.66 3 6 3 C4.34 3 3 4.34 3 6 L3 14"/>
                  <path d="M3 14 L21 14"/>
                  <path d="M21 14 L21 16 C21 17.1 20.1 18 19 18 L5 18 C3.9 18 3 17.1 3 16 L3 14"/>
                  <path d="M5 18 L5 21"/><path d="M19 18 L19 21"/>
                </svg>
                2 Baths
              </div>
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="3" width="18" height="18" rx="1"/>
                  <path d="M3 9h18M9 3v18"/>
                </svg>
                200 sqft
              </div>
            </div>
            <div class="listing-footer">
              <span class="listing-tag">For Sale</span>
              <span class="listing-full-price">$320,000</span>
            </div>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="listing-card">
          <div class="listing-img-wrap">
            <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=600&q=80" alt="Comfortable Villa Green" />
            <span class="listing-badge">Featured</span>
            <span class="listing-price-pill">$5,800</span>
          </div>
          <div class="listing-body">
            <div class="listing-title">Comfortable Villa Green</div>
            <div class="listing-address">178 Broadway, Brooklyn</div>
            <div class="listing-stats">
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M2 20v-6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v6"/>
                  <path d="M2 14V8a2 2 0 0 1 2-2h4V4h8v2h4a2 2 0 0 1 2 2v6"/>
                </svg>
                9 Beds
              </div>
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M9 6 C9 4.34 7.66 3 6 3 C4.34 3 3 4.34 3 6 L3 14"/>
                  <path d="M3 14 L21 14"/>
                  <path d="M21 14 L21 16 C21 17.1 20.1 18 19 18 L5 18 C3.9 18 3 17.1 3 16 L3 14"/>
                  <path d="M5 18 L5 21"/><path d="M19 18 L19 21"/>
                </svg>
                3 Baths
              </div>
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="3" width="18" height="18" rx="1"/>
                  <path d="M3 9h18M9 3v18"/>
                </svg>
                600 sqft
              </div>
            </div>
            <div class="listing-footer">
              <span class="listing-tag">For Sale</span>
              <span class="listing-full-price">$875,000</span>
            </div>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="listing-card">
          <div class="listing-img-wrap">
            <img src="https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=600&q=80" alt="Quality House For Sale" />
            <span class="listing-badge">Featured</span>
            <span class="listing-price-pill">$2,500</span>
          </div>
          <div class="listing-body">
            <div class="listing-title">Quality House For Sale</div>
            <div class="listing-address">873 Bedford Ave</div>
            <div class="listing-stats">
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M2 20v-6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v6"/>
                  <path d="M2 14V8a2 2 0 0 1 2-2h4V4h8v2h4a2 2 0 0 1 2 2v6"/>
                </svg>
                10 Beds
              </div>
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M9 6 C9 4.34 7.66 3 6 3 C4.34 3 3 4.34 3 6 L3 14"/>
                  <path d="M3 14 L21 14"/>
                  <path d="M21 14 L21 16 C21 17.1 20.1 18 19 18 L5 18 C3.9 18 3 17.1 3 16 L3 14"/>
                  <path d="M5 18 L5 21"/><path d="M19 18 L19 21"/>
                </svg>
                2 Baths
              </div>
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="3" width="18" height="18" rx="1"/>
                  <path d="M3 9h18M9 3v18"/>
                </svg>
                500 sqft
              </div>
            </div>
            <div class="listing-footer">
              <span class="listing-tag">For Sale</span>
              <span class="listing-full-price">$540,000</span>
            </div>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="listing-card">
          <div class="listing-img-wrap">
            <img src="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?w=600&q=80" alt="Modern Apartment Downtown" />
            <span class="listing-badge">Featured</span>
            <span class="listing-price-pill">$3,200</span>
          </div>
          <div class="listing-body">
            <div class="listing-title">Modern Apartment Downtown</div>
            <div class="listing-address">12 Park Place, Manhattan</div>
            <div class="listing-stats">
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M2 20v-6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v6"/>
                  <path d="M2 14V8a2 2 0 0 1 2-2h4V4h8v2h4a2 2 0 0 1 2 2v6"/>
                </svg>
                3 Beds
              </div>
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M9 6 C9 4.34 7.66 3 6 3 C4.34 3 3 4.34 3 6 L3 14"/>
                  <path d="M3 14 L21 14"/>
                  <path d="M21 14 L21 16 C21 17.1 20.1 18 19 18 L5 18 C3.9 18 3 17.1 3 16 L3 14"/>
                  <path d="M5 18 L5 21"/><path d="M19 18 L19 21"/>
                </svg>
                2 Baths
              </div>
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="3" width="18" height="18" rx="1"/>
                  <path d="M3 9h18M9 3v18"/>
                </svg>
                850 sqft
              </div>
            </div>
            <div class="listing-footer">
              <span class="listing-tag">For Rent</span>
              <span class="listing-full-price">$1,200,000</span>
            </div>
          </div>
        </div>

        <!-- Card 5 -->
        <div class="listing-card">
          <div class="listing-img-wrap">
            <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=600&q=80" alt="Luxury Beachfront Villa" />
            <span class="listing-badge">Featured</span>
            <span class="listing-price-pill">$9,100</span>
          </div>
          <div class="listing-body">
            <div class="listing-title">Luxury Beachfront Villa</div>
            <div class="listing-address">55 Ocean Drive, Miami</div>
            <div class="listing-stats">
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M2 20v-6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v6"/>
                  <path d="M2 14V8a2 2 0 0 1 2-2h4V4h8v2h4a2 2 0 0 1 2 2v6"/>
                </svg>
                5 Beds
              </div>
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M9 6 C9 4.34 7.66 3 6 3 C4.34 3 3 4.34 3 6 L3 14"/>
                  <path d="M3 14 L21 14"/>
                  <path d="M21 14 L21 16 C21 17.1 20.1 18 19 18 L5 18 C3.9 18 3 17.1 3 16 L3 14"/>
                  <path d="M5 18 L5 21"/><path d="M19 18 L19 21"/>
                </svg>
                4 Baths
              </div>
              <div class="listing-stat">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="3" width="18" height="18" rx="1"/>
                  <path d="M3 9h18M9 3v18"/>
                </svg>
                1200 sqft
              </div>
            </div>
            <div class="listing-footer">
              <span class="listing-tag">For Sale</span>
              <span class="listing-full-price">$3,400,000</span>
            </div>
          </div>
        </div>

      </div>
    </div>

    <div class="listings-dots" id="listingsDots"></div>

  </div>
</section>
<!-- Properties by Cities -->
<section class="cities-section">
  <div class="cities-inner">

    <div class="cities-header">
      <div class="cities-header-left">
        <h2>Properties by Cities</h2>
        <p>Aliquam lacinia diam quis lacus euismod</p>
      </div>
      <a href="<?php echo esc_url( home_url('/listings') ); ?>" class="cities-all-link">
        All Cities
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>
        </svg>
      </a>
    </div>

    <div class="cities-slider-outer">

      <button class="cities-arrow prev disabled" id="citiesPrev" aria-label="Previous">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="15 18 9 12 15 6"/>
        </svg>
      </button>

      <div class="cities-track-wrapper">
        <div class="cities-track" id="citiesTrack">

          <div class="city-card">
            <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&q=80" alt="Los Angeles" />
            <div class="city-card-info">
              <div class="city-name">Los Angeles</div>
              <div class="city-count">2 Properties</div>
            </div>
          </div>

          <div class="city-card">
            <img src="https://images.unsplash.com/photo-1449034446853-66c86144b0ad?w=600&q=80" alt="San Francisco" />
            <div class="city-card-info">
              <div class="city-name">San Francisco</div>
              <div class="city-count">1 Property</div>
            </div>
          </div>

          <div class="city-card">
            <img src="https://images.unsplash.com/photo-1534430480872-3498386e7856?w=600&q=80" alt="New York" />
            <div class="city-card-info">
              <div class="city-name">New York</div>
              <div class="city-count">10 Properties</div>
            </div>
          </div>

          <div class="city-card">
            <img src="https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?w=600&q=80" alt="Chicago" />
            <div class="city-card-info">
              <div class="city-name">Chicago</div>
              <div class="city-count">1 Property</div>
            </div>
          </div>

          <div class="city-card">
            <img src="https://images.unsplash.com/photo-1533106497176-45ae19e68ba2?w=600&q=80" alt="Miami" />
            <div class="city-card-info">
              <div class="city-name">Miami</div>
              <div class="city-count">4 Properties</div>
            </div>
          </div>

          <div class="city-card">
            <img src="https://images.unsplash.com/photo-1502175353174-a7a70e73b362?w=600&q=80" alt="Seattle" />
            <div class="city-card-info">
              <div class="city-name">Seattle</div>
              <div class="city-count">3 Properties</div>
            </div>
          </div>

        </div>
      </div>

      <button class="cities-arrow next" id="citiesNext" aria-label="Next">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="9 18 15 12 9 6"/>
        </svg>
      </button>

    </div>
  </div>
</section>
<!-- Let's Find The Right Selling Option For You -->
<section class="selling-section">
  <div class="selling-inner">

    <!-- Left -->
    <div class="selling-left">
      <h2>Let's Find The Right<br>Selling Option For You</h2>
      <p>As the complexity of buildings to increase, the field of architecture.</p>

      <ul class="selling-checklist">
        <li>
          <span class="check-icon">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12"/>
            </svg>
          </span>
          Find excellent deals
        </li>
        <li>
          <span class="check-icon">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12"/>
            </svg>
          </span>
          Friendly host &amp; Fast support
        </li>
        <li>
          <span class="check-icon">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12"/>
            </svg>
          </span>
          List your own property
        </li>
      </ul>

      <a href="<?php echo esc_url( home_url('/about') ); ?>" class="selling-btn">
        Learn More
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>
        </svg>
      </a>
    </div>

    <!-- Right -->
    <div class="selling-right">
      <!-- Main large photo — replace src with your WordPress media URL -->
      <img class="selling-img-main"
        src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=700&q=80"
        alt="Modern house" />

      <!-- Smaller overlay photo -->
      <img class="selling-img-overlay"
        src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=500&q=80"
        alt="Modern house exterior" />

      <!-- Floating agents card -->
      <div class="selling-agents-card">
        <div class="selling-agents-label">10k+ Exclusive Agents</div>
        <div class="selling-avatars">
          <!-- Replace with real agent avatars from WP users or ACF -->
          <svg class="selling-avatar" viewBox="0 0 38 38" xmlns="http://www.w3.org/2000/svg">
            <circle cx="19" cy="19" r="19" fill="#6c8ebf"/>
            <text x="19" y="24" text-anchor="middle" font-size="14" font-family="Poppins,sans-serif" fill="#fff" font-weight="600">J</text>
          </svg>
          <svg class="selling-avatar" viewBox="0 0 38 38" xmlns="http://www.w3.org/2000/svg">
            <circle cx="19" cy="19" r="19" fill="#82b366"/>
            <text x="19" y="24" text-anchor="middle" font-size="14" font-family="Poppins,sans-serif" fill="#fff" font-weight="600">A</text>
          </svg>
          <svg class="selling-avatar" viewBox="0 0 38 38" xmlns="http://www.w3.org/2000/svg">
            <circle cx="19" cy="19" r="19" fill="#d79b00"/>
            <text x="19" y="24" text-anchor="middle" font-size="14" font-family="Poppins,sans-serif" fill="#fff" font-weight="600">M</text>
          </svg>
          <svg class="selling-avatar" viewBox="0 0 38 38" xmlns="http://www.w3.org/2000/svg">
            <circle cx="19" cy="19" r="19" fill="#ae4132"/>
            <text x="19" y="24" text-anchor="middle" font-size="14" font-family="Poppins,sans-serif" fill="#fff" font-weight="600">S</text>
          </svg>
          <div class="selling-avatar-more">+</div>
        </div>
      </div>
    </div>

  </div>
</section>

<?php get_footer(); ?>