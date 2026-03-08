<?php use la\core\LAUtils;

if (!defined('WPINC'))
    die;
/**
 * Represents the view for the public-facing component of the plugin.
 *
 * This typically includes any information, if any, that is rendered to the
 * frontend of the theme when the plugin is activated.
 *
 * @var array $context
 *
 * @package   FlowFlow
 * @author    Looks Awesome <email@looks-awesome.com>
 * @link      http://looks-awesome.com
 * @copyright Looks Awesome
 */
$moderation = $context['moderation'] && $context['can_moderate'];
$stream = $context['stream'];
if (FF_USE_WP)
    $admin = $moderation ? $moderation : function_exists('current_user_can') && current_user_can('manage_options');
else
    $admin = ff_user_can_moderate();
$id = $stream->id;
$domain = $context['domain'];
$public_url = ($context['boosted'] && isset($context['public_url']) && !empty($context['public_url'])) ? $context['public_url'] : $context['ajax_url'];
$hash = $context['hashOfStream'];
$seo = $context['seo'];
$disableCache = isset($_REQUEST['disable-cache']);
$page = isset($_REQUEST['page']) ? $_REQUEST['page'] : '0';

if (isset($context['ads_distrubution'])) {
    $ads = $context['ads_distrubution'];
}

$version = LAUtils::version($this->context);
$opts = LAUtils::dbm($this->context)->getOption('options', true);
$plugin_directory = $this->context['plugin_url'] . $this->context['plugin_dir_name'];
$js_opts = [
    'streams' => new stdClass(),
    'open_in_new' => isset($opts['general-settings-open-links-in-new-window']) ? $opts['general-settings-open-links-in-new-window'] : 'yep',
    'filter_all' => __('All', 'flow-flow'),
    'filter_search' => __('Search', 'flow-flow'),
    'expand_text' => __('Expand', 'flow-flow'),
    'collapse_text' => __('Collapse', 'flow-flow'),
    'posted_on' => __('Posted on', 'flow-flow'),
    'followers' => __('Followers', 'flow-flow'),
    'following' => __('Following', 'flow-flow'),
    'posts' => __('Posts', 'flow-flow'),
    'show_more' => __('Show more', 'flow-flow'),
    'date_style' => isset($opts['general-settings-date-format']) ? $opts['general-settings-date-format'] : 'agoStyleDate',
    'dates' => [
        'Yesterday' => __('Yesterday', 'flow-flow'),
        's' => __('s', 'flow-flow'),
        'm' => __('m', 'flow-flow'),
        'h' => __('h', 'flow-flow'),
        'ago' => __('ago', 'flow-flow'),
        'months' => [
            __('Jan', 'flow-flow'),
            __('Feb', 'flow-flow'),
            __('March', 'flow-flow'),
            __('April', 'flow-flow'),
            __('May', 'flow-flow'),
            __('June', 'flow-flow'),
            __('July', 'flow-flow'),
            __('Aug', 'flow-flow'),
            __('Sept', 'flow-flow'),
            __('Oct', 'flow-flow'),
            __('Nov', 'flow-flow'),
            __('Dec', 'flow-flow')
        ],
    ],
    'lightbox_navigate' => __('Navigate with arrow keys', 'flow-flow'),
    'view_on' => __('View on', 'flow-flow'),
    'view_on_site' => __('View on site', 'flow-flow'),
    'view_all' => __('View all', 'flow-flow'),
    'comments' => __('comments', 'flow-flow'),
    'scroll' => __('Scroll for more', 'flow-flow'),
    'no_comments' => __('No comments yet.', 'flow-flow'),
    'check_comments' => __('Check all comments', 'flow-flow'),
    'be_first' => __('Be the first!', 'flow-flow'),
    'loading' => __('Loading', 'flow-flow'),
    'server_time' => current_time('timestamp', (isset($context['boosted']) && $context['boosted'])),
    'forceHTTPS' => isset($opts['general-settings-https']) ? $opts['general-settings-https'] : 'nope',
    'isAdmin' => function_exists('current_user_can') && current_user_can('manage_options'),
    'ajaxurl' => $public_url,
    'isLog' => isset($_REQUEST['fflog']) && $_REQUEST['fflog'] == 1,
    'plugin_base' => $plugin_directory,
    'plugin_ver' => $this->context['version'],
    'domain' => $domain,
    'refresh_nonce' => wp_create_nonce('ff_refresh_feeds')
];
$js_opts['token'] = ($admin && $moderation) ? $context['token'] : '';
?>
<!-- Flow-Flow — Social stream plugin for WordPress -->
<div class="ff-stream" data-plugin="flow_flow" id="ff-stream-<?php echo $id; ?>"><span class="ff-loader"><span
            class="ff-square"></span><span class="ff-square"></span><span class="ff-square ff-last"></span><span
            class="ff-square ff-clear"></span><span class="ff-square"></span><span
            class="ff-square ff-last"></span><span class="ff-square ff-clear"></span><span
            class="ff-square"></span><span class="ff-square ff-last"></span></span></div>
