<?php

use HirdeshVashishtha\WebpTurbo\Services\WebpConverter;
use Illuminate\Support\Facades\File;

it('returns the original URL when the source is missing', function () {
    $converter = new WebpConverter();
    expect($converter->convertAndCache('missing-image.png'))->toBe(asset('missing-image.png'));
});

it('converts a PNG and caches the WebP', function () {
    if (! function_exists('imagewebp')) {
        $this->markTestSkipped('GD with WebP support is required.');
    }

    $directory = public_path('webp-test-' . bin2hex(random_bytes(8)));
    File::makeDirectory($directory, 0755, true);
    try {
        $image = imagecreatetruecolor(4, 4);
        imagepng($image, $directory . '/sample.png');
        imagedestroy($image);

        $source = basename($directory) . '/sample.png';
        $converter = new WebpConverter();
        $url = $converter->convertAndCache($source);
        expect($url)->toBe(asset(basename($directory) . '/sample.webp'))
            ->and(file_exists($directory . '/sample.webp'))->toBeTrue()
            ->and($converter->convertAndCache($source))->toBe($url);
    } finally {
        File::deleteDirectory($directory);
    }
});

it('escapes image attributes and marks priority images eager', function () {
    $html = (new WebpConverter())->renderHtml('missing-image.png', '<unsafe>', true, '"test"');
    expect($html)->toContain('&lt;unsafe&gt;', '&quot;test&quot;', 'loading="eager"', 'fetchpriority="high"');
});
