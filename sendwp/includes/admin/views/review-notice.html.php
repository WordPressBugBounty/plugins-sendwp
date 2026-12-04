<div class="notice notice-info sendwp-notice">
    <p>
        <?php esc_html_e('SendWP sent this site\'s first email. If it\'s working for you, a short review on WordPress.org helps other site owners find it.', 'sendwp'); ?>
    </p>
    <p>
        <a class="button button-primary" href="<?php echo esc_url($answer('review')); ?>"><?php esc_html_e('Leave a review', 'sendwp'); ?></a>
        <a class="button" href="<?php echo esc_url($answer('no')); ?>"><?php esc_html_e('No thanks', 'sendwp'); ?></a>
    </p>
</div>
