<?php
/*
Template Name: Zaposlenici Page
*/

if ( ! is_user_logged_in() || ! current_user_can( 'edit_others_posts' ) ) {
    wp_redirect( home_url() );
    exit;
}

if ( isset( $_GET['action'] ) && $_GET['action'] === 'delete' && isset( $_GET['natjecaj_id'] ) ) {
    $natjecaj_id = intval( $_GET['natjecaj_id'] );
    wp_delete_post( $natjecaj_id, true );
    wp_redirect( get_permalink() );
    exit;
}

if ( isset( $_POST['submit_edit_natjecaj'] ) && check_admin_referer( 'edit_natjecaj', 'edit_natjecaj_nonce' ) ) {
    $natjecaj_id       = intval( $_POST['natjecaj_id'] );
    $natjecaj_title    = sanitize_text_field( $_POST['natjecaj_title'] );
    $natjecaj_content  = wp_kses_post( $_POST['natjecaj_content'] );
    $max_prijava       = sanitize_text_field( $_POST['max_prijava'] );
    $datum_zatvaranja  = sanitize_text_field( $_POST['datum_zatvaranja'] );
    $status            = sanitize_text_field( $_POST['status'] );
    $potrebna_dokumentacija = sanitize_textarea_field( $_POST['potrebna_dokumentacija'] );

    wp_update_post( array(
        'ID'           => $natjecaj_id,
        'post_title'   => $natjecaj_title,
        'post_content' => $natjecaj_content,
    ) );
    update_post_meta( $natjecaj_id, '_max_prijava', $max_prijava );
    update_post_meta( $natjecaj_id, '_datum_zatvaranja', $datum_zatvaranja );
    update_post_meta( $natjecaj_id, '_status', $status );
    update_post_meta( $natjecaj_id, '_potrebna_dokumentacija', $potrebna_dokumentacija );
    
    if ( ! empty( $_FILES['natjecaj_pdf']['name'][0] ) ) {
        require_once( ABSPATH . 'wp-admin/includes/file.php' );
        $files = $_FILES['natjecaj_pdf'];
        $uploaded_urls = array();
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
                    $uploaded_urls[] = esc_url_raw( $movefile['url'] );
                }
            }
        }
        if ( ! empty( $uploaded_urls ) ) {
            $existing = get_post_meta( $natjecaj_id, '_natjecaj_pdf', true );
            if ( ! empty( $existing ) && is_array( $existing ) ) {
                $uploaded_urls = array_merge( $existing, $uploaded_urls );
                $uploaded_urls = array_unique( $uploaded_urls );
            }
            update_post_meta( $natjecaj_id, '_natjecaj_pdf', $uploaded_urls );
        }
    }
    
    if ( isset( $_POST['delete_natjecaj_pdf'] ) && is_array( $_POST['delete_natjecaj_pdf'] ) ) {
        $to_delete = array_map( 'sanitize_text_field', $_POST['delete_natjecaj_pdf'] );
        $existing = get_post_meta( $natjecaj_id, '_natjecaj_pdf', true );
        if ( ! empty( $existing ) && is_array( $existing ) ) {
            $updated = array_diff( $existing, $to_delete );
            update_post_meta( $natjecaj_id, '_natjecaj_pdf', $updated );
        }
    }
    wp_redirect( get_permalink() );
    exit;
}

if ( isset( $_POST['submit_natjecaj'] ) && check_admin_referer( 'new_natjecaj', 'natjecaj_nonce' ) ) {
    $natjecaj_title   = sanitize_text_field( $_POST['natjecaj_title'] );
    $natjecaj_content = wp_kses_post( $_POST['natjecaj_content'] );
    
    $new_post = array(
        'post_title'   => $natjecaj_title,
        'post_content' => $natjecaj_content,
        'post_status'  => 'publish',
        'post_type'    => 'natjecaji'
    );
    $post_id = wp_insert_post( $new_post );
    
    if ( $post_id ) {
        if ( isset( $_POST['max_prijava'] ) ) {
            update_post_meta( $post_id, '_max_prijava', sanitize_text_field( $_POST['max_prijava'] ) );
        }
        
        $status = isset( $_POST['status'] ) ? sanitize_text_field( $_POST['status'] ) : 'aktivan';
        update_post_meta( $post_id, '_status', $status );
        
        if ( isset( $_POST['datum_zatvaranja'] ) ) {
            update_post_meta( $post_id, '_datum_zatvaranja', sanitize_text_field( $_POST['datum_zatvaranja'] ) );
        }
        
        if ( isset( $_POST['potrebna_dokumentacija'] ) ) {
            update_post_meta( $post_id, '_potrebna_dokumentacija', sanitize_textarea_field( $_POST['potrebna_dokumentacija'] ) );
        }
        
        if ( ! empty( $_FILES['natjecaj_pdf']['name'][0] ) ) {
            require_once( ABSPATH . 'wp-admin/includes/file.php' );
            $files = $_FILES['natjecaj_pdf'];
            $uploaded_urls = array();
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
                        $uploaded_urls[] = esc_url_raw( $movefile['url'] );
                    }
                }
            }
            if ( ! empty( $uploaded_urls ) ) {
                update_post_meta( $post_id, '_natjecaj_pdf', $uploaded_urls );
            }
        }
        wp_redirect( get_permalink() );
        exit;
    }
}

