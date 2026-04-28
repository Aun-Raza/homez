<?php get_header(); ?>

<div class="container">

  <?php
  while(have_posts()) {
    the_post();
    
    
    ?>
    <div>
      <h2><?php the_title(); ?></h2>
      <?php the_post_thumbnail(); ?>
      <?php var_dump(get_fields()); ?>
      <h3>Property Price: <span>$<?php echo get_field("property_price"); ?></span></h3>
      <h3>Property Status: <span><?php echo get_field("property_status")["label"]; ?></span></h3>
    </div>
  <?php } ?>

</div>

<?php get_footer(); ?>