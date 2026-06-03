<div class="blog-grid">
  <?php 
  $numOfPosts = get_post_type() == "post" ? -1 : 3;
  $blogs = new WP_Query([
    "post_type" => "post",
    "order" => "DSC",
    "posts_per_page" => $numOfPosts
  ]);

  while ($blogs->have_posts()) {
    $blogs->the_post();
    $categories = get_the_category();
    $category = "";
    if ($categories) {
      $category = $categories[0]->name;
    }
  ?>
  <a href="<?php the_permalink(); ?>" class="blog-card">
    <div class="blog-card-img">
      <?php if (get_the_post_thumbnail()) {
        the_post_thumbnail("medium_large");
      } else { ?>
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#aaa" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/>
        <polyline points="21 15 16 10 5 21"/>
      </svg>
      <?php } ?>
    </div>
    <div class="blog-card-meta">
      <span class="blog-card-category"><?php echo $category; ?></span>
      <div class="blog-card-date">
        <span class="blog-month"><?php echo strtoupper(get_the_date("M")); ?></span>
        <span class="blog-day"><?php echo get_the_date("j"); ?></span>
      </div>
    </div>
    <div class="blog-card-title"><?php the_title(); ?></div>
  </a>
  <?php } ?>
</div>