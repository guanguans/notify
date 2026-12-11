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

use Guanguans\Notify\Pushback\Authenticator;
use Guanguans\Notify\Pushback\Client;
use Guanguans\Notify\Pushback\Messages\Message;
use Guanguans\Notify\Pushback\Messages\SyncMessage;

beforeEach(function (): void {
    $authenticator = new Authenticator('at_b33c2bFrKAPmQr5-BaG');
    $this->client = (new Client($authenticator))->mock([
        response('0'),
        response('This is reply message.'),
        response(
            <<<'error_WRAP'
                {
                  "errors": [
                    {
                      "message": "Unauthorized: Invalid access token"
                    }
                  ]
                }
                error_WRAP,
            401,
        ),
    ]);
});

it('can send message', function (): void {
    $message = Message::make([
        'id' => 'User_1730',
        'title' => 'This is title.',
        'body' => 'This is body.',
        'action1' => 'This is action1.',
        'action2' => 'This is action2.',
        'reply' => 'This is reply.',
    ]);

    expect($this->client)->assertCanSendMessage($message);
})->group(__DIR__, __FILE__);

it('can send sync message', function (): void {
    $syncMessage = SyncMessage::make([
        'id' => 'User_1730',
        'title' => 'This is title.',
        'body' => 'This is body.',
        'action1' => 'This is action1.',
        'action2' => 'This is action2.',
        'reply' => 'Please reply me.',
    ]);

    expect($this->client)->assertCanSendMessage($syncMessage);
})->group(__DIR__, __FILE__);
