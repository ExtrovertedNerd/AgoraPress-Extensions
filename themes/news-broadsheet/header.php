<?php

/**
 * Theme header — News: Broadsheet.
 *
 * @package News_Broadsheet
 */

declare(strict_types=1);

$siteName = function_exists('news_broadsheet_site_name') ? news_broadsheet_site_name() : 'News: Broadsheet';
$home = function_exists('news_broadsheet_home_url') ? news_broadsheet_home_url('/') : '/';
$sheetBody = function_exists('news_broadsheet_body_class')
    ? news_broadsheet_body_class()
    : 'news-broadsheet-theme news-broadsheet-mode-system';
$bodyClass = function_exists('ap_get_body_class')
    ? implode(' ', ap_get_body_class($sheetBody))
    : $sheetBody;
$colorMode = function_exists('news_broadsheet_get_color_mode')
    ? news_broadsheet_get_color_mode()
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
    return function_exists('news_broadsheet_esc')
        ? news_broadsheet_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escAttr = static function (string $text): string {
    return function_exists('news_broadsheet_esc_attr')
        ? news_broadsheet_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('news_broadsheet_esc_url')
        ? news_broadsheet_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$boot = function_exists('news_broadsheet_color_mode_boot_script')
    ? news_broadsheet_color_mode_boot_script()
    : '';
$themeColor = $colorMode === 'dark' ? '#141210' : '#f4f0e6';
$mast = function_exists('news_broadsheet_masthead')
    ? news_broadsheet_masthead()
    : ['kicker' => 'The edition', 'dek' => ''];
$editionDate = function_exists('news_broadsheet_edition_date')
    ? news_broadsheet_edition_date()
    : '';
$fullWidth = function_exists('news_broadsheet_is_full_width') && news_broadsheet_is_full_width();

?><!DOCTYPE html>
<html lang="<?php echo $escAttr($htmlLang); ?>" dir="<?php echo $escAttr($textDir); ?>" data-theme-pref="<?php echo $escAttr($colorMode); ?>"<?php echo ($colorMode === 'light' || $colorMode === 'dark') ? ' data-theme="' . $escAttr($colorMode) . '"' : ''; ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="<?php echo $escAttr($colorMode === 'system' ? 'light dark' : $colorMode); ?>">
    <meta name="theme-color" content="#141210" media="(prefers-color-scheme: dark)">
    <meta name="theme-color" content="#f4f0e6" media="(prefers-color-scheme: light)">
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
<header class="sheet-header site-header" role="banner">
    <div class="sheet-utility">
        <p class="sheet-utility__date"><?php echo $esc($editionDate); ?></p>
        <div class="sheet-utility__tools">
            <button type="button" class="sheet-nav-toggle" data-sheet-nav-toggle aria-expanded="false" aria-controls="sheet-header-panel">
                <span class="sheet-nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="sheet-nav-toggle__label">Sections</span>
            </button>
            <form class="sheet-search" role="search" method="get" action="<?php echo $escUrl($home); ?>">
                <label class="screen-reader-text" for="sheet-search-field">Search the edition</label>
                <input type="search" id="sheet-search-field" name="s" placeholder="Search">
                <button type="submit">Search</button>
            </form>
            <?php
            if (function_exists('news_broadsheet_the_color_mode_toggle')) {
                news_broadsheet_the_color_mode_toggle();
            }
            if (function_exists('news_broadsheet_the_account_indicator')) {
                news_broadsheet_the_account_indicator();
            }
            ?>
        </div>
    </div>
    <div class="sheet-masthead" id="sheet-masthead">
        <?php if (($mast['kicker'] ?? '') !== '') : ?>
            <p class="sheet-kicker"><?php echo $esc((string) $mast['kicker']); ?></p>
        <?php endif; ?>
        <a class="sheet-masthead__name" href="<?php echo $escUrl($home); ?>" rel="home"><?php echo $esc($siteName); ?></a>
        <?php if (($mast['dek'] ?? '') !== '') : ?>
            <p class="sheet-masthead__dek"><?php echo $esc((string) $mast['dek']); ?></p>
        <?php endif; ?>
    </div>
    <div class="sheet-header__panel" id="sheet-header-panel">
        <?php
        if (function_exists('ap_nav_menu')) {
            ap_nav_menu([
                'theme_location' => 'primary',
                'container' => 'nav',
                'container_class' => 'ap-nav ap-nav--primary',
                'container_id' => 'sheet-primary-nav',
                'menu_class' => 'ap-menu',
                'echo' => true,
                'fallback_cb' => static function (array $args, $db = null): string {
                    if (class_exists('AP_Nav_Menu', false)) {
                        return AP_Nav_Menu::fallbackPrimary($args, $db instanceof AP_DB ? $db : null);
                    }

                    return '';
                },
            ]);
        }
        ?>
    </div>
</header>
<main class="site-main" id="main" tabindex="-1" role="main">
<div class="site-content<?php echo $fullWidth ? '' : ' site-content--has-sidebar'; ?>">
<div class="content-area">
