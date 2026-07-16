<?php
/* Template Name: Login / Register */
get_header();

// Redirect logged-in users away
if ( !is_user_logged_in() ) {
  wp_safe_redirect( home_url('/') );
  exit;
} 

$current_user = wp_get_current_user();
$user_id      = get_current_user_id();
$liked_ids    = get_user_meta($user_id, 'homez_liked_listings', true) ?: [];
?>

<div class="account-wrap">

  <div class="account-header">
    <div class="account-avatar"><?php echo mb_substr($current_user->user_login, 0, 1) ?></div>
    <div>
      <h1><?php echo $current_user->user_login; ?></h1>
      <p>Member since March 2025</p>
    </div>
  </div>

  <!-- Profile details -->
  <div class="account-card">
    <h2>Account Details</h2>
    <div class="detail-list">
      <div class="detail-row">
        <div class="detail-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <div>
          <div class="detail-label">Username</div>
          <div class="detail-value"><?php echo $current_user->user_login; ?></div>
        </div>
      </div>
      <div class="detail-row">
        <div class="detail-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
        </div>
        <div>
          <div class="detail-label">Email</div>
          <div class="detail-value"><?php echo esc_html($current_user->user_email); ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Favorites -->
  <div class="fav-head">
    <h2>Favorite Listings</h2>
    <span><?php echo count($liked_ids); ?> saved</span>
  </div>

  <?php if (!empty($liked_ids)) { ?>
  <div class="listings-wrapper">
    <div class="listings-grid">
      <?php 
      $properties = new WP_Query([
        "post_type"      => "listing",
        'post__in'       => $liked_ids,
        'orderby'        => 'post__in',
        'posts_per_page' => -1,
      ]);
      while ($properties->have_posts()) {
        $properties->the_post();
        get_template_part("template-parts/content", "listings");
      }
      wp_reset_postdata();
      ?>
    </div>
  </div>
  
  <?php } else { ?>

  <div class="fav-empty">
    <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
      <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
    </svg>
    <h3>No favorites yet</h3>
    <p>Save listings you love and they'll show up here.</p>
    <a href="<?php echo esc_url(site_url('/listings')); ?>">Browse Listings</a>
  </div>

<?php } ?>
 

</div>

<?php get_footer(); ?>