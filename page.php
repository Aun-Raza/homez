<?php 
  
get_header();
pageBanner(
  get_the_title(),
  "",
  [
    [ "name" => get_the_title(), "url" => get_the_permalink()]
  ]
); 

?>

<div class="container">
  <div class="container--narrow">
  <?php echo the_content(); ?>
  </div>
</div>

<?php get_footer(); ?>