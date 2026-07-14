<?php
/* Template: Single Property */
get_header(); 

$status = get_field('property_status');
$price = get_field('property_price');
$rental_price = get_field('property_rental_price');
$property_title = get_field('property_title');
$description = get_field('description');

$country = isset(get_field('country')["label"]);
$address = get_field('address');
$city = get_field('city')["label"];
$province_state = get_field('province_state');
$postal_code = get_field('postal_code');

$bedrooms = get_field('bedrooms');
$bathrooms = get_field('bathrooms');
$neighborhood = get_field('neighborhood');
$garage_num_cars = get_field('garage_num_cars');
$property_size_sqft = get_field('property_size_sqft');
$year_built = get_field('year_built');
$property_type = get_field('property_type')["label"];


$gallery_img_1 = get_field('gallery_image_1');
$gallery_img_2 = get_field('gallery_image_2');
$gallery_img_3 = get_field('gallery_image_3');
$gallery_img_4 = get_field('gallery_image_4');
$gallery_img_5 = get_field('gallery_image_5');
$gallery_img_6 = get_field('gallery_image_6');
$gallery_img_7 = get_field('gallery_image_7');
$gallery_img_8 = get_field('gallery_image_8');
$gallery_img_9 = get_field('gallery_image_9');
$gallery_img_10 = get_field('gallery_image_10');

$listing_agent_field = get_field("listing_agent");
$listing_agent = $listing_agent_field[0] ?? null;

$location_string = "$city, $province_state, $postal_code";

pageBanner(
  $property_title,
  "",
  [
    [ "name" => "Listings", "url" => site_url("/listings")],
    [ "name" => $address, "url" => get_the_permalink()]
  ]
);

?>

