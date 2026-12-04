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

    // On cache hits, rebuild the URL from the cached file path, not a potentially rewritten URL.
    $useUploadsUrl = static function () use ($url): string {
        $localFile = ImageHelper::get_sideloaded_file_loc($url);
        $uploads = wp_get_upload_dir();

        return trailingslashit($uploads['url']) . wp_basename($localFile);
    };

    add_filter('timber/url_helper/file_system_to_url', $useUploadsUrl, PHP_INT_MAX);
    try {
        return ImageHelper::sideload_image($url);
    } finally {
        remove_filter('timber/url_helper/file_system_to_url', $useUploadsUrl, PHP_INT_MAX);
    }
}, 10, 1);
