<?php
/**
 * Home page.
 *
 * @package Stylist
 */

get_header();

get_template_part( 'template-parts/home/hero' );
get_template_part( 'template-parts/home/service-strip' );
get_template_part( 'template-parts/home/brand-story' );
get_template_part( 'template-parts/home/new-arrivals' );
get_template_part( 'template-parts/home/promo-banners' );
get_template_part( 'template-parts/home/categories' );
get_template_part( 'template-parts/home/collections' );
get_template_part( 'template-parts/home/campaign' );
get_template_part( 'template-parts/home/best-sellers' );
get_template_part( 'template-parts/home/sale' );
get_template_part( 'template-parts/home/shop-the-look' );
get_template_part( 'template-parts/home/newsletter' );
get_template_part( 'template-parts/home/trust-bar' );

get_footer();
