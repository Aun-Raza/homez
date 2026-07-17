<?php
get_header();
pageBanner(
  "View our Listings",
  "Lorem ipsum dolor sit amet, consectetur.",
  [
    ["name" => "Listings", "url" => site_url("/listing")]
  ]
);
?>

<div class="inner">

  <?php get_template_part("template-parts/searchform", "listings"); ?>

  <?php
  // ── Build meta_query separately ──────────────────────
  $meta_query = ["relation" => "AND"];

  if (!empty($_GET["property_search"])) {
    $search = sanitize_text_field($_GET["property_search"]);
    $meta_query[] = [
      "relation" => "OR",
      ["key" => "address",      "value" => $search, "compare" => "LIKE"],
      ["key" => "postal_code",  "value" => $search, "compare" => "LIKE"],
      ["key" => "neighborhood", "value" => $search, "compare" => "LIKE"],
    ];
  }

  if (!empty($_GET["property_status"]) && $_GET["property_status"] !== "") {
    $status = sanitize_text_field($_GET["property_status"]);
    $meta_query[] = [
      "relation" => "OR",
      ["key" => "property_status", "value" => $status,             "compare" => "LIKE"],
      ["key" => "property_status", "value" => "for_sale_and_rent", "compare" => "LIKE"],
    ];
  }

  if (!empty($_GET["property_type"]) && $_GET["property_type"] !== "") {
    $meta_query[] = [
      "key"     => "property_type",
      "value"   => sanitize_text_field($_GET["property_type"]),
      "compare" => "=",
    ];
  }

  if (!empty($_GET["city"]) && $_GET["city"] !== "") {
    $meta_query[] = [
      "key"     => "city",
      "value"   => sanitize_text_field($_GET["city"]),
      "compare" => "LIKE",
    ];
  }

  if (!empty($_GET["min_price"]) && $_GET["min_price"] !== "") {
    $meta_query[] = [
      "key"     => "property_price",
      "value"   => intval($_GET["min_price"]),
      "compare" => ">=",
      "type"    => "NUMERIC",
    ];
  }

  if (!empty($_GET["max_price"]) && $_GET["max_price"] !== "") {
    $meta_query[] = [
      "key"     => "property_price",
      "value"   => intval($_GET["max_price"]),
      "compare" => "<=",
      "type"    => "NUMERIC",
    ];
  }

  if (!empty($_GET["bedrooms"]) && $_GET["bedrooms"] !== "") {
    $meta_query[] = [
      "key"     => "bedrooms",
      "value"   => intval($_GET["bedrooms"]),
      "compare" => ">=",
      "type"    => "NUMERIC",
    ];
  }

  if (!empty($_GET["bathrooms"]) && $_GET["bathrooms"] !== "") {
    $meta_query[] = [
      "key"     => "bathrooms",
      "value"   => intval($_GET["bathrooms"]),
      "compare" => ">=",
      "type"    => "NUMERIC",
    ];
  }

  // ── Build final args ─────────────────────────────────
  $args = [
    "post_type"      => "listing",
    "posts_per_page" => -1,
  ];

  // Only add meta_query if there are actual conditions
  if (count($meta_query) > 1) {
    $args["meta_query"] = $meta_query;
  }

  $properties = new WP_Query($args);

  // ── Active filter chips ───────────────────────────────
  $remove_filter = function(string $key): string {
    $params = $_GET;
    unset($params[$key]);
    $qs   = http_build_query($params);
    $base = get_post_type_archive_link('listing');
    return esc_url($base . ($qs ? '?' . $qs : ''));
  };

  $chips = [];

  $status_labels = ['for_sale' => 'For Sale', 'for_rent' => 'For Rent'];
  if (!empty($_GET['property_status']) && isset($status_labels[$_GET['property_status']])) {
    $chips[] = ['label' => $status_labels[$_GET['property_status']], 'key' => 'property_status'];
  }

  if (!empty($_GET['property_search'])) {
    $chips[] = [
      'label' => '"' . esc_html(sanitize_text_field($_GET['property_search'])) . '"',
      'key'   => 'property_search',
    ];
  }

  $type_labels = [
    'house'     => 'House',
    'apartment' => 'Apartment',
    'villa'     => 'Villa',
    'office'    => 'Office',
    'townhome'  => 'Townhome',
    'studio'    => 'Studio',
  ];
  if (!empty($_GET['property_type']) && isset($type_labels[$_GET['property_type']])) {
    $chips[] = ['label' => $type_labels[$_GET['property_type']], 'key' => 'property_type'];
  }

  $city_labels = [
    'los_angeles'   => 'Los Angeles',
    'san_francisco' => 'San Francisco',
    'new_york'      => 'New York',
    'chicago'       => 'Chicago',
    'miami'         => 'Miami',
    'seattle'       => 'Seattle',
    'toronto'       => 'Toronto'
  ];
  if (!empty($_GET['city']) && isset($city_labels[$_GET['city']])) {
    $chips[] = ['label' => $city_labels[$_GET['city']], 'key' => 'city'];
  }

  if (!empty($_GET['min_price'])) {
    $chips[] = [
      'label' => 'From $' . number_format((int) sanitize_text_field($_GET['min_price'])),
      'key'   => 'min_price',
    ];
  }

  if (!empty($_GET['max_price'])) {
    $chips[] = [
      'label' => 'Up to $' . number_format((int) sanitize_text_field($_GET['max_price'])),
      'key'   => 'max_price',
    ];
  }

  if (!empty($_GET['bedrooms'])) {
    $chips[] = [
      'label' => sanitize_text_field($_GET['bedrooms']) . '+ Beds',
      'key'   => 'bedrooms',
    ];
  }

  if (!empty($_GET['bathrooms'])) {
    $chips[] = [
      'label' => sanitize_text_field($_GET['bathrooms']) . '+ Baths',
      'key'   => 'bathrooms',
    ];
  }

  $found = $properties->found_posts;
  ?>

  <?php if (!empty($chips)) : ?>
  <div class="search-summary">
    <span class="search-summary-count">
      <?php echo $found; ?> <?php echo $found === 1 ? 'property' : 'properties'; ?> found
    </span>
    <div class="search-summary-chips">
      <?php foreach ($chips as $chip) : ?>
        <a class="search-chip" href="<?php echo $remove_filter($chip['key']); ?>">
          <?php echo $chip['label']; ?>
          <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="18" y1="6" x2="6" y2="18"/>
            <line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </a>
      <?php endforeach; ?>
    </div>
    <a class="search-clear-all" href="<?php echo esc_url(get_post_type_archive_link('listing')); ?>">
      Clear all
    </a>
  </div>
  <?php endif; ?>

  <div class="listings-wrapper">
    <div class="listings-grid">
      <?php while ($properties->have_posts()) : $properties->the_post(); ?>
        <?php get_template_part("template-parts/content", "listings"); ?>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>

</div>

<?php get_footer(); ?>