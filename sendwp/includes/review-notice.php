<?php

/**
 * A one-time ask for a WordPress.org review, shown to admins after the
 * site's first email goes through SendWP. Option sendwp_review_notice:
 * unset (no email sent yet), 'show', or 'done' (answered; never again).
 * Reset plugin data leaves it alone, so the ask doesn't come back. Answering
 * also sets sendwp_review_ask_closed, which 2.0's review ask checks.
 */

const SENDWP_REVIEW_URL = 'https://wordpress.org/support/plugin/sendwp/reviews/#new-post';

/**
 * Called with SendWP's answer to a send: the first one it accepts turns
 * the notice on.
 */
function sendwp_note_first_send($response)
{
    if (is_wp_error($response) || false !== get_option('sendwp_review_notice', false)) return;

    $code = (int) wp_remote_retrieve_response_code($response);
    if (200 <= $code && 300 > $code) {
        add_option('sendwp_review_notice', 'show', '', false);
    }
}

function sendwp_review_notice()
{
    if (! current_user_can('manage_options') || 'show' !== get_option('sendwp_review_notice')) return;

    $answer = function ($choice) {
        return wp_nonce_url(admin_url('admin-post.php?action=sendwp_review_notice&choice=' . $choice), 'sendwp_review_notice');
    };

    wp_enqueue_style('sendwp-notices', plugins_url('assets/css/admin/notices.css', __DIR__));
    include 'admin/views/review-notice.html.php';
}

function sendwp_answer_review_notice()
{
    if (! current_user_can('manage_options')) {
        wp_die(esc_html__('Sorry, you are not allowed to do that.', 'sendwp'), 403);
    }
    check_admin_referer('sendwp_review_notice');

    $review = isset($_GET['choice']) && 'review' === $_GET['choice'];

    update_option('sendwp_review_notice', 'done', false);
    // The 2.0 plugin's own review ask reads this, so an answered site isn't asked again after updating.
    add_option('sendwp_review_ask_closed', [ 'choice' => $review ? 'reviewed' : 'dismissed', 'at' => time() ], '', false);

    if ($review) {
        wp_redirect(SENDWP_REVIEW_URL);
        exit;
    }

    wp_safe_redirect(wp_get_referer() ?: admin_url());
    exit;
}

add_action('admin_notices', 'sendwp_review_notice');
add_action('admin_post_sendwp_review_notice', 'sendwp_answer_review_notice');
