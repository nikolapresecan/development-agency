<?php
/**
 * Plugin Name: Email Sender
 * Description: Plugin za slanje e-mailova putem SMTP-a
 * Version: 1.0
 * Author: Nikola Presečan
 */

if (!defined('ABSPATH')) {
    exit; 
}

function my_plugin_check_dependencies() {
    include_once ABSPATH . 'wp-admin/includes/plugin.php';

    if (!is_plugin_active('wp-mail-smtp/wp_mail_smtp.php')) {
        deactivate_plugins(plugin_basename(__FILE__));
        wp_die('WP Mail SMTP plugin mora biti aktiviran prije aktivacije ovog plugina.');
    }
}
register_activation_hook(__FILE__, 'my_plugin_check_dependencies');

function my_send_email() {
    $to = "email"; 
    $subject = "Testni Email iz WordPressa";
    $message = "<p>Ovo je testni email poslan iz mog WordPress plugina.</p>";

    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: Name <email>'
    );
    
    include_once( ABSPATH . 'wp-admin/includes/plugin.php' );

    if (is_plugin_active('wp-mail-smtp/wp_mail_smtp.php')) {
        $test_email = wp_mail($to, $subject, $message, $headers);

        if ($test_email) {
            return "<p style='color: green;'>Email uspješno poslan putem SMTP-a!</p>";
        } else {
            return "<p style='color: red;'>Email NIJE poslan! Provjeri WP Mail SMTP postavke.</p>";
        }
    } else {
        return "<p style='color: orange;'>WP Mail SMTP nije aktivan! Aktiviraj ga u pluginima.</p>";
    }
}

function my_email_plugin_menu() {
    add_menu_page(
        'Email Sender Plugin',
        'Email Sender',
        'manage_options',
        'my-email-plugin',
        'my_email_plugin_page',
        'dashicons-email',
        110
    );
}

function my_email_plugin_page() {
    echo '<div class="wrap">';
    echo '<h1>Email Sender Plugin</h1>';

    echo '<p>Klikni gumb ispod da testiraš slanje e-maila putem SMTP-a.</p>';
    
    echo '<form method="post">';
    echo '<input type="submit" name="send_test_email" value="Pošalji Email" class="button-primary">';
    echo '</form>';

    if (isset($_POST['send_test_email'])) {
        echo my_send_email();
    }

    echo '</div>';
}

add_action('admin_menu', 'my_email_plugin_menu');