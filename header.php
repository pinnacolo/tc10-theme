<?php
/**
 * Site header.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'tc10' ); ?></a>

<header class="site-header">
	<div class="container site-header__bar">
		<a class="site-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php tc10_logo( 'logo-mark' ); ?>
			<span class="screen-reader-text"><?php bloginfo( 'name' ); ?></span>
		</a>

		<button class="site-header__toggle" type="button" aria-expanded="false" aria-controls="site-nav">
			<span class="site-header__toggle-open"><?php esc_html_e( 'Menu', 'tc10' ); ?></span>
			<span class="site-header__toggle-close"><?php esc_html_e( 'Close', 'tc10' ); ?></span>
		</button>

		<nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'tc10' ); ?>">
			<?php tc10_nav( 'primary', 'site-nav__list' ); ?>
			<a class="button site-nav__cta" href="#contact"><?php esc_html_e( 'Get in touch', 'tc10' ); ?></a>
		</nav>
	</div>
</header>

<main id="main" class="site-main">
