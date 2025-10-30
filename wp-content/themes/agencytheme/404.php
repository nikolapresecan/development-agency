<?php get_header(); ?>

<main>
    <div class="content" style="text-align: center; padding: 50px;">
        <h1><?php _e('Stranica nije pronađena', 'dev-agencija'); ?></h1>
        <p><?php _e('Izgleda da stranica koju tražite ne postoji.', 'dev-agencija'); ?></p>
        <p><a href="<?php echo home_url(); ?>" style="color: #00796b; font-weight: bold;"><?php _e('Vratite se na početnu stranicu', 'dev-agencija'); ?></a></p>
    </div>
</main>

<?php get_footer(); ?>