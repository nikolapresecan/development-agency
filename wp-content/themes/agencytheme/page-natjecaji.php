<?php
/*
Template Name: Natječaji Page
*/

get_header(); 
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Aktivni Natječaji</h1>

    <form method="get" class="mb-2">
        <div class="d-flex justify-content-end">
            <div class="input-group" style="width: 300px;">
                <input type="text" name="search_natjecaji" class="form-control" placeholder="Pretraži natječaje" value="<?php echo isset($_GET['search_natjecaji']) ? esc_attr($_GET['search_natjecaji']) : ''; ?>">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-warning">Pretraži</button>
                </div>
            </div>
        </div>
    </form>

    <?php
    $search_query = isset($_GET['search_natjecaji']) ? sanitize_text_field($_GET['search_natjecaji']) : '';

    $args = array(
        'post_type'  => 'natjecaji',
        'meta_query' => array(
            array(
                'key'     => '_status',
                'value'   => 'aktivan',
                'compare' => '=',
            ),
        ),
    );

    if (!empty($search_query)) {
        $args['s'] = $search_query;
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            ?>
            <div class="natjecaj mb-3 p-3 border rounded shadow-sm">
                <h2><?php the_title(); ?></h2>
                <div class="kratki-opis">
                    <?php the_excerpt(); ?>
                </div>
                <p><small>Kreiran: <?php echo get_the_date(); ?></small></p>
                <a href="<?php the_permalink(); ?>" class="btn btn-warning">Detalji</a>
            </div>
            <?php
        endwhile;
        wp_reset_postdata();
    else:
        echo '<p class="text-center">Nema rezultata za pretragu.</p>';
    endif;
    ?>
</div>

<?php get_footer(); ?>
