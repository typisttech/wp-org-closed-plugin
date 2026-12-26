<?php

declare(strict_types=1);

namespace Tests\Unit\WpOrg\UrlParser;

use TypistTech\WpOrgClosedPlugin\WpOrg\UrlParser\SvnUrlParser;
use TypistTech\WpOrgClosedPlugin\WpOrg\UrlParser\UrlParserInterface;

covers(SvnUrlParser::class);

describe(SvnUrlParser::class, function (): void {
    describe('::slug()', function (): void {
        dataset('urls', static function (): array {
            return [
                ['https://plugins.svn.wordpress.org/foo-bar/', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar', 'foo-bar'],

                ['https://plugins.svn.wordpress.org/foo-bar/assets/', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/assets', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/assets/screenshot-1.png', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/assets/screenshot-1.png/', 'foo-bar'],

                ['https://plugins.svn.wordpress.org/foo-bar/branches/', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/branches', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/branches/baz/', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/branches/baz', 'foo-bar'],

                ['https://plugins.svn.wordpress.org/foo-bar/tags/', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/tags', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/tags/1.2.3/', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/tags/1.2.3', 'foo-bar'],

                ['https://plugins.svn.wordpress.org/foo-bar/trunk/', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/trunk', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/trunk/src/', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/trunk/src', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/trunk/src/baz/', 'foo-bar'],
                ['https://plugins.svn.wordpress.org/foo-bar/trunk/src/baz', 'foo-bar'],

                ['https://Plugins.SVN.WordPress.org/Foo-Bar/trunk/', 'Foo-Bar'],

                // Invalid.
                ['https://Plugins.SVN.WordPress.org.example.com/foo-bar/', null],
                ['https://Plugins.SVN.WordPress.org:invalid/foo-bar/', null],
                ['/foo-bar/', null],
                ['https://themes.svn.wordpress.org/foo-bar/', null],
                ['https://themes.svn.wordpress.org/foo-bar', null],
                ['https://plugins.svn.wordpress.org/', null],
                ['https://plugins.svn.wordpress.org', null],
                ['https://svn.wordpress.org/', null],
                ['https://svn.wordpress.org', null],
                ['https://svn.wordpress.org/foo-bar/', null],
                ['https://svn.wordpress.org/foo-bar', null],
                ['https://wordpress.org/', null],
                ['https://wordpress.org', null],
                ['https://wordpress.org/foo-bar/', null],
                ['https://wordpress.org/foo-bar', null],
            ];
        });

        it('parses the plugin slug', function (string $url, ?string $expected): void {
            $parser = new SvnUrlParser;

            $actual = $parser->slug($url);

            expect($actual)->toBe($expected);
        })->with('urls');
    });
});
