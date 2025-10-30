<?php

function agencytheme_enqueue_scripts() {
    wp_enqueue_style('style', get_stylesheet_uri()); 
    wp_enqueue_style('bootstrap-css', 'https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css');
    wp_enqueue_script('bootstrap-js', 'https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js', array('jquery'), null, true);
    wp_enqueue_script('main-script', get_template_directory_uri() . '/script.js', ['jquery'], null, true);
}

add_action('wp_enqueue_scripts', 'agencytheme_enqueue_scripts');

function agencytheme_register_menus() {
    register_nav_menus(array(
        'primary-menu' => __('Primary Menu', 'agencytheme'),
    ));
}

add_action('init', 'agencytheme_register_menus');

function register_navwalker(){
	require_once get_template_directory() . '/class-wp-bootstrap-navwalker.php';
}

add_action('after_setup_theme', 'register_navwalker');


function register_natjecaji_cpt() {
    $labels = array(
        'name'               => _x( 'Natječaji', 'Post type general name', 'textdomain' ),
        'singular_name'      => _x( 'Natječaj', 'Post type singular name', 'textdomain' ),
        'menu_name'          => _x( 'Natječaji', 'Admin Menu text', 'textdomain' ),
        'name_admin_bar'     => _x( 'Natječaj', 'Add New on Toolbar', 'textdomain' ),
        'add_new'            => __( 'Dodaj novi', 'textdomain' ),
        'add_new_item'       => __( 'Dodaj novi natječaj', 'textdomain' ),
        'new_item'           => __( 'Novi natječaj', 'textdomain' ),
        'edit_item'          => __( 'Uredi natječaj', 'textdomain' ),
        'view_item'          => __( 'Pogledaj natječaj', 'textdomain' ),
        'all_items'          => __( 'Svi natječaji', 'textdomain' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => false,
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'rewrite'            => array( 'slug' => 'natjecaji' ),
    );

    register_post_type( 'natjecaji', $args );
}

add_action( 'init', 'register_natjecaji_cpt' );

function add_natjecaji_metabox() {
    add_meta_box(
        'natjecaji_dodatna_polja',
        'Dodatne Informacije',
        'callback_natjecaji_metabox',
        'natjecaji',
        'normal',
        'high'
    );
}

add_action( 'add_meta_boxes', 'add_natjecaji_metabox' );

function callback_natjecaji_metabox( $post ) {
    $max_prijava      = get_post_meta( $post->ID, '_max_prijava', true );
    $natjecaj_pdf     = get_post_meta( $post->ID, '_natjecaj_pdf', true );
    $status           = get_post_meta( $post->ID, '_status', true );
    $datum_zatvaranja = get_post_meta( $post->ID, '_datum_zatvaranja', true );
    $potrebna_dokumentacija = get_post_meta( $post->ID, '_potrebna_dokumentacija', true );
    
    if ( $natjecaj_pdf && ! is_array( $natjecaj_pdf ) ) {
        $natjecaj_pdf = array( $natjecaj_pdf );
    }

    wp_nonce_field( 'natjecaji_save_meta', 'natjecaji_meta_nonce' );
    ?>
    <p>
        <label for="max_prijava">Maksimalan broj prijava:</label><br>
        <input type="number" name="max_prijava" id="max_prijava" value="<?php echo esc_attr( $max_prijava ); ?>" />
    </p>
    
    <p>
        <label for="natjecaj_pdf">PDF datoteka (možete dodati više):</label><br>
        <input type="file" name="natjecaj_pdf[]" id="natjecaj_pdf" accept="application/pdf" multiple /><br>
        <?php if ( $natjecaj_pdf ) : ?>
            Trenutne datoteke:<br>
            <ul>
                <?php foreach ( $natjecaj_pdf as $pdf_url ) : ?>
                    <li>
                        <a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank">
                            <?php echo basename( $pdf_url ); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </p>
    
    <p>
        <label for="status">Status natječaja:</label><br>
        <select name="status" id="status">
            <option value="aktivan" <?php selected( $status, 'aktivan' ); ?>>Aktivan</option>
            <option value="neaktivan" <?php selected( $status, 'neaktivan' ); ?>>Neaktivan</option>
        </select>
    </p>
    
    <p>
        <label for="datum_zatvaranja">Do kada je natječaj otvoren:</label><br>
        <input type="date" name="datum_zatvaranja" id="datum_zatvaranja" value="<?php echo esc_attr( $datum_zatvaranja ); ?>" />
    </p>
    
    <p>
        <label for="potrebna_dokumentacija">
            Potrebna dokumentacija (npr. ponuda, tehnička specifikacija, uvjeti sudjelovanja):
        </label><br>
        <textarea name="potrebna_dokumentacija" id="potrebna_dokumentacija" rows="3" class="widefat"><?php echo esc_textarea( $potrebna_dokumentacija ); ?></textarea>
    </p>
    <?php
}

function save_natjecaji_metabox( $post_id ) {
    if ( ! isset( $_POST['natjecaji_meta_nonce'] ) || ! wp_verify_nonce( $_POST['natjecaji_meta_nonce'], 'natjecaji_save_meta' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    
    if ( isset( $_POST['max_prijava'] ) ) {
        update_post_meta( $post_id, '_max_prijava', sanitize_text_field( $_POST['max_prijava'] ) );
    }
    
    if ( isset( $_POST['status'] ) ) {
        update_post_meta( $post_id, '_status', sanitize_text_field( $_POST['status'] ) );
    }
    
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
            $existing = get_post_meta( $post_id, '_natjecaj_pdf', true );
            if ( ! empty( $existing ) && is_array( $existing ) ) {
                $uploaded_urls = array_merge( $existing, $uploaded_urls );
                $uploaded_urls = array_unique( $uploaded_urls );
            }
    
            update_post_meta( $post_id, '_natjecaj_pdf', $uploaded_urls );
        }
    }
}

add_action( 'save_post', 'save_natjecaji_metabox' );

function add_upload_enctype() {
    echo ' enctype="multipart/form-data"';
}

add_action('post_edit_form_tag', 'add_upload_enctype');

function register_prijava_natjecaj_cpt() {
    $labels = array(
        'name'               => _x( 'Prijave', 'Post type general name', 'textdomain' ),
        'singular_name'      => _x( 'Prijava', 'Post type singular name', 'textdomain' ),
        'menu_name'          => _x( 'Prijave', 'Admin Menu text', 'textdomain' ),
        'name_admin_bar'     => _x( 'Prijava', 'Add New on Toolbar', 'textdomain' ),
        'add_new'            => __( 'Dodaj novu prijavu', 'textdomain' ),
        'add_new_item'       => __( 'Dodaj novu prijavu', 'textdomain' ),
        'new_item'           => __( 'Nova prijava', 'textdomain' ),
        'edit_item'          => __( 'Uredi prijavu', 'textdomain' ),
        'view_item'          => __( 'Pogledaj prijavu', 'textdomain' ),
        'all_items'          => __( 'Sve prijave', 'textdomain' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => false, 
        'show_ui'            => true,
        'supports'           => array( 'title', 'editor', 'custom-fields' ),
        'rewrite'            => false,
    );

    register_post_type( 'prijave', $args );
}

add_action( 'init', 'register_prijava_natjecaj_cpt' );

function add_prijave_metabox() {
    add_meta_box(
        'prijave_meta_box',
        __( 'Detalji prijave', 'textdomain' ),
        'callback_prijave_metabox',
        'prijave',
        'normal',
        'high'
    );
}

add_action( 'add_meta_boxes', 'add_prijave_metabox' );

function callback_prijave_metabox( $post ) {
    $natjecaj_id         = get_post_meta( $post->ID, '_natjecaj_id', true );
    $ime_prezime         = get_post_meta( $post->ID, '_prijava_ime_prezime', true );
    $oib                 = get_post_meta( $post->ID, '_prijava_oib', true );
    $broj                = get_post_meta( $post->ID, '_prijava_broj', true );
    $email               = get_post_meta( $post->ID, '_prijava_email', true );
    $adresa              = get_post_meta( $post->ID, '_prijava_adresa', true );
    $grad                = get_post_meta( $post->ID, '_prijava_grad', true );
    $postanski           = get_post_meta( $post->ID, '_prijava_postanski', true );
    $mobitel             = get_post_meta( $post->ID, '_prijava_mobitel', true );
    $docs                = get_post_meta( $post->ID, '_prijava_docs', true );
    
    echo '<p><strong>Natječaj ID:</strong> ' . esc_html( $natjecaj_id ) . '</p>';
    echo '<p><strong>Ime i prezime:</strong> ' . esc_html( $ime_prezime ) . '</p>';
    echo '<p><strong>OIB:</strong> ' . esc_html( $oib ) . '</p>';
    echo '<p><strong>Broj:</strong> ' . esc_html( $broj ) . '</p>';
    echo '<p><strong>Email:</strong> ' . esc_html( $email ) . '</p>';
    echo '<p><strong>Adresa:</strong> ' . esc_html( $adresa ) . '</p>';
    echo '<p><strong>Grad:</strong> ' . esc_html( $grad ) . '</p>';
    echo '<p><strong>Poštanski broj:</strong> ' . esc_html( $postanski ) . '</p>';
    echo '<p><strong>Broj mobitela:</strong> ' . esc_html( $mobitel ) . '</p>';

    if ( is_array( $docs ) && ! empty( $docs ) ) {
        echo '<p><strong>Dokumenti:</strong></p>';
        echo '<ul>';
        foreach ( $docs as $doc ) {
            echo '<li><a href="' . esc_url( $doc ) . '" target="_blank">' . basename( $doc ) . '</a></li>';
        }
        echo '</ul>';
    }
}

function my_login_failed( $username ) {
    $referrer = $_SERVER['HTTP_REFERER'];

    if ( ! empty( $referrer ) && ! strstr( $referrer, 'wp-login' ) && ! strstr( $referrer, 'wp-admin' ) ) {
        wp_redirect( add_query_arg( 'prijava', 'failed', $referrer ) );
        exit;
    }
}

add_action( 'wp_login_failed', 'my_login_failed' );

function handle_prijava_decision() {
    $prijava_id  = isset($_POST['prijava_id']) ? intval($_POST['prijava_id']) : 0;
    $email       = isset($_POST['prijava_email']) ? sanitize_email($_POST['prijava_email']) : '';
    $decision    = isset($_POST['decision']) ? sanitize_text_field($_POST['decision']) : '';
    $explanation = isset($_POST['explanation']) ? sanitize_textarea_field($_POST['explanation']) : '';

    if ( !$prijava_id || empty($email) || ($decision !== 'approve' && $decision !== 'reject') ) {
        wp_die("Nepotpuni podaci.");
    }

    $current_status = get_post_meta($prijava_id, '_prijava_status', true);
    if ($current_status === 'approved' || $current_status === 'rejected') {
        wp_die("Prijava je već obrađena.");
    }
    
    $natjecaj_id = get_post_meta($prijava_id, '_natjecaj_id', true);
    $max_prijava = intval(get_post_meta($natjecaj_id, '_max_prijava', true));

    $odobrene_prijave = new WP_Query(array(
        'post_type' => 'prijave',
        'posts_per_page' => -1,
        'meta_query' => array(
            array(
                'key' => '_prijava_status',
                'value' => 'approved',
                'compare' => '='
            ),
            array(
                'key' => '_natjecaj_id',
                'value' => $natjecaj_id,
                'compare' => '='
            )
        ),
    ));
    
    $current_approved = $odobrene_prijave->found_posts;
    wp_reset_postdata();

    if ($decision === 'approve' && $current_approved >= $max_prijava) {
        wp_die("Dostignut je maksimalan broj prijava.");
    }
    
    if ( $decision === 'approve' ) {
        $subject = "Vaša prijava je odobrena";
        $message = "Poštovani,\n\nČestitamo! Vaša prijava je odobrena.\nObrazloženje: " . $explanation . "\n\nS poštovanjem,\nRazvojna agencija";
        update_post_meta( $prijava_id, '_prijava_status', 'approved' );
    } else {
        $subject = "Vaša prijava je odbijena";
        $message = "Poštovani,\n\nNažalost, vaša prijava nije odobrena.\nObrazloženje: " . $explanation . "\n\nS poštovanjem,\nRazvojna agencija";
        update_post_meta( $prijava_id, '_prijava_status', 'rejected' );
    }
    
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: Vaša Tvrtka <>',
    );
    
    $sent = wp_mail( $email, $subject, $message, $headers );

    if ( !$sent ) {
        wp_die("Email nije poslan. Provjerite SMTP postavke.");
    }
    
    wp_redirect( add_query_arg( 'status', 'success', $_SERVER['HTTP_REFERER'] ) );
    exit;
}

add_action( 'admin_post_handle_prijava_decision', 'handle_prijava_decision' );

function register_cpt_dokumenti() {
    $labels = array(
        'name'               => 'Dokumenti',
        'singular_name'      => 'Dokument',
        'menu_name'          => 'Dokumenti',
        'name_admin_bar'     => 'Dokument',
        'add_new'            => 'Dodaj novi',
        'add_new_item'       => 'Dodaj novi dokument',
        'new_item'           => 'Novi dokument',
        'edit_item'          => 'Uredi dokument',
        'view_item'          => 'Pogledaj dokument',
        'all_items'          => 'Svi dokumenti',
        'search_items'       => 'Pretraži dokumente',
        'not_found'          => 'Nema dokumenata',
        'not_found_in_trash' => 'Nema dokumenata u smeću'
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'menu_icon'          => 'dashicons-media-document',
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'capability_type'    => 'post',
        'rewrite'            => array( 'slug' => 'dokumenti' ),
        'has_archive'        => true,
    );

    register_post_type( 'dokument', $args );
}

add_action( 'init', 'register_cpt_dokumenti' );

function add_dokumenti_metabox() {
    add_meta_box(
        'dokumenti_upload',
        'Upload Dokumenta',
        'callback_dokumenti_metabox',
        'dokument',
        'normal',
        'high'
    );
}

add_action('add_meta_boxes', 'add_dokumenti_metabox');

function callback_dokumenti_metabox($post) {
    wp_nonce_field('save_dokumenti', 'dokumenti_nonce');
    $document_url = get_post_meta($post->ID, '_document_file', true);
    ?>
    <p>
        <label for="document_file">Upload PDF dokumenta:</label>
        <input type="file" id="document_file" name="document_file" accept="application/pdf">
    </p>

    <?php if ($document_url) : ?>
        <p>Trenutni dokument: <a href="<?php echo esc_url($document_url); ?>" target="_blank">Pogledaj dokument</a></p>
        <input type="checkbox" name="delete_document" value="1"> Obriši dokument
    <?php endif; ?>
    <?php
}

function save_dokumenti_metabox($post_id) {
    if (!isset($_POST['dokumenti_nonce']) || !wp_verify_nonce($_POST['dokumenti_nonce'], 'save_dokumenti')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    if (!empty($_FILES['document_file']['name'])) {
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        
        $old_document = get_post_meta($post_id, '_document_file', true);
        if (!empty($old_document)) {
            $old_document_path = str_replace(site_url('/'), ABSPATH, $old_document);
            if (file_exists($old_document_path)) {
                unlink($old_document_path);
            }
        }

        $uploaded = wp_handle_upload($_FILES['document_file'], array('test_form' => false));
        if (!isset($uploaded['error'])) {
            update_post_meta($post_id, '_document_file', esc_url_raw($uploaded['url']));
        }
    }
    
    if (isset($_POST['delete_document'])) {
        delete_post_meta($post_id, '_document_file');
    }
}

add_action('save_post_dokument', 'save_dokumenti_metabox'); 