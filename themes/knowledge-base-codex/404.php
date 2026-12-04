<?php

/**
 * 404 template. Also the generic response when a forum cannot be viewed.
 *
 * @package Knowledge_Base_Codex
 */

declare(strict_types=1);

AP_Theme::getHeader();

$home = function_exists('knowledge_base_codex_home_url') ? knowledge_base_codex_home_url('/') : '/';
$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$cannotView = $q instanceof AP_Query && !empty($q->get('ap_forum_cannot_view', false));
$cannotViewMessage = $q instanceof AP_Query
    ? (string) $q->get('ap_forum_cannot_view_message', '')
    : '';
if ($cannotView && $cannotViewMessage === '') {
    $cannotViewMessage = class_exists('AP_Forum_Front', false)
        ? AP_Forum_Front::CANNOT_VIEW_MESSAGE
        : 'You cannot view this.';
}
?>
<?php if ($cannotView) : ?>
<div class="codex-empty ap-forum-empty ap-forum-empty--cannot_view" role="status">
    <h1 class="codex-empty__title"><?php echo knowledge_base_codex_esc($cannotViewMessage); ?></h1>
    <p><a class="codex-button" href="<?php echo knowledge_base_codex_esc_url($home); ?>">Back to the docs</a></p>
</div>
<?php
AP_Theme::getFooter();
return;
endif;
?>
<div class="codex-empty" role="status">
    <p class="codex-kicker">404</p>
    <h1 class="codex-empty__title">That article is not in the codex.</h1>
    <p>Try the search field, or return to the contents.</p>
    <p><a href="<?php echo knowledge_base_codex_esc_url($home); ?>">Back to the docs</a></p>
</div>
<?php
AP_Theme::getFooter();
