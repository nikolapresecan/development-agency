<?php

/*
Template Name: Dokumenti Page
*/

get_header(); ?>

<div class="container my-5">
    <h1 class="text-center mb-4">Dokumenti</h1>

    <?php
    $args = array(
        'post_type'      => 'dokument',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC'
    );
    
    $query = new WP_Query($args);

    if ($query->have_posts()) : ?>
        <?php while ($query->have_posts()) : $query->the_post();
            $dokument_id = get_the_ID();
            $file_url = get_post_meta($dokument_id, '_document_file', true);
        ?>
            <div class="container">
                <h5 class="document-title">
                    <?php if ($file_url) : ?>
                        • <a href="<?php echo esc_url($file_url); ?>" style="text-decoration: none;color: black;"><?php the_title(); ?></a>
                    <?php else : ?>
                        • <?php the_title(); ?>
                    <?php endif; ?>
                </h5>
            </div>
        <?php endwhile; ?>
    <?php else : ?>
        <p class="text-center">Nema dostupnih dokumenata.</p>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>
</div>

<?php get_footer(); ?>
