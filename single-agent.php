<?php get_header(); 

$num_years = get_field("agent_years_of_experience");
$agent_title = get_field("agent_title");
$agent_phone = get_field("agent_phone");
$agent_email = get_field("agent_email");
$agent_title = get_field("agent_title");
$agent_description = get_field("agent_description");

$agent_speciality = get_field("agent_speciality");
$agent_languages = get_field("agent_languages");
$agent_license = get_field("agent_license");

$agent_whatsapp = get_field("agent_whatsapp");
$agent_facebook = get_field("agent_facebook");
$agent_instagram = get_field("agent_instagram");
$agent_linkedin = get_field("agent_linkedin");
$agent_x = get_field("agent_x");

$agent_x = get_field("agent_x");

$numOfProperties = 3;
$agent_id = get_the_ID();
$properties = new WP_Query([
  "post_type" => "listing",
  "posts_per_page" => $numOfProperties,
  "meta_query" => [
    [
      "key" => "listing_agent",
      "value" => $agent_id,
      "compare" => "LIKE"
    ]
  ]
]);

pageBanner(
  get_the_title(),
  $agent_title,
  [
    [ "name" => "Agents", "url" => site_url("/agents")],
    [ "name" => get_the_title(), "url" => get_the_permalink()]
  ]
);

?>

<div class="single-page">
  <div class="content">
    <aside>
      <div class="profile-card">
        <div class="profile-thumb">
          <img src="<?php the_post_thumbnail(); ?>" alt="<?php the_title(); ?>" />
        </div>
        <div class="profile-body">
          <div class="profile-name"><?php the_title(); ?></div>
          <div class="profile-role"><?php echo $agent_title; ?></div>

          <div class="profile-contacts">
            <a href="tel:0000000000" class="profile-contact">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.21h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6.29 6.29l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <?php echo $agent_phone; ?>
            </a>
            <a href="mailto:<?php echo $agent_email; ?>" class="profile-contact">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
              <?php echo $agent_email; ?>
            </a>
          </div>

          <div class="profile-socials">
            <?php if (!empty($agent_whatsapp)) { ?>
              <a href="<?php echo $agent_whatsapp; ?>" class="profile-social" aria-label="WhatsApp"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.8 14.13c-.24.68-1.42 1.31-1.95 1.36-.5.05-1.13.21-3.66-.78-3.07-1.21-5.04-4.34-5.2-4.54-.15-.2-1.24-1.65-1.24-3.15s.79-2.24 1.07-2.54c.28-.31.61-.38.81-.38.2 0 .41 0 .58.01.19.01.44-.07.69.53.24.6.83 2.07.9 2.22.07.15.12.33.02.53-.1.2-.15.32-.3.5-.15.18-.31.39-.45.53-.15.15-.3.31-.13.6.17.3.76 1.25 1.63 2.02 1.12.99 2.07 1.3 2.37 1.45.3.15.47.13.64-.08.17-.2.74-.86.94-1.16.2-.3.39-.25.66-.15.27.1 1.71.81 2 .96.3.15.49.22.56.34.07.13.07.73-.17 1.41z"/></svg></a>
            <?php } ?>
            <?php if (!empty($agent_facebook)) { ?>
              <a href="<?php echo $agent_facebook; ?>" class="profile-social" aria-label="Facebook"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
            <?php } ?>
            <?php if (!empty($agent_instagram)) { ?>
              <a href="<?php echo $agent_instagram; ?>" class="profile-social" aria-label="Instagram"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a>
            <?php } ?>
            <?php if (!empty($agent_linkedin)) { ?>
              <a href="<?php echo $agent_linkedin; ?>" class="profile-social" aria-label="LinkedIn"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5C4.98 4.88 3.87 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5zM0 8h5v16H0zM7.5 8H12v2.2h.07c.63-1.2 2.17-2.46 4.46-2.46 4.77 0 5.65 3.14 5.65 7.23V24h-5v-6.4c0-1.53-.03-3.5-2.13-3.5-2.13 0-2.46 1.66-2.46 3.38V24h-5z"/></svg></a>
            <?php } ?>
            <?php if (!empty($agent_x)) { ?>
              <a href="<?php echo $agent_x; ?>" class="profile-social" aria-label="X"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18.9 1.5h3.7l-8 9.1 9.4 12.4h-7.4l-5.8-7.6-6.6 7.6H.5l8.5-9.8L0 1.5h7.6l5.2 6.9zm-1.3 19.4h2L6.5 3.4H4.4z"/></svg></a>
            <?php } ?>
          </div>

          <div class="profile-actions">
            <a href="tel:0000000000" class="btn-block btn-primary">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.21h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6.29 6.29l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              Call Agent
            </a>
            <button type="button" class="btn-block btn-outline">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
              Send Message
            </button>
          </div>
        </div>
      </div>
    </aside>

    <!-- MAIN COLUMN -->
    <div class="main-col">

      <!-- Stat strip -->
      <div class="agent-stats">
        <div class="stat-box">
          <div class="stat-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M2 7l10-5 10 5M4 10v8a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-8"/></svg></div>
          <div><div class="stat-value"><?php echo $num_years; ?></div><div class="stat-label">Years Experience</div></div>
        </div>
        <div class="stat-box">
          <div class="stat-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z"/><polyline points="9 21 9 12 15 12 15 21"/></svg></div>
          <div><div class="stat-value">48</div><div class="stat-label">Properties Sold</div></div>
        </div>
        <div class="stat-box">
          <div class="stat-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
          <div><div class="stat-value">6</div><div class="stat-label">Active Listings</div></div>
        </div>
      </div>

      <!-- About -->
      <div class="card about">
        <h2>About Agent</h2>
        <p><?php echo $agent_description; ?></p>
      </div>

      <!-- Agent Information -->
      <div class="card">
        <h2>Agent Information</h2>
        <div class="details-grid">
          <div class="detail-row"><span class="dk">Agent Title</span><span class="dv"><?php echo $agent_title; ?></span></div>
          <div class="detail-row"><span class="dk">License No.</span><span class="dv"><?php echo $agent_license; ?></span></div>
          <div class="detail-row"><span class="dk">Experience</span><span class="dv"><?php echo $num_years; ?> Years</span></div>
          <div class="detail-row"><span class="dk">Phone</span><span class="dv"><?php echo $agent_phone; ?></span></div>
          <div class="detail-row"><span class="dk">Email</span><span class="dv"><?php echo $agent_email; ?></span></div>
          <div class="detail-row"><span class="dk">Office</span><span class="dv">City, State</span></div>
        </div>
      </div>

      <!-- Specialty & Languages -->
      <div class="card">
        <h2>Specialty</h2>
        <div class="chips" style="margin-bottom:24px;">
          <?php foreach ($agent_speciality as $speciality) { ?>
            <span class="chip chip-primary"><?php echo $speciality ?></span>
          <?php } ?>
        </div>
        <h2 style="margin-bottom:14px;">Languages</h2>
        <div class="chips">
          <?php foreach (explode(",", $agent_languages) as $language) { ?>
            <span class="chip"><?php echo $language ?></span>
          <?php } ?>
        </div>
      </div>

      <!-- Agent Listings -->
      <div class="card">
        <div class="listings-head">
          <h2>Agent's Listings</h2>
          <span class="listings-count"><?php echo $properties->found_posts; ?> properties</span>
        </div>
        <div class="agent-listings">
          <?php  
          while ($properties->have_posts()) {
            $properties->the_post();
            get_template_part("template-parts/content", "listings"); 
          } 
          ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php get_footer(); ?>