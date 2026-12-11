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

use Guanguans\Notify\Foundation\Exceptions\InvalidArgumentException;
use Guanguans\Notify\ServerChan\Authenticator;

it('can resolve base uri for valid sendkeys', function (string $key, string $expectedBaseUri): void {
    $authenticator = new Authenticator($key);

    expect($authenticator->applyToOptions([]))
        ->toBe(['base_uri' => $expectedBaseUri]);
})->group(__DIR__, __FILE__)->with([
    'ServerChan Max' => [
        'key' => 'scx-12345-AbCdEfGhIjKlMnOpQrStUvWx',
        'expectedBaseUri' => 'https://12345.max.ft07.com/scx-12345-AbCdEfGhIjKlMnOpQrStUvWx.send',
    ],
    'ServerChan Max with surrounding whitespace' => [
        'key' => "  scx-12345-AbCdEfGhIjKlMnOpQrStUvWx \n",
        'expectedBaseUri' => 'https://12345.max.ft07.com/scx-12345-AbCdEfGhIjKlMnOpQrStUvWx.send',
    ],
    'ServerChan 3' => [
        'key' => 'sctp12345tAbCdEf',
        'expectedBaseUri' => 'https://12345.push.ft07.com/send/sctp12345tAbCdEf.send',
    ],
    'ServerChan 3 with surrounding whitespace' => [
        'key' => '  sctp12345tAbCdEf  ',
        'expectedBaseUri' => 'https://12345.push.ft07.com/send/sctp12345tAbCdEf.send',
    ],
    'ServerChan Turbo' => [
        'key' => 'SCT12345TAbCdEf',
        'expectedBaseUri' => 'https://sctapi.ftqq.com/SCT12345TAbCdEf.send',
    ],
    'ServerChan Turbo with surrounding whitespace' => [
        'key' => '  SCT12345TAbCdEf  ',
        'expectedBaseUri' => 'https://sctapi.ftqq.com/SCT12345TAbCdEf.send',
    ],
    'case-sensitive prefix does not match scx-' => [
        'key' => 'SCX-12345-AbCdEf',
        'expectedBaseUri' => 'https://sctapi.ftqq.com/SCX-12345-AbCdEf.send',
    ],
]);

it('will throw an InvalidArgumentException for invalid ServerChan Max or 3 sendkeys without leaking the key', function (string $key): void {
    try {
        new Authenticator($key);
        $this->fail('Expected InvalidArgumentException was not thrown.');
    } catch (InvalidArgumentException $invalidArgumentException) {
        expect($invalidArgumentException->getMessage())
            ->not->toContain(trim($key))
            ->not->toContain('sctapi.ftqq.com');
    }
})->group(__DIR__, __FILE__)->with([
    'Max uid leading zero' => ['key' => 'scx-0-abc'],
    'Max non-numeric uid' => ['key' => 'scx-abc-def'],
    'Max empty secret' => ['key' => 'scx-1-'],
    'Max missing secret' => ['key' => 'scx-1'],
    'Max prefix only' => ['key' => 'scx-'],
    'Max uid exceeding 20 digits' => ['key' => 'scx-123456789012345678901-abc'],
    'Max invalid with whitespace' => ['key' => '  scx-0-abc  '],
    'SC3 prefix only' => ['key' => 'sctp'],
    'SC3 non-numeric uid' => ['key' => 'sctpabc'],
    'SC3 missing t separator' => ['key' => 'sctp12345'],
    'SC3 uppercase T separator' => ['key' => 'sctp12345TAbCdEf'],
]);