get_header();

get_template_part( 'header', 'zaposlenici' );

?>

<div class="container my-5">
    <button type="button" class="btn btn-white" data-toggle="modal" data-target="#newNatjecajModal">Kreiraj novi natječaj</button>
    
    <div class="modal fade" id="newNatjecajModal" tabindex="-1" role="dialog" aria-labelledby="newNatjecajModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="newNatjecajModalLabel">Kreiraj novi natječaj</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Zatvori">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <?php wp_nonce_field( 'new_natjecaj', 'natjecaj_nonce' ); ?>
                        <div class="form-group mb-3">
                            <label for="natjecaj_title">Naslov natječaja:</label>
                            <input type="text" name="natjecaj_title" id="natjecaj_title" class="form-control" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="natjecaj_content">Opis natječaja:</label>
                            <textarea name="natjecaj_content" id="natjecaj_content" rows="5" class="form-control" required></textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label for="max_prijava">Maksimalan broj prijava:</label>
                            <input type="number" name="max_prijava" id="max_prijava" class="form-control" min="1">
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="natjecaj_pdf">PDF datoteka (možete dodati više):</label>
                            <input type="file" name="natjecaj_pdf[]" id="natjecaj_pdf" accept="application/pdf" multiple class="form-control">
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="datum_zatvaranja">Do kada je natječaj otvoren:</label>
                            <input type="date" name="datum_zatvaranja" id="datum_zatvaranja" class="form-control">
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="status">Status natječaja:</label>
                            <select name="status" id="status" class="form-control">
                                <option value="aktivan" selected>Aktivan</option>
                                <option value="neaktivan">Neaktivan</option>
                            </select>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="potrebna_dokumentacija">Potrebna dokumentacija (npr. ponuda, tehnička specifikacija, uvjeti sudjelovanja):</label>
                            <textarea name="potrebna_dokumentacija" id="potrebna_dokumentacija" rows="3" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" name="submit_natjecaj" value="Kreiraj natječaj" class="btn btn-white">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Zatvori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <section>
        <h2>Natječaji</h2>
        <?php
        $args = array(
            'post_type'      => 'natjecaji',
            'posts_per_page' => -1,
        );
        $query = new WP_Query( $args );
        if ( $query->have_posts() ) : ?>
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Naslov</th>
                            <th>Kreiran</th>
                            <th>Status</th>
                            <th></th>
                            <th></th>
                            <th>Prijave klijenata</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $counter = 1;
                        while ( $query->have_posts() ) : $query->the_post(); ?>
                            <?php $natjecaj_id = get_the_ID(); ?>
                            <tr>
                                <td><?php echo $counter++; ?></td>
                                <td><?php the_title(); ?></td>
                                <td><?php echo get_the_date(); ?></td>
                                <td><?php echo esc_html( get_post_meta( $natjecaj_id, '_status', true ) ); ?></td>
                                <td>
                                    <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#editNatjecajModal_<?php echo $natjecaj_id; ?>">Uredi</button>
                                </td>
                                <td>
                                    <a href="<?php echo esc_url( add_query_arg( array( 'action' => 'delete', 'natjecaj_id' => $natjecaj_id ) ) ); ?>" class="btn btn-warning btn-sm" onclick="return confirm('Jeste li sigurni da želite obrisati ovaj natječaj?');">Obriši</a>
                                </td>
                                <td>
                                    <?php 
                                    $natjecaj_status = get_post_meta($natjecaj_id, '_status', true);
                                    if ($natjecaj_status === 'neaktivan') : ?>
                                        <a href="<?php echo esc_url(add_query_arg(array('natjecaj_id' => $natjecaj_id), site_url('/prijave-natjecaja/'))); ?>" class="btn btn-info btn-sm">Prijave</a>
                                    <?php else : ?>
                                        <button class="btn btn-info btn-sm" disabled>Prijave</button>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <div class="modal fade" id="editNatjecajModal_<?php echo $natjecaj_id; ?>" tabindex="-1" role="dialog" aria-labelledby="editNatjecajModalLabel_<?php echo $natjecaj_id; ?>" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editNatjecajModalLabel_<?php echo $natjecaj_id; ?>">Uredi natječaj</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Zatvori">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form method="post" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                <?php wp_nonce_field( 'edit_natjecaj', 'edit_natjecaj_nonce' ); ?>
                                                <input type="hidden" name="natjecaj_id" value="<?php echo $natjecaj_id; ?>">
                                                <div class="form-group mb-3">
                                                    <label for="edit_natjecaj_title_<?php echo $natjecaj_id; ?>">Naslov natječaja:</label>
                                                    <input type="text" name="natjecaj_title" id="edit_natjecaj_title_<?php echo $natjecaj_id; ?>" class="form-control" value="<?php echo esc_attr( get_the_title( $natjecaj_id ) ); ?>" required>
                                                </div>

                                                <div class="form-group mb-3">
                                                    <label for="edit_natjecaj_content_<?php echo $natjecaj_id; ?>">Opis natječaja:</label>
                                                    <textarea name="natjecaj_content" id="edit_natjecaj_content_<?php echo $natjecaj_id; ?>" rows="5" class="form-control" required><?php echo esc_textarea( get_the_content( null, false, $natjecaj_id ) ); ?></textarea>
                                                </div>
                                                
                                                <div class="form-group mb-3">
                                                    <label for="edit_max_prijava_<?php echo $natjecaj_id; ?>">Maksimalan broj prijava:</label>
                                                    <input type="number" name="max_prijava" id="edit_max_prijava_<?php echo $natjecaj_id; ?>" class="form-control" value="<?php echo esc_attr( get_post_meta( $natjecaj_id, '_max_prijava', true ) ); ?>" min="1">
                                                </div>
                                                
                                                <div class="form-group mb-3">
                                                    <label for="edit_natjecaj_pdf_<?php echo $natjecaj_id; ?>">PDF datoteka (dodajte nove):</label>
                                                    <input type="file" name="natjecaj_pdf[]" id="edit_natjecaj_pdf_<?php echo $natjecaj_id; ?>" accept="application/pdf" multiple class="form-control">
                                                    <?php 
                                                    $pdf_files = get_post_meta( $natjecaj_id, '_natjecaj_pdf', true );
                                                    if ( is_array( $pdf_files ) && ! empty( $pdf_files ) ) {
                                                        echo '<ul class="mt-2">';
                                                        foreach( $pdf_files as $pdf ) {
                                                            echo '<li>';
                                                            echo '<a href="' . esc_url( $pdf ) . '" target="_blank">' . basename( $pdf ) . '</a>';
                                                            echo ' <input type="checkbox" name="delete_natjecaj_pdf[]" value="' . esc_attr( $pdf ) . '"> Obriši';
                                                            echo '</li>';
                                                        }
                                                        echo '</ul>';
                                                    }
                                                    ?>
                                                </div>
                                                
                                                <div class="form-group mb-3">
                                                    <label for="edit_datum_zatvaranja_<?php echo $natjecaj_id; ?>">Do kada je natječaj otvoren:</label>
                                                    <input type="date" name="datum_zatvaranja" id="edit_datum_zatvaranja_<?php echo $natjecaj_id; ?>" class="form-control" value="<?php echo esc_attr( get_post_meta( $natjecaj_id, '_datum_zatvaranja', true ) ); ?>">
                                                </div>
                                                
                                                <div class="form-group mb-3">
                                                    <label for="edit_status_<?php echo $natjecaj_id; ?>">Status natječaja:</label>
                                                    <select name="status" id="edit_status_<?php echo $natjecaj_id; ?>" class="form-control">
                                                        <?php $current_status = get_post_meta( $natjecaj_id, '_status', true ); ?>
                                                        <option value="aktivan" <?php selected( $current_status, 'aktivan' ); ?>>Aktivan</option>
                                                        <option value="neaktivan" <?php selected( $current_status, 'neaktivan' ); ?>>Neaktivan</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="form-group mb-3">
                                                    <label for="edit_potrebna_dokumentacija_<?php echo $natjecaj_id; ?>">Potrebna dokumentacija (npr. ponuda, tehnička specifikacija, uvjeti sudjelovanja):</label>
                                                    <textarea name="potrebna_dokumentacija" id="edit_potrebna_dokumentacija_<?php echo $natjecaj_id; ?>" rows="3" class="form-control"><?php echo esc_textarea( get_post_meta( $natjecaj_id, '_potrebna_dokumentacija', true ) ); ?></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <input type="submit" name="submit_edit_natjecaj" value="Ažuriraj natječaj" class="btn btn-white">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Zatvori</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <p>Nema natječaja.</p>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
    </section>
</div>

<?php get_footer(); ?>