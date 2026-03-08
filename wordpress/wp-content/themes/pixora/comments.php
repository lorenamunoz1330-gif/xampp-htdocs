<?php
// Check if comments are allowed

if (comments_open()):
    ?>
    <div id="comments" class="comments-area mt-85">
        <?php
        // Display the comments list
        if (have_comments()):
            ?>
            <div class="postbox__comment pb-50">
                <div class="tp-section-title-wrapper">
                    <h3 class="postbox__comment-title">
                        <?php
                        $comment_count = get_comments_number();
                        echo esc_html(_n('Comment', 'Comments', $comment_count, 'pixora')) . ' (' . esc_html($comment_count) . ')';
                        ?>
                    </h3>
                </div>
                <div class="tp-postbox-comments">
                    <ul>
                        <?php
                        wp_list_comments(array(
                            'style' => 'ul',
                            'short_ping' => true,
                            'callback' => 'custom_comment_list',
                            'reply_link' => 'custom_comment_reply_link'
                        ));
                        ?>
                    </ul>
                </div>
            </div>
            <?php
            // Display comment pagination if needed
            the_comments_pagination(array(
                'prev_text' => esc_html__('Previous', 'pixora'),
                'next_text' => esc_html__('Next', 'pixora'),
            ));
        endif;

        if (is_user_logged_in()) {
            $cl = 'loginformuser';
        } else {
            $cl = '';
        }

        $commenter = wp_get_current_commenter();
        $req = get_option('require_name_email');

        $fields = array(
            'author' => '<div class="row"> <div class="col-xl-6 postbox-details-input">
                            <label>Name *</label>
                            <input type="text" name="author" id="author" value="' . esc_attr($commenter['comment_author']) . '" ' . ($req ? 'required' : '') . '>
                        </div>',
            'email' => '<div class="col-md-6 postbox-details-input">
                            <label>Email *</label>
                            <input type="email" name="email" id="email" value="' . esc_attr($commenter['comment_author_email']) . '" ' . ($req ? 'required' : '') . '>
                        </div>',
            'url' => '<div class="col-md-12 postbox-details-input">
                            <label>Website</label>
                            <input type="text" name="url" id="url" value="' . esc_attr($commenter['comment_author_url']) . '">
                        </div>
                    </div>',
        );

        if (get_option('show_comments_cookies_opt_in')) {
            $fields['cookies'] = '<div class="col-xxl-12">
                                    <div class="postbox-details-suggetions mb-20"><div class="postbox-details-remeber">' .
                '<input class="e-check-input" type="checkbox" id="remeber" name="wp-comment-agree" value="1" checked>' .
                '<label class="e-check-label" for="remeber">' . esc_html__('Save my name, email, and website in this browser for the next time I comment.', 'pixora') . '</label></div>
                                    </div>
                                </div>';

        }


        $defaults = [
            'fields' => $fields,
            'comment_field' => '<div class="col-xl-12 postbox-details-input ' . $cl . '">
                                    <label>Comment <span class="required">*</span></label>
                                    <textarea id="comment" name="comment" required></textarea>
                                </div>',
            'submit_button' => '<div class="col-12">
                                    <div class="postbox-details-input-box">
                                        <button class="tp-btn-px sidebar-btn-style sidebar-btn" type="submit">
                                            <span>
                                                <span class="text-1">' . esc_html__('Submit Comment', 'pixora') . '</span>
                                                <span class="text-2">' . esc_html__('Submit Comment', 'pixora') . '</span>
                                            </span>
                                        </button>
                                    </div>
                                </div>',
            'id_form' => 'commentform',
            'class_container' => 'comment-respond postbox-details-form',
            'id_submit' => 'submit',
            'class_submit' => 'tp-btn',
            'title_reply' => esc_html__('Leave a Reply', 'pixora'),
            'title_reply_to' => esc_html__('Leave a Reply to %s', 'pixora'),
            'cancel_reply_link' => esc_html__('Cancel reply', 'pixora'),
            'label_submit' => esc_html__('Submit Comment', 'pixora'),
            'title_reply_before' => '<h3 id="reply-title" class="postbox-details-form-title">',
            'title_reply_after' => '</h3>',
        ];

        // Display the comment form
        comment_form($defaults);
        ?>
    </div><!-- comments-area -->
<?php endif; ?>



<?php
// Move the comment textarea to the bottom
function move_comment_textarea_to_bottom($fields)
{
    $comment_field = $fields['comment'];
    unset($fields['comment']);
    $fields['comment'] = $comment_field;

    return $fields;
}

add_action('comment_form_fields', 'move_comment_textarea_to_bottom');
// comments for end 

// custom_comment_list
function custom_comment_list($comment, $args, $depth)
{
    $GLOBALS['comment'] = $comment;

    $args['reply_text'] = '<i class="fal fa-reply-all"></i>
                            ' . esc_html__('Reply', 'pixora');

    if ($comment->comment_type == 'pingback' || $comment->comment_type == 'trackback') {
        // Display pingbacks and trackbacks differently if needed
        ?>
        <li class="pingback">
            <p><?php esc_html_e('Pingback:', 'pixora'); ?>         <?php comment_author_link(); ?></p>
        </li>
        <?php
    } else {
        // Display regular comments
        ?>
        <li <?php comment_class('comment'); ?> id="comment-<?php comment_ID(); ?>">
            <div class="postbox__comment-box d-flex">
                <div class="postbox__comment-info ">
                    <div class="postbox__comment-avater mr-30">
                        <?php echo get_avatar($comment, 120); ?>
                    </div>
                </div>
                <div class="postbox__comment-text w-100">
                    <div class="postbox__comment-name d-flex justify-content-between align-items-center">
                        <h5><?php comment_author(); ?></h5>
                        <span class="post-meta"><?php comment_date(); ?></span>
                    </div>
                    <?php if ($comment->comment_approved == '0'): ?>
                        <p><?php esc_html_e('Your comment is awaiting moderation.', 'pixora'); ?></p>
                    <?php endif; ?>
                    <?php comment_text(); ?>
                    <div class="postbox__comment-reply">
                        <?php comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => $args['max_depth']))); ?>
                    </div>
                </div>
            </div>
        <?php
    }
}