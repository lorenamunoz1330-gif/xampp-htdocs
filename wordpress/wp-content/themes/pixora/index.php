<?php

/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package pixora
 */

get_header();

$blog_column = is_active_sidebar('blog-sidebar') ? 'col-xxl-8 col-xl-8 col-lg-8' : 'col-xl-12 col-lg-12';
$sidebar_sytem = get_theme_mod('pixora_blog_sidebar_system', 'right');

$blog_column_alignment = $sidebar_sytem == 'left' ? 'flex-row-reverse' : '';
$sidebar_off = $sidebar_sytem == 'no_sidebar' ? false : true;

?>

<section class="tp-blogpost-area postbox-area pt-110 pb-115 z-index-1">
	

	<div class="container container-1330">
		<div class="row <?php echo esc_attr($blog_column_alignment); ?> justify-content-center">
			<div class="<?php print esc_attr($blog_column); ?>">
				<div class="postbox-wrapper">
					<?php
					if (have_posts()):
						if (is_home() && !is_front_page()):
							?>
							<header>
								<h1 class="page-title screen-reader-text">
									<?php single_post_title(); ?>
								</h1>
							</header>
							<?php
						endif; ?>

						<?php
						/* Start the Loop */
						while (have_posts()):
							the_post(); ?>
							<?php
							/*
							 * Include the Post-Type-specific template for the content.
							 * If you want to override this in a child theme, then include a file
							 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
							 */

							if (has_post_format('quote')) {
								get_template_part('template-parts/content-quote');
							} else {
								get_template_part('template-parts/content');
							}
							?>
							<?php
						endwhile;
						?>

						<div class="tp-pagination basic-pagination mt-50 mb-0">
							<?php pixora_pagination('<i class="fa-regular fa-angle-left"></i>', '<i class="fa-regular fa-angle-right"></i>', '', ['class' => '']); ?>
						</div>
						<?php
					else:
						get_template_part('template-parts/content', 'none');
					endif;
					?>
				</div>
			</div>

			<?php if (is_active_sidebar('blog-sidebar') && $sidebar_off): ?>

				<div class="col-xxl-4 col-xl-4 col-lg-4">
					<div class="sidebar-wrapper">
						<?php get_sidebar(); ?>
					</div>
				</div>

			<?php endif; ?>
		</div>
	</div>
</section>

<?php
get_footer();
