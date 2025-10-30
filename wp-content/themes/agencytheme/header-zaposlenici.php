<header class="sticky-navbar">
  <nav class="navbar navbar-expand-lg navbar-light">
      <a class="navbar-brand">Zaposlenici</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#employeeNavbar" 
              aria-controls="employeeNavbar" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="employeeNavbar">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="<?php echo esc_url(site_url('/zaposlenici/')); ?>">Natječaji</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo esc_url(site_url('/zaposlenici-dokumenti/')); ?>">Dokumenti</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo wp_logout_url( home_url() ); ?>">Odjava</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<?php if (is_user_logged_in()) : ?>
  <h5 class="text-right"><?php echo 'Prijavljen/a: ' . esc_html(wp_get_current_user()->display_name); ?></h5>
<?php endif; ?>