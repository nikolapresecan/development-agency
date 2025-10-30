<?php

if ( isset( $_POST['submit_prijava'] ) && check_admin_referer( 'new_prijava', 'prijava_nonce' ) ) {
  $natjecaj_id  = intval( $_POST['natjecaj_id'] );
  $ime_prezime = sanitize_text_field( $_POST['ime_prezime'] );
  $oib         = sanitize_text_field( $_POST['oib'] );
  $broj        = sanitize_text_field( $_POST['broj'] );
  $email       = sanitize_email( $_POST['email'] );
  $adresa      = sanitize_text_field( $_POST['adresa'] );
  $grad        = sanitize_text_field( $_POST['grad'] );
  $postanski   = sanitize_text_field( $_POST['postanski'] );
  $mobitel     = sanitize_text_field( $_POST['mobitel'] );
  
  $errors = array();
  
  if ( ! preg_match( '/^\d{11}$/', $oib ) ) {
      $errors[] = "OIB mora sadržavati točno 11 znamenki.";
  }
  
  if ( ! preg_match( '/^\d{6}$/', $broj ) ) {
      $errors[] = "Broj mora sadržavati točno 6 znamenki.";
  }
  
  if ( ! preg_match( '/^\d{5}$/', $postanski ) ) {
      $errors[] = "Poštanski broj mora sadržavati točno 5 znamenki.";
  }
  
  if ( ! filter_var( $email, FILTER_VALIDATE_EMAIL ) ) {
      $errors[] = "Unesite ispravan email.";
  }
  
  $existing_query = new WP_Query( array(
    'post_type'      => 'prijave',
    'posts_per_page' => 1,
    'meta_query'     => array(
        'relation' => 'OR',
        array(
            'key'     => '_prijava_email',
            'value'   => $email,
            'compare' => '=',
        ),
        array(
            'key'     => '_prijava_oib',
            'value'   => $oib,
            'compare' => '=',
        ),
        array(
            'key'     => '_prijava_broj',
            'value'   => $broj,
            'compare' => '=',
        ),
      ),
  ));

  if ( $existing_query->have_posts() ) {
      $errors[] = "Prijava s podacima već postoji za ovaj natječaj.";
  }
  wp_reset_postdata();

  
  if ( empty( $errors ) ) {
      $prijava_post = array(
          'post_title'   => $ime_prezime,
          'post_content' => '', 
          'post_status'  => 'publish',
          'post_type'    => 'prijave'
      );
      $prijava_id = wp_insert_post( $prijava_post );
      if ( $prijava_id ) {
          update_post_meta( $prijava_id, '_natjecaj_id', $natjecaj_id );
          update_post_meta( $prijava_id, '_prijava_ime_prezime', $ime_prezime );
          update_post_meta( $prijava_id, '_prijava_oib', $oib );
          update_post_meta( $prijava_id, '_prijava_broj', $broj );
          update_post_meta( $prijava_id, '_prijava_email', $email );
          update_post_meta( $prijava_id, '_prijava_adresa', $adresa );
          update_post_meta( $prijava_id, '_prijava_grad', $grad );
          update_post_meta( $prijava_id, '_prijava_postanski', $postanski );
          update_post_meta( $prijava_id, '_prijava_mobitel', $mobitel );
          
          if ( ! empty( $_FILES['prijava_docs']['name'][0] ) ) {
              require_once( ABSPATH . 'wp-admin/includes/file.php' );
              $files = $_FILES['prijava_docs'];
              $uploaded_docs = array();
              foreach ( $files['name'] as $key => $value ) {
                  if ( $files['name'][$key] ) {
                      $file = array(
                          'name'     => $files['name'][$key],
                          'type'     => $files['type'][$key],
                          'tmp_name' => $files['tmp_name'][$key],
                          'error'    => $files['error'][$key],
                          'size'     => $files['size'][$key]
                      );
                      $upload_overrides = array( 'test_form' => false );
                      $movefile = wp_handle_upload( $file, $upload_overrides );
                      if ( $movefile && ! isset( $movefile['error'] ) ) {
                          $uploaded_docs[] = esc_url_raw( $movefile['url'] );
                      }
                  }
              }
              if ( ! empty( $uploaded_docs ) ) {
                  update_post_meta( $prijava_id, '_prijava_docs', $uploaded_docs );
              }
          }
          echo '<div class="alert alert-success">Prijava je uspješno poslana.</div>';
      }
  } else {
      foreach ( $errors as $error ) {
          echo '<div class="alert alert-danger">' . esc_html( $error ) . '</div>';
      }
  }
}

get_header(); ?>

