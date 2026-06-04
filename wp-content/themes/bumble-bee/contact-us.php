<?php
/*
Template Name: Contact Us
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



<?php
if ( have_rows( 'contact', 'option' ) ) {
  while ( have_rows( 'contact', 'option' ) ) {
  the_row();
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
  $business_google_location = get_sub_field( "business_google_location" );
  $contact_iframe = get_sub_field( "contact_iframe" );
?>

<section class="pt-8 md:pt-12 lg:pt-18 xl:pt-20 2xl:pt-24 pb-8 md:pb-12 lg:pb-18 xl:pb-20 2xl:pb-24">
    <div class="container">
      <div class="bg-terrtiary grid grid-cols-1 lg:grid-cols-2 gap-y-5 rounded-[40px] p-4 sm:p-8 lg:p-12 xl:p-15">
          <div>
              <div class="max-w-112.5">
                  <?php if($tagline != NULL){ ?>
                  <div><span class="kt-badge kt-badge-secondary"><?php echo $tagline; ?></span></div>
                  <?php } ?>
                  <?php if($title != NULL){ ?>
                  <h5 class="font-bold text-[#252525] mt-4 mb-4"><?php echo $title; ?></h5>
                  <?php } ?>
                  <?php if($description != NULL){ ?>
                  <p><?php echo $description; ?></p>
                  <?php } ?>
              </div>
              <div class="flex flex-col md:flex-row lg:flex-col gap-4 md:gap-6 lg:gap-15 mt-4 xl:mt-14">
                  <?php if($contact_number != NULL){ ?>
                  <div class="flex gap-7 md:gap-2 lg:gap-7 items-center">
                      <svg width="42" height="42" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M8.26 4.66667C8.4 6.74333 8.75 8.77333 9.31 10.71L6.51 13.51C5.55333 10.71 4.94667 7.74667 4.73667 4.66667H8.26ZM31.2667 32.7133C33.25 33.2733 35.28 33.6233 37.3333 33.7633V37.24C34.2533 37.03 31.29 36.4233 28.4667 35.49L31.2667 32.7133ZM10.5 0H2.33333C1.05 0 0 1.05 0 2.33333C0 24.2433 17.7567 42 39.6667 42C40.95 42 42 40.95 42 39.6667V31.5233C42 30.24 40.95 29.19 39.6667 29.19C36.7733 29.19 33.95 28.7233 31.3367 27.86C31.1033 27.7667 30.8467 27.7433 30.6133 27.7433C30.0067 27.7433 29.4233 27.9767 28.9567 28.42L23.8233 33.5533C17.22 30.17 11.8067 24.78 8.44667 18.1767L13.58 13.0433C14.2333 12.39 14.42 11.48 14.1633 10.6633C13.3 8.05 12.8333 5.25 12.8333 2.33333C12.8333 1.05 11.7833 0 10.5 0Z" fill="var(--color-secondary)" />
                      </svg>
                      <div>
                          <p class="text-secondary font-semibold text-xl">Phone</p>
                          <a class="text-primary font-bold" href="tel:<?php echo clean_phone_number($contact_number); ?>"><?php echo $contact_number; ?></a>
                      </div>
                  </div>
                  <?php } ?>
                  <?php if($email_address != NULL){ ?>
                  <div class="flex gap-7 md:gap-2 lg:gap-7 items-center">
                      <svg width="42" height="32" viewBox="0 0 42 32" fill="none"
                          xmlns="http://www.w3.org/2000/svg">
                          <path
                              d="M37.8 0H4.2C1.89 0 0.021 1.785 0.021 3.96667L0 27.7667C0 29.9483 1.89 31.7333 4.2 31.7333H37.8C40.11 31.7333 42 29.9483 42 27.7667V3.96667C42 1.785 40.11 0 37.8 0ZM37.8 27.7667H4.2V7.93333L21 17.85L37.8 7.93333V27.7667ZM21 13.8833L4.2 3.96667H37.8L21 13.8833Z"
                              fill="var(--color-secondary)" />
                      </svg>
                      <div>
                          <p class="text-secondary font-semibold text-xl">Email</p>
                          <a class="text-primary font-bold" href="mailto:<?php echo $email_address; ?>"><?php echo $email_address; ?></a>
                      </div>
                  </div>
                  <?php } ?>
                  <?php if($business_address != NULL){ ?>
                  <div class="flex gap-7 md:gap-2 lg:gap-7 items-center">
                    <svg width="30" height="42" viewBox="0 0 30 42" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M14.7 0C6.573 0 0 6.573 0 14.7C0 25.725 14.7 42 14.7 42C14.7 42 29.4 25.725 29.4 14.7C29.4 6.573 22.827 0 14.7 0ZM4.2 14.7C4.2 8.904 8.904 4.2 14.7 4.2C20.496 4.2 25.2 8.904 25.2 14.7C25.2 20.748 19.152 29.799 14.7 35.448C10.332 29.841 4.2 20.685 4.2 14.7Z"
                            fill="var(--color-secondary)" />
                        <path
                            d="M14.6992 19.9517C17.5987 19.9517 19.9492 17.6012 19.9492 14.7017C19.9492 11.8022 17.5987 9.45166 14.6992 9.45166C11.7997 9.45166 9.44922 11.8022 9.44922 14.7017C9.44922 17.6012 11.7997 19.9517 14.6992 19.9517Z"
                            fill="var(--color-secondary)" />
                    </svg>
                      <div>
                          <p class="text-secondary font-semibold text-xl">Address</p>
                          <a class="text-primary font-bold" href="<?php echo $business_address_link; ?>" target="_blank"><?php echo $business_address; ?></a>
                      </div>
                  </div>
                  <?php } ?>
              </div>
          </div>
          <div class="rounded-3xl p-5 md:p-10 xl:p-12.5 bg-white">
            <?php if($contact_title != NULL){ ?>
            <p class="font-semibold text-primary text-xl mb-1"><?php echo $contact_title; ?></p>
            <?php } ?>
            <?php if($contact_description != NULL){ ?>
            <p class="text-primary mb-7"><?php echo $contact_description; ?> </p>
            <?php } ?>
                  <?php if($static_form == 1){ ?>
                  <form>
                      <div class="grid md:grid-cols-2 gap-6 mb-7.5">
                          <div class="flex flex-col">
                              <label class="text-primary text-sm font-semibold">First Name</label>
                              <input type="text" class="kt-input border-[#7A7A7A]! placeholder:text-[#7A7A7A]/60!" placeholder="First Name Here">
                          </div>
                          <div class="flex flex-col">
                              <label class="text-primary text-sm font-semibold">Last Name</label>
                              <input type="text" class="kt-input border-[#7A7A7A]! placeholder:text-[#7A7A7A]/60!" placeholder="Last Name Here">
                          </div>
                          <div class="flex flex-col">
                              <label class="text-primary text-sm font-semibold">Email Address</label>
                              <input type="email" class="kt-input border-[#7A7A7A]! placeholder:text-[#7A7A7A]/60!" placeholder="Your Email">
                          </div>
                          <div class="flex flex-col">
                              <label class="text-primary text-sm font-semibold">Subject</label>
                              <input type="text" class="kt-input border-[#7A7A7A]! placeholder:text-[#7A7A7A]/60!" placeholder="Your Subject">
                          </div>
                          <div class="md:col-span-2 flex flex-col">
                              <label class="text-primary text-sm font-semibold">Comments / Questions</label>
                              <textarea class="kt-textarea rounded-[10px]! border-[#7A7A7A]! placeholder:text-[#7A7A7A]/60!" rows="4" placeholder="Comments"></textarea>
                          </div>
                      </div>
                      <button type="submit" class="kt-btn kt-btn-secondary">Send Message</button>
                  </form>
                  <div class="rounded-lg overflow-hidden">
                  <?php } else { echo $contact_iframe; } ?>
                  </div>
              </div>
          </div>
        </div>
    </div>
</section>

<?php if($business_google_location != NULL){ ?>

<section id="map">
    <div class="container">
        <div class="map-iframe"> <?php echo $business_google_location; ?> </div>
    </div>
</section>

<?php } ?>
<?php } } ?>
<?php get_footer(); ?>