<?php
/**
 * 404 Template - Redirects or links back to Dawn Bridge® NURA-FIX Landing Page
 *
 * @package Nurafix
 */

if (!defined('ABSPATH')) {
    exit;
}

wp_safe_redirect(home_url('/'));
exit;
