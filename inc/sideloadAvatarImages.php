<?php

/**
 * Download and serve external avatar images from local server.
 */

namespace Flynt\SideloadAvatarImages;

use Timber\ImageHelper;
use Timber\URLHelper;

add_filter('get_avatar_url', function (string $url): string {
    if (!URLHelper::is_external_content($url)) {
        return $url;
    }

    // On cache hits, use Timber's active uploads directory instead of the homepage URL.
    $useUploadsUrl = static function (string $localUrl): string {
        $uploads = wp_get_upload_dir();
        $filename = wp_basename((string) wp_parse_url($localUrl, PHP_URL_PATH));

        return trailingslashit($uploads['url']) . $filename;
    };

    add_filter('timber/url_helper/file_system_to_url', $useUploadsUrl);
    try {
        return ImageHelper::sideload_image($url);
    } finally {
        remove_filter('timber/url_helper/file_system_to_url', $useUploadsUrl);
    }
}, 10, 1);
