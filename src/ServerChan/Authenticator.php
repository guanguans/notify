<?php

declare(strict_types=1);

/**
 * Copyright (c) 2021-2026 guanguans<ityaozm@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * @see https://github.com/guanguans/notify
 */

namespace Guanguans\Notify\ServerChan;

use Guanguans\Notify\Foundation\Authenticators\OptionsAuthenticator;
use Guanguans\Notify\Foundation\Exceptions\InvalidArgumentException;

/**
 * @api
 */
class Authenticator extends OptionsAuthenticator
{
    public function __construct(
        #[\SensitiveParameter]
        string $key
    ) {
        parent::__construct([
            'base_uri' => self::resolveBaseUri($key),
        ]);
    }

    private static function resolveBaseUri(
        #[\SensitiveParameter]
        string $key
    ): string {
        $key = trim($key);

        if (str_starts_with($key, 'scx-')) {
            if (1 !== preg_match('/^scx-([1-9][0-9]{0,19})-(.+)$/', $key, $matches)) {
                throw new InvalidArgumentException('Invalid ServerChan Max sendkey format.');
            }

            return "https://{$matches[1]}.max.ft07.com/$key.send";
        }

        if (str_starts_with($key, 'sctp')) {
            if (1 !== preg_match('/^sctp(\d+)t/', $key, $matches)) {
                throw new InvalidArgumentException('Invalid ServerChan 3 sendkey format.');
            }

            return "https://{$matches[1]}.push.ft07.com/send/$key.send";
        }

        return "https://sctapi.ftqq.com/$key.send";
    }
}
