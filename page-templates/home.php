<?php
/*
Template Name: Home
*/
get_header();
?>

<?php
    $hero_section = get_field('hero_section');
        $bg_video = $hero_section['bg_video'];
            $video_url = $bg_video['url'];
        $heading = $hero_section['heading'];
        $subheading = $hero_section['sub_h'];
        $cta = $hero_section['cta'];
        $cta_link = $cta['url'];
        $cta_text = $cta['title'];
    if($hero_section):      
?>

<section class="relative w-full h-screen overflow-hidden flex items-center justify-center">
    <video
        src="<?php echo $video_url;?>"
        autoplay
        loop
        muted
        playsinline
        class="absolute inset-0 w-full h-full object-cover">
    </video>
    <div class="absolute inset-0 bg-black opacity-40"></div>
    <div class="relative z-10 flex flex-col items-center text-center px-4">
        <h1 class="text-white font-amiri  leading-tight 
               text-[10vw] sm:text-[10vw] md:text-[4vw] lg:text-[50px]">
            <?php echo $heading; ?>
        </h1>
        <p class="text-white mt-4 font-assistant text-[4vw] sm:text-[3vw] md:text-[1.8vw] lg:text-[18px] ">
            <?php echo $subheading; ?>
        </p>
        <?php if($cta): ?>
        <a
            href="<?php echo $cta_link; ?>"
            class="mt-10 w-[160px] h-[42px] bg-white text-black text-[4vw] sm:text-[18px] rounded-sm hover:opacity-90 transition flex items-center justify-center leading-none whitespace-nowrap">
            <?php echo $cta_text; ?>
        </a>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- about  section -->
