<?php

/** @noinspection AnonymousFunctionStaticInspection */
/** @noinspection NullPointerExceptionInspection */
/** @noinspection PhpFieldAssignmentTypeMismatchInspection */
/** @noinspection PhpPossiblePolymorphicInvocationInspection */
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUnhandledExceptionInspection */
/** @noinspection PhpVoidFunctionResultUsedInspection */
/** @noinspection SqlResolve */
/** @noinspection StaticClosureCanBeUsedInspection */
/** @noinspection HttpUrlsUsage */
declare(strict_types=1);

/**
 * Copyright (c) 2021-2026 guanguans<ityaozm@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * @see https://github.com/guanguans/notify
 */

use Guanguans\Notify\Foundation\Support\Str;

it('is url', function (string $url, bool $expected): void {
    expect(Str::isUrl($url))->toBe($expected);
})->group(__DIR__, __FILE__)->with([
    ['https://laravel.com', true],
    ['http://localhost', true],
    ['http://l', true],
    ['http://l:8000', true],
    ['http://l:8000/path', true],
    ['http://a.b', true],
    ['http://sub.domain.com', true],
    ['http://my-site.com', true],
    ['https://example.com:8080/path?q=1#frag', true],
    ['https://xn--e1afmkfd.xn--p1ai', true],
    ['https://xn--e1afmkfd.xn--e1afmkfd.xn--p1ai', true],
    ['https://1.xn--e1afmkfd.xn--p1ai', true],
    ['invalid url', false],
    ['http://.', false],
    ['http://...', false],
    ['http:///path', false],
]);

it('is url with protocols that contain regex characters', function (string $url, array $protocols, bool $expected): void {
    expect(Str::isUrl($url, $protocols))->toBe($expected);
})->group(__DIR__, __FILE__)->with([
    ['git+https://github.com/laravel/framework.git', ['git+https'], true],
    ['gitttthttps://github.com/laravel/framework.git', ['git+https'], false],
    ['iris.beep://example.com', ['iris.beep'], true],
    ['iris-beep://example.com', ['iris.beep'], false],
]);
