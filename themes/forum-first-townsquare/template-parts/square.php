<?php

/**
 * The square: intro, board stats, forum cards, and latest discussions.
 *
 * @package Forum_First_Townsquare
 */

declare(strict_types=1);

$intro = function_exists('forum_first_townsquare_intro')
    ? forum_first_townsquare_intro()
    : [
        'kicker' => 'Townsquare',
        'title' => 'The square is open.',
        'dek' => 'A gathering place for clubs, hobby groups, and member communities, built around the forums.',
    ];
$forums = function_exists('forum_first_townsquare_forum_cards')
    ? forum_first_townsquare_forum_cards()
    : [];
$talks = function_exists('forum_first_townsquare_discussion_cards')
    ? forum_first_townsquare_discussion_cards()
    : [];
if ($forums !== [] || $talks !== []) {
    $named = function_exists('forum_first_townsquare_site_name')
        ? forum_first_townsquare_site_name()
        : '';
    if ($named !== '') {
        $intro['title'] = $named;
    }
}
$forumsUrl = function_exists('forum_first_townsquare_forums_url')
    ? forum_first_townsquare_forums_url()
    : '/forums/';
$esc = static function (string $text): string {
    return function_exists('forum_first_townsquare_esc')
        ? forum_first_townsquare_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('forum_first_townsquare_esc_url')
        ? forum_first_townsquare_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

?>
<header class="townsquare-intro" id="townsquare-intro">
    <p class="townsquare-kicker"><?php echo $esc((string) $intro['kicker']); ?></p>
    <h1 class="townsquare-intro__title"><?php echo $esc((string) $intro['title']); ?></h1>
    <?php if (($intro['dek'] ?? '') !== '') : ?>
        <p class="townsquare-dek"><?php echo $esc((string) $intro['dek']); ?></p>
    <?php endif; ?>
    <p class="townsquare-actions">
        <a class="townsquare-button" href="<?php echo $escUrl($forumsUrl); ?>">Browse the forums</a>
    </p>
    <?php
    if (function_exists('forum_first_townsquare_the_stats')) {
        forum_first_townsquare_the_stats();
    }
    ?>
</header>
<?php
if (function_exists('forum_first_townsquare_the_board')) {
    forum_first_townsquare_the_board();
}
if (function_exists('ap_is_active_sidebar') && ap_is_active_sidebar('sidebar-members')) {
    echo '<div class="widget-area widget-area--members">';
    if (function_exists('ap_dynamic_sidebar')) {
        ap_dynamic_sidebar('sidebar-members');
    } elseif (class_exists('AP_Widgets', false)) {
        AP_Widgets::dynamicSidebar('sidebar-members');
    }
    echo '</div>';
}
