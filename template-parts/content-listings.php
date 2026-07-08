<?php 

$status = get_field('property_status');
$price = get_field('property_price');
$rental_price = get_field('property_rental_price');

$status_field = get_field('property_status')["value"];
$status_value = "Sale";
if ($status_field != "for_sale_and_rend" && $status_field != "for_sale") {
  $status_value = "Rent";
}

?>
<div class="listing-card">
  <div class="listing-img-wrap">
    <img src="<?php the_post_thumbnail("medium_large"); ?>" />
    <?php if (is_page("") && !is_page("my-account")) { ?>
      <span class="listing-badge">Featured</span>
    <?php } ?>
    <!-- Top pill -->
    <?php if (($status_field == "for_rent" || $status_field == "") 
      && $rental_price) { ?>
      <span class="listing-price-pill">
        $<?php echo number_format($rental_price); ?>/mo
      </span>
    <?php } elseif ($price) { ?>
      <span class="listing-price-pill">
        $<?php echo number_format($price); ?>
      </span>
    <?php } ?>
    <?php if (is_user_logged_in()) { ?>
      <button class="fav-btn" data-listing-id="<?php echo get_the_ID(); ?>" data-liked="false" aria-label="Add to favorites">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
      </button>
    <?php } ?>
  </div>
  <a href="<?php the_permalink(); ?>" class="listing-body">
    <div class="listing-title"><?php echo get_field("property_title"); ?></div>
    <div class="listing-address"><?php echo get_field("address"); ?></div>
    <div class="listing-stats">
      <div class="listing-stat">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M2 20v-6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v6"/>
          <path d="M2 14V8a2 2 0 0 1 2-2h4V4h8v2h4a2 2 0 0 1 2 2v6"/>
        </svg>
        <?php echo get_field("bedrooms"); ?> Beds
      </div>
      <div class="listing-stat">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M9 6 C9 4.34 7.66 3 6 3 C4.34 3 3 4.34 3 6 L3 14"/>
          <path d="M3 14 L21 14"/>
          <path d="M21 14 L21 16 C21 17.1 20.1 18 19 18 L5 18 C3.9 18 3 17.1 3 16 L3 14"/>
          <path d="M5 18 L5 21"/><path d="M19 18 L19 21"/>
        </svg>
        <?php echo get_field("bathrooms"); ?> Baths
      </div>
      <div class="listing-stat">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="3" width="18" height="18" rx="1"/>
          <path d="M3 9h18M9 3v18"/>
        </svg>
        <?php echo get_field("property_size_sqft"); ?> sqft
      </div>
    </div>
    <div class="listing-footer">
      <span class="listing-tag">For <?php echo $status_value; ?></span>
      <span class="listing-full-price">
      <?php 
      echo "$" . number_format($status_value == "Sale" ? $price : $rental_price);
      ?>
      </span>
    </div>
  </a>
</div>