<section class="relative bg-[#EDEDE4] py-12 overflow-hidden">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sideDog.png"
        alt="Side Dog"
        class="absolute left-0 top-1/2 -translate-y-1/2 
              w-[300px] h-[650px] sm:w-[360px] sm:h-[700px] md:w-[420px] md:h-[800px] opacity-24 mt-8 z-0 pointer-events-none select-none">
    <div class="max-w-[1100px] mx-auto px-6 relative z-10">
        <?php
            if( have_rows('about_us_section') ):
                while( have_rows('about_us_section') ) : the_row();
                 
                    $image_alignment = get_sub_field('image_alignment');
                    $caption = get_sub_field('caption');
                    $heading = get_sub_field('heading');
                    $content = get_sub_field('content');
                    $image = get_sub_field('image');
                       $img_url = $image ? $image['url'] : '';
                        $img_alt = $image ? $image['alt'] : '';
                    $cta = get_sub_field('cta');
                        $cta_link = $cta ? $cta['url'] : '';
                        $cta_text = $cta ? $cta['title'] : '';
            if($image_alignment == 'right'):            
        ?>    

        <div class="grid sm:grid-cols-2 gap-8 sm:gap-12 items-start">
            <div class="lg:w-[600px]">
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-[3px] h-[32px] bg-[#95AEBA]"></span>
                    <p class="uppercase tracking-widest  font-assistant font-light">
                        <?php echo $caption; ?>
                    </p>
                </div>

                <h2 class="text-2xl md:text-3xl  mb-4 leading-snug font-amiri">
                    <?php echo $heading; ?>
                </h2>

               <?php echo $content; ?>
            </div>
            <?php if($image): ?>    
            <div class="flex justify-center sm:justify-end">
                <img src="<?php echo $img_url; ?>"
                    alt="<?php echo $img_alt; ?>"
                    class="w-[230px] h-[330px] sm:w-[260px] sm:h-[370px] md:w-[300px] md:h-[410px] rounded-md shadow-md object-cover">
            </div>
            <?php endif; ?>
        </div>
        <?php else: ?>        

        <div class="flex flex-col md:flex-row gap-8 md:gap-12 items-center max-w-6xl mx-auto px-6">

            <!-- Left Image -->
           <?php if($image): ?>  
            <div class="md:w-1/3 flex justify-center">
                <img src="<?php echo $img_url; ?>"
                    alt="<?php echo $img_alt; ?>"
                    class="w-[230px] h-[320px] sm:w-[280px] sm:h-[380px] md:w-[300px] md:h-[410px] rounded-md shadow-md object-cover">
            </div>
             <?php endif; ?>
            <!-- Right Content -->
            <div class="md:w-2/3">
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-[4px] h-[32px] bg-[#95AEBA]"></span>
                    <p class="uppercase tracking-widest font-assistant font-light">
                       <?php echo $caption; ?>
                    </p>
                </div>

                <h3 class="text-2xl md:text-3xl font-amiri mb-4">
                    <?php echo $heading; ?>
                </h3>

                <?php echo $content; ?>
                <?php if($cta): ?>
                <a href="<?php echo $cta_link; ?>" class="bg-[#677880] text-white px-6 py-2 rounded-sm hover:opacity-90 transition font-amiri">
                    <?php echo $cta_text; ?>
                </a>     
                <?php endif; ?>
            </div>
        </div>
        <?php
            endif;
            endwhile;
        endif;
        ?>
    </div>
</section>

<!-- Our services section -->
 <?php 
    $service_section = get_field('service_section');
        $quotes = $service_section['quotes'];
        $author_name = $service_section['author_name'];
        $caption = $service_section['caption'];
        $heading = $service_section['heading'];
        $content = $service_section['content'];
        $quote_2 = $service_section['quote_2'];
        $author_name_2 = $service_section['author_name_2'];
    if($service_section):    
 ?>
<section class="bg-[#EDEDE4] w-full text-center relative">
    <div class="w-full h-[160px] bg-center bg-cover flex items-center justify-center"
        style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/Framebg.png');">

        <div class="text-white font-assistant">
            <p class="text-[18px]">
                “<?php echo $quotes; ?>”
            </p>
            <span class="text-[16px] font-600">- <?php echo $author_name; ?></span>
        </div>
    </div>

    <div class="mt-[30px] flex items-center justify-center gap-3 ">
        <span class="w-[3px] h-[24px] bg-[#95AEBA]"></span>
        <p class="uppercase tracking-widest text-[18px] font-assistant ">
            <?php echo $caption; ?>
        </p>
    </div>

    <div class="mt-4">
        <h2 class="text-3xl font-medium font-amiri">
            <?php echo $heading; ?>
        </h2>
    </div>


    <div class="max-w-[900px] mx-auto mt-6 space-y-5 text-[16px] leading-relaxed  font-assistant font-light px-6">
        <?php echo $content; ?>
    </div>

    <div class="relative flex justify-center items-center mt-16">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Rectangle4.png" class="w-full h-full object-cover" alt="">

        <div class="absolute -top-6 left-1/2 -translate-x-1/2 flex shadow-md">
            <button class="bg-[#6F858F] text-white px-8 py-2 text-sm">
                Day Care
            </button>
            <button class="bg-gray-200 text-gray-700 px-8 py-2 text-sm">
                Boarding
            </button>
        </div>
        <div class="absolute 
            lg:w-[600px] 
            lg:h-[400px] 
            h-[480px]
            bg-white/70 
            backdrop-blur-[10px] 
            border border-white/40
            shadow-2xl
            mt-[20px]
            lg:mt-[1px]
            md:mt-[20px]
            sm:mt-[20px]
            px-10 py-8">

            <div class="flex justify-between items-start border-b border-gray-500 pb-4">


                <div class="font-Amiri">
                    <h3 class="text-[18px]  flex items-center gap-2">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/MainDog.png" class="w-[20px] h-[26px]" />
                        Day Care
                    </h3>
                    <p class="italic text-[15px] font-bold mt-1">$30 / Day</p>
                </div>

                <div class="text-[18px] text-right leading-6 font-Amiri">
                    <p>Drop-off Time: 7–9 AM</p>
                    <p>Pickup Time: 5–7 PM</p>
                </div>

            </div>


            <div class="mt-6 text-[14px] text-gray-800 font-assistant text-left leading-relaxed">
                <p class="m-0">
                    Choosing the right daycare facility for your dog is an important decision,
                    and at Woof Creek Dogs, you can trust us to provide exceptional comfort and care.
                    We also offer independent play yards, providing plenty of space for fun and exercise.
                </p>

                <p class="mt-4 m-0">
                    What sets daycare at Woof Creek apart is our structured schedule. Your dog will enjoy
                    time outdoors and indoor play sessions throughout the day, ensuring proper stimulation,
                    rest, and enrichment.
                </p>

                <button class="mt-10 
                 w-[160px] 
                 h-[48px] 
                 bg-white 
                 text-gray-800 
                 border border-gray-300
                 shadow-md
                 hover:bg-gray-100
                 transition">
                    Book Now
                </button>
            </div>
        </div>
    </div>
    <div class="w-full h-[120px] bg-center bg-cover flex items-center justify-center"
        style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/Dogfeet.png');">

        <div class="text-white font-assistant font-semibold">
            <p class="text-[16px] text-[#205660] ">
                “<?php echo $quote_2; ?>”
            </p>
            <span class="text-[15px] text-[#205660]">– <?php echo $author_name_2; ?></span>
        </div>
    </div>

</section>
<?php endif; ?>

<!-- gallery Section -->
<?php 
    $gallery_section = get_field('gallery_section');
        $caption = $gallery_section['caption'];
        $heading = $gallery_section['heading'];
    if($gallery_section):    
 ?>
<section class="bg-[#EDEDE4] py-12">
    <div class="mt-[30px] flex items-center justify-center gap-3 ">
        <span class="w-[3px] h-[24px] bg-[#95AEBA]"></span>
        <p class="uppercase tracking-widest text-[20px] font-assistant">
           <?php echo $caption; ?>
        </p>
    </div>
    <div class="text-center mb-12 mt-4">
        <h2 class="text-2xl md:text-3xl  font-amiri">
            <?php echo $heading; ?>
        </h2>
    </div>

    <div class="max-w-6xl mx-auto px-6">
        <?php $gallery = $gallery_section['gallery']; ?>

            <?php if($gallery): ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 auto-rows-[160px] sm:auto-rows-[180px] md:auto-rows-[200px]">

            <?php foreach($gallery as $index => $media): 

            $url = $media['url'];
            $type = $media['mime_type'];

            $classes = [
            "col-span-1 row-span-1 sm:row-span-2",
            "col-span-1 sm:col-span-2",
            "col-span-1 row-span-1 sm:row-span-2",
            "col-span-1",
            "col-span-1 row-span-1 sm:row-span-2",
            "col-span-1",
            "col-span-1",
            "col-span-1"
            ];

            $class = isset($classes[$index]) ? $classes[$index] : "col-span-1";

            ?>

            <div class="<?php echo $class; ?> overflow-hidden">

            <?php if(strpos($type,'video') !== false): ?>

            <video src="<?php echo esc_url($url); ?>"
            autoplay muted loop playsinline
            class="w-full h-full object-cover">
            </video>

            <?php else: ?>

            <img src="<?php echo esc_url($url); ?>"
            alt="<?php echo esc_attr($media['alt']); ?>"
            class="w-full h-full object-cover">

            <?php endif; ?>

            </div>

            <?php endforeach; ?>

            </div>

            <?php endif; ?>

    </div>
</section>
<?php endif; ?>


<!-- Faq Section -->
<?php if( have_rows('faq_section') ): 
        while( have_rows('faq_section') ): the_row();

    $caption = get_sub_field('caption');
    $heading = get_sub_field('heading');
?>
<section class="bg-[#EDEDE4]  py-16">
    <div class="max-w-6xl mx-auto px-6">

        <div class="grid md:grid-cols-2 gap-16">


            <div>


                <div class="flex gap-3 mb-6">
                    <span class="w-[4px] h-[30px] bg-[#95AEBA]"></span>
                    <p class=" tracking-widest text-[20px] font-assistant">
                        <?php echo $caption; ?>
                    </p>
                </div>


                <h2 class="text-3xl md:text-4xl font-amiri leading-tight">
                    <?php echo $heading; ?>
                </h2>

            </div>


            <div>
                <?php if( have_rows('faqs') ): 
                     while( have_rows('faqs') ): the_row();

                    $question = get_sub_field('title');
                    $answer = get_sub_field('content');
                    $row_index = get_row_index();

                ?>
                <div class="">

                    <button onclick="toggleFaq(<?php echo $row_index; ?>)"
                        class="w-full flex justify-between items-center text-left font-assistant text-[16px]">
                        <span class="font-semibold"><?php echo $question; ?></span>
                        <span id="icon-<?php echo $row_index; ?>" class="text-[36px] text-[#205660] ">+</span>
                    </button>

                    <div id="content-<?php echo $row_index; ?>"
                        class="max-h-0 overflow-hidden transition-all duration-500 font-assistant text-[14px] leading-relaxed ">
                        <?php echo $answer; ?>
                    </div>
                </div>
                <?php endwhile; endif; ?>
            </div>

        </div>

    </div>
</section>
<?php
    endwhile;
    endif;
?>



<?php get_footer(); ?>