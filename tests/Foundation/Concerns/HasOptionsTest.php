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
/** @noinspection OffsetOperationsInspection */
declare(strict_types=1);

/**
 * Copyright (c) 2021-2026 guanguans<ityaozm@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * @see https://github.com/guanguans/notify
 */

namespace Guanguans\NotifyTests\Foundation\Concerns;

use Guanguans\Notify\Foundation\Concerns\AsNullUri;
use Guanguans\Notify\Foundation\Exceptions\BadMethodCallException;
use Guanguans\Notify\Foundation\Exceptions\InvalidArgumentException;
use Guanguans\Notify\Foundation\Message;
use Symfony\Component\OptionsResolver\OptionsResolver;

it('will throw InvalidArgumentException when argument is empty', function (): void {
    expect(new class(['foo' => 'bar']) extends Message {
        use AsNullUri;

        /** @var list<string> */
        protected array $required = ['foo'];
    })->foo();
})
    ->group(__DIR__, __FILE__)
    ->throws(InvalidArgumentException::class, '::foo] only accepts 1 argument, 0 given.');

it('will throw BadMethodCallException when calling an undefined method', function (): void {
    expect(new class(['foo' => 'bar']) extends Message {
        use AsNullUri;

        /** @var list<string> */
        protected array $defined = ['foo'];
    })->bar();
})
    ->group(__DIR__, __FILE__)
    ->throws(BadMethodCallException::class);

it('can get options', function (): void {
    expect(new class(['foo' => 'foo']) extends Message {
        use AsNullUri;

        /** @var array<string, (\Closure(OptionsResolver, OptionsResolver): mixed)|mixed> */
        protected array $defaults = ['foo' => 'bar'];

        /** @var list<string> */
        protected array $required = ['foo'];

        /** @var list<string> */
        protected array $defined = ['foo', 'bar'];

        /** @var array<string, array{0: string, 1: string, 2?: (\Closure(OptionsResolver, mixed): string)|string}> */
        protected array $deprecated = [
            'foo' => ['foo/bar', '1.0', 'The option "%name%" is deprecated.'],
            'bar' => ['bar/foo', '2.0', 'The option "%name%" is deprecated.'],
        ];

        /** @var array<string, mixed> */
        protected array $allowedValues = ['foo' => ['foo', 'bar']];

        /** @var array<string, list<string>|string> */
        protected array $allowedTypes = [
            'foo' => ['string'],
        ];

        /** @var array<string, string> */
        protected array $infos = ['foo' => 'Invalid foo.'];

        /**
         * @return array<string, (\Closure(OptionsResolver $optionsResolver, OptionsResolver $previousOptionsResolver): mixed)|mixed>
         */
        public function defaults(): array
        {
            return [
                'foo' => 'bar',
                // 'bar' => static fn (OptionsResolver $optionsResolver): string => 'foo',
            ];
        }

        /**
         * @return array<string, array{0: string, 1: string, 2?: (\Closure(OptionsResolver $optionsResolver, mixed $value): string)|string}>
         */
        public function deprecated(): array
        {
            return [
                'foo' => ['foo/bar', '1.0', 'The option "%name%" is deprecated.'],
                'bar' => ['bar/foo', '2.0', 'The option "%name%" is deprecated.'],
            ];
        }

        /**
         * @return array<string, \Closure(OptionsResolver $optionsResolver, mixed $value): mixed>
         */
        public function normalizers(): array
        {
            return [
                'foo' => static fn (OptionsResolver $_, string $value): string => strtoupper($value),
            ];
        }

        /**
         * @return array<string, \Closure(OptionsResolver $optionsResolver, OptionsResolver $parentOptionsResolver): void>
         */
        public function nested(): array
        {
            return [
                'bar' => static function (OptionsResolver $optionsResolver): void {},
            ];
        }
    })
        ->getOption('foo')->toBeString()
        ->getOptions()->toBeArray()
        ->getValidatedOption('foo')->toBeString()
        ->getValidatedOptions()->toBeArray();
})->group(__DIR__, __FILE__);

it('can array access', function (): void {
    $message = new class(['foo' => 'bar']) extends Message {
        use AsNullUri;

        /** @var list<string> */
        protected array $defined = ['foo'];
    };

    expect(isset($message['foo']))->toBeTrue()
        ->and($message['foo'])->toBe('bar');

    $message['foo'] = 'baz';
    expect($message['foo'])->toBe('baz');

    unset($message['foo']);

    /** @noinspection PhpConditionAlreadyCheckedInspection */
    expect(isset($message['foo']))->toBeFalse();
})->group(__DIR__, __FILE__);
