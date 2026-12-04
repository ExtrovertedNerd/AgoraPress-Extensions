<?php

/**
 * Theme header — Forum-First: Townsquare.
 *
 * @package Forum_First_Townsquare
 */

declare(strict_types=1);

$siteName = function_exists('forum_first_townsquare_site_name')
    ? forum_first_townsquare_site_name()
    : 'Forum-First: Townsquare';
$home = function_exists('forum_first_townsquare_home_url') ? forum_first_townsquare_home_url('/') : '/';
$forums = function_exists('forum_first_townsquare_forums_url') ? forum_first_townsquare_forums_url() : $home . 'forums/';
$townBody = function_exists('forum_first_townsquare_body_class')
    ? forum_first_townsquare_body_class()
    : 'forum-first-townsquare-theme forum-first-townsquare-mode-system';
$bodyClass = function_exists('ap_get_body_class')
    ? implode(' ', ap_get_body_class($townBody))
    : $townBody;
$colorMode = function_exists('forum_first_townsquare_get_color_mode')
    ? forum_first_townsquare_get_color_mode()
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
    return function_exists('forum_first_townsquare_esc')
        ? forum_first_townsquare_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escAttr = static function (string $text): string {
    return function_exists('forum_first_townsquare_esc_attr')
        ? forum_first_townsquare_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('forum_first_townsquare_esc_url')
        ? forum_first_townsquare_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$boot = function_exists('forum_first_townsquare_color_mode_boot_script')
    ? forum_first_townsquare_color_mode_boot_script()
    : '';
$themeColor = $colorMode === 'dark' ? '#10131c' : '#eef1f8';

?><!DOCTYPE html>
<html lang="<?php echo $escAttr($htmlLang); ?>" dir="<?php echo $escAttr($textDir); ?>" data-theme-pref="<?php echo $escAttr($colorMode); ?>"<?php echo ($colorMode === 'light' || $colorMode === 'dark') ? ' data-theme="' . $escAttr($colorMode) . '"' : ''; ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="<?php echo $escAttr($colorMode === 'system' ? 'light dark' : $colorMode); ?>">
    <meta name="theme-color" content="#10131c" media="(prefers-color-scheme: dark)">
    <meta name="theme-color" content="#eef1f8" media="(prefers-color-scheme: light)">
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
<header class="townsquare-header site-header" role="banner">
    <div class="townsquare-header__inner">
        <a class="townsquare-brand" href="<?php echo $escUrl($home); ?>" rel="home"><?php echo $esc($siteName); ?></a>
        <div class="townsquare-drawer" id="townsquare-drawer">
            <nav class="townsquare-nav" id="townsquare-primary-nav" aria-label="Primary">
                <ul class="townsquare-nav__list">
                    <li><a href="<?php echo $escUrl($home); ?>">Square</a></li>
                    <li><a href="<?php echo $escUrl($forums); ?>">Forums</a></li>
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
        if (function_exists('forum_first_townsquare_the_search')) {
            forum_first_townsquare_the_search();
        }
        ?>
        <div class="townsquare-header__tools">
            <?php
            if (function_exists('forum_first_townsquare_the_account_indicator')) {
                forum_first_townsquare_the_account_indicator();
            }
            if (function_exists('forum_first_townsquare_the_color_mode_toggle')) {
                forum_first_townsquare_the_color_mode_toggle();
            }
            ?>
            <button type="button" class="townsquare-nav-toggle" data-townsquare-nav-toggle aria-expanded="false" aria-controls="townsquare-drawer">
                <span class="townsquare-nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="townsquare-nav-toggle__label">Menu</span>
            </button>
        </div>
    </div>
</header>
<main class="site-main townsquare-main" id="main" tabindex="-1" role="main">
