<?php get_header(); ?>

<main class="cards-container my-5">
    <div class="row g-4">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <img src="<?php echo get_the_post_thumbnail_url(); ?>" class="card-img-top">
                    <div class="card-body">
                        <h4 class="card-title"><?php the_title(); ?></h5>
                        <p class="card-text"><?php the_excerpt(); ?></p>
                        <a href="<?php the_permalink(); ?>" class="btn btn-warning">Pročitaj više</a>
                    </div>
                </div>
            </div>
        <?php endwhile; endif; ?>
    </div>
</main>

<?php get_footer(); ?>