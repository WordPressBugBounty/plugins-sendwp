<?php

/**
 * Where this site found SendWP, sent with the connect so SendWP credits the
 * sign-up to it (never to the site itself): a plugin downloaded from
 * sendwp.com carries that visit in sendwp-origin.json (sendwp.com writes it
 * into each download); otherwise how the plugin was activated says it: the
 * plugin directory in wp-admin, another plugin or theme, WP-CLI or a
 * must-use plugin (a host), or a zip upload. Kept once, in the
 * sendwp_install_source option; a sendwp.com download replaces it.
 */

const SENDWP_ORIGIN_FILE = 'sendwp-origin.json';

/** Notes how the plugin got here, when it's activated. */
function sendwp_record_install_source()
{
    $known = get_option('sendwp_install_source');
    $found = sendwp_detect_install_source();

    if ($found && (! is_array($known) || 'sendwp.com' === $found['source'])) {
        update_option('sendwp_install_source', $found + [ 'at' => time() ], false);
    }
}

/** @return array{source: string, medium: string, visitor?: string, attr?: string}|null */
function sendwp_detect_install_source()
{
    if (null !== ($origin = sendwp_download_origin())) {
        return [ 'source' => 'sendwp.com', 'medium' => 'plugin-download' ] + $origin;
    }

    if (defined('WP_CLI') && WP_CLI) {
        return [ 'source' => 'wp-cli', 'medium' => 'hosting' ];
    }

    if ($caller = sendwp_install_caller(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS))) {
        return $caller;
    }

    $referer = isset($_SERVER['HTTP_REFERER']) ? (string) wp_unslash($_SERVER['HTTP_REFERER']) : '';
    $action = isset($_REQUEST['action']) ? (string) wp_unslash($_REQUEST['action']) : '';

    if ('upload-plugin' === $action || false !== strpos($referer, 'action=upload-plugin')) {
        return [ 'source' => 'zip-upload', 'medium' => 'upload' ];
    }

    if ('install-plugin' === $action || false !== strpos($referer, 'plugin-install.php') || false !== strpos($referer, 'action=install-plugin')) {
        return [ 'source' => 'wordpress.org', 'medium' => 'plugin-directory' ];
    }

    return null;
}

/**
 * The visitor id and first touch sendwp.com wrote into this download, or
 * null for a plugin from anywhere else.
 *
 * @return array{visitor?: string, attr?: string}|null
 */
function sendwp_download_origin()
{
    $file = dirname(__DIR__) . '/' . SENDWP_ORIGIN_FILE;
    if (! is_readable($file)) {
        return null;
    }

    $origin = json_decode((string) file_get_contents($file, false, null, 0, 16384), true);
    if (! is_array($origin)) {
        return null;
    }

    $found = [];
    if (isset($origin['visitor']) && is_string($origin['visitor']) && preg_match('/^[a-f0-9]{32}$/', $origin['visitor'])) {
        $found['visitor'] = $origin['visitor'];
    }
    if (isset($origin['attr']) && is_string($origin['attr']) && strlen($origin['attr']) <= 8192 && preg_match('/^[A-Za-z0-9_\-+\/=]+$/', $origin['attr'])) {
        $found['attr'] = $origin['attr'];
    }

    return $found;
}

/**
 * Another plugin, a theme or a must-use plugin that activated this one, from
 * the call stack: its folder name as the source.
 *
 * @param array $trace debug_backtrace()
 * @return array{source: string, medium: string}|null
 */
function sendwp_install_caller(array $trace)
{
    $own = basename(dirname(__DIR__));
    $places = [
        [ defined('WPMU_PLUGIN_DIR') ? WPMU_PLUGIN_DIR : null, 'hosting', 'mu-plugin' ],
        [ defined('WP_PLUGIN_DIR') ? WP_PLUGIN_DIR : null, 'partner', null ],
        [ function_exists('get_theme_root') ? get_theme_root() : null, 'theme', null ],
    ];

    foreach ($trace as $frame) {
        $file = isset($frame['file']) ? wp_normalize_path($frame['file']) : '';
        if ('' === $file) {
            continue;
        }
        foreach ($places as $place) {
            list($dir, $medium, $name) = $place;
            $dir = $dir ? trailingslashit(wp_normalize_path($dir)) : '';
            if ('' === $dir || 0 !== strpos($file, $dir)) {
                continue;
            }
            $folder = strtolower(strtok(substr($file, strlen($dir)), '/'));
            if ('partner' === $medium && $folder === strtolower($own)) {
                break;
            }
            if ($name || preg_match('/^[a-z0-9][a-z0-9._-]{0,63}$/', $folder)) {
                return [ 'source' => $name ?: $folder, 'medium' => $medium ];
            }
        }
    }

    return null;
}

/**
 * The connect form's fields for where the site found SendWP; none when the
 * plugin doesn't know.
 *
 * @return array<string, string>
 */
function sendwp_install_source_fields()
{
    // A sendwp.com download activated some way the hook didn't see.
    if (! is_array(get_option('sendwp_install_source')) && null !== ($origin = sendwp_download_origin())) {
        update_option('sendwp_install_source', [ 'source' => 'sendwp.com', 'medium' => 'plugin-download', 'at' => time() ] + $origin, false);
    }

    $known = get_option('sendwp_install_source');
    if (! is_array($known)) {
        return [];
    }

    return array_filter([
        'install_source' => isset($known['source']) ? (string) $known['source'] : '',
        'install_medium' => isset($known['medium']) ? (string) $known['medium'] : '',
        'swp_attr' => isset($known['attr']) ? (string) $known['attr'] : '',
        'swp_visitor' => isset($known['visitor']) ? (string) $known['visitor'] : '',
    ], 'strlen');
}
