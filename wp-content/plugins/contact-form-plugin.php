<?php
/*
Plugin Name: Kontakt Forma
Plugin URI: http://localhost/contact-form-plugin
Description: Plugin za kontakt obrazac
Author: Nikola Presečan
Version: 1.0
*/

function hide_page_title() {
    if (is_page('kontakt')) { 
        echo "<style>
            article h1 { 
                display: none !important; 
                visibility: hidden; 
                height: 0; 
            }
        </style>";
    }    
}
add_action('wp_head', 'hide_page_title');

function contact_form_shortcode() {
    ob_start();
    ?>
    <div class="contact-container">
        <div class="contact-info">
            <h2>Kontakt Informacije</h2>
            <p><strong>Adresa:</strong> Ulica 123, 33405 Dinjevac</p>
            <p><strong>Telefon:</strong> +385 1 234 5678</p>
            <p><strong>Email:</strong> info@razvojnaagencija.com</p>

            <br>

            <div class="contact-map">
                <iframe 
                    width="100%" 
                    height="300" 
                    style="border:0;" 
                    loading="lazy" 
                    allowfullscreen 
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://maps.google.com/maps?q=45.946182274071255,17.18637193156585&t=&z=15&ie=UTF8&iwloc=&output=embed">
                </iframe>
            </div>
        </div>
        
        <form id="contact-form" method="POST" action="">
            <h2>Kontakt Obrazac</h2>
            <label for="first_name">Ime:</label>
            <input type="text" id="first_name" name="first_name" required>

            <label for="last_name">Prezime:</label>
            <input type="text" id="last_name" name="last_name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Poruka:</label>
            <textarea id="message" name="message" required></textarea>

            <button type="submit" name="submit_contact_form">Pošalji</button>
        </form>
    </div>
    <?php
    if (isset($_POST['submit_contact_form'])) {
        contact_form_handle_submission();
    }
    return ob_get_clean();
}

add_shortcode('contact_form', 'contact_form_shortcode');

function contact_form_handle_submission() {
    if (isset($_POST['first_name']) && isset($_POST['last_name']) && isset($_POST['email']) && isset($_POST['message'])) {
        $first_name = sanitize_text_field($_POST['first_name']);
        $last_name = sanitize_text_field($_POST['last_name']);
        $email = sanitize_email($_POST['email']);
        $message_content = sanitize_textarea_field($_POST['message']);
        
        $to = ""; 
        
        $subject = "Nova poruka sa kontakt forme";
        
        $message = "$message_content\n";
        
        $headers = array(
            'Content-Type: text/plain; charset=UTF-8',
            'From: ' . $first_name . ' ' . $last_name . ' <' . $email . '>',
            'Reply-To: ' . $first_name . ' ' . $last_name . ' <' . $email . '>'
        );
        
        $sent = wp_mail($to, $subject, $message, $headers);
        
        if ($sent) {
            echo '<p style="color: green;">Vaša poruka je uspješno poslana!</p>';
        } else {
            echo '<p style="color: red;">Greška: Poruka nije poslana. Provjerite postavke e-mail servera.</p>';
        }
    }
}

function contact_form_styles() {
    echo "
    <style>
        .contact-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            max-width: 1500px; 
            margin: 40px auto;
            gap: 60px; 
        }

        .contact-info {
            flex: 1;
            padding: 20px;
            font-size: 18px;
            color: #333;
        }

        .contact-info h2 {
            margin-bottom: 15px;
            font-size: 22px;
            color: #222;
        }

        .contact-info p {
            margin: 10px 0;
            font-size: 18px;
            line-height: 1.5;
        }

        .contact-map {
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden;
        }

        #contact-form {
            flex: 1.3;
            padding: 20px;
        }

        #contact-form label {
            display: block;
            font-size: 16px;
            font-weight: bold;
            margin: 12px 0 6px;
        }

        #contact-form input, 
        #contact-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #bbb;
            font-size: 16px;
        }

        #contact-form textarea {
            min-height: 150px;
        }

        #contact-form button {
            background-color: #d4af37;
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }

        #contact-form button:hover {
            background-color: #b78a2e;
        }

        @media (max-width: 900px) {
            .contact-container {
                flex-direction: column;
                gap: 30px;
            }

            .contact-info, #contact-form {
                width: 100%;
            }
        }
    </style>
    ";
}
add_action('wp_head', 'contact_form_styles');
