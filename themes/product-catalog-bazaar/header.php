<?php

/**
 * Theme header — Product Catalog: Bazaar.
 *
 * @package Product_Catalog_Bazaar
 */

declare(strict_types=1);

$siteName = function_exists('product_catalog_bazaar_site_name')
    ? product_catalog_bazaar_site_name()
    : 'Product Catalog: Bazaar';
$home = function_exists('product_catalog_bazaar_home_url') ? product_catalog_bazaar_home_url('/') : '/';
$cart = function_exists('product_catalog_bazaar_cart_url') ? product_catalog_bazaar_cart_url() : $home . 'cart/';
$checkout = function_exists('product_catalog_bazaar_checkout_url')
    ? product_catalog_bazaar_checkout_url()
    : $home . 'checkout/';
$bazaarBody = function_exists('product_catalog_bazaar_body_class')
    ? product_catalog_bazaar_body_class()
    : 'product-catalog-bazaar-theme product-catalog-bazaar-mode-system';
$bodyClass = function_exists('ap_get_body_class')
    ? implode(' ', ap_get_body_class($bazaarBody))
    : $bazaarBody;
$colorMode = function_exists('product_catalog_bazaar_get_color_mode')
    ? product_catalog_bazaar_get_color_mode()
    : 'system';
$feedRss = function_exists('ap_get_feed_link') ? ap_get_feed_link('rss2') : '';
$htmlLang = function_exists('ap_get_bloginfo') ? ap_get_bloginfo('language') : 'en';
if ($htmlLang === '') {
    $htmlLang = function_exists('ap_get_html_lang') ? ap_get_html_lang() : 'en';
}
$textDir = function_exists('ap_get_text_direction') ? ap_get_text_direction() : 'ltr';
if ($textDir !== 'rtl') {
    $textDir = 'ltr';
}
$esc = static function (string $text): string {
    return function_exists('product_catalog_bazaar_esc')
        ? product_catalog_bazaar_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escAttr = static function (string $text): string {
    return function_exists('product_catalog_bazaar_esc_attr')
        ? product_catalog_bazaar_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('product_catalog_bazaar_esc_url')
        ? product_catalog_bazaar_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$boot = function_exists('product_catalog_bazaar_color_mode_boot_script')
    ? product_catalog_bazaar_color_mode_boot_script()
    : '';
$themeColor = $colorMode === 'dark' ? '#121417' : '#e6e8eb';

?><!DOCTYPE html>
<html lang="<?php echo $escAttr($htmlLang); ?>" dir="<?php echo $escAttr($textDir); ?>" data-theme-pref="<?php echo $escAttr($colorMode); ?>"<?php echo ($colorMode === 'light' || $colorMode === 'dark') ? ' data-theme="' . $escAttr($colorMode) . '"' : ''; ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="<?php echo $escAttr($colorMode === 'system' ? 'light dark' : $colorMode); ?>">
    <meta name="theme-color" content="#121417" media="(prefers-color-scheme: dark)">
    <meta name="theme-color" content="#e6e8eb" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="<?php echo $escAttr($themeColor); ?>">
    <title><?php echo $esc($siteName); ?></title>
<?php if ($boot !== '') : ?>
    <script><?php echo $boot; ?></script>
<?php endif; ?>
<?php if ($feedRss !== '') : ?>
    <link rel="alternate" type="application/rss+xml" title="<?php echo $escAttr($siteName . ' RSS'); ?>" href="<?php echo $escUrl($feedRss); ?>">
<?php endif; ?>
<?php
if (function_exists('ap_head')) {
    ap_head();
}
?>
</head>
<body class="<?php echo $escAttr($bodyClass); ?>">
<a class="skip-link" href="#main">Skip to content</a>
<header class="bazaar-header site-header" role="banner">
    <div class="bazaar-header__inner">
        <a class="bazaar-brand" href="<?php echo $escUrl($home); ?>" rel="home"><?php echo $esc($siteName); ?></a>
        <div class="bazaar-drawer" id="bazaar-drawer">
            <nav class="bazaar-nav" id="bazaar-primary-nav" aria-label="Primary">
                <ul class="bazaar-nav__list">
                    <li><a href="<?php echo $escUrl($home); ?>">Shop</a></li>
                </ul>
            </nav>
            <?php
            if (function_exists('ap_nav_menu')) {
                ap_nav_menu([
                    'theme_location' => 'primary',
                    'container' => 'nav',
                    'container_class' => 'ap-nav ap-nav--primary',
                    'menu_class' => 'ap-menu',
                    'echo' => true,
                    'page_limit' => 0,
                    'fallback_cb' => static function (): string {
                        return '';
                    },
                ]);
            }
            ?>
        </div>
        <?php
        if (function_exists('product_catalog_bazaar_the_search')) {
            product_catalog_bazaar_the_search();
        }
        ?>
        <div class="bazaar-header__tools">
            <?php
            if (function_exists('product_catalog_bazaar_the_account_indicator')) {
                product_catalog_bazaar_the_account_indicator();
            }
            ?>
            <a class="bazaar-cart" href="<?php echo $escUrl($cart); ?>">Cart</a>
            <a class="bazaar-checkout" href="<?php echo $escUrl($checkout); ?>">Checkout</a>
            <?php
            if (function_exists('product_catalog_bazaar_the_color_mode_toggle')) {
                product_catalog_bazaar_the_color_mode_toggle();
            }
            ?>
            <button type="button" class="bazaar-nav-toggle" data-bazaar-nav-toggle aria-expanded="false" aria-controls="bazaar-drawer">
                <span class="bazaar-nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="bazaar-nav-toggle__label">Menu</span>
            </button>
        </div>
    </div>
</header>
<main class="site-main bazaar-main" id="main" tabindex="-1" role="main">
