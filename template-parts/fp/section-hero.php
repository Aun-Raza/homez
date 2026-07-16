<?php $hero_bg_img_url = get_template_directory_uri() . "/assets/images/hero-background.jpg"; ?>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-bg" style="background-image: url('<?php echo esc_url($hero_bg_img_url); ?>')"></div>
  <div class="hero-content">
    <p class="hero-eyebrow">The Best Way To</p>
    <h1 class="hero-title">Find Your Dream Home</h1>
    <p class="hero-subtitle">We've more than 745,000 apartments, place &amp; plot.</p>
    <?php get_template_part("template-parts/searchform", "listings"); ?>
  </div>

  <div class="hero-stats">
    <div class="stat">
      <div class="stat-num">50K+</div>
      <div class="stat-label">Properties Listed</div>
    </div>
    <div class="stat-divider"></div>
    <div class="stat">
      <div class="stat-num">28K+</div>
      <div class="stat-label">Happy Clients</div>
    </div>
    <div class="stat-divider"></div>
    <div class="stat">
      <div class="stat-num">15+</div>
      <div class="stat-label">Years Experience</div>
    </div>
  </div>
</section>