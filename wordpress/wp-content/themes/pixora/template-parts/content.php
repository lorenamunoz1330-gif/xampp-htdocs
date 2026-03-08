<?php

use function TPCore\Widgets\tp_kses;

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package pixora
 */

$pixora_audio_url = function_exists('tpmeta_field') ? tpmeta_field('pixora_post_audio') : NULL;
$gallery_images = function_exists('tpmeta_gallery_field') ? tpmeta_gallery_field('pixora_post_gallery') : '';
$pixora_video_url = function_exists('tpmeta_field') ? tpmeta_field('pixora_post_video') : NULL;

$pixora_blog_single_social = get_theme_mod('pixora_blog_single_social', true);
$blog_tag_col = $pixora_blog_single_social ? 'col-xl-8 col-lg-6' : 'col-xl-12';

$enable_box_social = get_theme_mod('pixora_post_box_social_switch', false);
$readmore_btn = get_theme_mod('pixora_blog_button', true);
$readmore_text = get_theme_mod('pixora_blog_button_text', esc_html__('Read More', 'pixora'));
$heading_excerpt_class = !empty(get_the_excerpt()) ? 'mb-25' : '';

$excerpt = wp_trim_words(get_the_excerpt(), 30, '[…]');

if (is_single()): ?>
    <!-- details start -->
    <article id="post-<?php the_ID(); ?>" <?php post_class('tp-postbox'); ?>>
        <div class="postbox-details-item item-border mb-20">
            <div class="postbox-details-info-wrap">
                <?php get_template_part('template-parts/blog/blog-single-cat-meta'); ?>
            </div>
            <h4 class="postbox-title fs-54">
                <?php the_title(); ?>
            </h4>
            <?php get_template_part('template-parts/blog/blog-details-meta'); ?>
        </div>
        <?php get_template_part('template-parts/blog/blog-media'); ?>

        <!-- content start -->
        <?php the_content(); ?>

        <?php
        wp_link_pages([
            'before' => '<div class="page-links">' . esc_html__('Pages:', 'pixora'),
            'after' => '</div>',
            'link_before' => '<span class="page-number">',
            'link_after' => '</span>',
        ]);
        ?>
        <?php get_template_part('template-parts/blog/blog-single-share'); ?>
    </article>
    <!-- details end -->
<?php else: ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class('tp-postbox postbox-item mb-30'); ?>>

        <?php get_template_part('template-parts/blog/blog-meta'); ?>

        <?php get_template_part('template-parts/blog/blog-media'); ?>


        <div class="postbox-content">

            <?php get_template_part('template-parts/blog/blog-cat-meta'); ?>

            <h3 class="postbox-title <?php echo esc_attr($heading_excerpt_class); ?>">
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h3>

            <?php if (!empty($excerpt)): ?>
                <div class="tp-postbox-excerpt">
                    <p><?php echo wp_kses_post($excerpt); ?></p>
                </div>
            <?php endif; ?>

            <?php get_template_part('template-parts/blog/blog-btn'); ?>
        </div>
    </article>

<?php endif; ?>