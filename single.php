<?php 
  get_header(); 
  pageBanner(
    get_the_title(),
    get_the_excerpt(),
    [
      [ "name" => "Blogs", "url" => site_url("/blog")],
      [ "name" => "Current Page", "url" => get_the_permalink()]
    ]
  );
?>

<div class="container">
<div class="container--narrow">
  <!-- <img src="<?php the_post_thumbnail(); ?>" alt="blog picture" /> -->
  <p><?php the_content(); ?></p>
</div>

</div>

<?php get_footer(); ?>s