<div class="single-page listing-detail">
  <!-- Title row -->
  <div class="listing-title-row">
    <div class="title-left">
      <h1><?php echo $address; ?></h1>
      <div class="title-address">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
        </svg>
        <?php echo $location_string; ?>
      </div>
      <div class="title-tags">
        <span class="badge badge-status"><?php echo $status['label']; ?></span>
        <span class="badge badge-type"><?php echo $property_type; ?></span>
        <span class="badge badge-neighborhood"><?php echo $neighborhood; ?></span>
      </div>
    </div>
    <div class="title-right">
      <?php if ($status['value'] == "for_rent") { ?>
        <div class="price-main">$<?php echo number_format($rental_price); ?>/mo</div> 
      <?php } else { ?>
        <div class="price-main">$<?php echo number_format($price); ?></div> 
      <?php } ?>
      <?php if ($status['value'] == "for_sale_and_rent") { ?>
        <div class="price-rent">or rent at <strong>$<?php number_format($rental_price); ?>/mo</strong></div> <?php 
      } ?>
    </div>
  </div>

  <!-- Gallery -->
  <div class="gallery" id="gallery">
    <div class="gallery-item gallery-main" data-index="0">
      <?php if (!empty($gallery_img_1) && isset($gallery_img_1["url"])) { ?>
      <img 
        src="<?php echo esc_url($gallery_img_1["url"])  ?>" 
        alt="<?php echo esc_attr($gallery_img_1["alt"])  ?>" 
      />
      <?php } ?>
    </div>
    <div class="gallery-item" data-index="1">
      <?php if (!empty($gallery_img_2) && isset($gallery_img_2["url"])) { ?>
      <img 
        src="<?php echo esc_url($gallery_img_2["url"])  ?>" 
        alt="<?php echo esc_attr($gallery_img_2["alt"])  ?>" 
      />
      <?php } ?>
    </div>
    <div class="gallery-item" data-index="2">
      <?php if (!empty($gallery_img_3) && isset($gallery_img_3["url"])) { ?>
      <img 
        src="<?php echo esc_url($gallery_img_3["url"])  ?>" 
        alt="<?php echo esc_attr($gallery_img_3["alt"])  ?>" 
      />
      <?php } ?>
    </div>
    <div class="gallery-item" data-index="3">
      <?php if (!empty($gallery_img_4) && isset($gallery_img_4["url"])) { ?>
      <img 
        src="<?php echo esc_url($gallery_img_4["url"])  ?>" 
        alt="<?php echo esc_attr($gallery_img_4["alt"])  ?>" 
      />
      <?php } ?>
    </div>
    <div class="gallery-item" data-index="4">
      <?php if (!empty($gallery_img_5) && isset($gallery_img_5["url"])) { ?>
      <img 
        src="<?php echo esc_url($gallery_img_5["url"])  ?>" 
        alt="<?php echo esc_attr($gallery_img_5["alt"])  ?>" 
      />
      <?php } ?>
      <?php if (is_user_logged_in()) { ?>
        <div id="gallery-more" class="gallery-more">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="18" height="18" rx="2"/>
            <circle cx="8.5" cy="8.5" r="1.5"/>
            <polyline points="21 15 16 10 5 21"/>
          </svg>
          View all photos
        </div>
      <?php } else { ?>
      <div class="gallery-blur">
        <div class="gallery-blur-overlay"></div>
        <div class="gallery-blur-content">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>
          <p>Login to view all photos</p>
          <a href="<?php echo esc_url(site_url('/login')); ?>" class="gallery-login-btn">
            Login
          </a>
        </div>
      </div>
    <?php } ?>
    </div>
    <div class="gallery-item" data-index="5" style="display: none">
      <?php if (!empty($gallery_img_6) && isset($gallery_img_6["url"])) { ?>
      <img 
        src="<?php echo esc_url($gallery_img_6["url"])  ?>" 
        alt="<?php echo esc_attr($gallery_img_6["alt"])  ?>" 
      />
      <?php } ?>
    </div>
    <div class="gallery-item" data-index="6" style="display: none">
      <?php if (!empty($gallery_img_7) && isset($gallery_img_7["url"])) { ?>
      <img 
        src="<?php echo esc_url($gallery_img_7["url"])  ?>" 
        alt="<?php echo esc_attr($gallery_img_7["alt"])  ?>" 
      />
      <?php } ?>
    </div>
    <div class="gallery-item" data-index="7" style="display: none">
      <?php if (!empty($gallery_img_8) && isset($gallery_img_8["url"])) { ?>
      <img 
        src="<?php echo esc_url($gallery_img_8["url"])  ?>" 
        alt="<?php echo esc_attr($gallery_img_8["alt"])  ?>" 
      />
      <?php } ?>
    </div>
    <div class="gallery-item" data-index="8" style="display: none">
      <?php if (!empty($gallery_img_9) && isset($gallery_img_9["url"])) { ?>
      <img 
        src="<?php echo esc_url($gallery_img_9["url"])  ?>" 
        alt="<?php echo esc_attr($gallery_img_9["alt"])  ?>" 
      />
      <?php } ?>
    </div>
    <div class="gallery-item" data-index="9" style="display: none">
      <?php if (!empty($gallery_img_10) && isset($gallery_img_10["url"])) { ?>
      <img 
        src="<?php echo esc_url($gallery_img_10["url"])  ?>" 
        alt="<?php echo esc_attr($gallery_img_10["alt"])  ?>" 
      />
      <?php } ?>
    </div>
  </div>

  <!-- Content -->
  <div class="content">
    <div class="main-col">

      <!-- Overview -->
      <div class="card">
        <h2>Overview</h2>
        <div class="overview">
          <div class="overview-item">
            <div class="overview-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 20v-6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v6"/><path d="M2 14V8a2 2 0 0 1 2-2h4V4h8v2h4a2 2 0 0 1 2 2v6"/></svg></div>
            <div><div class="overview-label">Bedrooms</div><div class="overview-value"><?php echo $bedrooms; ?> Beds</div></div>
          </div>
          <div class="overview-item">
            <div class="overview-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6C9 4.34 7.66 3 6 3S3 4.34 3 6v8h18v-2a2 2 0 0 0-2-2H9"/><path d="M5 18v3M19 18v3"/></svg></div>
            <div><div class="overview-label">Bathrooms</div><div class="overview-value"><?php echo $bathrooms; ?> Baths</div></div>
          </div>
          <div class="overview-item">
            <div class="overview-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v4"/><path d="M9 16h2"/></svg></div>
            <div><div class="overview-label">Parking</div><div class="overview-value"><?php echo $garage_num_cars; ?> Spaces</div></div>
          </div>
          <div class="overview-item">
            <div class="overview-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="1"/><path d="M3 9h18M9 3v18"/></svg></div>
            <div><div class="overview-label">Size</div><div class="overview-value"><?php echo number_format($property_size_sqft); ?> sqft</div></div>
          </div>
          <div class="overview-item">
            <div class="overview-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
            <div><div class="overview-label">Year Built</div><div class="overview-value"><?php echo $year_built; ?></div></div>
          </div>
          <div class="overview-item">
            <div class="overview-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z"/><polyline points="9 21 9 12 15 12 15 21"/></svg></div>
            <div><div class="overview-label">Type</div><div class="overview-value"><?php echo $property_type; ?></div></div>
          </div>
        </div>
      </div>

      <!-- Description -->
      <div class="card description">
        <h2>Description</h2>
        <p><?php echo $description; ?></p>
      </div>

      <!-- Property Details -->
      <div class="card">
        <h2>Property Details</h2>
        <div class="details-grid">
          <div class="detail-row"><span class="dk">Property ID</span><span class="dv"><?php the_ID(); ?></span></div>
          <div class="detail-row"><span class="dk">Status</span><span class="dv"><?php echo $status['label']; ?></span></div>
          <!-- Price -->
          <?php if (!empty($price)) { ?>
            <div class="detail-row">
              <span class="dk">Price</span>
              <span class="dv">$<?php echo number_format($price); ?></span>
            </div>
          <?php } ?>
          <!-- Rental Price -->
          <?php if (!empty($rental_price)) { ?>
            <div class="detail-row">
              <span class="dk">Rental Price</span>
              <span class="dv">$<?php echo number_format($rental_price); ?> / month</span>
            </div>
          <?php } ?>
          <div class="detail-row"><span class="dk">Property Type</span><span class="dv"><?php echo $property_type; ?></span></div>
          <div class="detail-row"><span class="dk">Bedrooms</span><span class="dv"><?php echo $bedrooms; ?></span></div>
          <div class="detail-row"><span class="dk">Bathrooms</span><span class="dv"><?php echo $bathrooms; ?></span></div>
          <div class="detail-row"><span class="dk">Parking Spaces</span><span class="dv"><?php echo $garage_num_cars; ?></span></div>
          <div class="detail-row"><span class="dk">Year Built</span><span class="dv"><?php echo $year_built; ?></span></div>
          <div class="detail-row"><span class="dk">Size</span><span class="dv"><?php echo number_format($property_size_sqft); ?> sqft</span></div>
          <div class="detail-row"><span class="dk">Postal Code</span><span class="dv"><?php echo $postal_code; ?></span></div>
        </div>
      </div>

      <!-- Address & Map -->
      <div class="card">
        <h2>Address &amp; Location</h2>
        <div class="details-grid" style="margin-bottom:22px;">
          <div class="detail-row"><span class="dk">Address</span><span class="dv"><?php echo $address; ?></span></div>
          <div class="detail-row"><span class="dk">Neighborhood</span><span class="dv"><?php echo $neighborhood; ?></span></div>
          <div class="detail-row"><span class="dk">City</span><span class="dv"><?php echo $city; ?></span></div>
          <div class="detail-row"><span class="dk">Province / State</span><span class="dv"><?php echo $province_state; ?></span></div>
          <div class="detail-row"><span class="dk">Postal Code</span><span class="dv"><?php echo $postal_code; ?></span></div>
          <div class="detail-row"><span class="dk">Country</span><span class="dv"><?php echo $country; ?></span></div>
        </div>
        <div class="map-placeholder">
          <!-- Drop a real map iframe here -->
          <div class="map-pin">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5" fill="#fff"/></svg>
            <span><?php echo "$address, $city"; ?></span>
          </div>
          <div class="map-coords">49.2827° N, 123.1207° W</div>
        </div>
      </div>

    </div>

    <!-- Sidebar / Member -->
    <?php if ($listing_agent) { ?>
    <aside class="sidebar">
      <div class="member-card">
        <div class="member-top">
          <img class="member-avatar" src="<?php echo esc_url(get_the_post_thumbnail_url($listing_agent->ID)); ?>" alt="<?php echo esc_attr($listing_agent->post_title); ?> picture" />
          <div>
            <div class="member-name"><?php echo esc_html($listing_agent->post_title); ?></div>
            <div class="member-role"><?php echo esc_html(get_field("agent_title", $listing_agent->ID)); ?></div>
          </div>
        </div>
        <?php if (is_user_logged_in()) { ?>
          <div class="member-contacts">
            <a href="tel:<?php echo esc_attr(get_field('agent_phone', $listing_agent->ID)); ?>" class="member-contact">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.21h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6.29 6.29l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <?php echo esc_html(get_field("agent_phone", $listing_agent->ID)); ?>
            </a>
            <a href="mailto:<?php echo esc_attr(get_field('agent_email', $listing_agent->ID)); ?>" class="member-contact">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
              <?php echo esc_html(get_field("agent_email", $listing_agent->ID)); ?>
            </a>
          </div>
          <form class="member-form" onsubmit="return false">
            <input type="text" placeholder="Your name" />
            <input type="email" placeholder="Your email" />
            <input type="tel" placeholder="Your phone" />
            <textarea rows="3" placeholder="I'm interested in this property..."></textarea>
            <button type="submit" class="btn-block btn-primary">Request Info</button>
            <button type="button" class="btn-block btn-outline">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
              Send Message
            </button>
          </form>
        <?php } else { ?>
          <div class="member-locked">
            <div class="member-locked-preview">
              <div class="member-contacts member-contacts--blurred">
                <div class="member-contact">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.21h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6.29 6.29l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                  +1 (***) ***-****
                </div>
                <div class="member-contact">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
                  ****@*****.com
                </div>
              </div>
              <div class="member-form member-form--blurred">
                <input type="text" placeholder="Your name" disabled />
                <input type="email" placeholder="Your email" disabled />
                <textarea rows="3" placeholder="I'm interested in this property..." disabled></textarea>
              </div>
            </div>
            <div class="member-locked-overlay">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
              <p>Login to contact this agent</p>
              <a href="<?php echo esc_url(site_url('/login')); ?>" class="gallery-login-btn">
                Login
              </a>
            </div>
          </div>
        <?php } ?>
      </div>
    </aside>
    <?php } ?>

  </div>
</div>

<!-- Lightbox -->
<div class="lightbox" id="lightbox">
  <button class="lightbox-close" aria-label="Close"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
  <button class="lightbox-nav lightbox-prev" aria-label="Previous"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg></button>
  <img id="lightboxImg" alt="Property photo" />
  <button class="lightbox-nav lightbox-next" aria-label="Next"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></button>
  <div class="lightbox-count" id="lightboxCount"></div>
</div>

<?php get_footer(); ?>