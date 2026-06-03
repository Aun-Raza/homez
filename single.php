<?php get_header(); ?>

<div class="container">

  <?php
  while(have_posts()) {
    the_post(); ?>
    <div class="container--narrow">
      <h2 ><?php the_title(); ?></h2>
      <p><?php the_content(); ?></p>
    </div>
  <?php } ?>

</div>

<?php get_footer(); ?>s