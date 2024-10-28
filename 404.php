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
