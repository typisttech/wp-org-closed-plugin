<?php

declare(strict_types=1);

namespace TypistTech\WpOrgClosedPlugin\WpOrg\UrlParser;

/**
 * Extract slug from dist URL.
 *
 * Dist URLs look like:
 *   - https://plugins.svn.wordpress.org/my-awesome-plugin
 *   - https://plugins.svn.wordpress.org/myawesomeplugin
 */
readonly class SvnUrlParser implements UrlParserInterface
{
    private const string HOST = 'plugins.svn.wordpress.org';

    #[\Override]
    public function slug(string $url): ?string
    {
        $host = parse_url($url, PHP_URL_HOST);
        if (! is_string($host) || strcasecmp($host, self::HOST) !== 0) {
            return null;
        }

        $path = parse_url($url, PHP_URL_PATH);
        if (! is_string($path)) {
            return null;
        }

        [, $slug] = explode('/', $path);
        $slug = trim($slug);

        return $slug === '' ? null : $slug;
    }
}
