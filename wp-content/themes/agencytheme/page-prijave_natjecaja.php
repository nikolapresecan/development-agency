<?php
/*
Template Name: Prijave natječaja Page
*/

if ( ! is_user_logged_in() || ! current_user_can( 'edit_others_posts' ) ) {
    wp_redirect( home_url() );
    exit;
}

$natjecaj_id = isset($_GET['natjecaj_id']) ? intval($_GET['natjecaj_id']) : 0;
if( !$natjecaj_id ) {
    echo '<div class="container my-5"><p>Nije specificiran natječaj.</p></div>';
    get_footer();
    exit;
}

$natjecaj = get_post($natjecaj_id);
if( !$natjecaj || $natjecaj->post_type !== 'natjecaji' ){
    echo '<div class="container my-5"><p>Natječaj ne postoji.</p></div>';
    get_footer();
    exit;
}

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
$disable_all = $current_approved >= $max_prijava; 
wp_reset_postdata();

get_header();

get_template_part( 'header', 'zaposlenici' );
?>

<div class="container my-5">
    <h1>Prijave za natječaj: <?php echo esc_html( $natjecaj->post_title ); ?></h1>
    
    <div class="natjecaj-details mb-4">
        <p><strong>Kreiran:</strong> <?php echo get_the_date( '', $natjecaj_id ); ?></p>
        <p><strong>Opis:</strong>  <?php echo esc_html( $natjecaj->post_content ); ?></p>
        <p><strong>Status:</strong> <?php echo esc_html( get_post_meta( $natjecaj_id, '_status', true ) ); ?></p>
        <p><strong>Maksimalno prijava:</strong> <?php echo esc_html( get_post_meta( $natjecaj_id, '_max_prijava', true ) ); ?></p>
        <?php 
        $datum = get_post_meta( $natjecaj_id, '_datum_zatvaranja', true );
        if( $datum ) {
            echo '<p><strong>Otvoren do:</strong> ' . date_i18n( get_option('date_format'), strtotime( $datum ) ) . '</p>';
        }
        $dok = get_post_meta( $natjecaj_id, '_potrebna_dokumentacija', true );
        if( $dok ) {
            echo '<p><strong>Potrebna dokumentacija:</strong> ' . esc_html( $dok ) . '</p>';
        }
        $pdf_files = get_post_meta( $natjecaj_id, '_natjecaj_pdf', true );
        if ( is_array( $pdf_files ) && ! empty( $pdf_files ) ) {
            echo '<p><strong>Dokumenti natječaja:</strong></p>';
            echo '<ul class="natjecaj-pdf-list">';
            foreach ( $pdf_files as $pdf ) {
                echo '<li><a href="' . esc_url( $pdf ) . '" target="_blank">' . basename( $pdf ) . '</a></li>';
            }
            echo '</ul>';
        }
        ?>
    </div>
    
    <?php
    $args = array(
       'post_type' => 'prijave',
       'posts_per_page' => -1,
       'meta_query' => array(
         array(
           'key' => '_natjecaj_id',
           'value' => $natjecaj_id,
           'compare' => '=',
         ),
       ),
    );
    $prijave_query = new WP_Query( $args );
    if( $prijave_query->have_posts() ):
    ?>
        <div class="table-responsive">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                    <th>Rbr</th>
                    <th>Ime i prezime</th>
                    <th>Email</th>
                    <th></th>
                    <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    while( $prijave_query->have_posts() ): $prijave_query->the_post();
                        $prijava_id = get_the_ID();
                        $ime = get_post_meta( $prijava_id, '_prijava_ime_prezime', true );
                        $email = get_post_meta( $prijava_id, '_prijava_email', true );
                    ?>
                    
                    <tr data-toggle="collapse" data-target="#prijavaDetails_<?php echo $prijava_id; ?>" class="accordion-toggle">
                        <td class="text-center"><?php echo $i; ?></td>
                        <td><?php echo esc_html( $ime ); ?></td>
                        <td><?php echo esc_html( $email ); ?></td>
                        <td class="text-center">
                            <?php
                            $prijava_status = get_post_meta($prijava_id, '_prijava_status', true);
                            $disabled = ($prijava_status === 'approved' || $prijava_status === 'rejected') ? 'disabled' : '';
                            ?>
                            
                            <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                                <input type="hidden" name="action" value="handle_prijava_decision">
                                <input type="hidden" name="prijava_id" value="<?php echo esc_attr($prijava_id); ?>">
                                <input type="hidden" name="prijava_email" value="<?php echo esc_attr($email); ?>">
                                <input type="hidden" name="decision" id="decision_<?php echo $prijava_id; ?>" value="">
                                <input type="hidden" name="explanation" id="explanation_<?php echo $prijava_id; ?>" value="">
                                <button type="submit" class="btn btn-success btn-sm" <?php echo $disabled; ?> onclick="return handleDecision(<?php echo $prijava_id; ?>, 'approve');">
                                    Odobri
                                </button>
                            </form>
                        </td>
                        <td class="text-center">
                            <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                                <input type="hidden" name="action" value="handle_prijava_decision">
                                <input type="hidden" name="prijava_id" value="<?php echo esc_attr($prijava_id); ?>">
                                <input type="hidden" name="prijava_email" value="<?php echo esc_attr($email); ?>">
                                <input type="hidden" name="decision" id="decision_<?php echo $prijava_id; ?>_reject" value="">
                                <input type="hidden" name="explanation" id="explanation_<?php echo $prijava_id; ?>_reject" value="">
                                <button type="submit" class="btn btn-warning btn-sm" <?php echo $disabled; ?> onclick="return handleDecision(<?php echo $prijava_id; ?>, 'reject');">
                                    Odbij
                                </button>
                            </form>
                        </td>
                        </tr>
                        <tr>
                        <td colspan="5" class="hiddenRow  text-left">
                            <div class="accordian-body collapse p-3" id="prijavaDetails_<?php echo $prijava_id; ?>">
                            <?php
                            echo '<p><strong>OIB:</strong> ' . esc_html( get_post_meta( $prijava_id, '_prijava_oib', true ) ) . '</p>';
                            echo '<p><strong>JMBAG:</strong> ' . esc_html( get_post_meta( $prijava_id, '_prijava_broj', true ) ) . '</p>';
                            echo '<p><strong>Adresa:</strong> ' . esc_html( get_post_meta( $prijava_id, '_prijava_adresa', true ) ) . '</p>';
                            echo '<p><strong>Grad:</strong> ' . esc_html( get_post_meta( $prijava_id, '_prijava_grad', true ) ) . '</p>';
                            echo '<p><strong>Poštanski broj:</strong> ' . esc_html( get_post_meta( $prijava_id, '_prijava_postanski', true ) ) . '</p>';
                            echo '<p><strong>Broj mobitela:</strong> ' . esc_html( get_post_meta( $prijava_id, '_prijava_mobitel', true ) ) . '</p>';
                            $docs = get_post_meta( $prijava_id, '_prijava_docs', true );
                            if ( is_array( $docs ) && ! empty( $docs ) ) {
                                echo '<p><strong>Dokumentacija:</strong></p>';
                                echo '<ul>';
                                foreach ( $docs as $doc ) {
                                    echo '<li><a href="' . esc_url( $doc ) . '" target="_blank">' . basename( $doc ) . '</a></li>';
                                }
                                echo '</ul>';
                            }
                            ?>
                            </div>
                        </td>
                    </tr>
                    <?php $i++; endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
      <p class="text-center">Nema prijava</p>
    <?php endif; wp_reset_postdata(); ?>
</div>

<script>
function handleDecision(prijavaId, decision) {
    var explanation = prompt("Unesite obrazloženje za " + (decision === 'approve' ? "odobrenje" : "odbijanje") + ":");
    
    if (explanation === null || explanation.trim() === "") {
        alert("Morate unijeti obrazloženje!");
        return false;
    }

    if (decision === 'approve') {
        document.getElementById('decision_' + prijavaId).value = decision;
        document.getElementById('explanation_' + prijavaId).value = explanation;
    } else {
        document.getElementById('decision_' + prijavaId + '_reject').value = decision;
        document.getElementById('explanation_' + prijavaId + '_reject').value = explanation;
    }

    return true;
}

</script>


<?php get_footer(); ?>

