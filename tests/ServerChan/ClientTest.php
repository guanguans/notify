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
declare(strict_types=1);

/**
 * Copyright (c) 2021-2026 guanguans<ityaozm@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * @see https://github.com/guanguans/notify
 */

use Guanguans\Notify\ServerChan\Authenticator;
use Guanguans\Notify\ServerChan\Client;
use Guanguans\Notify\ServerChan\Messages\Message;
use GuzzleHttp\Middleware;
use Psr\Http\Message\RequestInterface;

it('can send message', function (string $key, string $expectedUri): void {
    $authenticator = new Authenticator($key);
    $client = new Client($authenticator);
    $history = [];
    $message = Message::make([
        'title' => 'This is title.',
        'desp' => 'This is desp.',
        'tags' => 'tag1|tag2',
        'short' => 'This is short.',
        'noip' => 0,
        'channel' => '1|9',
        // 'openid' => 'f096edb95f92540219a41e4706',
    ]);

    expect($client)
        ->mock([
            response('{"code":0,"message":"","data":{"pushid":"156157448","readkey":"SCTRd7BkgAHn6XG","error":"SUCCESS","errno":0}}'),
            response(
                '{"message":"[AUTH]\u9519\u8bef\u7684Key","code":40001,"info":"\u9519\u8bef\u7684Key","args":[null],"scode":461}',
                400,
            ),
        ])
        ->push(Middleware::history($history))
        ->assertCanSendMessage($message);

    expect($history)->toHaveCount(2);

    $request = $history[0]['request'];
    expect($request)
        ->toBeInstanceOf(RequestInterface::class)
        ->and($request->getMethod())->toBe('POST')
        ->and((string) $request->getUri())->toBe($expectedUri)
        ->and($request->getHeaderLine('Content-Type'))->toBe('application/json')
        ->and(json_decode((string) $request->getBody(), true, 512, \JSON_THROW_ON_ERROR))->toBe([
            'title' => 'This is title.',
            'desp' => 'This is desp.',
            'tags' => 'tag1|tag2',
            'short' => 'This is short.',
            'noip' => 0,
            'channel' => '1|9',
        ]);
})->group(__DIR__, __FILE__)->with([
    'ServerChan Max' => [
        'key' => 'scx-12345-AbCdEfGhIjKlMnOpQrStUvWx',
        'expectedUri' => 'https://12345.max.ft07.com/scx-12345-AbCdEfGhIjKlMnOpQrStUvWx.send',
    ],
    'ServerChan 3' => [
        'key' => 'sctp12345tAbCdEf',
        'expectedUri' => 'https://12345.push.ft07.com/send/sctp12345tAbCdEf.send',
    ],
    'ServerChan Turbo' => [
        'key' => 'SCT12345TAbCdEf',
        'expectedUri' => 'https://sctapi.ftqq.com/SCT12345TAbCdEf.send',
    ],
]);
