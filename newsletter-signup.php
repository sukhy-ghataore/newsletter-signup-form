<?php
/**
 * Plugin Name:       Newsletter Signup
 * Description:       Embeds a simple Newsletter Signup Form
 * Version:           0.1.0
 * Author:            Sukhy
 * Text Domain:       newsletter-signup
 * Slug:              newsletter-signup
 *
 * @package CreateBlock
 */

// exit if accessed directly
if (!defined("ABSPATH")) {
    exit();
}

// include composer
if (file_exists(__DIR__ . "/vendor/autoload.php")) {
    require_once __DIR__ . "/vendor/autoload.php";
}

// register routes
$Api = new WP\Api\Routes();

// register block
function init_newsletter_signup_block()
{
    register_block_type(__DIR__ . "/build/newsletter-signup");
}
add_action("init", "init_newsletter_signup_block");
