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
    <div class="listings-wrapper">
      <div class="listings-tracks" id="listingsTrack">
      <?php 
      $numOfProperties = 3;
      $properties = new WP_Query([
        "post_type" => "property",
        "posts_per_page" => $numOfProperties
      ]);
      while ($properties->have_posts()) {
        $properties->the_post();
        get_template_part("template-parts/content", "listings"); } 
      ?>
      </div>
    </div>
    <div class="listings-dots" id="listingsDots"></div>
  </div>
</section>