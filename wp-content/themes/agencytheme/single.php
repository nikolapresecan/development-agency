<?php get_header(); ?>

<main>
    <div class="content">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article>
                <h1><?php the_title(); ?></h1>
                <p><small><?php the_date(); ?> | <?php the_author(); ?></small></p>
                <div><?php the_content(); ?></div>
            </article>

            
        <?php endwhile; else : ?>
            <p><?php _e('Post nije pronađen.', 'dev-agencija'); ?></p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>