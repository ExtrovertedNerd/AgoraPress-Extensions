<?php

/**
 * Theme header — Knowledge Base: Codex.
 *
 * @package Knowledge_Base_Codex
 */

declare(strict_types=1);

$siteName = function_exists('knowledge_base_codex_site_name')
    ? knowledge_base_codex_site_name()
    : 'Knowledge Base: Codex';
$home = function_exists('knowledge_base_codex_home_url') ? knowledge_base_codex_home_url('/') : '/';
$codexBody = function_exists('knowledge_base_codex_body_class')
    ? knowledge_base_codex_body_class()
    : 'knowledge-base-codex-theme knowledge-base-codex-mode-system';
$bodyClass = function_exists('ap_get_body_class')
    ? implode(' ', ap_get_body_class($codexBody))
    : $codexBody;
$colorMode = function_exists('knowledge_base_codex_get_color_mode')
    ? knowledge_base_codex_get_color_mode()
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
    return function_exists('knowledge_base_codex_esc')
        ? knowledge_base_codex_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escAttr = static function (string $text): string {
    return function_exists('knowledge_base_codex_esc_attr')
        ? knowledge_base_codex_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('knowledge_base_codex_esc_url')
        ? knowledge_base_codex_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$boot = function_exists('knowledge_base_codex_color_mode_boot_script')
    ? knowledge_base_codex_color_mode_boot_script()
    : '';
$themeColor = $colorMode === 'dark' ? '#0c1214' : '#f4f6f5';

?><!DOCTYPE html>
<html lang="<?php echo $escAttr($htmlLang); ?>" dir="<?php echo $escAttr($textDir); ?>" data-theme-pref="<?php echo $escAttr($colorMode); ?>"<?php echo ($colorMode === 'light' || $colorMode === 'dark') ? ' data-theme="' . $escAttr($colorMode) . '"' : ''; ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="<?php echo $escAttr($colorMode === 'system' ? 'light dark' : $colorMode); ?>">
    <meta name="theme-color" content="#0c1214" media="(prefers-color-scheme: dark)">
    <meta name="theme-color" content="#f4f6f5" media="(prefers-color-scheme: light)">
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
<header class="codex-header site-header" role="banner">
    <div class="codex-header__inner">
        <a class="codex-brand" href="<?php echo $escUrl($home); ?>" rel="home"><?php echo $esc($siteName); ?></a>
        <div class="codex-header__tools">
            <button type="button" class="codex-nav-toggle" data-codex-nav-toggle aria-expanded="false" aria-controls="codex-sidebar">
                <span class="codex-nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="codex-nav-toggle__label">Menu</span>
            </button>
            <?php
            if (function_exists('knowledge_base_codex_the_color_mode_toggle')) {
                knowledge_base_codex_the_color_mode_toggle();
            }
            ?>
        </div>
    </div>
</header>
<div class="codex-shell">
<aside class="codex-sidebar" id="codex-sidebar" aria-label="Contents">
    <p class="codex-sidebar__label">Contents</p>
    <?php
    if (function_exists('knowledge_base_codex_the_tree')) {
        knowledge_base_codex_the_tree();
    }
    if (function_exists('ap_nav_menu')) {
        ap_nav_menu([
            'theme_location' => 'primary',
            'container' => 'nav',
            'container_class' => 'ap-nav ap-nav--primary',
            'container_id' => 'codex-primary-nav',
            'menu_class' => 'ap-menu',
            'echo' => true,
            'page_limit' => 0,
            'fallback_cb' => static function (array $args, $db = null): string {
                $args['page_limit'] = 0;
                if (class_exists('AP_Nav_Menu', false)) {
                    return AP_Nav_Menu::fallbackPrimary($args, $db instanceof AP_DB ? $db : null);
                }

                return '';
            },
        ]);
    }
    if (function_exists('knowledge_base_codex_the_account_indicator')) {
        knowledge_base_codex_the_account_indicator();
    }
    if (function_exists('ap_is_active_sidebar') && ap_is_active_sidebar('sidebar-docs')) {
        echo '<div class="widget-area widget-area--docs">';
        if (function_exists('ap_dynamic_sidebar')) {
            ap_dynamic_sidebar('sidebar-docs');
        } elseif (class_exists('AP_Widgets', false)) {
            AP_Widgets::dynamicSidebar('sidebar-docs');
        }
        echo '</div>';
    }
    ?>
</aside>
<div class="codex-column">
<?php
if (function_exists('knowledge_base_codex_the_search')) {
    knowledge_base_codex_the_search();
}
?>
<main class="site-main codex-main" id="main" tabindex="-1" role="main">
