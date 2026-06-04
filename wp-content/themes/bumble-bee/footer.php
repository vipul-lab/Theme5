<?php
$page_id = get_the_ID();
$excluded_pages = get_field( 'remove_contact_display', 'option' );
$excluded_ids = array();
if ( $excluded_pages ):
    foreach ( $excluded_pages as $page ):
        $excluded_ids[] = $page->ID;
endforeach;
endif;

if ( !in_array( $page_id, $excluded_ids ) ) {
if ( have_rows( 'contact', 'option' ) ) {
while ( have_rows( 'contact', 'option' ) ) {
    the_row();
    $bg_image = get_sub_field( "bg_image" );
    $tagline = get_sub_field( "tagline" );
    $title = get_sub_field( "title" );
    $description = get_sub_field( "description" );
    $contact_number = get_sub_field( "contact_number" );
    $email_address = get_sub_field( "email_address" );
    $business_address = get_sub_field( "business_address" );
    $business_address_link = get_sub_field( "business_address_link" );
    $static_form = get_sub_field( "static_form" );
    $contact_title = get_sub_field( "contact_title" );
    $contact_description = get_sub_field( "contact_description" );
    $contact_iframe = get_sub_field( "contact_iframe" );
    $spacing = get_sub_field("spacing");
    $section_classes = paddingClasses($spacing);
  ?>


<section class="<?php echo esc_attr($section_classes); ?> bg-cover pt-8 md:pt-12 lg:pt-18 xl:pt-20 2xl:pt-24 pb-8 md:pb-12 lg:pb-18 xl:pb-20 2xl:pb-24" style="background-image: url(<?php echo $bg_image; ?>);">
  <div class="container grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="">
      <div class="xl:max-w-112.5">
          <?php if($tagline != NULL){ ?>
          <div>
              <span class="kt-badge kt-badge-secondary"><?php echo $tagline; ?></span>
          </div>
          <?php } ?>
          <?php if($title != NULL){ ?>
          <h5 class="font-bold text-[#252525] mt-4 mb-4"><?php echo $title; ?></h5>
          <?php } ?>
          <?php if($description != NULL){ ?>
          <p class=""><?php echo $description; ?></p>
          <?php } ?>
        <div class="flex flex-col md:flex-row lg:flex-col gap-4 md:gap-6 lg:gap-15 mt-4 xl:mt-14">
          <?php if($contact_number != NULL){ ?>
          <div class="flex gap-7 md:gap-2 lg:gap-7 items-center">
              <svg width="42" height="42" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8.26 4.66667C8.4 6.74333 8.75 8.77333 9.31 10.71L6.51 13.51C5.55333 10.71 4.94667 7.74667 4.73667 4.66667H8.26ZM31.2667 32.7133C33.25 33.2733 35.28 33.6233 37.3333 33.7633V37.24C34.2533 37.03 31.29 36.4233 28.4667 35.49L31.2667 32.7133ZM10.5 0H2.33333C1.05 0 0 1.05 0 2.33333C0 24.2433 17.7567 42 39.6667 42C40.95 42 42 40.95 42 39.6667V31.5233C42 30.24 40.95 29.19 39.6667 29.19C36.7733 29.19 33.95 28.7233 31.3367 27.86C31.1033 27.7667 30.8467 27.7433 30.6133 27.7433C30.0067 27.7433 29.4233 27.9767 28.9567 28.42L23.8233 33.5533C17.22 30.17 11.8067 24.78 8.44667 18.1767L13.58 13.0433C14.2333 12.39 14.42 11.48 14.1633 10.6633C13.3 8.05 12.8333 5.25 12.8333 2.33333C12.8333 1.05 11.7833 0 10.5 0Z" fill="var(--color-secondary)"/>
              </svg>
              <div>
                <p class="text-secondary font-semibold text-xl">Phone</p>
                <a class="text-primary font-bold" href="tel:<?php echo clean_phone_number($contact_number); ?>"><?php echo $contact_number; ?></a>
              </div>
          </div>
          <?php } ?>
          <?php if($email_address != NULL){ ?>
          <div class="flex gap-7 md:gap-2 lg:gap-7 items-center">
              <svg width="42" height="32" viewBox="0 0 42 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M37.8 0H4.2C1.89 0 0.021 1.785 0.021 3.96667L0 27.7667C0 29.9483 1.89 31.7333 4.2 31.7333H37.8C40.11 31.7333 42 29.9483 42 27.7667V3.96667C42 1.785 40.11 0 37.8 0ZM37.8 27.7667H4.2V7.93333L21 17.85L37.8 7.93333V27.7667ZM21 13.8833L4.2 3.96667H37.8L21 13.8833Z" fill="var(--color-secondary)"/>
              </svg>
            <div>
              <p class="text-secondary font-semibold text-xl">Email</p>
              <a class="text-primary font-bold" href="mailto:<?php echo $email_address; ?>"><?php echo $email_address; ?></a> </div>
          </div>
          <?php } ?>
          <?php if($business_address != NULL){ ?>
          <div class="flex gap-7 md:gap-2 lg:gap-7 items-center">
              <svg width="30" height="42" viewBox="0 0 30 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.7 0C6.573 0 0 6.573 0 14.7C0 25.725 14.7 42 14.7 42C14.7 42 29.4 25.725 29.4 14.7C29.4 6.573 22.827 0 14.7 0ZM4.2 14.7C4.2 8.904 8.904 4.2 14.7 4.2C20.496 4.2 25.2 8.904 25.2 14.7C25.2 20.748 19.152 29.799 14.7 35.448C10.332 29.841 4.2 20.685 4.2 14.7Z" fill="var(--color-secondary)"/>
                <path d="M14.6992 19.9517C17.5987 19.9517 19.9492 17.6012 19.9492 14.7017C19.9492 11.8022 17.5987 9.45166 14.6992 9.45166C11.7997 9.45166 9.44922 11.8022 9.44922 14.7017C9.44922 17.6012 11.7997 19.9517 14.6992 19.9517Z" fill="var(--color-secondary)"/>
              </svg>
            <div>
              <p class="text-secondary font-semibold text-xl">Address</p>
              <a class="text-primary font-bold" href="<?php echo $business_address_link; ?>" target="_blank"><?php echo $business_address; ?></a> </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
    <div class="bg-white/50 backdrop-blur-md rounded-3xl p-5 md:p-10 xl:p-12.5">

          <?php if($contact_title != NULL){ ?>
          <p class="font-bold text-primary text-2xl mb-2.5"><?php echo $contact_title; ?></p>
          <?php } ?>
          <?php if($contact_description != NULL){ ?>
          <p class="text-primary mb-7"><?php echo $contact_description; ?> </p>
          <?php } ?>

        <?php if($static_form == 1){ ?>
        <form>
          <div class="grid md:grid-cols-2 gap-6 mb-7.5">
            <div class="flex flex-col">
                <label class="text-primary">First Name</label>
                <input type="text" class="kt-input border-primary! placeholder:text-primary!" placeholder="First Name Here">
            </div>
            <div class="flex flex-col">
                <label class="text-primary">Last Name</label>
                <input type="text" class="kt-input border-primary! placeholder:text-primary!" placeholder="Last Name Here">
            </div>
            <div class="flex flex-col">
                <label class="text-primary">Email Address</label>
                <input type="email" class="kt-input border-primary! placeholder:text-primary!" placeholder="Your Email">
            </div>
            <div class="flex flex-col">
                <label class="text-primary">Subject</label>
                <input type="text" class="kt-input border-primary! placeholder:text-primary!" placeholder="Your Subject">
            </div>
            <div class="md:col-span-2 flex flex-col">
                <label class="text-primary">Comments / Questions</label>
                <textarea class="kt-textarea rounded-[10px]! border-primary! placeholder:text-primary!" rows="4" placeholder="Comments"></textarea>
            </div>
          </div>
          <button type="submit" class="kt-btn kt-btn-secondary">Send Message</button>
        </form>
        <?php } else { echo $contact_iframe; } ?>
      </div>
    </div>
  </div>
</section>
<?php } } } ?>
<?php
$free_estimate_display = get_field( 'free_estimate_display', 'option' );
if ( $free_estimate_display ) {
    if ( have_rows( 'free_estimate', 'option' ) ) {
        while ( have_rows( 'free_estimate', 'option' ) ) {
            the_row();
            $title = get_sub_field( "title" );
            $description = get_sub_field( "description" );
            $button_text = get_sub_field( "button_text" );
            $button_link = get_sub_field( "button_link" );
            $spacing = get_sub_field("spacing");
            $section_classes = paddingClasses($spacing);
            ?>
<section class="<?php echo esc_attr($section_classes); ?> text-center pt-8 md:pt-12 lg:pt-18 xl:pt-20 2xl:pt-24 pb-8 md:pb-12 lg:pb-18 xl:pb-20 2xl:pb-24">
  <div class="container">
      <div class="max-w-212.5 mx-auto">
          <?php if($title != NULL){ ?>
          <h3 class="text-primary font-bold"><?php echo $title; ?></h3>
          <?php } ?>
          <?php if($description != NULL){ ?>
          <p class="text-primary/80 mt-4 mb-10"><?php echo $description; ?></p>
          <?php } ?>
        <?php if($button_text != NULL){ ?>
        <a href="<?php echo $button_link; ?>" class="kt-btn kt-btn-secondary"><?php echo $button_text; ?></a>
        <?php } ?>
      </div>
  </div>
</section>
<?php } } } ?>
</div>


<footer class="bg-primary text-white pt-8 md:pt-12 lg:pt-18 xl:pt-20 2xl:pt-24">
  <div class="container">
    <div class="flex flex-col sm:grid sm:grid-cols-2 lg:flex lg:flex-row gap-10 justify-between">
      <div class="max-w-75">
        <?php $footer_logo = get_field('footer_logo', 'option'); if($footer_logo != NULL){ ?>
        <div class="footer-logo mb-5"> <a href="<?php echo esc_url(home_url()); ?>"> <img style="height: clamp(80px, 7vw, 120px);" src="<?php echo $footer_logo; ?>" alt="<?php echo get_bloginfo(); ?> Logo"> </a> </div>
        <?php } ?>
        <p> <?php echo get_field('footer_description', 'option'); ?> </p>
        <div class="lg:mt-20 mt-4 flex lg:gap-8 gap-2">
          <?php $facebook = get_field('facebook', 'option'); if($facebook != NULL){ ?>
          <a href="<?php echo $facebook; ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <g clip-path="url(#clip0_20_2363)">
              <path d="M0 17.8512C0 12.6171 0 7.38257 0 2.14848C0.0102702 2.125 0.02592 2.10249 0.0308106 2.07803C0.273872 0.795806 1.22362 0.000835139 2.52158 0.000345926C7.50605 -0.000143287 12.4905 -0.0006325 17.475 0.00279199C17.6814 0.00279199 17.8931 0.018936 18.0937 0.0654112C19.2498 0.334478 19.9966 1.29334 19.9971 2.50414C19.999 6.03772 19.9976 9.57131 19.9976 13.1054C19.9976 14.5828 20.0044 16.0597 19.9951 17.5372C19.9888 18.4774 19.5745 19.2068 18.7583 19.6736C18.4829 19.8306 18.1543 19.8937 17.8496 19.9999H12.8891C12.5561 19.8409 12.4524 19.5752 12.4538 19.2117C12.4651 16.9335 12.4592 14.6552 12.4597 12.3769C12.4597 11.8789 12.6744 11.6598 13.1698 11.6583C13.7621 11.6563 14.3543 11.6583 14.9466 11.6573C15.0155 11.6573 15.085 11.6514 15.1583 11.6475V9.97637C15.0752 9.97637 15.0053 9.97637 14.9348 9.97637C14.3294 9.97637 13.7239 9.9798 13.119 9.97491C12.6861 9.97148 12.4607 9.7396 12.4597 9.30615C12.4582 8.56402 12.4582 7.82188 12.4597 7.07975C12.4607 6.59885 12.7277 6.33223 13.2109 6.33076C13.7899 6.3288 14.3695 6.33027 14.9485 6.33027C15.018 6.33027 15.0874 6.33027 15.1603 6.33027V4.64983C15.0864 4.64983 15.0234 4.64983 14.9598 4.64983C14.3739 4.64983 13.788 4.64836 13.2026 4.64983C11.7946 4.65472 10.7822 5.66983 10.7793 7.07926C10.7778 7.82139 10.7803 8.56353 10.7783 9.30566C10.7774 9.74106 10.5529 9.97001 10.1191 9.97295C9.51363 9.97686 8.90867 9.97393 8.30322 9.97393C8.23328 9.97393 8.16334 9.97393 8.08363 9.97393V11.6573C8.17019 11.6573 8.24062 11.6573 8.31104 11.6573C8.89008 11.6573 9.46962 11.6563 10.0487 11.6573C10.57 11.6583 10.7788 11.8701 10.7788 12.395C10.7788 14.6669 10.7734 16.9389 10.7842 19.2103C10.7862 19.5733 10.6835 19.8399 10.3494 19.9989H2.14794C2.1186 19.9876 2.08974 19.9705 2.05942 19.9651C1.28867 19.8369 0.698374 19.4348 0.323756 18.7558C0.17117 18.4799 0.105636 18.1545 0 17.8512ZM13.6457 18.812C13.7254 18.8155 13.789 18.8209 13.8525 18.8209C15.0502 18.8209 16.248 18.8228 17.4457 18.8209C18.2956 18.8194 18.8189 18.2945 18.8189 17.4413C18.8199 12.4811 18.8199 7.52053 18.8189 2.5604C18.8189 1.70623 18.2966 1.17935 17.4466 1.17935C12.4803 1.17837 7.51388 1.17837 2.5475 1.18082C2.39932 1.18082 2.24624 1.19549 2.10441 1.23414C1.51314 1.39558 1.17863 1.88039 1.17863 2.56333C1.17814 7.5171 1.17814 12.4709 1.17863 17.4246C1.17863 18.3028 1.69703 18.8209 2.57489 18.8209C4.8402 18.8218 7.10502 18.8209 9.37034 18.8209C9.43978 18.8209 9.50972 18.8209 9.58699 18.8209V12.8422C8.90916 12.8422 8.24551 12.8437 7.58234 12.8417C7.11432 12.8402 6.88348 12.6118 6.8825 12.1465C6.88055 11.261 6.88055 10.3761 6.8825 9.49059C6.88348 9.02388 7.11383 8.79444 7.57941 8.79346C8.17802 8.79199 8.77711 8.79346 9.37572 8.79346C9.44467 8.79346 9.51412 8.79346 9.60166 8.79346C9.60166 8.69806 9.60166 8.6281 9.60166 8.55815C9.60313 8.00485 9.59237 7.45106 9.60753 6.89825C9.65986 5.01771 11.1564 3.51974 13.0329 3.47865C13.9244 3.45908 14.8165 3.4718 15.708 3.47327C16.1144 3.47425 16.3536 3.70662 16.3555 4.1156C16.3609 5.03337 16.3609 5.95113 16.3555 6.86938C16.3531 7.27739 16.1159 7.50585 15.7056 7.5083C15.0938 7.51221 14.482 7.50927 13.8702 7.50927C13.8002 7.50927 13.7308 7.50927 13.6496 7.50927V8.79395C13.7273 8.79395 13.7968 8.79395 13.8662 8.79395C14.4648 8.79395 15.0639 8.79248 15.6625 8.79395C16.1257 8.79541 16.356 9.02681 16.357 9.49401C16.359 10.3726 16.3585 11.2518 16.357 12.1304C16.3565 12.6186 16.1296 12.8417 15.6347 12.8427C15.0424 12.8437 14.4502 12.8427 13.8579 12.8437C13.7895 12.8437 13.7205 12.85 13.6457 12.8539V18.8125V18.812Z" fill="white"/>
            </g>
            <defs>
              <clipPath id="clip0_20_2363">
                <rect width="20" height="20" fill="white"/>
              </clipPath>
            </defs>
          </svg>
          </a>
          <?php } ?>
          <?php $instagram = get_field('instagram', 'option'); if($instagram != NULL){ ?>
          <a href="<?php echo $instagram; ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <g clip-path="url(#clip0_20_2365)">
              <g mask="url(#mask0_20_2365)">
                <path d="M10 1.80078C12.6719 1.80078 12.9883 1.8125 14.0391 1.85937C15.0156 1.90235 15.543 2.06641 15.8945 2.20313C16.3594 2.38281 16.6953 2.60156 17.043 2.94922C17.3945 3.30078 17.6094 3.63281 17.7891 4.09765C17.9258 4.44922 18.0898 4.98047 18.1328 5.95313C18.1797 7.00781 18.1915 7.32422 18.1915 9.99218C18.1915 12.6641 18.1797 12.9805 18.1328 14.0313C18.0898 15.0078 17.9258 15.5352 17.7891 15.8867C17.6094 16.3515 17.3906 16.6875 17.043 17.0352C16.6914 17.3867 16.3594 17.6015 15.8945 17.7813C15.543 17.918 15.0117 18.082 14.0391 18.125C12.9844 18.1719 12.668 18.1836 10 18.1836C7.32813 18.1836 7.01172 18.1719 5.96094 18.125C4.98437 18.082 4.45704 17.918 4.10547 17.7813C3.64063 17.6015 3.30469 17.3828 2.95703 17.0352C2.60547 16.6836 2.39063 16.3515 2.21094 15.8867C2.07422 15.5352 1.91015 15.0039 1.86719 14.0313C1.82031 12.9765 1.80859 12.6602 1.80859 9.99218C1.80859 7.32031 1.82031 7.00391 1.86719 5.95313C1.91015 4.97656 2.07422 4.44922 2.21094 4.09765C2.39063 3.63281 2.60937 3.29687 2.95703 2.94922C3.30859 2.59765 3.64063 2.38281 4.10547 2.20313C4.45704 2.06641 4.98828 1.90235 5.96094 1.85937C7.01172 1.8125 7.32813 1.80078 10 1.80078ZM10 0C7.28515 0 6.94531 0.0117187 5.87891 0.0585937C4.81641 0.105469 4.08594 0.277344 3.45313 0.523437C2.79297 0.78125 2.23437 1.12109 1.67969 1.67969C1.12109 2.23437 0.78125 2.79297 0.523437 3.44922C0.277344 4.08594 0.105469 4.8125 0.0585937 5.875C0.0117187 6.94531 0 7.28515 0 10C0 12.7148 0.0117187 13.0547 0.0585937 14.1211C0.105469 15.1836 0.277344 15.9141 0.523437 16.5469C0.78125 17.207 1.12109 17.7656 1.67969 18.3203C2.23437 18.875 2.79297 19.2187 3.44922 19.4726C4.08594 19.7187 4.8125 19.8906 5.875 19.9375C6.94141 19.9844 7.28125 19.9961 9.99609 19.9961C12.7109 19.9961 13.0508 19.9844 14.1172 19.9375C15.1797 19.8906 15.9102 19.7187 16.543 19.4726C17.1992 19.2187 17.7578 18.875 18.3125 18.3203C18.8672 17.7656 19.2109 17.207 19.4648 16.5508C19.7109 15.9141 19.8828 15.1875 19.9297 14.125C19.9765 13.0586 19.9883 12.7187 19.9883 10.0039C19.9883 7.28906 19.9765 6.94922 19.9297 5.88281C19.8828 4.82031 19.7109 4.08985 19.4648 3.45703C19.2187 2.79297 18.8789 2.23437 18.3203 1.67969C17.7656 1.125 17.207 0.78125 16.5508 0.527344C15.9141 0.28125 15.1875 0.109375 14.125 0.0625C13.0547 0.0117187 12.7148 0 10 0Z" fill="white"/>
                <path d="M10.001 4.86426C7.16504 4.86426 4.86426 7.16504 4.86426 10.001C4.86426 12.8369 7.16504 15.1377 10.001 15.1377C12.8369 15.1377 15.1377 12.8369 15.1377 10.001C15.1377 7.16504 12.8369 4.86426 10.001 4.86426ZM10.001 13.333C8.16113 13.333 6.66895 11.8408 6.66895 10.001C6.66895 8.16113 8.16113 6.66895 10.001 6.66895C11.8408 6.66895 13.333 8.16113 13.333 10.001C13.333 11.8408 11.8408 13.333 10.001 13.333Z" fill="white"/>
                <path d="M16.5391 4.66016C16.5391 5.32423 16 5.85938 15.3398 5.85938C14.6758 5.85938 14.1406 5.32032 14.1406 4.66016C14.1406 3.9961 14.6797 3.46094 15.3398 3.46094C16 3.46094 16.5391 4 16.5391 4.66016Z" fill="white"/>
              </g>
            </g>
            <defs>
              <clipPath id="clip0_20_2365">
                <rect width="20" height="20" fill="white"/>
              </clipPath>
            </defs>
          </svg>
          </a>
          <?php } ?>
          <?php $twitter = get_field('twitter', 'option'); if($twitter != NULL){ ?>
          <a href="<?php echo $twitter; ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M0.0104209 19.9996C0.0104209 19.9995 0.0104546 19.9994 0.010516 19.9993C0.474489 19.4543 0.93572 18.9065 1.40298 18.3648C3.44164 16.0008 5.48195 13.639 7.52115 11.2762V11.2762C7.60058 11.1836 7.6035 11.0474 7.53428 10.947C5.05874 7.35641 2.58501 3.76698 0.0964624 0.156652C0.0537354 0.0946644 0.0941905 0.00467905 0.169477 0.00467905V0.00467905C2.0041 0.00467905 3.83873 0.00577247 5.67336 0.000852091C5.8039 0.000852091 5.86916 0.0489625 5.93827 0.149557C7.54693 2.48838 9.15888 4.82556 10.7703 7.16274V7.16274C10.8376 7.26014 10.9802 7.26522 11.0576 7.17568C11.3382 6.8514 11.6119 6.53573 11.8848 6.21966C13.6174 4.2116 15.3516 2.20518 17.0793 0.192747C17.2022 0.0495092 17.325 -0.004615 17.511 0.000305382V0.000305382C18.0863 0.0155707 18.3959 0.680632 18.0199 1.11633C15.9385 3.52829 13.8751 5.91933 11.8098 8.31302C11.7305 8.4049 11.7197 8.53965 11.7888 8.6394V8.6394C14.3567 12.3652 16.9247 16.091 19.492 19.8174V19.8174C19.5455 19.8947 19.4816 20 19.3876 20H13.8971C13.8131 20 13.7404 19.9526 13.6925 19.8836V19.8836C11.9676 17.3802 10.2427 14.8773 8.51717 12.3745V12.3745C8.46861 12.3047 8.36371 12.3069 8.3073 12.3705C8.28801 12.3923 8.26924 12.4136 8.25062 12.4352C6.8586 14.048 5.46604 15.6597 4.07567 17.2736C3.4115 18.0442 2.7493 18.8169 2.08639 19.5888C1.86221 19.8499 1.53521 20 1.19111 20H0.0108196C0.0105994 20 0.0104209 19.9998 0.0104209 19.9996V19.9996ZM2.58868 1.30113C2.48739 1.30053 2.42412 1.41448 2.48182 1.49774V1.49774C6.48126 7.20046 10.4812 12.9026 14.4779 18.6075C14.5586 18.7229 14.6441 18.7623 14.7823 18.7612C15.5266 18.7541 16.2703 18.7584 17.0146 18.7573V18.7573C17.1115 18.7573 17.1653 18.6437 17.1105 18.5638C17.0963 18.543 17.0824 18.5228 17.0683 18.5026C13.1441 12.9059 9.21647 7.31199 5.3026 1.70877C5.08924 1.40371 4.88192 1.27086 4.50238 1.28999C3.87546 1.32175 3.24591 1.30504 2.58868 1.30113Z" fill="white"/>
          </svg>
          </a>
          <?php } ?>
          <?php $youtube = get_field('youtube', 'option'); if($youtube != NULL){ ?>
          <a href="<?php echo $youtube; ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="22" height="16" viewBox="0 0 22 16" fill="none">
            <path d="M21.8699 9.9348C21.8424 10.3603 21.8143 10.7853 21.7883 11.2108C21.7483 11.8577 21.701 12.5014 21.5366 13.1337C21.1742 14.5295 20.348 15.4552 18.889 15.705C18.3123 15.8035 17.7196 15.8247 17.1331 15.8449C15.218 15.9097 13.302 16.0144 11.3869 15.9983C9.02213 15.9781 6.65786 15.8641 4.29461 15.7656C3.58746 15.7361 2.89747 15.5811 2.28703 15.1831C1.54244 14.6974 1.15455 13.9806 0.94136 13.1462C0.677738 12.1137 0.674099 11.0554 0.640302 10.0027C0.573746 7.92018 0.569585 5.83559 0.777051 3.75982C0.860765 2.92588 1.07343 2.11267 1.60848 1.43422C2.1352 0.765619 2.83299 0.340616 3.68002 0.258726C4.78702 0.151438 5.90079 0.0762855 7.01247 0.0550353C9.24624 0.0120167 11.481 -0.0149348 13.7148 0.00890687C15.2976 0.0254923 16.8809 0.118267 18.4621 0.211561C19.4817 0.271683 20.3459 0.68943 20.9668 1.52389C21.3323 2.01575 21.5299 2.59002 21.6094 3.18606C21.715 3.97698 21.7592 4.7762 21.8289 5.5723C21.844 5.74334 21.8569 5.91437 21.8705 6.08541V9.93532L21.8699 9.9348ZM11.7015 1.17818C9.74385 1.22535 8.25623 1.25074 6.76965 1.3005C5.86439 1.33056 4.95809 1.37514 4.05595 1.45547C3.18657 1.5327 2.56053 1.95926 2.26207 2.8217C2.04941 3.43692 1.98077 4.06924 1.94385 4.71037C1.8175 6.90277 1.80814 9.09568 1.94957 11.287C1.98597 11.8478 2.07852 12.4086 2.19136 12.9596C2.26519 13.3213 2.41754 13.6645 2.70248 13.934C3.07374 14.2849 3.52819 14.4357 4.01643 14.4828C4.74594 14.5533 5.47701 14.6145 6.20912 14.644C9.55614 14.7772 12.9042 14.8089 16.2517 14.6508C17.053 14.6129 17.8563 14.5772 18.6519 14.4834C19.3845 14.3973 19.9014 13.9931 20.1754 13.2814C20.4354 12.6056 20.4998 11.9043 20.5414 11.1943C20.6517 9.31232 20.66 7.42987 20.5768 5.54742C20.5394 4.7026 20.5456 3.84896 20.2981 3.02591C20.1676 2.5921 19.9981 2.18834 19.6159 1.8981C19.163 1.55447 18.6404 1.44459 18.0976 1.4223C15.8098 1.32849 13.5214 1.24763 11.702 1.17974L11.7015 1.17818Z" fill="white"/>
            <path d="M8.53878 7.77453C8.53878 6.96029 8.53722 6.14657 8.53878 5.33232C8.54086 4.53466 9.20433 4.14283 9.90993 4.52637C11.4147 5.34424 12.9179 6.16574 14.4196 6.9888C14.9957 7.30444 15.133 7.92225 14.7253 8.36643C14.639 8.46076 14.5246 8.53643 14.4107 8.59759C12.9086 9.40613 11.4053 10.2121 9.90057 11.0149C9.1929 11.3922 8.54086 10.9978 8.53878 10.195C8.53722 9.38799 8.53878 8.581 8.53878 7.7735V7.77453ZM9.78929 9.66735C10.966 9.03659 12.1125 8.4224 13.2944 7.78853C12.112 7.14377 10.9613 6.51611 9.78929 5.87653V9.66683V9.66735Z" fill="white"/>
          </svg>
          </a>
          <?php } ?>
        </div>
      </div>
      <div>
        <?php
        $locations = get_nav_menu_locations();
        $menu_id = isset( $locations[ 'quick-menu' ] ) ? $locations[ 'quick-menu' ] : null;
        if ( $menu_id ) {
            $menu = wp_get_nav_menu_object( $menu_id );
            echo '<p class="text-lg text-secondary font-semibold mb-2 md:mb-4 xl:mb-7 text-nowrap">' . esc_html( $menu->name ) . '</p>';
        }
        ?>
        <ul class="text-white flex flex-col gap-1 lg:gap-4">
          <?php
          wp_nav_menu(
              array(
                  'theme_location' => 'quick-menu',
                  'container' => false,
                  'items_wrap' => '%3$s',
              )
          );
          ?>
        </ul>
      </div>
      <div>
        <?php
        $locations = get_nav_menu_locations();
        $menu_id = isset( $locations[ 'useful-menu' ] ) ? $locations[ 'useful-menu' ] : null;
        if ( $menu_id ) {
            $menu = wp_get_nav_menu_object( $menu_id );
            echo '<p class="text-lg text-secondary font-semibold mb-2 md:mb-4 xl:mb-7 text-nowrap">' . esc_html( $menu->name ) . '</p>';
        }
        ?>
        <ul class="text-white flex flex-col gap-1 lg:gap-4">
          <?php
          wp_nav_menu(
              array(
                  'theme_location' => 'useful-menu',
                  'container' => false,
                  'items_wrap' => '%3$s',
              )
          );
          ?>
        </ul>
      </div>
      <?php
      $newsletter_display = get_field( 'newsletter_display', 'option' );
      if ( $newsletter_display ) {
          if ( function_exists( 'get_field' ) ) {
              $newsletter = get_field( 'newsletter', 'option' );
              $subtitle = $newsletter[ 'subtitle' ];
              $title = $newsletter[ 'title' ];
              $static_form = $newsletter[ 'static_form' ];
              $iframe = $newsletter[ 'iframe' ];
              ?>
      <div class="max-w-115">
        <?php if($title != NULL) { ?>
        <p class="text-lg text-secondary font-semibold mb-2 md:mb-4 xl:mb-7 text-nowrap"><?php echo $title; ?></p>
        <?php } ?>
        <?php if($subtitle != NULL) { ?>
        <p><?php echo $subtitle; ?></p>
        <?php } ?>
        <?php if($static_form) { ?>
        <form class="search-wrapper bg-terrtiary/10 flex rounded-[5px] overflow-hidden mt-5">
          <input type="text" class="input-wrapper w-full pl-5 bg-white/10 placeholder:text-white" placeholder="Enter Your Address" required>
          <button type="submit" class="kt-btn kt-btn-secondary subscribe-btn border-0!">Subscribe</button>
        </form>
        <?php } else { echo $iframe; }?>
      </div>
      <?php } } ?>
    </div>
    <div class="text-center text-sm py-5 border-t border-t-white/15 mt-10">
      <?php
      $company_name_display = get_field( 'company_name_display', 'option' );
      $copyright = get_field( 'copyright', 'option' );
      $all_right = get_field( 'all_right', 'option' );
      $copyright_area = get_field( 'copyright_area', 'option' );

      if ( $company_name_display == 1 ) {
          echo "<p>" . $copyright . " " . get_bloginfo() . ". " . $all_right . "</p>";
      } else {
          echo "<p>" . $copyright_area . "</p>";
      }
      ?>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>