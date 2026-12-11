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

use Guanguans\Notify\XiZhi\Authenticator;
use Guanguans\Notify\XiZhi\Client;
use Guanguans\Notify\XiZhi\Messages\ChannelMessage;
use Guanguans\Notify\XiZhi\Messages\SingleMessage;

beforeEach(function (): void {
    $authenticator = new Authenticator('XZf0db6d069509ec52afc1f3493b76e');
    $this->client = (new Client($authenticator))->mock([
        response('{"code":200,"msg":"推送成功"}'),
        response('{"code":10000,"msg":"用户不存在"}'),
    ]);
});

it('can send single message', function (): void {
    $singleMessage = SingleMessage::make([
        'title' => 'This is title.',
        'content' => 'This is content.',
    ]);

    expect($this->client)->assertCanSendMessage($singleMessage);
})->group(__DIR__, __FILE__);

it('can send channel message', function (): void {
    $channelMessage = ChannelMessage::make([
        'title' => 'This is title.',
        'content' => 'This is content.',
    ]);

    expect($this->client)->assertCanSendMessage($channelMessage);
})->group(__DIR__, __FILE__);
