<?php get_header(); ?>

<div class="container">

  <?php
  while(have_posts()) {
    the_post(); ?>
    <div>
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <p><?php the_excerpt(); ?></p>
    </div>
  <?php } ?>

</div>

<?php get_footer(); ?>