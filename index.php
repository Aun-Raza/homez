<?php 
get_header(); 
pageBanner(
    "Read our Blogs",
    "Lorem ipsum dolor sit amet, consectetur.",
    [
      [ "name" => "Blogs", "url" => site_url("/blog")]
    ]
  );
?>

<div class="container">
  <?php get_template_part("template-parts/content", "blogs"); ?>
</div>

<?php get_footer(); ?>