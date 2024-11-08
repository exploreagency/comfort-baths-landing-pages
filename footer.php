<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package comfort-baths-lps
 */

$footer_logo = get_field( 'footer_logo', 'options' );
$footer_schedule_link = get_field( 'footer_schedule_link', 'options' );
$headquarters_details = get_field( 'headquarters_details', 'options' );
$google_score = get_field( 'google_rating', 'options' );
$google_reviews_amount = get_field( 'google_reviews_amount', 'options' );
$copyright = get_field( 'copyright', 'options' );

$socials_nav = get_field( 'socials', 'options' );
$legal_nav = get_field( 'legal', 'options' );
?>

  <?php
  if ( $footer_schedule_link ) :
    $url = $footer_schedule_link['url'];
    $label = $footer_schedule_link['title'];
    $target = $footer_schedule_link['target'] ? $footer_schedule_link['target'] : '_self';
  ?>
  <div
    class="
      [ sticky bottom-0 w-full z-40 ]
    "
  >
    <a
      href="<?php echo esc_url( $url ); ?>"
      target="<?php echo esc_attr( $target ); ?>"
      <?php
      if ( esc_attr( $target ) == '_blank' ) :
      ?>
      rel="noopener noreferrer"
      <?php
      endif;
      ?>
      class="
        [ flex flex-row justify-center items-center space-x-4 w-full bg-primary py-4 text-white text-center transition-all ]
        [ hover:bg-secondary hover:text-white ]
      "
    >
      <span>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
          <mask id="mask0_3468_3185" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="24">
            <rect width="24" height="24" fill="#D9D9D9"/>
          </mask>
          <g mask="url(#mask0_3468_3185)">
            <path d="M2 20V4H22V20H2ZM12 13L4 8V18H20V8L12 13ZM12 11L20 6H4L12 11ZM4 8V6V18V8Z" fill="currentColor"/>
          </g>
        </svg>
      </span>
      <span
        class="
          [ font-bold uppercase ]
        "
      >
        <?php echo esc_html( $label ); ?>
      </span>
    </a>
  </div>
  <?php
  endif;
  ?>

	<footer
		class="
			[ w-full my-16 ]
			[ lg:my-24 ]
			[ xl:my-32 ]
		"
	>
		<div
			class="
				[ container mx-auto px-4 ]
			"
		>
      <div
        class="
          [ flex flex-col justify-center items-center space-y-8 w-full ]
        "
      >
        <div
          class="
            [ grid grid-cols-1 gap-6 w-full ]
            [ sm:grid-cols-2 ]
            [ lg:grid-cols-4 lg:gap-10 ]
            [ xl:gap-20 ]
          "
        >
          <div
            class="
              [ flex flex-col justify-start items-center space-y-4 w-full ]
              [ sm:items-start ]
            "
          >
            <img
              src="<?php echo esc_url( $footer_logo['url'] ); ?>"
              alt="<?php echo esc_attr( $footer_logo['alt'] ); ?>"
              class="
                [ max-w-24 w-full h-auto object-contain ]
                [ lg:max-w-32 ]
              "
            />
          </div>
          <div
            class="
              [ flex flex-col justify-start items-center space-y-4 w-full ]
              [ sm:items-start ]
            "
          >
            <div
              class="
                [ wysiwyg-content ]
                [ flex flex-col justify-start items-center space-y-6 w-full text-secondary ]
                [ sm:items-start ]
              "
            >
              <?php echo $headquarters_details; ?>
            </div>
          </div>
          <div
            class="
              [ flex flex-col justify-start items-center space-y-4 w-full ]
              [ sm:items-start ]
            "
          >
            <svg width="137" height="22" viewBox="0 0 137 22" fill="none" xmlns="http://www.w3.org/2000/svg">
              <mask id="mask0_3305_294" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="23" height="22">
                <rect x="0.791016" width="21.4737" height="21.4737" fill="#FFC221"/>
              </mask>
              <g mask="url(#mask0_3305_294)">
                <path d="M6.00245 18.7891L7.45639 12.5035L2.58008 8.2759L9.02218 7.71669L11.5274 1.78906L14.0327 7.71669L20.4748 8.2759L15.5985 12.5035L17.0524 18.7891L11.5274 15.4562L6.00245 18.7891Z" fill="#FFC221"/>
              </g>
              <mask id="mask1_3305_294" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="29" y="0" width="22" height="22">
                <rect x="29.4229" width="21.4737" height="21.4737" fill="#FFC221"/>
              </mask>
              <g mask="url(#mask1_3305_294)">
                <path d="M34.6343 18.7891L36.0882 12.5035L31.2119 8.2759L37.654 7.71669L40.1593 1.78906L42.6645 7.71669L49.1067 8.2759L44.2303 12.5035L45.6843 18.7891L40.1593 15.4562L34.6343 18.7891Z" fill="#FFC221"/>
              </g>
              <mask id="mask2_3305_294" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="58" y="0" width="22" height="22">
                <rect x="58.0537" width="21.4737" height="21.4737" fill="#FFC221"/>
              </mask>
              <g mask="url(#mask2_3305_294)">
                <path d="M63.2651 18.7891L64.7191 12.5035L59.8428 8.2759L66.2849 7.71669L68.7901 1.78906L71.2954 7.71669L77.7375 8.2759L72.8612 12.5035L74.3151 18.7891L68.7901 15.4562L63.2651 18.7891Z" fill="#FFC221"/>
              </g>
              <mask id="mask3_3305_294" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="86" y="0" width="23" height="22">
                <rect x="86.6855" width="21.4737" height="21.4737" fill="#FFC221"/>
              </mask>
              <g mask="url(#mask3_3305_294)">
                <path d="M91.897 18.7891L93.3509 12.5035L88.4746 8.2759L94.9167 7.71669L97.422 1.78906L99.9272 7.71669L106.369 8.2759L101.493 12.5035L102.947 18.7891L97.422 15.4562L91.897 18.7891Z" fill="#FFC221"/>
              </g>
              <mask id="mask4_3305_294" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="115" y="0" width="22" height="22">
                <rect x="115.317" width="21.4737" height="21.4737" fill="#FFC221"/>
              </mask>
              <g mask="url(#mask4_3305_294)">
                <path d="M120.529 18.7891L121.983 12.5035L117.106 8.2759L123.549 7.71669L126.054 1.78906L128.559 7.71669L135.001 8.2759L130.125 12.5035L131.579 18.7891L126.054 15.4562L120.529 18.7891Z" fill="#FFC221"/>
              </g>
            </svg>
            <div
              class="
                [ flex flex-col justify-start items-center space-y w-full ]
                [ sm:items-start ]
              "
            >
              <p
                class="
                  [ text-secondary font-bold ]
                "
              >
                <?php echo $google_score; ?>
              </p>
              <p
                class="
                  [ text-secondary ]
                "
              >
                <?php echo $google_reviews_amount; ?>
              </p>
            </div>
          </div>
          <div
            class="
              [ flex flex-col justify-start items-center space-y-4 w-full ]
              [ sm:items-start ]
            "
          >
            <div
              class="
                [ flex flex-row justify-center items-center space-x-4 w-full ]
                [ sm:justify-start ]
              "
            >
              <?php
              foreach ( $socials_nav as $social ) :
                $icon = $social['social_icon'];
                $link = $social['social_link'];

                $url = $link['url'];
                $label = $link['title'];
                $target = $link['target'] ? $link['target'] : '_self';
              ?>
                <a
                  href="<?php echo esc_url( $url ); ?>"
                  target="<?php echo esc_attr( $target ); ?>"
                  <?php
                  if ( esc_attr( $target ) == '_blank' ) :
                  ?>
                  rel="noopener noreferrer"
                  <?php
                  endif;
                  ?>
                  aria-label="<?php echo esc_html( $label ); ?>"
                  class="
                    [ flex justify-center items-center w-12 h-12 rounded-full bg-primary transition-all ]
                    [ hover:bg-secondary ]
                  "
                >
                  <img
                    src="<?php echo esc_url( $icon['url'] ); ?>"
                    alt="<?php echo esc_attr( $icon['alt'] ); ?>"
                    class="
                      [ max-w-6 w-full max-h-6 object-contain ]
                    "
                  />
                </a>
              <?php
              endforeach;
              ?>
            </div>
            <div
              class="
                [ flex flex-row justify-center items-center space-x-4 w-full ]
                [ sm:justify-start ]
              "
            >
              <?php
              foreach ( $legal_nav as $legal ) :
                $link = $legal['legal_link'];

                $url = $link['url'];
                $label = $link['title'];
                $target = $link['target'] ? $link['target'] : '_self';
              ?>
                <a
                  href="<?php echo esc_url( $url ); ?>"
                  target="<?php echo esc_attr( $target ); ?>"
                  <?php
                  if ( esc_attr( $target ) == '_blank' ) :
                  ?>
                  rel="noopener noreferrer"
                  <?php
                  endif;
                  ?>
                  class="
                    [ text-sm text-secondary transition-all ]
                    [ hover:text-primary ]
                  "
                >
                  <?php echo esc_html( $label ); ?>
                </a>
              <?php
              endforeach;
              ?>
            </div>
            <p
              class="
                [ text-sm text-secondary text-center ]
                [ sm:text-left ]
              "
            >
              <?php echo $copyright; ?>
            </p>
          </div>
        </div>
        <p
          class="
            [ text-secondary text-center ]
          "
        >
          50% off installation is equal to 15% off the retail price. For qualified buyers. See store for more details.
        </p>
      </div>
		</div>
	</footer>

<?php wp_footer(); ?>

</body>
</html>
