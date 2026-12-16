<?php
/**
 * Template Name: Login CNR
 * Template Post Type: page
 *
 * Pagina di accesso riservato — tavola Figma "Desktop/Login" (15093:169857, Liv 1).
 * Il form invia le credenziali a wp-login.php di WordPress.
 */

get_header();

$cnr_sprite = esc_url(get_template_directory_uri()) . '/static/svg/sprites.svg';
?>

<section class="cnr-section-dip-eventi pt-5 pb-5" aria-labelledby="cnr-login-title">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6 text-center py-5 my-5">
        <h1 id="cnr-login-title" class="cnr-section-title text-primary mt-0 mb-4">Accesso riservato</h1>
        <p class="mb-4">Diam adipiscing vulputate suspendisse egestas varius enim.</p>

        <form class="text-start mx-auto" style="max-width:24rem" method="post" action="<?php echo esc_url(site_url('wp-login.php', 'login_post')); ?>">
          <div class="mb-3">
            <label class="form-label fw-bold" for="cnr-login-user">Email ID</label>
            <input type="text" class="form-control" id="cnr-login-user" name="log" autocomplete="username" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold" for="cnr-login-pass">Password</label>
            <div class="input-group">
              <input type="password" class="form-control" id="cnr-login-pass" name="pwd" autocomplete="current-password" required>
              <button class="btn btn-outline-secondary" type="button" id="cnr-login-toggle" aria-label="Mostra o nascondi password">
                <svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-password-visible"></use></svg>
              </button>
            </div>
          </div>
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="cnr-login-remember" name="rememberme" value="forever">
            <label class="form-check-label" for="cnr-login-remember">Ricordami</label>
          </div>
          <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="cnr-login-lost" onchange="if(this.checked){window.location.href='<?php echo esc_url(wp_lostpassword_url()); ?>';}">
            <label class="form-check-label" for="cnr-login-lost">Password dimenticata</label>
          </div>
          <input type="hidden" name="redirect_to" value="<?php echo esc_url(home_url('/')); ?>">
          <div class="text-center">
            <button type="submit" class="btn btn-primary px-4">Login</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<script>
(function () {
  var toggle = document.getElementById('cnr-login-toggle');
  var field = document.getElementById('cnr-login-pass');
  if (toggle && field) {
    toggle.addEventListener('click', function () {
      field.type = field.type === 'password' ? 'text' : 'password';
    });
  }
})();
</script>

<?php
get_footer();
