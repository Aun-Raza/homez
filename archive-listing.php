<?php get_header(); ?>

<div class="container">
  <!-- Breadcrumb -->
  <div class="breadcrumb" aria-label="Breadcrumb">
    <a href="<?php echo site_url("/"); ?>">Home</a>
    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
    <a href="<?php echo site_url("/listings"); ?>">Listings</a>
    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
  </div>

  <?php get_template_part("template-parts/searchform", "listings"); ?>
  <div class="listings-wrapper">
    <div class="listings-grid">
    <?php  
    $args = [
      "post_type" => "listing",
      "posts_per_page" => -1,
    ];

    if (!empty($_GET["property_search"])) {
      $search = sanitize_text_field($_GET["property_search"]);
      $args["meta_query"] = [
        "relation" => "OR",
        [
          "key" => "address",
          "value" => $search,
          "compare" => "LIKE"
        ],
        [
          "key" => "city",
          "value" => $search,
          "compare" => "LIKE"
        ],
        [
          "key" => "postal_code",
          "value" => $search,
          "compare" => "LIKE"
        ],
        [
          "key" => "neighborhood",
          "value" => $search,
          "compare" => "LIKE"
        ]
      ];
    }

    if (!empty($_GET["property_status"]) && $_GET["property_status"] !== "") {
      $status = sanitize_text_field($_GET["property_status"]);
      $args["meta_query"][] = [
      "relation" => "OR",
      [
        "key"     => "property_status",
        "value"   => $status,
        "compare" => "LIKE"
      ],
      [
        "key"     => "property_status",
        "value"   => "for_sale_and_rent",
        "compare" => "LIKE"
      ]
    ];
    }
    if (!empty($_GET["property_type"]) && $_GET["property_type"] !== "") {
      $property_type = sanitize_text_field($_GET["property_type"]);
      $args["meta_query"][] = 
      [
        "key"     => "property_type",
        "value"   => $property_type,
        "compare" => "="
      ];
    }
    if (!empty($_GET["city"]) && $_GET["city"] !== "") {
      $city = sanitize_text_field($_GET["city"]);
      $args["meta_query"][] = 
      [
        "key"     => "city",
        "value"   => $city,
        "compare" => "LIKE"
      ];
    }
    if (!empty($_GET["min_price"]) && $_GET["min_price"] !== "") {
      $min_price = sanitize_text_field($_GET["min_price"]);
      $args["meta_query"][] = 
      [
        "key"     => "property_price",
        "value"   => $min_price,
        "compare" => ">="
      ];
    }
    if (!empty($_GET["max_price"]) && $_GET["max_price"] !== "") {
      $max_price = sanitize_text_field($_GET["max_price"]);
      $args["meta_query"][] = 
      [
        "key"     => "property_price",
        "value"   => $max_price,
        "compare" => "<="
      ];
    }
    if (!empty($_GET["bedrooms"]) && $_GET["bedrooms"] !== "") {
      $bedrooms = sanitize_text_field($_GET["bedrooms"]);
      $args["meta_query"][] = 
      [
        "key"     => "bedrooms",
        "value"   => $bedrooms,
        "compare" => ">="
      ];
    }

    if (!empty($_GET["bathrooms"]) && $_GET["bathrooms"] !== "") {
      $bathrooms = sanitize_text_field($_GET["bathrooms"]);
      $args["meta_query"][] = 
      [
        "key"     => "bathrooms",
        "value"   => $bathrooms,
        "compare" => ">="
      ];
    }

    $properties = new WP_Query($args);
    while ($properties->have_posts()) {
      $properties->the_post();
      get_template_part("template-parts/content", "listings"); 
    }
    wp_reset_postdata(); 
    ?>
    </div>
  </div>
</div>

<?php get_footer(); ?>