<div class="container my-5">
  <?php while ( have_posts() ) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
      <header class="natjecaj-header mb-4">
        <h1 class="natjecaj-title"><?php the_title(); ?></h1>
      </header>
      
      <div class="natjecaj-content mb-4">
        <?php the_content(); ?>
      </div>
      
      <div class="natjecaj-meta mb-4">
        <?php 
          $pdf_files = get_post_meta( get_the_ID(), '_natjecaj_pdf', true );
          if ( is_array( $pdf_files ) && ! empty( $pdf_files ) ) {
            echo '<h3>Dokumenti:</h3>';
            echo '<ul class="natjecaj-pdf-list">';
            foreach ( $pdf_files as $pdf ) {
              echo '<li><a href="' . esc_url( $pdf ) . '" target="_blank">' . basename( $pdf ) . '</a></li>';
            }
            echo '</ul>';
          }
        ?>

        <?php 
          $max_prijava = get_post_meta( get_the_ID(), '_max_prijava', true );
          if ( $max_prijava ) {
            echo '<p><strong>Maksimalan broj prijava:</strong> ' . esc_html( $max_prijava ) . '</p>';
          }
        ?>

        <?php 
          $datum_zatvaranja = get_post_meta( get_the_ID(), '_datum_zatvaranja', true );
          if ( $datum_zatvaranja ) {
            $formatted_date = date_i18n( get_option('date_format'), strtotime( $datum_zatvaranja ) );
            echo '<p><strong>Otvoren do:</strong> ' . esc_html( $formatted_date ) . '</p>';
          }
        ?>

        <?php 
          $potrebna_dokumentacija = get_post_meta( get_the_ID(), '_potrebna_dokumentacija', true );
          if ( $potrebna_dokumentacija ) {
            echo '<p><strong>Potrebna dokumentacija:</strong> ' . esc_html( $potrebna_dokumentacija ) . '</p>';
          }
        ?>
      </div>
      
      <footer class="natjecaj-footer" style="background: none !important; background-color: transparent !important; border: none !important; box-shadow: none !important;">
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#prijavaModal">Prijava</button>

        <div class="modal fade" id="prijavaModal" tabindex="-1" role="dialog" aria-labelledby="prijavaModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="prijavaModalLabel">Prijava na natječaj</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Zatvori">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form method="post" enctype="multipart/form-data">
                <div class="modal-body">
                  <?php wp_nonce_field('new_prijava', 'prijava_nonce'); ?>
                  <input type="hidden" name="natjecaj_id" value="<?php echo get_the_ID(); ?>">
                  
                  <div class="form-group">
                    <label for="ime_prezime">Ime i prezime:</label>
                    <input type="text" name="ime_prezime" id="ime_prezime" class="form-control" required>
                  </div>

                  <div class="form-group">
                    <label for="oib">OIB:</label>
                    <input type="text" name="oib" id="oib" class="form-control" required pattern="\d{11}" title="OIB mora sadržavati točno 11 znamenki">
                  </div>
                  
                  <div class="form-group">
                    <label for="broj">JMBAG (broj OPG-a/obrta/tvrtke):</label>
                    <input type="text" name="broj" id="broj" class="form-control" required pattern="\d{6}" title="Broj mora sadržavati točno 6 znamenki">
                  </div>
                  
                  <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" class="form-control" required>
                  </div>
                  
                  <div class="form-group">
                    <label for="adresa">Adresa:</label>
                    <input type="text" name="adresa" id="adresa" class="form-control" required>
                  </div>
                  
                  <div class="form-group">
                    <label for="grad">Grad:</label>
                    <input type="text" name="grad" id="grad" class="form-control" required>
                  </div>
                  
                  <div class="form-group">
                    <label for="postanski">Poštanski broj:</label>
                    <input type="text" name="postanski" id="postanski" class="form-control" required pattern="\d{5}" title="Poštanski broj mora sadržavati točno 5 znamenki">
                  </div>
                  
                  <div class="form-group">
                    <label for="mobitel">Broj mobitela:</label>
                    <input type="text" name="mobitel" id="mobitel" class="form-control" required pattern="\d{6,15}" title="Unesite broj mobitela (6 do 15 znamenki)">
                  </div>

                  <div class="form-group">
                    <label for="prijava_docs">Dokumenti (PDF):</label>
                    <input type="file" name="prijava_docs[]" id="prijava_docs" class="form-control" multiple accept="application/pdf">
                  </div>
                </div>
                <div class="modal-footer">
                  <input type="submit" name="submit_prijava" value="Pošalji prijavu" class="btn btn-success">
                  <button type="button" class="btn btn-white" data-dismiss="modal">Zatvori</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      
      </footer>
    </article>
  <?php endwhile; ?>
</div>

<?php get_footer(); ?>