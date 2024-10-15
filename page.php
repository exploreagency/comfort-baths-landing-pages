<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package comfort-baths-lps
 */
 
get_header();
?>
	<?php
	$header_logo = get_field( 'header_logo' );
	$estimate_link = get_field( 'estimate_link' );
	$phone_number = get_field( 'phone_number' );
	$service_link = get_field( 'service_link' );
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
					<?php
					if ( $service_link ) :
						$url = $service_link['url'];
						$label = $service_link['title'];
						$target = $service_link['target'] ? $service_link['target'] : '_self';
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
							[ group px-6 py-4 border border-secondary rounded-lg bg-secondary text-sm text-white uppercase font-bold transition-all ]
							[ md:text-base ]
							[ hover:bg-primary hover:border-primary hover:text-white ]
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

		<?php
		while ( have_rows( 'page_content' ) ) : the_row();
		?>
			<!--
				Page Hero
			-->
			<?php
			if ( get_row_layout() == 'page_hero' ) :
				$heading = get_sub_field( 'page_heading' );
				$description = get_sub_field( 'description' );
				$estimate_link = get_sub_field( 'estimate_link' );
				$service_link = get_sub_field( 'service_link' );
				$company_stats_list = get_sub_field( 'company_stats_list' );

				$bg_image = get_sub_field( 'background_image' );
				$bg_image_mob = get_sub_field( 'background_image_mobile' );

				$form_id = get_sub_field( 'form_id' );
				$form_heading = get_sub_field( 'form_heading' );
				$form_description = get_sub_field( 'form_description' );
				$form_subheading = get_sub_field( 'form_subheading' );
				$form_shortcode = get_sub_field( 'form_shortcode' );
			?>
				<section
					class="
						[ w-full ]
					"
				>
					<div
						class="
							[ relative w-full bg-primary pb-32 ]
							[ md:pb-0 ]
						"
					>
						<div
							class="
								[ absolute top-0 left-0 w-full h-full overflow-hidden z-0 ]
							"
						>
							<picture
								class="
									[ w-full h-full object-cover object-bottom overflow-hidden ]
								"
							>
								<source
									media="(min-width: 768px)"
									srcset="<?php echo esc_url( $bg_image['url'] ); ?>"
								/>
								<img
									src="<?php echo esc_url( $bg_image_mob['url'] ); ?>"
									alt="<?php echo esc_attr( $bg_image_mob['alt'] ); ?>"
									class="
										[ w-full h-full object-cover object-bottom overflow-hidden ]
									"
								/>
							</picture>
						</div>
						<div
							class="
								[ absolute top-0 left-0 w-full h-full bg-gradient-to-b from-black to-transparent z-10 ]
								[ md:bg-gradient-to-r ]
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
									[ grid ]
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
										<?php echo $heading; ?>
									</h1>
									<p
										class="
											[ text-base text-white text-center ]
											[ md:text-md md:text-left ]
											[ xl:text-lg ]
										"
									>
										<?php echo $description; ?>
									</p>
									<div
										class="
											[ flex flex-col justify-start items-start space-y-2 w-full ]
											[ md:hidden ]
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
													[ group block w-full px-6 py-4 border border-primary rounded-lg bg-primary text-sm text-white text-center uppercase font-bold transition-all ]
													[ md:text-base ]
													[ hover:bg-secondary hover:border-secondary ]
												"
											>
												<?php echo esc_html( $label ); ?>
											</a>
										<?php
										endif;
										?>
										<?php
										if ( $service_link ) :
											$url = $service_link['url'];
											$label = $service_link['title'];
											$target = $service_link['target'] ? $service_link['target'] : '_self';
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
													[ group block w-full px-6 py-4 border border-white rounded-lg bg-transparent text-sm text-white text-center uppercase font-bold transition-all ]
													[ md:text-base ]
													[ hover:bg-secondary hover:border-secondary ]
												"
											>
												<?php echo esc_html( $label ); ?>
											</a>
										<?php
										endif;
										?>
									</div>
									<?php
									if ( $company_stats_list ) :
									?>
										<div
											class="
												[ flex flex-row justify-center items-start space-x-6 w-full ]
												[ md:justify-start ]
												[ lg:space-x-10 ]
											"
										>
											<?php
											foreach ( $company_stats_list as $stat ) :
												$key = $stat['key'];
												$value = $stat['value'];
											?>
												<div
													class="
														[ flex flex-col justify-start items-center space-y ]
													"
												>
													<span
														class="
															[ text-xl text-white text-center font-semibold ]
															[ md:text-2xl ]
															[ xl:text-4xl ]
														"
													>
														<?php echo $value; ?>
													</span>
													<span
														class="
															[ text-sm text-white text-center ]
															[ md:text-base ]
														"
													>
														<?php echo $key; ?>
													</span>
												</div>
											<?php
											endforeach;
											?>
										</div>
									<?php
									endif;
									?>
								</div>
								<?php
								if ( $form_heading ) :
								?>
								<div
									class="
										[ hidden relative w-full ]
										[ md:block ]
										[ lg:col-span-2 ]
									"
								>
									<div
										id="<?php echo $form_id; ?>"
										class="
											[ flex flex-col justify-start items-center space-y-4 w-full bg-white px-4 py-8 rounded-xl shadow-lg ]
											[ md:absolute md:top-0 ]
										"
									>
										<h2
											class="
												[ text-lg text-secondary text-center font-semibold ]
											"
										>
											<?php echo $form_heading; ?>
										</h2>
										<p
											class="
												[ text-secondary text-center ]
											"
										>
											<?php echo $form_description; ?>
										</p>
										<div
											class="
												[ flex flex-col justify-center items-center w-full ]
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
											<p
												class="
													[ text-secondary text-center ]
												"
											>
												<?php echo $form_subheading; ?>
											</p>
										</div>
										<?php
										if ( $form_shortcode ) :
										?>
											<div
												class="
													[ w-full ]
												"
											>
												<?php echo do_shortcode( $form_shortcode ); ?>
											</div>
										<?php
										endif;
										?>
									</div>
								</div>
								<?php
								else :
								?>
								<div
									class="
										[ hidden relative w-full ]
										[ md:block ]
										[ lg:col-span-2 ]
									"
								>
								</div>
								<?php
								endif;
								?>
							</div>
						</div>
					</div>
					<div
						class="
							[ my-4 ]
							[ md:hidden ]
						"
					>
						<div
							class="
								[ container mx-auto px-4 ]
							"
						>
							<div
								id="<?php echo $form_id; ?>"
								class="
									[ flex flex-col justify-start items-center space-y-4 w-full rounded-lg px-4 py-8 shadow-lg ]
								"
							>
								<h2
									class="
										[ text-lg text-secondary text-center font-semibold ]
									"
								>
									<?php echo $form_heading; ?>
								</h2>
								<p
									class="
										[ text-secondary text-center ]
									"
								>
									<?php echo $form_description; ?>
								</p>
								<div
									class="
										[ flex flex-col justify-center items-center w-full ]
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
									<p
										class="
											[ text-secondary text-center ]
										"
									>
										<?php echo $form_subheading; ?>
									</p>
								</div>
								<?php
								if ( $form_shortcode ) :
								?>
									<div
										class="
											[ w-full ]
										"
									>
										<?php echo do_shortcode( $form_shortcode ); ?>
									</div>
								<?php
								endif;
								?>
							</div>
						</div>
					</div>
				</section>

			<!--
				Page Subhero
			-->
			<?php
			elseif ( get_row_layout() == 'page_subhero' ) :
			?>
				<section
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
								[ grid ]
								[ md:grid-cols-2 md:gap-8 ]
								[ lg:grid-cols-5 lg:gap-16 ]
								[ xl:gap-32 ]
							"
						>
							<?php
							while ( have_rows( 'subhero_content' ) ) : the_row();
							?>
								<?php
								if ( get_row_layout() == 'empty' ) :
								?>
									<div
										class="
											[ w-full ]
											[ lg:col-span-3 ]
										"
									>
									</div>
								<?php
								elseif ( get_row_layout() == 'text_block' ) :
									$heading = get_sub_field( 'section_heading' );
									$description = get_sub_field( 'section_description' );
								?>
									<div
										class="
											[ w-full ]
											[ lg:col-span-3 ]
										"
									>
										<div
											class="
												[ flex flex-col justify-start items-start space-y-8 w-full ]
											"
										>
											<h2
												class="
													[ text-lg text-secondary font-bold ]
													[ md:text-xl ]
													[ xl:text-2xl ]
												"
											>
												<?php echo $heading; ?>
											</h2>
											<p
												class="
													[ text-secondary ]
												"
											>
												<?php echo $description; ?>
											</p>
										</div>
									</div>
								<?php
								elseif ( get_row_layout() == 'benefits_grid' ) :
									$benefits_list = get_sub_field( 'benefits_list' );
								?>
									<div
										class="
											[ w-full ]
											[ lg:col-span-3 ]
										"
									>
										<div
											class="
												[ grid grid-cols-2 gap-4 ]
												[ md:gap-8 ]
												[ xl:grid-cols-4 ]
											"
										>
											<?php
											foreach ( $benefits_list as $benefit ) :
												$icon = $benefit['icon'];
												$heading = $benefit['heading'];
											?>
												<div
													class="
														[ flex flex-col justify-start items-center space-y-2 ]
													"
												>
													<div
														class="
															[ flex justify-center items-center w-32 h-32 border border-primary rounded-full ]
														"
													>
														<img
															src="<?php echo esc_url( $icon['url'] ); ?>"
															alt="<?php echo esc_attr( $icon['alt'] ); ?>"
															class="
																[ max-w-16 w-full max-h-12 h-full object-contain ]
															"
														/>
													</div>
													<h6
														class="
															[ text-secondary text-center font-bold uppercase ]
														"
													>
														<?php echo $heading; ?>
													</h6>
												</div>
											<?php
											endforeach;
											?>
										</div>
									</div>
								<?php
								endif;
								?>
							<?php
							endwhile;
							?>
							<div
								class="
									[ lg:col-span-2 ]
								"
							>
							</div>
						</div>
					</div>
				</section>
			
			<!--
				Article
			-->
			<?php
			elseif ( get_row_layout() == 'article' ) :
				$content = get_sub_field( 'section_article' );
			?>
				<section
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
						<article
							class="
								[ flex flex-col justify-start items-start space-y-6 w-full text-black ]
							"
						>
							<?php echo $content; ?>
						</article>
					</div>
				</section>

			<!--
				Value Props Short
			-->
			<?php
			elseif ( get_row_layout() == 'value_props_short' ) :
				$value_props_list = get_sub_field( 'value_props_list' );
			?>
				<section
					class="
						[ w-full bg-secondary ]
					"
				>
					<div
						class="
							[ container mx-auto px-4 py-16 ]
						"
					>
						<div
							class="
								[ flex flex-col justify-center items-center space-y w-full ]
							"
						>
							<?php
							foreach ( $value_props_list as $value_prop ) :
								$vp = $value_prop['value_prop'];
							?>
								<p
									class="
										[ text-base text-white text-center font-semibold uppercase ]
										[ md:text-md ]
										[ lg:text-xl ]
									"
								>
									<?php echo $vp; ?>
								</p>
							<?php
							endforeach;
							?>
						</div>
					</div>
				</section>

			<!--
				Text Block with Image
			-->
			<?php
			elseif ( get_row_layout() == 'text_block_with_image' ) :
				$orientation = get_sub_field( 'orientation' );
				$heading = get_sub_field( 'section_heading' );
				$description = get_sub_field( 'section_description' );
				$link = get_sub_field( 'section_link' );
				$image = get_sub_field( 'section_image' );
			?>
				<section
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
								[ grid grid-cols-1 gap-8 w-full ]
								[ lg:grid-cols-2 lg:gap-16 ]
							"
						>
							<div
								class="
									[ flex flex-col justify-start items-start space-y-8 w-full ]
									[ lg:justify-center ]
									<?php
									if ( $orientation !== 'Row' ) :
									?>
									[ lg:order-last ]
									<?php
									endif;
									?>
								"
							>
								<h2
									class="
										[ text-lg text-secondary font-bold ]
										[ md:text-xl ]
										[ xl:text-2xl ]
									"
								>
									<?php echo $heading; ?>
								</h2>
								<p
									class="
										[ text-base text-secondary ]
									"
								>
									<?php echo $description; ?>
								</p>
								<?php
								if ( $link ) :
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
							</div>
							<div
								class="
									[ w-full ]
								"
							>
								<img
									src="<?php echo esc_url( $image['url'] ); ?>"
									alt="<?php echo esc_attr( $image['alt'] ); ?>"
									class="
										[ w-full h-auto rounded-lg ]
									"
								/>
							</div>
						</div>
					</div>
				</section>

			<!--
				Text Block with Embed
			-->
			<?php
			elseif ( get_row_layout() == 'text_block_with_embed' ) :
				$orientation = get_sub_field( 'orientation' );
				$heading = get_sub_field( 'section_heading' );
				$description = get_sub_field( 'section_description' );
				$link = get_sub_field( 'section_link' );
				$embed = get_sub_field( 'section_embed' );
			?>
				<section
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
								[ grid grid-cols-1 gap-8 ]
								[ lg:grid-cols-2 lg:gap-16 ]
							"
						>
							<div
								class="
									[ iframe-container ]
									<?php
									if ( $orientation !== 'Row' ) :
									?>
									[ order-last ]
									<?php
									endif;
									?>
								"
							>
								<?php echo $embed; ?>
							</div>
							<div
								class="
									[ flex flex-col justify-start items-start space-y-8 w-full ]
									[ lg:justify-center ]
								"
							>
								<h2
									class="
										[ text-lg text-secondary font-bold ]
										[ md:text-xl ]
										[ xl:text-2xl ]
									"
								>
									<?php echo $heading; ?>
								</h2>
								<p
									class="
										[ text-secondary ]
									"
								>
									<?php echo $description; ?>
								</p>
								<?php
								if ( $link ) :
									$url = $link['url'];
									$label = $link['title'];
									$target = $link['target'] ? $link['target'] : '_self';
								?>
									<a
										href="<?php echo esc_url( $url ) ?>"
										target="<?php echo esc_attr( $target ); ?>"
										<?php
										if ( esc_attr( $target ) == '_blank' ) :
										?>
										rel="noopener noreferrer"
										<?php
										endif;
										?>
										class="
											[ group px-6 py-4 border border-primary rounded-lg bg-primary text-white text-sm uppercase font-bold transition-all ]
											[ md:text-base ]
											[ hover:bg-secondary hover:border-secondary ]
										"
									>
										<?php echo esc_html( $label ); ?>
									</a>
								<?php
								endif;
								?>
							</div>
						</div>
					</div>
				</section>

			<!--
				Services Grid
			-->
			<?php
			elseif ( get_row_layout() == 'services_grid' ) :
				$heading = get_sub_field( 'section_heading' );
				$description = get_sub_field( 'section_description' );
				$services_list = get_sub_field( 'services_list' );
			?>
				<section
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
							<h2
								class="
									[ text-lg text-secondary text-center font-bold ]
									[ md:text-xl ]
									[ xl:text-2xl ]
								"
							>
								<?php echo $heading; ?>
							</h2>
							<?php
							if ( $description ) :
							?>
								<p
									class="
										[ text-secondary text-center ]
									"
								>
									<?php echo $description; ?>
								</p>
							<?php
							endif;
							?>
							<div
								class="
									[ grid grid-cols-1 gap-6 w-full ]
									[ sm:grid-cols-2 ]
									[ lg:grid-cols-4 ]
								"
							>
								<?php
								foreach ( $services_list as $service ) :
									$heading = $service['heading'];
									$image = $service['image'];
								?>
									<div
										class="
											[ flex flex-col justify-end items-start w-full h-64 rounded-md p-6 ]
										"
										style="
											background: linear-gradient( to top, rgba( 0, 0, 0, 0.8 ) 0%, rgba( 0, 0, 0, 0.5 ) 30%, rgba( 0, 0, 0, 0 ) 80% ), url( <?php echo esc_url( $image['url'] ); ?> );
											background-size: cover;
											background-position: center;
										"
									>
										<h6
											class="
												[ text-base text-white font-bold uppercase ]
												[ lg:text-md ]
											"
										>
											<?php echo $heading; ?>
										</h6>
									</div>
								<?php
								endforeach;
								?>
							</div>
						</div>
					</div>
				</section>

			<!--
				Benefits Grid
			-->
			<?php
			elseif ( get_row_layout() == 'benefits_grid' ) :
				$benefits_list = get_sub_field( 'benefits_list' );
			?>
				<section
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
								[ grid grid-cols-2 gap-4 w-full ]
								[ md:grid-cols-3 ]
								[ xl:grid-cols-6 ]
							"
						>
							<?php
							foreach ( $benefits_list as $benefit ) :
								$icon = $benefit['icon'];
								$heading = $benefit['heading'];
								$description = $benefit['description'];
							?>
								<div
									class="
										[ flex flex-col justify-start items-center space-y-2 ]
									"
								>
									<div
										class="
											[ flex justify-center items-center w-32 h-32 border border-primary rounded-full ]
										"
									>
										<img
											src="<?php echo esc_url( $icon['url'] ); ?>"
											alt="<?php echo esc_attr( $icon['alt'] ); ?>"
											class="
												[ max-w-16 w-full max-h-12 h-full object-contain ]
											"
										/>
									</div>
									<h6
										class="
											[ text-secondary text-center font-bold uppercase ]
										"
									>
										<?php echo $heading; ?>
									</h6>
									<p
										class="
											[ text-secondary text-center ]
										"
									>
										<?php echo $description; ?>
									</p>
								</div>
							<?php
							endforeach;
							?>
						</div>
					</div>
				</section>

			<!--
				Testimonials Carousel
			-->
			<?php
			elseif ( get_row_layout() == 'testimonials_carousel' ) :
				$heading = get_sub_field( 'section_heading' );
				$description = get_sub_field( 'section_description' );
				$testimonials_list = get_sub_field( 'testimonials_list' );
			?>
				<section
					class="
						[ w-full bg-gray ]
					"
				>
					<div
						class="
							[ container mx-auto px-4 py-16 ]
							[ lg:py-24 ]
							[ xl:py-32 ]
						"
					>
						<div
							class="
								[ flex flex-col justify-center items-center space-y-8 w-full ]
							"
						>
							<h2
								class="
									[ text-lg text-secondary font-bold text-center ]
									[ md:text-xl ]
									[ xl:text-2xl ]
								"
							>
								<?php echo $heading; ?>
							</h2>
							<?php
							if ( $description ) :
							?>
							<p
								class="
									[ text-secondary text-center ]
								"
							>
								<?php echo $description; ?>
							</p>
							<?php
							endif;
							?>
							<div
								class="
									[ testimonials ]
									[ relative container mx-auto px-4 ]
								"
							>
								<div
									class="
										[ testimonials__viewport ]
										[ w-full h-auto overflow-hidden ]
									"
								>
									<?php
									if ( $testimonials_list ) :
									?>
										<div
											class="
												[ flex flex-row justify-start items-start -ml-6 py-4 ]
											"
										>
											<?php
											foreach ( $testimonials_list as $testimonial ) :
												$name = $testimonial['name'];
												$heading = $testimonial['heading'];
												$review = $testimonial['review'];
											?>
												<div
													class="
														[ testimonials__slide ]
														[ pl-6 ]
													"
												>
													<div
														class="
															[ relative flex flex-col justify-between items-start w-64 h-[460px] bg-white rounded-lg px-4 py-8 shadow-lg ]
															[ md:w-96 md:h-[440px] ]
														"
													>
														<div
															class="
																[ flex flex-col justify-start items-start space-y-6 w-full ]
															"
														>
															<div
																class="
																	[ flex flex-row justify-between items-center w-full ]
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
																<p
																	class="
																		[ text-secondary text-xs font-bold ]
																		[ md:text-base ]
																	"
																>
																	<?php echo $name; ?>
																</p>
															</div>
															<h4
																class="
																	[ text-secondary font-bold ]
																	[ md:text-md ]
																"
															>
																<?php echo $heading; ?>
															</h4>
															<p
																class="
																	[ text-secondary text-sm ]
																	[ md:text-base ]
																"
															>
																<?php echo $review; ?>
															</p>
														</div>
													</div>
												</div>
											<?php
											endforeach;
											?>
										</div>
									<?php
									endif;
									?>
								</div>
								<button
									type="button"
									class="
										[ testimonials__button--prev ]
										[ absolute left-0 top-1/2 flex flex-row justify-center items-center w-10 h-10 rounded-full bg-white border border-2 border-gray -translate-y-5 transition-all z-10 ]
										[ md:-translate-x-12 ]
										[ hover:bg-gray ]
									"
									aria-label="Previous testimonial"
								>
									<svg xmlns="http://www.w3.org/2000/svg" width="8" height="13" viewBox="0 0 8 13" fill="none">
										<path d="M6 12.1348L0 6.13477L6 0.134766L7.4 1.53477L2.8 6.13477L7.4 10.7348L6 12.1348Z" fill="#CC0000"/>
									</svg>
								</button>
								<button
									type="button"
									class="
										[ testimonials__button--next ]
										[ absolute right-0 top-1/2 flex flex-row justify-center items-center w-10 h-10 rounded-full bg-white border border-2 border-gray -translate-y-5 transition-all z-10 ]
										[ md:translate-x-12 ]
										[ hover:bg-gray ]
									"
									aria-label="Next testimonial"
								>
									<svg xmlns="http://www.w3.org/2000/svg" width="8" height="13" viewBox="0 0 8 13" fill="none">
										<path d="M4.6 6.13477L0 1.53477L1.4 0.134766L7.4 6.13477L1.4 12.1348L0 10.7348L4.6 6.13477Z" fill="#CC0000"/>
									</svg>
								</button>
							</div>
						</div>
					</div>
				</section>

			<!--
				Featured Services Grid
			-->
			<?php
			elseif ( get_row_layout() == 'featured_services_grid' ) :
				$heading = get_sub_field( 'section_heading' );
				$description = get_sub_field( 'section_description' );
				$services_list = get_sub_field( 'services_list' );
			?>
				<section
					class="
						[ w-full bg-gray ]
					"
				>
					<div
						class="
							[ container mx-auto px-4 py-16 ]
							[ lg:py-24 ]
							[ xl:py-32 ]
						"
					>
						<div
							class="
								[ grid grid-cols-1 gap-8 w-full ]
								[ lg:grid-cols-4 ]
							"
						>
							<div
								class="
									[ flex flex-col justify-center items-center space-y-8 w-full ]
									[ md:items-start ]
								"
							>
								<h2
									class="
										[ text-lg text-secondary font-bold text-center ]
										[ md:text-xl md:text-left ]
										[ xl:text-2xl ]
									"
								>
									<?php echo $heading; ?>
								</h2>
								<p
									class="
										[ text-secondary text-center ]
										[ md:text-left ]
									"
								>
									<?php echo $description; ?>
								</p>
							</div>
							<div
								class="
									[ grid grid-cols-1 gap-6 w-full ]
									[ lg:col-span-3 lg:grid-cols-3 ]
								"
							>
								<?php
								foreach ( $services_list as $service ) :
									$heading = $service['service_heading'];
									$description = $service['service_description'];
									$image = $service['service_image'];
								?>
									<div
										class="
											[ w-full bg-white rounded-lg shadow-lg ]
										"
									>
										<img
											src="<?php echo esc_url( $image['url'] ); ?>"
											alt="<?php echo esc_attr( $image['alt'] ); ?>"
											class="
												[ w-full h-auto object-cover rounded-t-lg ]
											"
										/>
										<div
											class="
												[ flex flex-col justify-start items-start w-full p-4 ]
											"
										>
											<h3
												class="
													[ text-md text-secondary font-bold ]
													[ lg:text-lg ]
												"
											>
												<?php echo $heading; ?>
											</h3>
											<p
												class="
													[ text-secondary ]
												"
											>
												<?php echo $description; ?>
											</p>
										</div>
									</div>
								<?php
								endforeach;
								?>
							</div>
						</div>
					</div>
				</section>

			<!--
				Services Accordion
			-->
			<?php
			elseif ( get_row_layout() == 'services_accordion' ) :
				$heading = get_sub_field( 'section_heading' );
				$description = get_sub_field( 'section_description' );
				$image = get_sub_field( 'section_image' );
				$services_list = get_sub_field( 'services_list' );

				$tab = 0;
			?>
				<section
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
							<?php
							if ( $heading ) :
							?>
							<h2
								class="
									[ text-lg text-secondary font-bold text-center ]
									[ md:text-xl ]
									[ xl:text-2xl ]
								"
							>
								<?php echo $heading; ?>
							</h2>
							<?php
							endif;
							?>
							<?php
							if ( $description ) :
							?>
							<p
								class="
									[ text-secondary text-center ]
								"
							>
								<?php echo $description; ?>
							</p>
							<?php
							endif;
							?>
							<div
								class="
									[ grid grid-cols-1 w-full ]
									[ md:grid-cols-2 md:gap-4 ]
									[ lg:gap-8 ]
								"
							>
								<div
									class="
										[ flex flex-col justify-center items-start w-full divide-y-2 divide-gray ]
									"
								>
									<?php
									foreach ( $services_list as $service ) :
										$heading = $service['heading'];
										$content = $service['content'];

										$tab++;
									?>
										<div
											x-data="servicesAccordion( <?php echo $tab; ?> )"
											x-ref="tab"
											class="
												[ group w-full ]
											"
										>
											<div
												@click="handleClick()"
												class="
													[ flex flex-row justify-start items-center space-x-4 w-full py-6 cursor-pointer transition-all ]
													[ lg:justify-between lg:space-x-0 ]
													[ hover:opacity-60 ]
												"
											>
												<p
													class="
														[ text-base text-secondary font-bold ]
													"
												>
													<?php echo $heading; ?>
												</p>
												<div
													class="
														[ flex justify-center items-center min-w-8 w-8 min-h-8 h-8 text-lg text-secondary leading-none ]
													"
												>
													<span
														x-ref="tab"
														:style="handleTabToggle()"
														class="
															[ block transition-all text-secondary ]
														"
													>
														<svg xmlns="http://www.w3.org/2000/svg" width="12" height="7" viewBox="0 0 12 7" fill="none">
															<path d="M1 1L6 6L11 1" stroke="currentColor" stroke-width="1.2"/>
														</svg>
													</span>
												</div>
											</div>
											<div
												x-ref="tab"
												:style="handleToggle()"
												class="
													[ overflow-hidden max-h-0 transition-all ]
												"
											>
												<div
													class="
														[ service-content ]
														[ flex flex-col justify-start items-start space-y-6 w-full py-6 text-secondary ]
													"
												>
													<?php echo $content; ?>
												</div>
											</div>
										</div>
									<?php
									endforeach;
									?>
								</div>
								<div
									class="
										[ flex justify-center items-center w-full ]
									"
								>
									<img
										src="<?php echo esc_url( $image['url'] ); ?>"
										alt="<?php echo esc_attr( $image['alt'] ); ?>"
										class="
											[ w-full h-auto object-contain ]
										"
									/>
								</div>
							</div>
						</div>
					</div>
				</section>

			<!--
				Inspiration Grid
			-->
			<?php
			elseif ( get_row_layout() == 'inspiration_grid' ) :
				$heading = get_sub_field( 'section_heading' );
				$description = get_sub_field( 'section_description' );
				$images_list = get_sub_field( 'images_list' );
			?>
				<section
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
							<h2
								class="
									[ text-lg text-secondary font-bold text-center ]
									[ md:text-xl ]
									[ xl:text-2xl ]
								"
							>
								<?php echo $heading; ?>
							</h2>
							<?php
							if ( $description ) :
							?>
							<p
								class="
									[ text-secondary text-center ]
								"
							>
								<?php echo $description; ?>
							</p>
							<?php
							endif;
							?>
							<div
								class="
									[ grid grid-cols-2 gap-4 w-full ]
									[ md:grid-cols-3 ]
									[ xl:grid-cols-4 ]
								"
							>
								<?php
								foreach ( $images_list as $image ) :
									$inspo_image = $image['image'];
								?>
									<img
										src="<?php echo esc_url( $inspo_image['url'] ); ?>"
										alt="<?php echo esc_attr( $inspo_image['alt'] ); ?>"
										class="
											[ w-full h-auto rounded-md object-contain ]
										"
									/>
								<?php
								endforeach;
								?>
							</div>
						</div>
					</div>
				</section>

			<!--
				Locations Grid
			-->
			<?php
			elseif ( get_row_layout() == 'locations_grid' ) :
				$heading = get_sub_field( 'section_heading' );
				$description = get_sub_field( 'section_description' );
				$link = get_sub_field( 'section_link' );
				$locations_list = get_sub_field( 'locations_list' );
			?>
				<section
					class="
						[ w-full bg-secondary ]
					"
				>
					<div
						class="
							[ container mx-auto px-4 py-16 ]
							[ lg:py-24 ]
							[ xl:py-32 ]
						"
					>
						<div
							class="
								[ flex flex-col justify-center items-center space-y-8 w-full ]
							"
						>
							<h2
								class="
									[ text-lg text-white text-center font-bold ]
									[ md:text-xl ]
									[ xl:text-2xl ]
								"
							>
								<?php echo $heading; ?>
							</h2>
							<?php
							if ( $description ) :
							?>
								<p
									class="
										[ text-base text-white ]
									"
								>
									<?php echo $description; ?>
								</p>
							<?php
							endif;
							?>
							<?php
							if ( $locations_list ) :
							?>
								<div
									class="
										[ grid grid-cols-2 gap-4 w-full ]
										[ md:grid-cols-4 ]
									"
								>
									<?php
									foreach ( $locations_list as $location ) :
										$city = $location['city'];
										$address = $location['address'];

										$a_url = $address['url'];
										$a_label = $address['title'];
										$a_target = $address['target'] ? $address['target'] : '_self';
									?>
										<div
											class="
												[ flex justify-center items-start w-full ]
											"
										>
											<a
												href="<?php echo esc_url( $a_url ); ?>"
												target="<?php echo esc_attr( $a_target ); ?>"
												<?php
												if ( esc_attr( $a_target ) == '_blank' ) :
												?>
												rel="noopener noreferrer"
												<?php
												endif;
												?>
												class="
													[ group flex flex-col justify-start items-center space-y-2 max-w-48 text-white transition-all ]
													[ group-hover:text-primary ]
												"
												aria-label="Map link for <?php echo esc_html( $a_label ); ?>"
											>
												<div
													class="
														[ flex flex-row justify-center items-center w-24 h-24 rounded-full border border-white transition-all ]
														[ group-hover:border-primary group-hover:text-primary ]
													"
												>
													<svg xmlns="http://www.w3.org/2000/svg" width="28" height="38" viewBox="0 0 28 38" fill="none">
														<path d="M19.7422 29.3793C20.1844 29.453 20.6131 29.5362 21.0269 29.6304C21.6939 29.7763 22.3279 29.949 22.917 30.142C24.5119 30.6678 25.6181 31.3081 26.2372 32.0033V32.0018C26.6344 32.3737 26.8622 32.9057 26.8622 33.4644C26.8622 34.0231 26.6344 34.5552 26.2372 34.9271C25.6196 35.6177 24.5119 36.2595 22.917 36.7837C20.4483 37.5967 17.2194 38 13.9999 38C10.7804 38 7.55134 37.5967 5.08127 36.7822C3.48791 36.258 2.38016 35.6161 1.76113 34.9255H1.76263C1.3819 34.5395 1.16006 34.0153 1.14206 33.4613C1.16005 32.9073 1.38339 32.3831 1.76413 32.0002C2.3817 31.3081 3.49091 30.6678 5.08427 30.1389C5.67637 29.9458 6.3104 29.7732 6.97445 29.6273C7.38964 29.5331 7.81984 29.4515 8.26056 29.3761L4.08903 25.0133C1.46739 22.2621 -0.00306504 18.5332 4.79699e-06 14.6489C0.00300288 10.763 1.47947 7.03739 4.10399 4.29089C6.72863 1.54444 10.2886 0 14 0C17.7114 0 21.2713 1.54432 23.896 4.29089C26.5206 7.03735 27.9973 10.763 28 14.6489C28.003 18.5332 26.5325 22.262 23.911 25.0133L19.7422 29.3793ZM8.67544 9.06022C10.3318 7.32759 12.6628 6.49894 14.9832 6.81911C17.3051 7.14084 19.3512 8.57215 20.5219 10.6955C21.6926 12.819 21.853 15.3914 20.9566 17.6558C20.0603 19.9204 18.2091 21.6186 15.947 22.2524C13.685 22.8863 11.2701 22.3843 9.41328 20.8918C7.5561 19.3993 6.46785 17.0859 6.46785 14.6362C6.46635 12.5442 7.26044 10.5371 8.67544 9.06022ZM13.9997 7.64619C11.9237 7.64619 9.96443 8.65688 8.70081 10.3801C7.43569 12.1049 7.01002 14.346 7.54662 16.446C8.08323 18.5459 9.52222 20.2644 11.4407 21.0977C13.3579 21.9295 15.5374 21.7804 17.3344 20.6944C19.1332 19.6068 20.3458 17.7062 20.6171 15.5513C20.8884 13.3965 20.1869 11.2307 18.7195 9.69433C17.4678 8.38231 15.7695 7.64466 13.9992 7.64623L13.9997 7.64619ZM9.01124 30.1657C8.37268 30.2599 7.75062 30.3713 7.15104 30.5047C6.51098 30.6476 5.90242 30.8108 5.3373 30.9975C3.88634 31.4746 2.90299 32.0302 2.38887 32.6078H2.38737C2.15953 32.829 2.02013 33.1351 1.99916 33.46C2.02014 33.7864 2.16104 34.0909 2.39037 34.3137C2.90752 34.8928 3.88929 35.4468 5.33879 35.9239C7.7221 36.7086 10.8595 37.101 14.0011 37.101C17.1444 37.101 20.2785 36.7086 22.6634 35.9239C24.1144 35.4468 25.0977 34.8928 25.6119 34.3137H25.6133C25.8592 34.105 26.0016 33.7911 26.0016 33.46C26.0016 33.1288 25.8592 32.8165 25.6133 32.6078C25.0962 32.0302 24.1129 31.4746 22.6649 30.9975C22.0998 30.8108 21.4912 30.6476 20.8512 30.5047C20.2516 30.3713 19.6295 30.2583 18.9925 30.1657L14.3068 35.0718C14.2273 35.1565 14.1179 35.2036 14.004 35.2036C13.89 35.2036 13.7821 35.1565 13.7012 35.0718L9.01124 30.1657ZM13.9997 0.877587C10.5147 0.880726 7.17356 2.33243 4.70925 4.91416C2.24497 7.49428 0.858521 10.9941 0.856986 14.643C0.853988 18.2919 2.2345 21.7933 4.69428 24.3779L13.9997 34.1224L23.3052 24.3779C25.7769 21.7977 27.1663 18.2947 27.1663 14.6398C27.1678 10.9846 25.7797 7.48026 23.3094 4.89849C20.8391 2.3168 17.4909 0.869953 13.9997 0.877587Z" fill="currentColor"/>
													</svg>
												</div>
												<span
													class="
														[ block text-white text-center font-semibold uppercase transition-all ]
														[ group-hover:text-primary ]
													"
												>
													<?php echo $city; ?>
												</span>
												<span
													class="
														[ block text-white text-center uppercase transition-all ]
														[ group-hover:text-primary ]
													"
												>
													<?php echo esc_html( $a_label ); ?>
												</span>
											</a>
										</div>
									<?php
									endforeach;
									?>
								</div>
							<?php
							endif;
							?>
							<?php
							if ( $link ) :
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
						</div>
					</div>
				</section>

			<?php
			endif;
			?>
		<?php
		endwhile;
		?>

	</main>

	<?php
	$footer_logo = get_field( 'footer_logo' );
	$address = get_field( 'address' );
	$google_score = get_field( 'google_score' );
	$google_reviews_amount = get_field( 'google_reviews_amount' );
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
					[ grid grid-cols-1 gap-6 w-full ]
					[ sm:grid-cols-2 ]
					[ lg:grid-cols-4 lg:gap-10 ]
					[ xl:gap-20 ]
				"
			>
				<div
					class="
						[ flex flex-col justify-start items-start space-y-4 w-full ]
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
						[ flex flex-col justify-start items-start space-y-4 w-full ]
					"
				>
					
				</div>
				<div
					class="
						[ flex flex-col justify-center items-start space-y-4 w-full ]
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
							[ flex flex-col justify-start items-start space-y w-full ]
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
						[ flex flex-col justify-start items-start space-y-4 w-full ]
					"
				>
					
				</div>
			</div>
		</div>
	</footer>

<?php
get_footer();
 
