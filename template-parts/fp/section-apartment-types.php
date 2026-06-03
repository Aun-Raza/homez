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
        <a href="<?php echo site_url("/properties/?property_type=house"); ?>" class="type-card active">
          <div class="type-icon-wrap">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z"/>
              <polyline points="9 21 9 12 15 12 15 21"/>
            </svg>
          </div>
          <div class="type-name">Houses</div>
          <div class="type-count">7 Properties</div>
        </a>

        <!-- Apartments -->
        <a href="<?php echo site_url("/properties/?property_type=apartment"); ?>" class="type-card">
          <div class="type-icon-wrap">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="18" height="18" rx="1"/>
              <path d="M3 9h18M3 15h18M9 3v18M15 3v18"/>
            </svg>
          </div>
          <div class="type-name">Apartments</div>
          <div class="type-count">3 Properties</div>
        </a>

        <!-- Office -->
        <a href="<?php echo site_url("/properties/?property_type=office"); ?>" class="type-card">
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
        </a>

        <!-- Villa -->
        <a href="<?php echo site_url("/properties/?property_type=villa"); ?>" class="type-card">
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
        </a>

        <!-- Townhome -->
        <a href="<?php echo site_url("/properties/?property_type=townhome"); ?>" class="type-card">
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
        </a>

        <!-- Bungalow -->
        <a href="<?php echo site_url("/properties/?property_type=bungalow"); ?>" class="type-card">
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
        </a>

        <!-- Loft -->
        <a href="<?php echo site_url("/properties/?property_type=loft"); ?>" class="type-card">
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
        </a>

        <!-- Studio -->
        <a href="<?php echo site_url("/properties/?property_type=studio"); ?>" class="type-card">
          <div class="type-icon-wrap">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="5" width="18" height="14" rx="1"/>
              <path d="M7 19v2M17 19v2"/>
              <path d="M8 12h8M12 9v6"/>
            </svg>
          </div>
          <div class="type-name">Studio</div>
          <div class="type-count">5 Properties</div>
        </a>

      </div>
    </div>

    <div class="types-dots" id="typesDots"></div>

  </div>
</section>