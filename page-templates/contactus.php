<?php
/*
Template Name: Contact Us
*/
get_header();
?>

<section class="w-full relative">

    <div class="w-full h-[280px] sm:h-[320px] md:h-[400px] bg-center bg-cover flex items-center justify-center relative"
        style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/ContactUs.jpeg');">
        <div class="absolute inset-0 bg-black opacity-40"></div>
        <div class="relative text-white font-assistant">
            <p class="text-[28px] sm:text-[34px] font-amiri">
                Contact Us
            </p>
        </div>
    </div>
</section>

<?php get_footer(); ?>