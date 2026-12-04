<?php

/**
 * Business landing: hero, optional page story, services, testimonials, journal, contact.
 *
 * @package Agency_Pillar
 */

declare(strict_types=1);

$hero = function_exists('agency_pillar_front_hero') ? agency_pillar_front_hero() : [];
$services = function_exists('agency_pillar_front_services') ? agency_pillar_front_services() : [];
$quotes = function_exists('agency_pillar_front_testimonials') ? agency_pillar_front_testimonials() : [];
$contact = function_exists('agency_pillar_front_contact') ? agency_pillar_front_contact() : [];
$esc = static function (string $text): string {
    return function_exists('agency_pillar_esc')
        ? agency_pillar_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('agency_pillar_esc_url')
        ? agency_pillar_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$showStory = $q instanceof AP_Query && !empty($q->is_page);
$showJournal = $q instanceof AP_Query && !empty($q->is_front_page);
$points = is_array($hero['points'] ?? null) ? $hero['points'] : [];
?>
<section class="pillar-hero" id="pillar-hero" aria-labelledby="pillar-hero-title">
    <div class="pillar-wrap pillar-hero__grid">
        <div class="pillar-hero__copy">
            <?php if (trim((string) ($hero['kicker'] ?? '')) !== '') : ?>
                <p class="pillar-kicker"><?php echo $esc((string) $hero['kicker']); ?></p>
            <?php endif; ?>
            <h1 class="pillar-hero__title" id="pillar-hero-title"><?php echo $esc((string) ($hero['title'] ?? '')); ?></h1>
            <?php if (trim((string) ($hero['lead'] ?? '')) !== '') : ?>
                <p class="pillar-hero__lead"><?php echo $esc((string) $hero['lead']); ?></p>
            <?php endif; ?>
            <div class="pillar-actions">
                <?php if (trim((string) ($hero['primary_label'] ?? '')) !== '' && trim((string) ($hero['primary_url'] ?? '')) !== '') : ?>
                    <a class="pillar-btn" href="<?php echo $escUrl((string) $hero['primary_url']); ?>"><?php echo $esc((string) $hero['primary_label']); ?></a>
                <?php endif; ?>
                <?php if (trim((string) ($hero['secondary_label'] ?? '')) !== '' && trim((string) ($hero['secondary_url'] ?? '')) !== '') : ?>
                    <a class="pillar-btn pillar-btn--ghost" href="<?php echo $escUrl((string) $hero['secondary_url']); ?>"><?php echo $esc((string) $hero['secondary_label']); ?></a>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($points !== []) : ?>
            <aside class="pillar-proof" aria-label="Who this homepage is for">
                <?php foreach ($points as $point) : ?>
                    <?php
                    if (!is_array($point)) {
                        continue;
                    }
                    $pointTitle = trim((string) ($point['title'] ?? ''));
                    if ($pointTitle === '') {
                        continue;
                    }
                    ?>
                    <div class="pillar-proof__item">
                        <h2><?php echo $esc($pointTitle); ?></h2>
                        <?php if (trim((string) ($point['body'] ?? '')) !== '') : ?>
                            <p><?php echo $esc((string) $point['body']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </aside>
        <?php endif; ?>
    </div>
</section>

<?php if ($showStory && function_exists('ap_have_posts') && ap_have_posts()) : ?>
    <?php
    while (ap_have_posts()) {
        ap_the_post();
        $raw = function_exists('ap_get_the_content') ? trim(ap_get_the_content()) : '';
        if ($raw === '') {
            continue;
        }
        ?>
        <section class="pillar-section pillar-story" id="pillar-story" aria-labelledby="pillar-story-title">
            <div class="pillar-wrap pillar-story__body">
                <p class="pillar-kicker">From the page</p>
                <h2 id="pillar-story-title"><?php
                if (function_exists('agency_pillar_the_title')) {
                    agency_pillar_the_title();
                }
                ?></h2>
                <div class="ap-entry__content">
                    <?php
                    if (function_exists('agency_pillar_the_content')) {
                        agency_pillar_the_content();
                    }
                    ?>
                </div>
            </div>
        </section>
        <?php
    }
    ?>
<?php endif; ?>

<?php if ($services !== []) : ?>
<section class="pillar-section" id="pillar-services" aria-labelledby="pillar-services-title">
    <div class="pillar-wrap">
        <div class="pillar-section__head">
            <p class="pillar-kicker">Services</p>
            <h2 id="pillar-services-title">What the work looks like.</h2>
            <p>A straightforward list of the jobs you take, written so a visitor can tell if you are the right fit.</p>
        </div>
        <div class="pillar-services">
            <?php foreach ($services as $service) : ?>
                <article class="pillar-card">
                    <span class="pillar-card__icon"><?php
                    echo function_exists('agency_pillar_icon')
                        ? agency_pillar_icon((string) ($service['icon'] ?? ''))
                        : '';
                    ?></span>
                    <h3><?php echo $esc((string) ($service['title'] ?? '')); ?></h3>
                    <?php if (trim((string) ($service['body'] ?? '')) !== '') : ?>
                        <p><?php echo $esc((string) $service['body']); ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($quotes !== []) : ?>
<section class="pillar-section" id="pillar-testimonials" aria-labelledby="pillar-testimonials-title">
    <div class="pillar-wrap">
        <div class="pillar-section__head">
            <p class="pillar-kicker">Testimonials</p>
            <h2 id="pillar-testimonials-title">What clients say after the work.</h2>
            <p>Short notes from owners, advisors, and founders who needed a clear first page.</p>
        </div>
        <div class="pillar-quotes">
            <?php foreach ($quotes as $quote) : ?>
                <figure class="pillar-quote">
                    <blockquote>
                        <p><?php echo $esc((string) ($quote['quote'] ?? '')); ?></p>
                    </blockquote>
                    <figcaption>
                        <span class="pillar-quote__name"><?php echo $esc((string) ($quote['name'] ?? '')); ?></span>
                        <?php if (trim((string) ($quote['role'] ?? '')) !== '') : ?>
                            <span class="pillar-quote__role"><?php echo $esc((string) $quote['role']); ?></span>
                        <?php endif; ?>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
$journal = ($showJournal && function_exists('agency_pillar_recent_posts'))
    ? agency_pillar_recent_posts(3)
    : [];
if ($journal !== []) :
    $journalMore = function_exists('agency_pillar_posts_page_url') ? agency_pillar_posts_page_url() : '';
    ?>
<section class="pillar-section" id="pillar-journal" aria-labelledby="pillar-journal-title">
    <div class="pillar-wrap">
        <div class="pillar-section__head">
            <p class="pillar-kicker">Journal</p>
            <h2 id="pillar-journal-title">Recent notes.</h2>
        </div>
        <div class="pillar-journal__list">
            <?php foreach ($journal as $post) : ?>
                <?php
                if (!$post instanceof AP_Post) {
                    continue;
                }
                $title = (string) $post->post_title;
                $url = '';
                if (function_exists('ap_get_permalink')) {
                    try {
                        $url = (string) ap_get_permalink($post);
                    } catch (Throwable) {
                        $url = '';
                    }
                }
                $excerpt = function_exists('agency_pillar_card_excerpt') ? agency_pillar_card_excerpt($post) : '';
                ?>
                <article class="pillar-journal__item">
                    <h3>
                        <?php if ($url !== '') : ?>
                            <a href="<?php echo $escUrl($url); ?>"><?php echo $esc($title); ?></a>
                        <?php else : ?>
                            <?php echo $esc($title); ?>
                        <?php endif; ?>
                    </h3>
                    <?php if ($excerpt !== '') : ?>
                        <p><?php echo $esc($excerpt); ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if ($journalMore !== '') : ?>
            <p class="pillar-journal__more"><a class="pillar-btn pillar-btn--ghost" href="<?php echo $escUrl($journalMore); ?>">All notes</a></p>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<section class="pillar-contact" id="pillar-contact" aria-labelledby="pillar-contact-title">
    <div class="pillar-wrap">
        <?php if (trim((string) ($contact['kicker'] ?? '')) !== '') : ?>
            <p class="pillar-kicker"><?php echo $esc((string) $contact['kicker']); ?></p>
        <?php endif; ?>
        <h2 id="pillar-contact-title"><?php echo $esc((string) ($contact['title'] ?? 'Tell us what needs doing.')); ?></h2>
        <?php if (trim((string) ($contact['lead'] ?? '')) !== '') : ?>
            <p><?php echo $esc((string) $contact['lead']); ?></p>
        <?php endif; ?>
        <?php if (trim((string) ($contact['button_label'] ?? '')) !== '' && trim((string) ($contact['button_url'] ?? '')) !== '') : ?>
            <p class="pillar-actions">
                <a class="pillar-btn" href="<?php echo $escUrl((string) $contact['button_url']); ?>"><?php echo $esc((string) $contact['button_label']); ?></a>
            </p>
        <?php endif; ?>
    </div>
</section>
