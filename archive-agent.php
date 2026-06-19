<?php 
  get_header(); 
  pageBanner(
    "Meet Our Agents",
    "Work with experienced local experts who know the market inside out.",
    [
      [ "name" => "Agents", "url" => site_url("/agents")]
    ]
  );
?>

<!-- TOOLBAR -->
<div class="agents-toolbar">
  <div class="agents-count"><strong><?php echo wp_count_posts("agent")->publish; ?></strong> agents available</div>
  <div class="sort-field">
    <label for="agentSort">Sort by</label>
    <select id="agentSort">
      <option value="featured">Featured</option>
      <option value="name-asc">Name (A–Z)</option>
      <option value="name-desc">Name (Z–A)</option>
      <option value="experience">Most Experienced</option>
      <option value="listings">Most Listings</option>
    </select>
  </div>
</div>

<!-- AGENTS GRID -->
<div class="agents-wrap">
  <div class="agents-grid" id="agentsGrid">
    <?php while (have_posts()) {
      the_post(); 
      
      $num_years = get_field("agent_years_of_experience");
      $agent_title = get_field("agent_title");
      $agent_phone = get_field("agent_phone");
      $agent_email = get_field("agent_email");
      $agent_title = get_field("agent_title");
      $agent_speciality = get_field("agent_speciality");
      $agent_languages = get_field("agent_languages");

      $agent_whatsapp = get_field("agent_whatsapp");
      $agent_facebook = get_field("agent_facebook");
      $agent_instagram = get_field("agent_instagram");
      $agent_linkedin = get_field("agent_linkedin");
      $agent_x = get_field("agent_x");
      ?>
    <!-- Repeat this .agent-card block per agent -->
    <div class="agent-card">
      <div class="agent-thumb">
        <a href="<?php the_permalink(); ?>"><img src="<?php the_post_thumbnail(); ?>" alt="<?php echo get_the_title(); ?> picture" /></a>
        <span class="agent-exp"><?php echo $num_years; ?> yrs exp</span>
      </div>
      <div class="agent-body">
        <div class="agent-name"><?php the_title(); ?></div>
        <div class="agent-role"><?php echo $agent_title; ?></div>

        <div class="agent-meta">
          <div class="agent-meta-row">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.21h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6.29 6.29l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <?php echo $agent_phone; ?>
          </div>
          <div class="agent-meta-row">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
            <?php echo $agent_email; ?>
          </div>
          <div class="agent-meta-row"><span class="mk">Languages:</span><?php echo $agent_languages; ?></div>
        </div>


        <div class="chips" style="margin-bottom:12px;">
        <?php foreach ($agent_speciality as $speciality) { ?>
          <span class="chip chip-primary"><?php echo $speciality; ?></span>
        <?php } ?>
        </div>

        <div class="agent-foot">
          <div class="agent-socials">
            <?php if (!empty($agent_whatsapp)) { ?>
              <a href="<?php echo $agent_whatsapp ?>" class="agent-social" aria-label="WhatsApp"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.8 14.13c-.24.68-1.42 1.31-1.95 1.36-.5.05-1.13.21-3.66-.78-3.07-1.21-5.04-4.34-5.2-4.54-.15-.2-1.24-1.65-1.24-3.15s.79-2.24 1.07-2.54c.28-.31.61-.38.81-.38.2 0 .41 0 .58.01.19.01.44-.07.69.53.24.6.83 2.07.9 2.22.07.15.12.33.02.53-.1.2-.15.32-.3.5-.15.18-.31.39-.45.53-.15.15-.3.31-.13.6.17.3.76 1.25 1.63 2.02 1.12.99 2.07 1.3 2.37 1.45.3.15.47.13.64-.08.17-.2.74-.86.94-1.16.2-.3.39-.25.66-.15.27.1 1.71.81 2 .96.3.15.49.22.56.34.07.13.07.73-.17 1.41z"/></svg></a>
            <?php } ?>
            <?php if (!empty($agent_facebook)) { ?>
              <a href="<?php echo $agent_facebook ?>" class="agent-social" aria-label="Facebook"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
            <?php } ?>
            <?php if (!empty($agent_instagram)) { ?>
              <a href="<?php echo $agent_instagram ?>" class="agent-social" aria-label="Instagram"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a>
            <?php } ?>
            <?php if (!empty($agent_linkedin)) { ?>
              <a href="<?php echo $agent_linkedin ?>" class="agent-social" aria-label="LinkedIn"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5C4.98 4.88 3.87 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5zM0 8h5v16H0zM7.5 8H12v2.2h.07c.63-1.2 2.17-2.46 4.46-2.46 4.77 0 5.65 3.14 5.65 7.23V24h-5v-6.4c0-1.53-.03-3.5-2.13-3.5-2.13 0-2.46 1.66-2.46 3.38V24h-5z"/></svg></a>
            <?php } ?>
            <?php if (!empty($agent_x)) { ?>
              <a href="<?php echo $agent_x ?>" class="agent-social" aria-label="X"><svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M18.9 1.5h3.7l-8 9.1 9.4 12.4h-7.4l-5.8-7.6-6.6 7.6H.5l8.5-9.8L0 1.5h7.6l5.2 6.9zm-1.3 19.4h2L6.5 3.4H4.4z"/></svg></a>
            <?php } ?>
          </div>
          <a href="<?php the_permalink(); ?>" class="agent-view">View
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
          </a>
        </div>
      </div>
    </div> <?php } ?>
    <!-- /agent-card -->

  </div>
</div>

<?php get_footer(); ?>