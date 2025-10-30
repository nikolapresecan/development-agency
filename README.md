# Development Agency — WordPress Theme & Plugins

This project represents a custom **WordPress-based web system for a local development agency**, featuring publication of news, tenders, projects, and public documents.  
It allows citizens to browse active tenders, submit applications with attached documents, and enables administrators to manage tenders, client submissions, and automate tasks through cron jobs and email notifications.

---

## Included

### Theme
- `wp-content/themes/agencytheme` — custom-designed, responsive WordPress theme built for organizational presentation, service overview, and contact pages.

### Plugins
- `akismet/` — spam protection (3rd-party, GPL)  
- `wp-crontrol/` — cron job management (3rd-party, GPL)  
- `wp-mail-smtp/` — mail configuration and sending (3rd-party, GPL)  
- `contact-form-plugin.php` — handles contact form submissions  
- `cronjob-status-plugin.php` — monitors scheduled background tasks  
- `email-send-plugin.php` — handles automated email sending for notifications and form responses  

---

## Requirements
- WordPress 6.x  
- PHP 8.x  
- MySQL 8.x  

---

## Local Setup
1. Install WordPress locally or on a web server.  
2. Copy `wp-content/themes/agencytheme` and `wp-content/plugins/` from this repository.  
3. Activate the theme and plugins in **WP Admin → Appearance / Plugins**.  

---

## Secrets
No credentials are stored in this repository.  
SMTP or API keys must be defined on your server in `wp-config.php`