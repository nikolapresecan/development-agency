<?php

/**
 * Plugin Name: CronJob - Status Natječaja
 * Description: Plugin koji automatski provjerava status natječaja i postavlja ih kao "neaktivan" kada istekne datum zatvaranja
 * Version: 1.0
 * Author: Nikola Presečan
 */

if (!defined('ABSPATH')) {
    exit; 
}

function update_expired_natjecaji_status() {
    $args = array(
        'post_type'      => 'natjecaji',
        'posts_per_page' => -1,
        'meta_query'     => array(
            array(
                'key'     => '_datum_zatvaranja',
                'compare' => 'EXISTS',
            ),
        ),
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $natjecaj_id = get_the_ID();
            $datum_zatvaranja = get_post_meta($natjecaj_id, '_datum_zatvaranja', true);
            $current_status = get_post_meta($natjecaj_id, '_status', true);

            if (!empty($datum_zatvaranja)) {
                $datum_zatvaranja_timestamp = strtotime($datum_zatvaranja . ' 23:59:59');
                $current_timestamp = time();
                
                if ($datum_zatvaranja_timestamp < $current_timestamp && $current_status === 'aktivan') {
                    update_post_meta($natjecaj_id, '_status', 'neaktivan');
                }
            }
        }
        wp_reset_postdata();
    } else {
        error_log("Nema natječaja za provjeru.");
    }
}

function schedule_natjecaji_cron_job() {
    if (!wp_next_scheduled('update_natjecaji_status_cron')) {
        wp_schedule_event(strtotime('tomorrow midnight'), 'daily', 'update_natjecaji_status_cron');
    }
}

add_action('update_natjecaji_status_cron', 'update_expired_natjecaji_status');

function activate_natjecaji_status_updater() {
    schedule_natjecaji_cron_job();
}

register_activation_hook(__FILE__, 'activate_natjecaji_status_updater');

function deactivate_natjecaji_status_updater() {
    wp_clear_scheduled_hook('update_natjecaji_status_cron');
}

register_deactivation_hook(__FILE__, 'deactivate_natjecaji_status_updater');

function check_natjecaji_cron_status() {
    if (current_user_can('manage_options')) {
        $timestamp = wp_next_scheduled('update_natjecaji_status_cron');
        echo '<div class="notice notice-info"><p>Cron job za ažuriranje natječaja: ' . ($timestamp ? date("Y-m-d H:i:s", $timestamp) : "Nije zakazan!") . '</p></div>';
    }
}

add_action('admin_notices', 'check_natjecaji_cron_status');