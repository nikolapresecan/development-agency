<?php
/*
Template Name: Arhiva natječaja Page
*/

get_header(); ?>

<div class="container my-5">
    <h1 class="text-center mb-4">Arhiva Natječaja</h1>

    <form method="get" class="mb-2">
        <div class="d-flex justify-content-end">
            <div class="input-group" style="width: 300px;">
                <input type="text" name="search_arhiva" class="form-control" placeholder="Pretraži arhivu" value="<?php echo isset($_GET['search_arhiva']) ? esc_attr($_GET['search_arhiva']) : ''; ?>">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-warning">Pretraži</button>
                </div>
            </div>
        </div>
    </form>

    <?php
    $search_query = isset($_GET['search_arhiva']) ? sanitize_text_field($_GET['search_arhiva']) : '';

    $args = array(
        'post_type'  => 'natjecaji',
        'posts_per_page' => -1,
        'meta_query' => array(
            array(
                'key'     => '_status',
                'value'   => 'neaktivan',
                'compare' => '=',
            ),
        ),
        's' => $search_query 
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        ?>
        <div class="row">
            <?php while ($query->have_posts()) : $query->the_post(); 
                $natjecaj_id = get_the_ID();
                $datum_zatvaranja = get_post_meta($natjecaj_id, '_datum_zatvaranja', true);
                $potrebna_dokumentacija = get_post_meta($natjecaj_id, '_potrebna_dokumentacija', true);
                $pdf_files = get_post_meta($natjecaj_id, '_natjecaj_pdf', true);
            ?>
                <div class="col-12">
                    <div class="card w-100">
                        <div class="card-body">
                            <h3 class="card-title"><?php the_title(); ?></h3>
                            <h5><?php the_content(); ?></h5>
                            
                            <button class="btn btn-warning w-100" type="button" data-toggle="collapse" data-target="#details_<?php echo $natjecaj_id; ?>" aria-expanded="false">Više detalja</button>

                            <div class="collapse mt-3" id="details_<?php echo $natjecaj_id; ?>">
                                <p><strong>Datum završetka:</strong> <?php echo esc_html(date("d.m.Y.", strtotime($datum_zatvaranja))); ?></p>
                                <p><strong>Potrebna dokumentacija:</strong> <?php echo esc_html($potrebna_dokumentacija); ?></p>
                                
                                <?php if (is_array($pdf_files) && !empty($pdf_files)) : ?>
                                    <p><strong>Dokumenti:</strong></p>
                                    <ul>
                                        <?php foreach ($pdf_files as $pdf) : ?>
                                            <li><a href="<?php echo esc_url($pdf); ?>" target="_blank"><?php echo basename($pdf); ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="text-center">Nema arhiviranih natječaja.</p>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>
</div>

<?php get_footer(); ?>
