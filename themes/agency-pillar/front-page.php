<?php

/**
 * Front page — business landing for latest posts or a static homepage.
 *
 * @package Agency_Pillar
 */

declare(strict_types=1);

AP_Theme::getHeader();
require __DIR__ . '/template-parts/landing.php';
AP_Theme::getFooter();
