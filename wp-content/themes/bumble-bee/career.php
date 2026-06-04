<?php
/*
Template Name: Careers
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


<?php 

$hero = get_field('hero_banner_section'); // ✅ correct for group field

if( $hero && !empty($hero['display']) ):

    $image   = $hero['image'];
    $tagline = $hero['tagline'];
    $title   = $hero['title'];
?>

<section class="pt-8 md:pt-12 lg:pt-18 xl:pt-20 2xl:pt-24 pb-8 md:pb-12 lg:pb-18 xl:pb-20 2xl:pb-24 bg-cover relative"
<?php if( !empty($image) ): ?> 
    style="background-image: url(<?php echo esc_url(is_array($image) ? $image['url'] : $image); ?>);" 
<?php endif; ?>>

    <span class="bg-linear-to-r from-black/90 to-transparent absolute inset-0"></span>

    <div class="container relative z-10">

        <?php if( !empty($tagline) ): ?>
            <div>
                <span class="kt-badge bg-white/30 text-white text-sm font-semibold">
                    <?php echo esc_html($tagline); ?>
                </span>
            </div>
        <?php endif; ?>

        <h1 class="font-semibold text-white">
            <?php echo !empty($title) ? esc_html($title) : get_the_title(); ?>
        </h1>

    </div>

</section>

<?php endif; ?>



<section class="pt-8 md:pt-12 lg:pt-18 xl:pt-20 2xl:pt-24">
  <div class="container">
    <h5 class="font-bold text-[#252525] mt-4 mb-4">Open Positions</h5>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
      <?php
        $loop = new WP_Query( array( 'post_type' => 'careers' ) );
        if ( $loop->have_posts() ) {
        while ( $loop->have_posts() ): $loop->the_post();
        $exprerience = get_field( 'experience', get_the_ID() );
        $job_type = get_field( 'job_type', get_the_ID() );
        $job_location = get_field( 'location', get_the_ID() );
        ?>

        <a class="border border-gray-200 hover:bg-gray-200 rounded-[20px] p-7.5" href="<?php the_permalink(); ?>">
          <h5 class="text-[#202020] font-medium"><?php echo get_the_title(); ?></h5>
          <?php if($exprerience != NULL){ ?>
          <p class="text-[#202020] text-xl font-medium mb-7.5">Exp.: <?php echo $exprerience; ?></p>
          <?php } ?>

          <?php if($job_type != NULL){ ?>
          <p class="text-[#585858] mb-2"><i class="far fa-fw fa-clock"></i> <?php echo $job_type; ?></p>
          <?php } ?>
          <?php if($job_location != NULL){ ?>
          <p class="text-[#585858]"><i class="fas fa-fw fa-map-marker-alt"></i> <?php echo $job_location; ?></p>
          <?php } ?>
        </a>
        <?php endwhile; wp_reset_postdata(); } ?>
    </div>
  </div>
</section>
<?php
get_footer();
?>
