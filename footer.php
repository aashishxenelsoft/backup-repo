<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package woof_creek_kennel
 */

?>

<!-- Contact Us  Section -->

<?php 
	$contact_section = get_field('contact_section', 'option');
		$caption = $contact_section['caption'];
		$heading = $contact_section['heading'];
		$address = $contact_section['address'];
		$email = $contact_section['email'];
		$phone = $contact_section['phone_number'];
		$form_shortcode = $contact_section['form_shortcode'];
	if($contact_section):
?>
<section class="relative bg-[#EDEDE4] py-12 overflow-hidden">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sideDog.png"
        alt="Side Dog"
        class="absolute left-0 top-1/2 -translate-y-1/2 
              w-[340px] h-[700px] opacity-24 mt-8 z-0 pointer-events-none select-none">

    <div class="max-w-[1100px] mx-auto px-6 relative z-10">


        <div class="grid md:grid-cols-2 gap-12 items-start">


            <div class="lg:w-[600px]">


                <div class="flex items-center gap-3 mb-4">
                    <span class="w-[2px] h-[35px] bg-[#95AEBA]"></span>
                    <p class="uppercase tracking-widest text-sm font-assistant font-light">
                        <?php echo $caption; ?>
                    </p>
                </div>

                <h2 class="text-2xl md:text-3xl mb-6 leading-snug font-amiri">
                    <?php echo $heading; ?>
                </h2>

                <div class="space-y-5">
                    <div class="flex items-start gap-4">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/location.png" alt="location" class="w-[14px] h-[18px] mt-1">
                        <p class="font-assistant font-light leading-relaxed">
                            <?php echo $address; ?>
                        </p>
                    </div>


                    <div class="flex items-center gap-4">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/message.png" alt="email" class="w-6 h-6">
                        <p class="font-assistant font-light leading-relaxed">
                            <?php echo $email; ?>
                        </p>
                    </div>


                    <div class="flex items-center gap-4">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/ringing.png" alt="phone" class="w-6 h-6">
                        <p class="font-assistant font-light leading-relaxed">
                            <?php echo $phone; ?>
                        </p>
                    </div>

                </div>

            </div>

            <div class="bg-white p-8 rounded-md shadow-md w-full  lg:w-[700px] max-w-[700px]">


                <h2 class="text-3xl font-amiri mb-6">
                    Get In Touch
                </h2>

                <?php echo do_shortcode($form_shortcode); ?>

            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
	$show_subscription_form = get_field('show_subscription_form');
	$classs = '';
	if($show_subscription_form == 1):
		$classs = 'relative bg-[#F2F6F7]';
	endif;	
?>

<section class="w-full <?php echo $classs; ?>">
	<?php 
	$map_section = get_field('google_map', 'option');
	if($map_section): ?>
    <div class="w-full h-[500px]">
        <iframe
            src="<?php echo $map_section; ?>"
            class="w-full h-full"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
	<?php endif; ?>	
	
	 <!-- Subscription Bar with Centered Content -->
	<?php if($show_subscription_form == 1): ?>  
    <div class="absolute left-0 right-0 -bottom-16 mx-auto w-full max-w-[1100px] px-6">
        <div
            class="relative bg-cover bg-center  text-white flex flex-col md:flex-row items-center justify-center gap-4 p-6"
            style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/Framebg.png');">

            <!-- Text -->
            <p class="text-lg md:text-xl font-AMIRI text-center px-4 md:px-0">
                Get Updates About Our <br>Services & New Packages
            </p>

            <!-- Form -->
            <form class="flex w-full md:w-auto ml-[20px] mt-[16px]">
                <input
                    type="email"
                    placeholder="Your email address"
                    class="flex-1 px-4 py-2 rounded-l-md text-black focus:outline-none border border-gray-300" />
                <button
                    type="submit"
                    class="px-8 py-2 bg-[#95AEBA] text-white rounded-r-md hover:opacity-90 transition">
                    Submit
                </button>
            </form>

        </div>
    </div>
	<?php endif; ?>	
</section>


<footer id="colophon" class="site-footer">
	<section class="bg-[#EDEDE4] py-14 text-center relative overflow-hidden">
		<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

			<?php $footer_logo = get_field('footer_logo', 'option');
				if($footer_logo):
			?>
			<div class="flex justify-center mb-6">
				<a href="<?php echo home_url(); ?>">
					<img
						src="<?php echo $footer_logo['url']; ?>"
						alt="<?php echo $footer_logo['alt']; ?>"
						class="h-[46px] sm:h-[60px] md:h-[66px] w-auto object-contain"
					>
				</a>
			</div>
			<?php endif; ?>

			<?php
				$footer_description = get_field('footer_description', 'option');
				if($footer_description): ?>
			<p class="font-assistant font-light text-[13px] sm:text-[15px] leading-relaxed text-gray-800 max-w-3xl mx-auto mb-8">
				<?php echo $footer_description; ?>
			</p>
			<?php endif; ?>

			<div class="border-t border-gray-400 my-6"></div>

			<?php
				wp_nav_menu(array(
					'theme_location' => 'menu-3',
					'container' => false,
					'menu_class' => 'grid grid-cols-2 justify-items-center text-center gap-x-6 gap-y-2 sm:flex sm:flex-wrap sm:justify-center sm:gap-x-8 sm:gap-y-2 text-[11px] sm:text-sm font-assistant tracking-wide uppercase [&>li>a]:py-1 [&>li>a]:whitespace-nowrap [&>li>a]:px-2 [&>li>a]:text-gray-800 [&>li>a]:hover:text-[#205660] [&>li>a]:transition-colors [&>li>a]:focus-visible:outline-none [&>li>a]:focus-visible:ring-2 [&>li>a]:focus-visible:ring-[#205660] [&>li>a]:focus-visible:ring-offset-2',
					'fallback_cb' => false
				));
			?>

			<div class="border-t border-gray-400 my-6"></div>

			<div class="flex flex-col items-center gap-4 sm:flex-row sm:items-center sm:justify-between">
				<p class="text-sm font-assistant text-gray-800">
					&copy; <?php echo date('Y');?> <?php bloginfo('name'); ?>. All rights reserved.
				</p>

				<div class="flex justify-center sm:justify-end w-full sm:w-auto">
					<img
						src="<?php echo get_template_directory_uri(); ?>/assets/images/footer.png"
						alt="Woof Creek Kennel"
						class="w-[220px] sm:w-[260px] md:w-[320px] h-auto object-contain max-w-[90vw]"
					>
				</div>
			</div>

		</div>
	</section>
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>