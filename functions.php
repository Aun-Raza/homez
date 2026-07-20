<?php

function add_real_estate_features() {
  add_theme_support("title-tag");
  add_theme_support("post-thumbnails");

  register_nav_menus([
    "primary" => "Primary Navigation",
    "footer_popular_search" => "Footer Popular Search Navigation",
    "footer_quick_links" => "Footer Quick Links Navigation",
    "footer_discovery" => "Footer Discovery Navigation",
  ]);
}

add_action("after_setup_theme", "add_real_estate_features");

function add_real_estate_files() {
  wp_enqueue_script("googleMap", "//maps.googleapis.com/maps/api/js?key=AIzaSyDhPXJxIzPhJUM5Kj_kFdU_C8GzsfaZtpc", NULL, "1.0", true);
  wp_enqueue_script("real_estate-js", get_theme_file_uri("/build/index.js"), [], "1.0", true);
  wp_enqueue_style(
    'real-estate-font-poppins',
    get_theme_file_uri('assets/fonts/poppins/poppins.css'),
    [],
    null  // null prevents WordPress appending ?ver= to a font URL
  );
  wp_enqueue_style(
    'real-estate-font-playfair',
    get_theme_file_uri('assets/fonts/playfair-display/playfair-display.css'),
    [],
    null
  );
  wp_enqueue_style("real_estate_main_styles", get_theme_file_uri("build/style-index.css"));
  wp_enqueue_style("real_estate_extra_styles", get_theme_file_uri("build/index.css"));

  $likes = [];
  if (is_user_logged_in()) {
    $likes = get_user_meta(get_current_user_id(), 'homez_liked_listings', true) ?: [];
  }

  wp_localize_script('real_estate-js', 'homezData', [
    'ajaxUrl' => admin_url('admin-ajax.php'),
    'nonce'   => wp_create_nonce('homez_like_nonce'),
    'likes'   => $likes,
    'isLoggedIn' => is_user_logged_in(),
    'loginUrl'  => site_url('/login')
  ]);
}

add_action("wp_enqueue_scripts", "add_real_estate_files");

// Handle like/unlike via AJAX
function homez_toggle_like() {
  check_ajax_referer('homez_like_nonce', 'nonce');

  if (!is_user_logged_in()) {
    wp_send_json_error('Not logged in');
    return;
  }

  $user_id    = get_current_user_id();
  $listing_id = intval($_POST['listing_id']);
  $likes      = get_user_meta($user_id, 'homez_liked_listings', true) ?: [];

  if (in_array($listing_id, $likes)) {
    $likes = array_filter($likes, fn($id) => $id !== $listing_id);
    $liked = false;
  } else {
    $likes[] = $listing_id;
    $liked   = true;
  }

  update_user_meta($user_id, 'homez_liked_listings', array_values($likes));
  wp_send_json_success(['liked' => $liked]);
}
add_action('wp_ajax_homez_toggle_like', 'homez_toggle_like');

function realEstateMapKey($api) {
  $api["key"] = "AIzaSyDhPXJxIzPhJUM5Kj_kFdU_C8GzsfaZtpc";
  return $api;
}

add_filter("acf/fields/google_map/api", "realEstateMapKey");

function pageBanner($title, $text, $nav_list) { ?>
  <div class="page-banner">
  <div class="page-banner-inner">
    <div class="breadcrumb" aria-label="Breadcrumb">
      <a href="/">Home</a>
      <?php foreach ($nav_list as $item) { ?>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
        <a href="<?php echo $item["url"]; ?>"><?php echo $item["name"]; ?></a>
      <?php } ?>
    </div>
    <h1><?php echo $title; ?></h1>
    <p><?php echo $text; ?></p>
  </div>
</div>
<?php } ?>

