<?php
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



<section class="pt-8 md:pt-12 lg:pt-18 xl:pt-20 2xl:pt-24 pb-8 md:pb-12 lg:pb-18 xl:pb-20 2xl:pb-24 bg-cover relative" style="background-image: url(<?php echo get_the_post_thumbnail_url(); ?>);">
    <span class="bg-linear-to-r from-black/90 to-transparent absolute inset-0"></span>
    <div class="container relative Z-1">
      <?php if (is_single()){ ?><div><span class="kt-badge bg-white/30 text-white text-sm font-semibold">Blog</span></div><?php } ?>
      <h1 class="font-semibold text-white"><?php echo the_title(); ?></h1>
    </div>
</section>


<section class="pt-8 md:pt-12 lg:pt-18 xl:pt-20 2xl:pt-24 pb-8 md:pb-12 lg:pb-18 xl:pb-20 2xl:pb-24">
  <div class="container editerData mx-auto">
      <?php echo the_content(); ?>
      <?php if (is_single()){ ?>
      
      <div class="next-prev-btn flex justify-between items-center gap-5 mt-7.5 pt-7.5 border-t border-primary/20">
        <?php
          $prev_post = get_next_post();
          $next_post = get_previous_post();
        ?>
        <div class="col-6">
          <?php if (!empty($prev_post)): ?>
          <a href="<?php echo get_permalink($prev_post->ID); ?>" class="prev flex items-center gap-2 hover:text-primary">
          <svg width="20" height="15" viewBox="0 0 20 15" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7 0.5L8.41 1.91L3.83 6.5H20V8.5H3.83L8.42 13.09L7 14.5L0 7.5L7 0.5Z" fill="#252525"/>
          </svg>
          Prev</a>
          <?php endif; ?>
        </div>
        <div class="col-6">
          <?php if (!empty($next_post)): ?>
          <a href="<?php echo get_permalink($next_post->ID); ?>" class="next flex items-center gap-2 hover:text-primary">Next
          <svg width="20" height="14" viewBox="0 0 20 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M13 0L11.59 1.41L16.17 6H0V8H16.17L11.58 12.59L13 14L20 7L13 0Z" fill="#252525"></path>
          </svg>
          </a>
          <?php endif; ?>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</section>
<?php
get_footer();
?>
