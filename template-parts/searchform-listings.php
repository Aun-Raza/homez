<div class="search-card">
  <div class="search-tabs">
    <?php $activeStatus = isset($_GET['property_status']) ? $_GET['property_status'] : ''; ?>
    <div class="tab <?php echo $activeStatus === '' ? 'active' : ''; ?>" data-value="">All</div>
    <div class="tab <?php echo $activeStatus === 'for_sale' ? 'active' : ''; ?>" data-value="for_sale">For Sale</div>
    <div class="tab <?php echo $activeStatus === 'for_rent' ? 'active' : ''; ?>" data-value="for_rent">For Rent</div>
  </div>

  <form role="search" method="get" action="<?php echo get_post_type_archive_link('listing'); ?>" id="propertySearchForm">
    <input type="hidden" name="property_status" id="propertyStatusInput" value="<?php echo isset($_GET['property_status']) ? esc_attr($_GET['property_status']) : ''; ?>" />

    <div class="search-bar">
      <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
        <circle cx="12" cy="10" r="3"/>
      </svg>
      <input class="search-input" type="search" name="property_search" placeholder="Enter an address, neighborhood, or ZIP code"
        value="<?php echo isset($_GET['property_search']) ? esc_attr(sanitize_text_field($_GET['property_search'])) : ''; ?>" />
      <div class="divider-v"></div>
      <button type="button" class="advanced-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="4" y1="6" x2="20" y2="6"/>
          <line x1="8" y1="12" x2="20" y2="12"/>
          <line x1="12" y1="18" x2="20" y2="18"/>
          <circle cx="4" cy="6" r="2" fill="currentColor" stroke="none"/>
          <circle cx="8" cy="12" r="2" fill="currentColor" stroke="none"/>
          <circle cx="12" cy="18" r="2" fill="currentColor" stroke="none"/>
        </svg>
        Filter
      </button>
      <button type="submit" class="search-submit">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"/>
          <line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
      </button>
    </div>

    <!-- ADVANCED FILTERS MODAL (inside the form so values submit) -->
    <?php
      $f_type  = isset($_GET['property_type'])  ? $_GET['property_type']  : '';
      $f_city  = isset($_GET['city'])           ? $_GET['city']           : '';
      $f_min   = isset($_GET['min_price'])      ? $_GET['min_price']      : '';
      $f_max   = isset($_GET['max_price'])      ? $_GET['max_price']      : '';
      $f_beds  = isset($_GET['bedrooms'])       ? $_GET['bedrooms']       : '';
      $f_baths = isset($_GET['bathrooms'])      ? $_GET['bathrooms']      : '';
      function homez_sel($current, $value) { return (string)$current === (string)$value ? ' selected' : ''; }
    ?>
    <div class="filters-overlay" id="filtersOverlay">
      <div class="filters-modal" role="dialog" aria-modal="true" aria-labelledby="filtersTitle">
        <div class="filters-head">
          <h3 id="filtersTitle">Advanced filters</h3>
          <button class="filters-close" type="button" aria-label="Close">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
          </button>
        </div>

        <div class="filters-grid">
          <div class="filter-field">
            <label for="f-type">Property type</label>
            <select id="f-type" name="property_type">
              <option value=""<?php echo homez_sel($f_type, ''); ?>>Any type</option>
              <option value="house"<?php echo homez_sel($f_type, 'house'); ?>>House</option>
              <option value="apartment"<?php echo homez_sel($f_type, 'apartment'); ?>>Apartment</option>
              <option value="villa"<?php echo homez_sel($f_type, 'villa'); ?>>Villa</option>
              <option value="office"<?php echo homez_sel($f_type, 'office'); ?>>Office</option>
              <option value="townhome"<?php echo homez_sel($f_type, 'townhome'); ?>>Townhome</option>
              <option value="studio"<?php echo homez_sel($f_type, 'studio'); ?>>Studio</option>
            </select>
          </div>
          <div class="filter-field">
            <label for="f-city">City</label>
            <select id="f-city" name="city">
              <option value=""<?php echo homez_sel($f_city, ''); ?>>Any city</option>
              <option value="los_angeles"<?php echo homez_sel($f_city, 'los_angeles'); ?>>Los Angeles</option>
              <option value="san_francisco"<?php echo homez_sel($f_city, 'san_francisco'); ?>>San Francisco</option>
              <option value="new_york"<?php echo homez_sel($f_city, 'new_york'); ?>>New York</option>
              <option value="chicago"<?php echo homez_sel($f_city, 'chicago'); ?>>Chicago</option>
              <option value="miami"<?php echo homez_sel($f_city, 'miami'); ?>>Miami</option>
              <option value="seattle"<?php echo homez_sel($f_city, 'seattle'); ?>>Seattle</option>
              <option value="toronto"<?php echo homez_sel($f_city, 'toronto'); ?>>Toronto</option>
            </select>
          </div>
          <div class="filter-field">
            <label for="f-min">Min price</label>
            <select id="f-min" name="min_price">
              <option value=""<?php echo homez_sel($f_min, ''); ?>>No min</option>
              <option value="100000"<?php echo homez_sel($f_min, '100000'); ?>>$100,000</option>
              <option value="250000"<?php echo homez_sel($f_min, '250000'); ?>>$250,000</option>
              <option value="500000"<?php echo homez_sel($f_min, '500000'); ?>>$500,000</option>
              <option value="750000"<?php echo homez_sel($f_min, '750000'); ?>>$750,000</option>
              <option value="1000000"<?php echo homez_sel($f_min, '1000000'); ?>>$1,000,000</option>
            </select>
          </div>
          <div class="filter-field">
            <label for="f-max">Max price</label>
            <select id="f-max" name="max_price">
              <option value=""<?php echo homez_sel($f_max, ''); ?>>No max</option>
              <option value="250000"<?php echo homez_sel($f_max, '250000'); ?>>$250,000</option>
              <option value="500000"<?php echo homez_sel($f_max, '500000'); ?>>$500,000</option>
              <option value="750000"<?php echo homez_sel($f_max, '750000'); ?>>$750,000</option>
              <option value="1000000"<?php echo homez_sel($f_max, '1000000'); ?>>$1,000,000</option>
              <option value="2000000"<?php echo homez_sel($f_max, '2000000'); ?>>$2,000,000+</option>
            </select>
          </div>
          <div class="filter-field">
            <label for="f-beds">Bedrooms</label>
            <select id="f-beds" name="bedrooms">
              <option value=""<?php echo homez_sel($f_beds, ''); ?>>Any</option>
              <option value="1"<?php echo homez_sel($f_beds, '1'); ?>>1+</option>
              <option value="2"<?php echo homez_sel($f_beds, '2'); ?>>2+</option>
              <option value="3"<?php echo homez_sel($f_beds, '3'); ?>>3+</option>
              <option value="4"<?php echo homez_sel($f_beds, '4'); ?>>4+</option>
              <option value="5"<?php echo homez_sel($f_beds, '5'); ?>>5+</option>
            </select>
          </div>
          <div class="filter-field">
            <label for="f-baths">Bathrooms</label>
            <select id="f-baths" name="bathrooms">
              <option value=""<?php echo homez_sel($f_baths, ''); ?>>Any</option>
              <option value="1"<?php echo homez_sel($f_baths, '1'); ?>>1+</option>
              <option value="2"<?php echo homez_sel($f_baths, '2'); ?>>2+</option>
              <option value="3"<?php echo homez_sel($f_baths, '3'); ?>>3+</option>
              <option value="4"<?php echo homez_sel($f_baths, '4'); ?>>4+</option>
            </select>
          </div>
        </div>

        <div class="filters-footer">
          <button class="filters-btn filters-btn-reset" type="button">Reset</button>
          <button class="filters-btn filters-btn-apply" type="submit">Apply filters</button>
        </div>
      </div>
    </div>
  </form>
</div>