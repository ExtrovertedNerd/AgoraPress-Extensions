<?php

/**
 * Front page: lead story, rail, and category grids.
 *
 * @package News_Broadsheet
 */

declare(strict_types=1);

$edition = function_exists('news_broadsheet_front_edition')
    ? news_broadsheet_front_edition()
    : ['lead' => null, 'rail' => [], 'more' => []];
$sections = function_exists('news_broadsheet_section_grids')
    ? news_broadsheet_section_grids()
    : [];
$lead = $edition['lead'] ?? null;
$rail = is_array($edition['rail'] ?? null) ? $edition['rail'] : [];
$more = is_array($edition['more'] ?? null) ? $edition['more'] : [];
$showEditor = isset($GLOBALS['ap_query'])
    && $GLOBALS['ap_query'] instanceof AP_Query
    && !empty($GLOBALS['ap_query']->is_page);

?>
<div class="sheet-front">
    <div class="sheet-lead-grid">
        <div id="sheet-lead">
            <?php if ($lead instanceof AP_Post && function_exists('news_broadsheet_the_story_card')) : ?>
                <?php news_broadsheet_the_story_card($lead, 'lead'); ?>
            <?php else : ?>
                <article class="sheet-story sheet-story--lead sheet-story--empty">
                    <p class="sheet-kicker">Lead story</p>
                    <h1 class="sheet-story__title">The front page is ready for the first story.</h1>
                    <p class="sheet-story__dek">Publish a post and it leads the edition. This paper is for blogs, indie news, hobby publications, and content networks.</p>
                </article>
            <?php endif; ?>
        </div>
        <aside class="sheet-rail" id="sheet-rail" aria-label="Also in this edition">
            <p class="sheet-kicker">Also today</p>
            <?php if ($rail !== []) : ?>
                <?php foreach ($rail as $story) : ?>
                    <?php
                    if ($story instanceof AP_Post && function_exists('news_broadsheet_the_story_card')) {
                        news_broadsheet_the_story_card($story, 'rail');
                    }
                    ?>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="sheet-rail__empty">The next stories in the edition line up here, beside the lead.</p>
            <?php endif; ?>
        </aside>
    </div>

    <?php if ($showEditor && function_exists('ap_have_posts') && ap_have_posts()) : ?>
        <?php
        while (ap_have_posts()) {
            ap_the_post();
            $raw = function_exists('ap_get_the_content') ? trim(ap_get_the_content()) : '';
            if ($raw === '') {
                continue;
            }
            ?>
            <section class="sheet-editor" id="sheet-editor" aria-labelledby="sheet-editor-title">
                <p class="sheet-kicker">From the editor</p>
                <h2 id="sheet-editor-title"><?php
                if (function_exists('news_broadsheet_the_title')) {
                    news_broadsheet_the_title();
                }
                ?></h2>
                <div class="sheet-article__content">
                    <?php
                    if (function_exists('news_broadsheet_the_content')) {
                        news_broadsheet_the_content();
                    }
                    ?>
                </div>
            </section>
            <?php
        }
        ?>
    <?php endif; ?>

    <section class="sheet-sections" id="sheet-sections" aria-labelledby="sheet-sections-title">
        <header class="sheet-section__head">
            <p class="sheet-kicker">Sections</p>
            <h2 id="sheet-sections-title">In the paper</h2>
        </header>
        <?php if ($sections !== []) : ?>
            <?php foreach ($sections as $section) : ?>
                <section class="sheet-section">
                    <header class="sheet-section__head">
                        <h3>
                            <?php if (($section['url'] ?? '') !== '') : ?>
                                <a href="<?php echo news_broadsheet_esc_url((string) $section['url']); ?>"><?php echo news_broadsheet_esc((string) $section['name']); ?></a>
                            <?php else : ?>
                                <?php echo news_broadsheet_esc((string) $section['name']); ?>
                            <?php endif; ?>
                        </h3>
                        <?php if (($section['url'] ?? '') !== '') : ?>
                            <a class="sheet-section__more" href="<?php echo news_broadsheet_esc_url((string) $section['url']); ?>">All stories</a>
                        <?php endif; ?>
                    </header>
                    <div class="sheet-grid">
                        <?php foreach ($section['posts'] as $story) : ?>
                            <?php
                            if ($story instanceof AP_Post && function_exists('news_broadsheet_the_story_card')) {
                                news_broadsheet_the_story_card($story, 'card');
                            }
                            ?>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="sheet-sections__empty">Category grids appear here once posts are filed in sections.</p>
        <?php endif; ?>
    </section>

    <?php if ($more !== []) : ?>
        <section class="sheet-wire" id="sheet-wire" aria-labelledby="sheet-wire-title">
            <header class="sheet-section__head">
                <p class="sheet-kicker">The wire</p>
                <h2 id="sheet-wire-title">More from the edition</h2>
            </header>
            <div class="sheet-wire__list">
                <?php foreach ($more as $story) : ?>
                    <?php
                    if ($story instanceof AP_Post && function_exists('news_broadsheet_the_story_card')) {
                        news_broadsheet_the_story_card($story, 'wire');
                    }
                    ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
