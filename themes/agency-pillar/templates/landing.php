<?php

/**
 * Template Name: Business landing
 *
 * Hero, services, testimonials, and contact, with this page's content between
 * the hero and the services grid.
 *
 * @package Agency_Pillar
 */

declare(strict_types=1);

AP_Theme::getHeader();
require dirname(__DIR__) . '/template-parts/landing.php';
AP_Theme::getFooter();
