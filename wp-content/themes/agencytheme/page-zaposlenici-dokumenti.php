<?php

/*
Template Name: Zaposlenici - Dokumenti Page
*/

if (!is_user_logged_in() || !current_user_can('edit_others_posts')) {
    wp_redirect(home_url());
    exit;
}

get_header();
get_template_part('header', 'zaposlenici');
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Dokumenti</h1>
    
    <button type="button" class="btn btn-white mb-3" data-toggle="modal" data-target="#addDokumentModal">Dodaj novi dokument</button>

    <div class="modal fade" id="addDokumentModal" tabindex="-1" role="dialog" aria-labelledby="addDokumentModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addDokumentModalLabel">Dodaj novi dokument</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Zatvori">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <?php wp_nonce_field('upload_dokument', 'upload_dokument_nonce'); ?>
                        <div class="form-group">
                            <label for="dokument_title">Naslov dokumenta:</label>
                            <input type="text" name="dokument_title" id="dokument_title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="dokument_file">Odaberi PDF:</label>
                            <input type="file" name="dokument_file" id="dokument_file" class="form-control" accept="application/pdf" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="submit_dokument" class="btn btn-success">Dodaj dokument</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Zatvori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php
    if (isset($_POST['submit_dokument']) && check_admin_referer('upload_dokument', 'upload_dokument_nonce')) {
        $title = sanitize_text_field($_POST['dokument_title']);

        if (!empty($_FILES['dokument_file']['name'])) {
            require_once(ABSPATH . 'wp-admin/includes/file.php');
            $uploaded = wp_handle_upload($_FILES['dokument_file'], ['test_form' => false]);

            if (!isset($uploaded['error'])) {
                $post_id = wp_insert_post([
                    'post_title'   => $title,
                    'post_status'  => 'publish',
                    'post_type'    => 'dokument'
                ]);

                if ($post_id) {
                    update_post_meta($post_id, '_document_file', esc_url_raw($uploaded['url']));
                }
                
            } else {
                echo '<div class="alert alert-danger">Greška pri uploadu: ' . esc_html($uploaded['error']) . '</div>';
            }
        }
        echo '<script>window.location.href="' . get_permalink() . '";</script>';
    }
    
    if (isset($_GET['delete_dokument'])) {
        $delete_id = intval($_GET['delete_dokument']);
        $file_url = get_post_meta($delete_id, '_document_file', true);

        if (!empty($file_url)) {
            $file_path = str_replace(site_url('/'), ABSPATH, $file_url);
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        wp_delete_post($delete_id, true);
        echo '<script>window.location.href="' . get_permalink() . '";</script>';
        exit;
    }
    
    $args = [
        'post_type'      => 'dokument',
        'posts_per_page' => -1
    ];
    $query = new WP_Query($args);

    if ($query->have_posts()) : ?>
        <div class="table-responsive">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Naslov</th>
                        <th>Dokument</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $counter = 1; 
                    while ($query->have_posts()) : $query->the_post();
                        $dokument_id = get_the_ID();
                        $file_url = get_post_meta($dokument_id, '_document_file', true);
                    ?>
                        <tr>
                            <td><?php echo $counter++; ?></td> 
                            <td><?php the_title(); ?></td>
                            <td>
                                <?php if ($file_url) : ?>
                                    <a href="<?php echo esc_url($file_url); ?>" target="_blank" class="btn btn-warning btn-sm">Pogledaj</a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo esc_url(add_query_arg('delete_dokument', $dokument_id)); ?>" 
                                class="btn btn-danger btn-sm" 
                                onclick="return confirm('Jeste li sigurni da želite obrisati ovaj dokument?');">
                                    Obriši
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else : ?>
        <p class="text-center">Nema dokumenata.</p>
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>
</div>

<?php get_footer(); 