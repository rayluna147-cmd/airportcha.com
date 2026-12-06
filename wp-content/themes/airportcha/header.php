<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0%25' stop-color='%233789FF'/%3E%3Cstop offset='100%25' stop-color='%238067F5'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='14' fill='url(%23g)'/%3E%3Ctext x='50%25' y='54%25' dominant-baseline='middle' text-anchor='middle' fill='%23ffffff' font-family='sans-serif' font-weight='800' font-size='34'%3EA%3C/text%3E%3C/svg%3E" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="ac-header">
	<div class="ac-container ac-header-inner">
		<a class="ac-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="ac-logo-mark">A</span>
			<span>AIRPORTCHA</span>
		</a>

		<nav id="ac-primary-nav" class="ac-nav" aria-label="主导航">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'airportcha_fallback_menu',
				)
			);
			?>
		</nav>

		<div class="ac-header-tools">
			<button id="ac-search-toggle" class="ac-search-toggle" type="button" aria-label="打开搜索">
				搜索
			</button>
			<button id="ac-menu-toggle" class="ac-menu-toggle" type="button" aria-expanded="false" aria-label="展开菜单">
				菜单
			</button>
		</div>
	</div>

	<div id="ac-search-drawer" class="ac-search-drawer">
		<div class="ac-container">
			<form role="search" method="get" class="ac-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="搜索机场品牌、深度评测、Clash 教程或网络知识..." />
				<button type="submit" class="ac-btn ac-btn-primary">搜索</button>
			</form>
		</div>
	</div>
</header>
