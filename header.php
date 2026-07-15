<!DOCTYPE html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>" >
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  </head>
<body <?php body_class(); ?>>

<?php
// Capture nav actions once — rendered in both desktop bar and mobile drawer.
ob_start();
if ( is_user_logged_in() ) :
  $current_user = wp_get_current_user();
?>
  <a class="nav-login" href="<?php echo esc_url( wp_logout_url( site_url( '/login?loggedout=1' ) ) ); ?>">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
      <circle cx="12" cy="7" r="4"/>
    </svg>
    Logout (<?php echo esc_html( $current_user->display_name ); ?>)
  </a>
  <?php if ( current_user_can( 'administrator' ) ) : ?>
    <a class="btn-add" href="<?php echo esc_url( site_url( '/wp-admin/edit.php?post_type=listing' ) ); ?>">
      Add Property
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>
      </svg>
    </a>
  <?php else : ?>
    <a class="btn-add" href="<?php echo esc_url( site_url( '/my-account' ) ); ?>">
      View Account
    </a>
  <?php endif; ?>
<?php else : ?>
  <a class="nav-login" href="<?php echo esc_url( site_url( '/login' ) ); ?>">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
      <circle cx="12" cy="7" r="4"/>
    </svg>
    Login / Register
  </a>
<?php endif;
$nav_actions_html = ob_get_clean();
?>

  <nav>
    <a class="nav-logo" href="<?php echo esc_url( site_url( '/' ) ); ?>">
      <div class="nav-logo-icon">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z"/>
          <polyline points="9 21 9 12 15 12 15 21"/>
        </svg>
      </div>
      <span class="nav-logo-text">homez</span>
    </a>

    <?php wp_nav_menu([
      'theme_location' => 'primary',
      'container'      => false,
      'menu_class'     => 'nav-links',
      'fallback_cb'    => false,
    ]); ?>

    <div class="nav-sep"></div>

    <div class="nav-actions">
      <?php echo $nav_actions_html; ?>
    </div>

    <button class="nav-hamburger" id="navHamburger" aria-label="Toggle menu" aria-expanded="false" aria-controls="navMobile">
      <svg class="nav-hamburger-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="3" y1="6" x2="21" y2="6"/>
        <line x1="3" y1="12" x2="21" y2="12"/>
        <line x1="3" y1="18" x2="21" y2="18"/>
      </svg>
      <svg class="nav-hamburger-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="18" y1="6" x2="6" y2="18"/>
        <line x1="6" y1="6" x2="18" y2="18"/>
      </svg>
    </button>

    <div class="nav-mobile" id="navMobile" aria-hidden="true">
      <div class="nav-mobile-inner">
        <?php wp_nav_menu([
          'theme_location' => 'primary',
          'container'      => false,
          'menu_class'     => 'nav-mobile-links',
          'fallback_cb'    => false,
        ]); ?>

        <div class="nav-mobile-actions">
          <?php echo $nav_actions_html; ?>
        </div>
      </div>
    </div>
  </nav>
