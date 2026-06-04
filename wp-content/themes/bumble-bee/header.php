<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>

<?php the_title(); ?> | <?php echo get_bloginfo(); ?></title>
<?php wp_head() ?>
<style>

<?php

global $primary_color, $secondary_color, $territory_color, $body_text_color;
$primary_color = get_field( 'primary_color', 'option' );
$secondary_color = get_field( 'secondary_color', 'option' );
$territory_color = get_field( 'territory_color', 'option' );
$body_text_color = get_field( 'body_text_color', 'option' );

?>



:root {
    --color-primary: <?php echo esc_html($primary_color); ?>;
    --color-secondary: <?php echo esc_html($secondary_color); ?>;
    --color-terrtiary: <?php echo esc_html($territory_color); ?>;
    --color-primary_light: <?php echo esc_html($extra_light_color); ?>;
    --body_text: <?php echo esc_html($body_text_color); ?>;
}
</style>
</head>
<body <?php body_class('group/body'); ?>>
<!-- Header section start h-c-100 -->
<header class="top-0 z-100 py-3 w-full group-[.headerSticky]/body:shadow <?php echo is_front_page()? 'bg-transparent group-[.headerSticky]/body:bg-white fixed': 'bg-white sticky'; ?>">
    <div class="container flex items-center justify-between gap-10">
      <a href="<?php echo esc_url(home_url()); ?>">
        <img style="height: clamp(80px, 7vw, 120px);" src="<?php echo get_field('website_logo', 'option'); ?>" alt="<?php echo get_bloginfo(); ?> Logo">
      </a>
      <ul class="main-menu lg:flex items-center gap-4 xl:gap-15 ml-auto hidden <?php echo is_front_page() ? 'home-page-header' : ''; ?>">
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'main-menu',
                'container' => false,
                'items_wrap' => '%3$s'
            )
        );
        ?>
      </ul>
      <div class="lg:hidden" data-kt-drawer-toggle="#drawer">
        <svg class="ham w-14 h-14" viewBox="0 0 100 100" width="80" onclick="this.classList.toggle('active')">
          <path class="line line-top" d="m 70,33 h -40 c 0,0 -8.5,-0.149796 -8.5,8.5 0,8.649796 8.5,8.5 8.5,8.5 h 20 v -20" />
          <path class="line line-middle" d="m 70,50 h -40" />
          <path class="line line-bottom" d="m 30,67 h 40 c 0,0 8.5,0.149796 8.5,-8.5 0,-8.649796 -8.5,-8.5 -8.5,-8.5 h -20 v 20" />
        </svg>
      </div>
      <div class="hidden lg:flex items-center gap-2 text-sm xl:text-base">
        <?php
        $header_sign_button_display = get_field( 'header_sign_button_display', 'option' );
        $header_sign_button = get_field( 'header_sign_button', 'option' );
        if ( $header_sign_button_display ) {
            if ( $header_sign_button != NULL ) {
                ?>
          <a href="<?php echo get_field('header_sign_button_link', 'option'); ?>" class="kt-btn kt-btn-primary">
            <i class="fa-solid fa-user"></i>
            <span><?php echo $header_sign_button; ?></span>
          </a>
        <?php } } ?>
        <?php
        $header_button_display = get_field( 'header_button_display', 'option' );
        $header_button = get_field( 'header_button', 'option' );
        if ( $header_button_display ) {
            if ( $header_button != NULL ) {
                ?>
          <a href="<?php echo get_field('header_button_link', 'option'); ?>" class="kt-btn kt-btn-secondary">
            <?php echo $header_button; ?>
          </a>
        <?php } } ?>
      </div>
  </div>
</header>

<ul class="lg:[--kt-drawer-enable:false] mobilemenu flex flex-col gap-4 p-8 inset-2 lg:hidden <?php echo is_front_page() ? 'home-page-header' : ''; ?>"
  id="drawer"
  data-kt-drawer="true"
  data-kt-drawer-class="kt-drawer kt-drawer-start hidden w-full max-w-[300px] bg-primary! rounded-[20px] text-2xl">
  <?php
      wp_nav_menu(
          array(
              'theme_location' => 'main-menu',
              'container' => false,
              'items_wrap' => '%3$s'
          )
      );
      ?>
</ul>


<!--main-wrapper-start-div-->
<div class="main-wrapper">
