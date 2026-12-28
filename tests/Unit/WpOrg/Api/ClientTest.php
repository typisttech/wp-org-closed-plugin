<?php

declare(strict_types=1);

namespace Tests\Unit\WpOrg\Api;

use Composer\Downloader\TransportException;
use Composer\Util\Http\Response;
use Composer\Util\HttpDownloader;
use Composer\Util\Loop;
use Mockery;
use TypistTech\WpOrgClosedPlugin\WpOrg\Api\ArrayCache;
use TypistTech\WpOrgClosedPlugin\WpOrg\Api\Client;

use function React\Promise\reject;
use function React\Promise\resolve;

covers(Client::class);

describe(Client::class, function (): void {
    test('classifies WordPress.org responses without live HTTP', function (int $status, ?string $body, bool $expected): void {
        $url = 'https://api.wordpress.org/plugins/info/1.2/?action=plugin_information&slug=fixture-plugin';
        if ($status === 200) {
            $promise = resolve(new Response(['url' => $url], $status, [], $body));
        } else {
            $error = new TransportException('Fixture response');
            $error->setStatusCode($status);
            $error->setResponse($body);
            $promise = reject($error);
        }

        $downloader = Mockery::mock(HttpDownloader::class);
        $downloader->expects()->enableAsync();
        $downloader->allows()->countActiveJobs()->andReturn(0);
        $downloader->expects()->add($url, Mockery::type('array'))->andReturn($promise);
        $client = new Client($downloader, new Loop($downloader), new ArrayCache);

        expect($client->isClosed(' fixture-plugin '))->toBe($expected);
    })->with([
        'successful response' => [200, '{"name":"Fixture plugin"}', false],
        'closed' => [404, '{"error":"closed"}', true],
        'not found' => [404, '{"error":"Plugin not found."}', false],
        'no closure marker' => [404, '{}', false],
        'malformed JSON' => [404, '<html>Not found</html>', false],
        'empty response' => [404, null, false],
        'service unavailable' => [503, '{"error":"closed"}', false],
    ]);

    test('warms only non-blank uncached slugs and reuses their results', function (): void {
        $url = 'https://api.wordpress.org/plugins/info/1.2/?action=plugin_information&slug=fixture-plugin';
        $error = new TransportException('Fixture response');
        $error->setStatusCode(404);
        $error->setResponse('{"error":"closed"}');

        $downloader = Mockery::mock(HttpDownloader::class);
        $downloader->expects()->enableAsync();
        $downloader->allows()->countActiveJobs()->andReturn(0);
        $downloader->expects()->add($url, Mockery::type('array'))->andReturn(reject($error));

        $cache = new ArrayCache;
        $cache->write('open-plugin', false);
        $client = new Client($downloader, new Loop($downloader), $cache);

        $client->warmCache(' fixture-plugin ', '', ' ', 'open-plugin');

        expect($cache->read('fixture-plugin'))->toBeTrue();
        expect($client->isClosed('fixture-plugin'))->toBeTrue();
        expect($client->isClosed('open-plugin'))->toBeFalse();
        expect($client->isClosed(' '))->toBeFalse();
    });
});
