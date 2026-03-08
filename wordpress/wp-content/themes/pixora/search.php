<?php

/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package pixora
 */

get_header();

$blog_column = is_active_sidebar('blog-sidebar') ? 'col-xl-8 col-lg-8' : 'col-xl-12 col-lg-12';

?>

<section class="tp-blogpost-area postbox-area pt-110 pb-80" >
	<div class="container container-1330">
		<div class="row">
			<div class="<?php print esc_attr($blog_column); ?>">
				<div class="postbox-wrapper">
				<?php if (have_posts()):
					?>
					<?php
					while (have_posts()):
						the_post();
						get_template_part('template-parts/content', 'search');
					endwhile;
					?>
					<div class="tp-pagination basic-pagination mt-50 mb-0">
						<?php pixora_pagination('<i class="fa-regular fa-angle-left"></i>', '<i class="fa-regular fa-angle-right"></i>', '', ['class' => '']); ?>
					</div>
				<?php else:
					get_template_part('template-parts/content', 'none');
				endif;
				?>
				</div>
			</div>
			<?php if (is_active_sidebar('blog-sidebar')): ?>
				<div class="col-xl-4 col-lg-4">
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
