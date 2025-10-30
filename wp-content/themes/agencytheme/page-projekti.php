<?php
/*
Template Name: Projekti Page
*/

get_header(); 
?>

<style>
    .hero-section {
        color: black;
        text-align: center;
        padding: 20px 20px;
    }
    .project-card {
        transition: transform 0.3s ease-in-out;
    }
    .project-card:hover {
        transform: scale(1.05);
    }
</style>

<div class="hero-section">
    <h1>Naši Projekti</h1>
    <p>Istražite inovativne projekte koji mijenjaju svijet.</p>
</div>

<div class="container my-5">
        <div class="row">
            <div class="col-md-4">
                <div class="card project-card shadow-lg">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/slika3.jpg" class="card-img-top" alt="Pametna Polja">
                    <div class="card-body">
                        <h5 class="card-title">Pametna Polja</h5>
                        <p class="card-text">Primjena IoT senzora za analizu tla i optimizaciju uzgoja.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card project-card shadow-lg">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/slika4.jpg" class="card-img-top" alt="Održiva Poljoprivreda">
                    <div class="card-body">
                        <h5 class="card-title">Održiva Poljoprivreda</h5>
                        <p class="card-text">Upotreba ekoloških metoda za povećanje kvalitete i smanjenje otpada.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card project-card shadow-lg">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/slika5.jpg" class="card-img-top" alt="Digitalne Farme">
                    <div class="card-body">
                        <h5 class="card-title">Digitalne Farme</h5>
                        <p class="card-text">Korištenje AI analitike i automatizacije u modernoj poljoprivredi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="text-center my-5">
    <a href="<?php echo site_url('/kontakt'); ?>" class="btn btn-warning btn-lg">Saznajte više</a>
</div>

<?php get_footer(); ?>