<svg aria-hidden="true" style="position: absolute; width: 0; height: 0; overflow: hidden;" version="1.1">
    <defs>
        <symbol id="ff-icon-heart" viewBox="0 0 48 48">
            <path
                d="M34.6 3.1c-4.5 0-7.9 1.8-10.6 5.6-2.7-3.7-6.1-5.5-10.6-5.5C6 3.1 0 9.6 0 17.6c0 7.3 5.4 12 10.6 16.5.6.5 1.3 1.1 1.9 1.7l2.3 2c4.4 3.9 6.6 5.9 7.6 6.5.5.3 1.1.5 1.6.5s1.1-.2 1.6-.5c1-.6 2.8-2.2 7.8-6.8l2-1.8c.7-.6 1.3-1.2 2-1.7C42.7 29.6 48 25 48 17.6c0-8-6-14.5-13.4-14.5z">
            </path>
        </symbol>
    </defs>
</svg>

<?php
// Prepare JS Config
$js_config = [
    'id' => $id,
    'hash' => $hash,
    'stream' => $stream,
    'ads' => isset($ads) ? $ads : false,
    'js_opts' => $js_opts,
    'domain' => $domain,
    'plugin_directory' => $plugin_directory,
    'plugin_base' => $plugin_directory, // used for extensions
    'version' => $version,
    'ajaxurl' => $public_url,
    'disableCache' => $disableCache,
    'page' => $page,
    'is_preview' => $stream->preview ? true : false,
    'boosted' => $context['boosted'] ? true : false,
    'moderation' => $moderation,
    'admin' => $admin,
    'dependencies' => apply_filters('ff_plugin_dependencies', [])
];
?>

<script>
    window.flow_flow_streams = window.flow_flow_streams || [];
    window.flow_flow_streams.push(<?php echo json_encode($js_config); ?>);
</script>

<?php 
// Unique ID for the script to prevent multiple enqueues if not handled by wp_enqueue_script
// Ideally this should be enqueued via wp_enqueue_script in PHP controller, but since we are in the view:
// We can output the script tag pointing to structure or assume it is enqueued by controller.
// Given strict separation, we should add it here if not already present.
// However, standard WP way is `wp_enqueue_script`.
// Let's print the script tag here to be safe and match previous behavior of immediate execution availability.
// Correct way:
// wp_enqueue_script('flow-flow-stream-loader', $plugin_directory . '/js/stream-loader.js', ['jquery'], $version, true);
// But since we are inside `render()` which might be called late, outputting script tag manually is safer replacement for inline script.

echo '<script src="' . $plugin_directory . '/js/stream-loader.js?ver=' . $version . '"></script>';
?>

<!-- Flow-Flow — Social streams plugin for Wordpress -->