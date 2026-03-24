<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package woof_creek_kennel
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div id="page" class="site">
		<!-- <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'woof-creek-kennel'); ?></a> -->

		<header class="w-full font-amiri h-[100px] bg-[#F3F4EC] shadow-[0_4px_4px_0_rgba(0,0,0,0.1)] flex items-center justify-center relative z-50">

			<div class="w-full max-w-[1200px] flex items-center justify-between px-6">

				<div class="hidden md:flex items-center gap-12 lg:gap-24 text-[18px] text-black">
					<?php
						wp_nav_menu(array(
							'theme_location' => 'menu-1',
							'container' => false,
							'menu_class' => 'flex items-center gap-12 lg:gap-24 text-[18px]',
							'fallback_cb' => false
						));
						?>
				</div>


				<div class="flex items-center gap-3">
					<a href="<?php echo home_url(); ?>">
						<img src="<?php 
							$custom_logo_id = get_theme_mod('custom_logo');
							$logo = wp_get_attachment_image_src($custom_logo_id , 'full');
							echo $logo[0];
						?>" alt="Logo" class="h-[45px] md:h-[60px] object-contain">
					</a>
				</div>

				<div class="hidden md:flex items-center gap-12 lg:gap-24 text-[18px] text-black">
					<?php
						wp_nav_menu(array(
							'theme_location' => 'menu-2',
							'container' => false,
							'menu_class' => 'flex items-center gap-12 lg:gap-24 text-[18px]',
							'fallback_cb' => false
						));
						?>

				</div>


				<div class="md:hidden">
					<button id="menu-btn" class="text-3xl focus:outline-none">
						☰
					</button>
				</div>

			</div>

		</header>

		<div id="mobile-menu" class="hidden absolute top-[100px] left-0 w-full bg-[#F3F4EC] shadow-md z-40">
			<div class="flex flex-col items-center gap-6 py-6 text-[18px] text-black">
				<?php
					wp_nav_menu(array(
						'theme_location' => 'menu-4',
						'container'      => false,
						'menu_class'     => 'flex flex-col items-center gap-6 py-6 text-[18px] text-black',
						'fallback_cb'    => false,
					));
					?>
			</div>
		</div>