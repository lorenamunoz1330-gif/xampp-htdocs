<?php

/**
 * Template part for displaying footer layout one
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package pixora
 */
global $post, $title;

$_id = get_the_ID();

if (is_home() && get_option('page_for_posts')) {
    $_id = get_option('page_for_posts');
}


?>

<footer>
    <div class="tp-footer-copyright-area p-relative z-index-1 black-bg-8">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="tp-footer-copyright text-center pt-30 pb-30 ">
                        <span>
                            <?php print pixora_copyright_text(); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>    
</footer>