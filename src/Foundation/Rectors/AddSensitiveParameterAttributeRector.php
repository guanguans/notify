<?php

/** @noinspection PhpMultipleClassDeclarationsInspection */
declare(strict_types=1);

/**
 * Copyright (c) 2021-2026 guanguans<ityaozm@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * @see https://github.com/guanguans/notify
 */

namespace Guanguans\Notify\Foundation\Rectors;

use Guanguans\Notify\Foundation\Contracts\Authenticator;
use Guanguans\RectorRules\Rector\AbstractProxyRector;
use Guanguans\RectorRules\Rector\Param\AddSensitiveParameterAttributeRector as OriginalAddSensitiveParameterAttributeRector;
use PhpParser\Node;
use PhpParser\Node\Param;
use Rector\PHPStan\ScopeFetcher;

/**
 * @internal
 */
final class AddSensitiveParameterAttributeRector extends AbstractProxyRector
{
    /**
     * @return list<\Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample>
     */
    protected function codeSamples(): array
    {
        return [];
    }

    /**
     * @see https://github.com/rectorphp/rector-src/blob/bc675f031ba86784696adb08f416548c9d4dc406/rules/Php82/Rector/Param/AddSensitiveParameterAttributeRector.php
     *
     * @param \PhpParser\Node\Param $node
     *
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     * @throws \Rector\Exception\ShouldNotHappenException
     */
    protected function rawRefactor(Node $node): ?Node
    {
        $scope = ScopeFetcher::fetch($node);

        if (!$scope->getClassReflection()?->getNativeReflection()->isSubclassOf(Authenticator::class)) {
            return null;
        }

        return parent::rawRefactor($node);
    }

    protected function proxyRectorClass(): string
    {
        return OriginalAddSensitiveParameterAttributeRector::class;
    }

    protected function configuration(): array
    {
        return [
            OriginalAddSensitiveParameterAttributeRector::SENSITIVE_PARAMETERS => [
                'accessToken',
                'apiKey',
                'botApiKey',
                'clientSecret',
                'key',
                'password',
                'pushKey',
                'secret',
                'tempKey',
                'token',
                'usernameOrToken',
                'webHook',
            ],
        ];
    }
}
