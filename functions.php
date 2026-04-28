<?php

function add_real_estate_features() {
  add_theme_support("title-tag");
  add_theme_support("post-thumbnails");
}

add_action("after_setup_theme", "add_real_estate_features");

function add_real_estate_files() {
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
}

add_action("wp_enqueue_scripts", "add_real_estate_files");