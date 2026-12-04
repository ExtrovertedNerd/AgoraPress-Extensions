<?php

/**
 * Essay index and main template fallback.
 *
 * @package Personal_Blog_Folio
 */

declare(strict_types=1);

AP_Theme::getHeader();
require __DIR__ . '/template-parts/essay-index.php';
AP_Theme::getFooter();
