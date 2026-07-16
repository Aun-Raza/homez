<?php 

 function get_img_by_city(string $file_name) {
  return get_template_directory_uri() . "/assets/images/by_cities_" . $file_name . ".jpg";
 }

?>

<!-- Properties by Cities -->
<section class="cities-section">
  <div class="inner">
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
            <img src="<?php echo get_img_by_city("los_angeles"); ?>" alt="Los Angeles" />
            <div class="city-card-info">
              <div class="city-name">Los Angeles</div>
              <div class="city-count">2 Properties</div>
            </div>
          </a>

          <a href="<?php echo site_url("/properties/?property_city=san-francisco"); ?>" class="city-card">
            <img src="<?php echo get_img_by_city("san_francisco"); ?>" alt="San Francisco" />
            <div class="city-card-info">
              <div class="city-name">San Francisco</div>
              <div class="city-count">1 Property</div>
            </div>
          </a>

          <a href="<?php echo site_url("/properties/?property_city=new-york"); ?>" class="city-card">
            <img src="<?php echo get_img_by_city("new_york"); ?>" alt="New York" />
            <div class="city-card-info">
              <div class="city-name">New York</div>
              <div class="city-count">10 Properties</div>
            </div>
          </a>

          <a href="<?php echo site_url("/properties/?property_city=chicago"); ?>" class="city-card">
            <img src="<?php echo get_img_by_city("chicago"); ?>" alt="Chicago" />
            <div class="city-card-info">
              <div class="city-name">Chicago</div>
              <div class="city-count">1 Property</div>
            </div>
          </a>

          <a href="<?php echo site_url("/properties/?property_city=miami"); ?>" class="city-card">
            <img src="<?php echo get_img_by_city("miami"); ?>" alt="Miami" />
            <div class="city-card-info">
              <div class="city-name">Miami</div>
              <div class="city-count">4 Properties</div>
            </div>
          </a>

          <a href="<?php echo site_url("/properties/?property_city=seattle"); ?>" class="city-card">
            <img src="<?php echo get_img_by_city("seattle"); ?>" alt="Seattle" />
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