<?php
/* Template Name: Login / Register */
get_header();

// Redirect logged-in users away
if ( is_user_logged_in() ) {
  wp_safe_redirect( home_url('/') );
  exit;
}

$error  = '';
$notice = '';

// ── Handle LOGIN ──
if ( isset($_POST['homez_login']) ) {
  check_admin_referer('homez_login_action', 'homez_login_nonce');
  $creds = [
    'user_login'    => sanitize_text_field($_POST['log']),
    'user_password' => $_POST['pwd'],
    'remember'      => isset($_POST['rememberme']),
  ];
  $user = wp_signon($creds, is_ssl());
  if ( is_wp_error($user) ) {
    $error = 'Invalid username or password.';
  } else {
    wp_safe_redirect( home_url('/') );
    exit;
  }
}

// ── Handle REGISTER ──
if ( isset($_POST['homez_register']) ) {
  check_admin_referer('homez_register_action', 'homez_register_nonce');
  $username = sanitize_user($_POST['reg_username']);
  $email    = sanitize_email($_POST['reg_email']);
  $password = $_POST['reg_password'];

  if ( username_exists($username) || email_exists($email) ) {
    $error = 'That username or email is already registered.';
  } elseif ( ! is_email($email) ) {
    $error = 'Please enter a valid email address.';
  } else {
    $user_id = wp_create_user($username, $password, $email);
    if ( is_wp_error($user_id) ) {
      $error = $user_id->get_error_message();
    } else {
      // Auto-login after registration
      wp_set_current_user($user_id);
      wp_set_auth_cookie($user_id);
      wp_safe_redirect( home_url('/') );
      exit;
    }
  }
}

$active = ( isset($_POST['homez_register']) || ( isset($_GET['tab']) && $_GET['tab'] === 'register' ) ) ? 'register' : 'login';
?>

<div class="auth-wrap">
  <div class="auth-card">

    <div class="auth-head">
      <span class="auth-logo-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z"/><polyline points="9 21 9 12 15 12 15 21"/></svg>
      </span>
      <h1 id="authTitle"><?php echo $active === 'register' ? 'Create an account' : 'Welcome back'; ?></h1>
      <p id="authSubtitle"><?php echo $active === 'register' ? 'Join homez to get started' : 'Log in to your homez account'; ?></p>
    </div>

    <?php if ( $error ) : ?>
      <div class="auth-error"><?php echo esc_html($error); ?></div>
    <?php endif; ?>

    <div class="auth-tabs">
      <button class="auth-tab <?php echo $active === 'login' ? 'active' : ''; ?>" type="button" data-tab="login">Login</button>
      <button class="auth-tab <?php echo $active === 'register' ? 'active' : ''; ?>" type="button" data-tab="register">Register</button>
    </div>

    <!-- LOGIN -->
    <form class="auth-form <?php echo $active === 'login' ? 'active' : ''; ?>" id="form-login" method="post">
      <?php wp_nonce_field('homez_login_action', 'homez_login_nonce'); ?>
      <div class="field">
        <label for="login-user">Username or Email</label>
        <div class="field-input">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          <input id="login-user" name="log" type="text" placeholder="Enter username or email" required />
        </div>
      </div>
      <div class="field">
        <label for="login-pass">Password</label>
        <div class="field-input">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          <input id="login-pass" name="pwd" type="password" placeholder="Enter password" required />
        </div>
      </div>
      <div class="auth-row">
        <label class="auth-check"><input type="checkbox" name="rememberme" value="forever" /> Remember me</label>
        <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="auth-forgot">Forgot password?</a>
      </div>
      <button type="submit" name="homez_login" class="auth-submit">Log In</button>
    </form>

    <!-- REGISTER -->
    <form class="auth-form <?php echo $active === 'register' ? 'active' : ''; ?>" id="form-register" method="post">
      <?php wp_nonce_field('homez_register_action', 'homez_register_nonce'); ?>
      <div class="field">
        <label for="reg-user">Username</label>
        <div class="field-input">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          <input id="reg-user" name="reg_username" type="text" placeholder="Choose a username" required />
        </div>
      </div>
      <div class="field">
        <label for="reg-email">Email</label>
        <div class="field-input">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
          <input id="reg-email" name="reg_email" type="email" placeholder="you@example.com" required />
        </div>
      </div>
      <div class="field">
        <label for="reg-pass">Password</label>
        <div class="field-input">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          <input id="reg-pass" name="reg_password" type="password" placeholder="Create a password" required />
        </div>
      </div>
      <p class="auth-terms">By registering you agree to our <a href="#">Terms of Use</a> and <a href="#">Privacy Policy</a>.</p>
      <button type="submit" name="homez_register" class="auth-submit">Create Account</button>
    </form>

    <!-- DEMO NOTICE -->
    <div class="auth-notice">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
      <span>This is a portfolio demo. User accounts are available but member features such as saved listings and agent messaging are coming soon.</span>
    </div>

  </div>
</div>

<script>
  (function () {
    var tabs = document.querySelectorAll('.auth-tab');
    var forms = { login: document.getElementById('form-login'), register: document.getElementById('form-register') };
    var title = document.getElementById('authTitle');
    var subtitle = document.getElementById('authSubtitle');
    var copy = {
      login:    { t: 'Welcome back',      s: 'Log in to your homez account' },
      register: { t: 'Create an account', s: 'Join homez to get started' }
    };
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var key = tab.dataset.tab;
        tabs.forEach(function (t) { t.classList.toggle('active', t === tab); });
        Object.keys(forms).forEach(function (k) { forms[k].classList.toggle('active', k === key); });
        title.textContent = copy[key].t;
        subtitle.textContent = copy[key].s;
      });
    });
  })();
</script>

<?php get_footer(); ?>