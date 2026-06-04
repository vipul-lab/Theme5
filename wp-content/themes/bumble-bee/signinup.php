<?php
/*
Template Name: Sign In/Up
*/
get_header();
?>

<?php function paddingClasses($spacing){
    $section_classes = '';
    if ($spacing) {
        $spacing = get_sub_field('spacing');
        $classes = [];
        if (!empty($spacing['spacing_top'])) {
            $classes[] = 'pt-8 md:pt-12 lg:pt-18 xl:pt-20 2xl:pt-24';
        }
        if (!empty($spacing['spacing_bottom'])) {
            $classes[] = 'pb-8 md:pb-12 lg:pb-18 xl:pb-20 2xl:pb-24';
        }
        $section_classes = implode(' ', $classes);
    }
    return $section_classes;
} ?>


<section>
    <?php 
    $iframe = get_field('sign_inup_iframe', 'option');

    if( !empty($iframe) ){
        echo $iframe;
    } else { ?>
        <div class="container text-center">
			<p class="text-red-500 font-bold text-2xl mb-2">No iframe added here.</p>
			<img class="max-w-250 inline-block" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/sign_inup_iframe.png'); ?>" alt="">
		</div>
    <?php } ?>
</section>

<?php get_footer(); ?>