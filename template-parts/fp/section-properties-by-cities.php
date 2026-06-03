<!-- Properties by Cities -->
<section class="cities-section">
  <div class="cities-inner">

    <div class="cities-header">
      <div class="cities-header-left">
        <h2>Properties by Cities</h2>
        <p>Aliquam lacinia diam quis lacus euismod</p>
      </div>
      <a href="<?php echo esc_url( home_url('/properties') ); ?>" class="cities-all-link">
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

          <a href="<?php echo site_url("/properties/?property_city=los-angeles"); ?>" class="city-card">
            <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&q=80" alt="Los Angeles" />
            <div class="city-card-info">
              <div class="city-name">Los Angeles</div>
              <div class="city-count">2 Properties</div>
            </div>
          </a>

          <a href="<?php echo site_url("/properties/?property_city=san-francisco"); ?>" class="city-card">
            <img src="https://images.unsplash.com/photo-1449034446853-66c86144b0ad?w=600&q=80" alt="San Francisco" />
            <div class="city-card-info">
              <div class="city-name">San Francisco</div>
              <div class="city-count">1 Property</div>
            </div>
          </a>

          <a href="<?php echo site_url("/properties/?property_city=new-york"); ?>" class="city-card">
            <img src="https://images.unsplash.com/photo-1534430480872-3498386e7856?w=600&q=80" alt="New York" />
            <div class="city-card-info">
              <div class="city-name">New York</div>
              <div class="city-count">10 Properties</div>
            </div>
          </a>

          <a href="<?php echo site_url("/properties/?property_city=chicago"); ?>" class="city-card">
            <img src="https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?w=600&q=80" alt="Chicago" />
            <div class="city-card-info">
              <div class="city-name">Chicago</div>
              <div class="city-count">1 Property</div>
            </div>
          </a>

          <a href="<?php echo site_url("/properties/?property_city=miami"); ?>" class="city-card">
            <img src="https://images.unsplash.com/photo-1533106497176-45ae19e68ba2?w=600&q=80" alt="Miami" />
            <div class="city-card-info">
              <div class="city-name">Miami</div>
              <div class="city-count">4 Properties</div>
            </div>
          </a>

          <a href="<?php echo site_url("/properties/?property_city=seattle"); ?>" class="city-card">
            <img src="https://images.unsplash.com/photo-1502175353174-a7a70e73b362?w=600&q=80" alt="Seattle" />
            <div class="city-card-info">
              <div class="city-name">Seattle</div>
              <div class="city-count">3 Properties</div>
            </div>
          </a>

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