<?php

/*
Template Name: Prijava Page
*/

if ( is_user_logged_in() ) {
    wp_redirect( site_url( '/zaposlenici/' ) );
    exit;
}

get_header('login');
?>

<div class="login-wrapper">
    <div class="bg-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: url('<?php echo get_template_directory_uri(); ?>/images/slika2.jpg') no-repeat center center; background-size: cover; filter: blur(3px); opacity: 0.8; z-index: 1;"></div>
    <div class="d-flex align-items-center justify-content-center login-content" style="min-height: 100vh; position: relative; z-index: 1;">
        <div class="card p-4" style="width: 100%; max-width: 400px; background-color: transparent; border: none;">
            <h1 class="text-center mb-4">Prijava</h1>
            
            <?php if ( isset( $_GET['prijava'] ) && $_GET['prijava'] == 'failed' ) : ?>
                <div class="alert alert-warning" role="alert">
                    Pogrešno korisničko ime ili lozinka.
                </div>
            <?php endif; ?>

            <form id="custom-login-form" action="<?php echo wp_login_url(); ?>" method="post">
                <div class="form-group">
                    <label for="user_login">Korisničko ime</label>
                    <input type="text" name="log" id="user_login" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="user_pass">Lozinka</label>
                    <input type="password" name="pwd" id="user_pass" class="form-control" required>
                </div>
                <input type="hidden" name="redirect_to" value="<?php echo site_url('/zaposlenici/'); ?>">
                <button type="submit" class="btn btn-success" name="wp-submit">Prijavi se</button>
            </form>
        </div>
    </div>
</div>