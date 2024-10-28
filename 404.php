<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package comfort-baths-lps
 */

get_header();
?>

	<?php
	$header_logo = get_field( 'header_logo', 'options' );
	$estimate_link = get_field( 'estimate_link', 'options' );
	$phone_number = get_field( 'phone_number', 'options' );
	?>
	<header
		class="
			[ sticky top-0 left-0 w-full bg-black z-50 ]
		"
	>
		<div
			class="
				[ container mx-auto p-4 ]
			"
		>
			<div
				class="
					[ flex flex-row justify-between items-center w-full ]
				"
			>
				<img
					src="<?php echo esc_url( $header_logo['url'] ); ?>"
					alt="<?php echo esc_attr( $header_logo['alt'] ); ?>"
					class="
						[ max-w-24 w-full h-auto object-contain ]
						[ lg:max-w-32 ]
					"
				/>
				<div
					class="
						[ hidden ]
						[ lg:flex lg:flex-row lg:justify-end lg:items-center lg:space-x-6 ]
					"
				>
					<?php
					if ( $estimate_link ) :
						$url = $estimate_link['url'];
						$label = $estimate_link['title'];
						$target = $estimate_link['target'] ? $estimate_link['target'] : '_self';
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
							[ group px-6 py-4 border border-primary rounded-lg bg-primary text-sm text-white uppercase font-bold transition-all ]
							[ md:text-base ]
							[ hover:bg-secondary hover:border-secondary hover:text-white ]
						"
					>
						<?php echo esc_html( $label ); ?>
					</a>
					<?php
					endif;
					?>
					<?php
					if ( $phone_number ) :
						$url = $phone_number['url'];
						$label = $phone_number['title'];
						$target = $phone_number['target'] ? $phone_number['target'] : '_self';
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
							[ group px-6 py-4 border border-primary rounded-lg bg-transparent text-sm text-white uppercase font-bold transition-all ]
							[ md:text-base ]
							[ hover:bg-primary hover:text-white ]
						"
					>
						<?php echo esc_html( $label ); ?>
					</a>
					<?php
					endif;
					?>
				</div>
				<?php
				if ( $phone_number ) :
					$url = $phone_number['url'];
					$label = $phone_number['title'];
					$target = $phone_number['target'] ? $phone_number['target'] : '_self';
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
						[ transition-all ]
						[ lg:hidden ]
						[ hover:opacity-60 ]
					"
				>
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
						<path d="M22.6 24C19.8222 24 17.0722 23.4 14.35 22.2C11.6278 21 9.15556 19.2889 6.93333 17.0667C4.71111 14.8444 3 12.3778 1.8 9.66667C0.6 6.95556 0 4.2 0 1.4V0H7.86667L9.1 6.7L5.3 10.5333C5.78889 11.4 6.33333 12.2222 6.93333 13C7.53333 13.7778 8.17778 14.5 8.86667 15.1667C9.51111 15.8111 10.2167 16.4278 10.9833 17.0167C11.75 17.6056 12.5778 18.1556 13.4667 18.6667L17.3333 14.8L24 16.1667V24H22.6ZM4.03333 8L6.23333 5.8L5.66667 2.66667H2.7C2.81111 3.66667 2.97778 4.60556 3.2 5.48333C3.42222 6.36111 3.7 7.2 4.03333 8ZM15.9667 19.9333C16.8556 20.3111 17.75 20.6111 18.65 20.8333C19.55 21.0556 20.4444 21.2 21.3333 21.2667V18.3333L18.2 17.7L15.9667 19.9333Z" fill="white"/>
					</svg>
				</a>
				<?php
				endif;
				?>
			</div>
		</div>
	</header>

	<main
		id="content"
	>

		<section
			class="
				[ relative w-full ]
			"
		>
			<div
				class="
					[ relative w-full bg-secondary ]
				"
			>
				<div
					class="
						[ absolute top-0 left-0 w-full max-h-[620px] h-full overflow-hidden z-0 ]
						[ md:max-h-full ]
					"
				>
				</div>
				<div
					class="
						[ absolute top-0 left-0 w-full max-h-[620px] h-full bg-gradient-to-b from-black to-transparent z-10 ]
						[ md:max-h-full md:bg-gradient-to-r ]
					"
				>
				</div>
				<div
					class="
						[ relative container mx-auto px-4 py-12 z-20 ]
						[ md:py-24 ]
						[ lg:py-30 ]
						[ xl:py-36 ]
					"
				>
					<div
						class="
							[ grid grid-cols-1 gap-48 ]
							[ md:grid-cols-2 md:gap-8 ]
							[ lg:grid-cols-5 lg:gap-16 ]
							[ xl:gap-32 ]
						"
					>
						<div
							class="
								[ flex flex-col justify-start items-center space-y-4 ]
								[ md:items-start md:space-y-8 ]
								[ lg:col-span-3 ]
							"
						>
							<h1
								class="
									[ text-xl text-white text-center font-bold uppercase ]
									[ md:text-2xl md:text-left ]
									[ xl:text-4xl ]
								"
							>
								Error 404: Page Not Found
							</h1>
							<p
								class="
									[ text-base text-white text-center ]
									[ md:text-md md:text-left ]
									[ xl:text-lg ]
								"
							>
								Looks like the page that you were looking for doesn't exist.
							</p>
						</div>
						<div
							class="
								[ hidden relative w-full ]
								[ md:block ]
								[ lg:col-span-2 ]
							"
						>
						</div>
					</div>
				</div>
			</div>
		</section>

	</main>

<?php
get_footer();
