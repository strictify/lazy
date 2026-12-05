<?php

declare(strict_types=1);

namespace Strictify\Lazy\Tests;

use Strictify\Lazy\LazyInt;
use Strictify\Lazy\LazyList;
use Strictify\Lazy\LazyValue;
use Strictify\Lazy\LazyFloat;
use Strictify\Lazy\LazyString;
use PHPUnit\Framework\TestCase;
use Strictify\Lazy\ResolvedValue;
use stdClass;
use WeakReference;

/**
 * @psalm-suppress PropertyNotSetInConstructor
 */
final class LazyValueInterfaceTest extends TestCase
{
    /**
     * @covers \Strictify\Lazy\LazyValue
     * @covers \Strictify\Lazy\Contract\AbstractLazyValue
     * @uses \Strictify\Lazy\Store\Store
     */
    public function testLazyValue(): void
    {
        $lazy = new LazyValue(fn() => 42);

        self::assertFalse($lazy->isResolved());

        self::assertSame(42, $lazy->getValue());
        self::assertTrue($lazy->isResolved());
    }

    /**
     * @covers \Strictify\Lazy\LazyInt
     * @covers \Strictify\Lazy\Contract\AbstractLazyValue
     * @uses \Strictify\Lazy\Store\Store
     */
    public function testLazyInt(): void
    {
        $lazy = new LazyInt(fn() => 42);
        self::assertFalse($lazy->isResolved());

        self::assertSame(42, $lazy->getValue());
        self::assertTrue($lazy->isResolved());
    }

    /**
     * @covers \Strictify\Lazy\LazyFloat
     * @covers \Strictify\Lazy\Contract\AbstractLazyValue
     * @uses \Strictify\Lazy\Store\Store
     */
    public function testLazyFloat(): void
    {
        $lazy = new LazyFloat(fn() => 42.73);
        self::assertFalse($lazy->isResolved());

        self::assertSame(42.73, $lazy->getValue());
        self::assertTrue($lazy->isResolved());
    }

    /**
     * @covers \Strictify\Lazy\LazyString
     * @covers \Strictify\Lazy\Contract\AbstractLazyValue
     * @uses \Strictify\Lazy\Store\Store
     */
    public function testLazyString(): void
    {
        $lazy = new LazyString(fn() => '42');
        self::assertFalse($lazy->isResolved());

        self::assertSame('42', $lazy->getValue());
        self::assertTrue($lazy->isResolved());
    }

    /**
     * @covers \Strictify\Lazy\LazyList
     * @covers \Strictify\Lazy\Contract\AbstractLazyValue
     * @uses \Strictify\Lazy\Store\Store
     */
    public function testLazyList(): void
    {
        $lazy = new LazyList(fn() => [42, 73]);
        self::assertFalse($lazy->isResolved());

        self::assertSame([42, 73], $lazy->getValue());
        self::assertTrue($lazy->isResolved());
    }

    /**
     * @covers \Strictify\Lazy\ResolvedValue
     */
    public function testResolvedValue(): void
    {
        /** @var ResolvedValue<int> $resolved */
        $resolved = new ResolvedValue(42);
        self::assertTrue($resolved->isResolved());
        self::assertSame(42, $resolved->getValue());
    }

    /**
     * @covers \Strictify\Lazy\LazyValue
     * @covers \Strictify\Lazy\Contract\AbstractLazyValue
     * @uses \Strictify\Lazy\Store\Store
     */
    public function testResolverIsReleasedAfterResolving(): void
    {
        $dependency = new stdClass();
        $weak = WeakReference::create($dependency);

        $lazy = new LazyValue(fn() => spl_object_id($dependency));
        unset($dependency);

        self::assertNotNull($weak->get(), 'Captured object must stay alive until resolved.');

        $lazy->getValue();

        self::assertNull($weak->get(), 'Resolver and what it captured must be released after resolving.');
    }

    /**
     * @covers \Strictify\Lazy\LazyValue
     * @covers \Strictify\Lazy\Contract\AbstractLazyValue
     * @uses \Strictify\Lazy\Store\Store
     */
    public function testInvokableObjectAsResolver(): void
    {
        $invokable = new class {
            public function __invoke(): int
            {
                return 42;
            }
        };

        $lazy = new LazyValue($invokable);

        self::assertFalse($lazy->isResolved());
        self::assertSame(42, $lazy->getValue());
        self::assertTrue($lazy->isResolved());
    }

    /**
     * @covers \Strictify\Lazy\LazyInt
     * @covers \Strictify\Lazy\Contract\AbstractLazyValue
     * @uses \Strictify\Lazy\Store\Store
     */
    public function testLazyIntToString(): void
    {
        self::assertSame('1,234', (string)new LazyInt(fn() => 1234));
        self::assertSame('1,234', (string)new LazyInt(fn() => 1234, 0));
        self::assertSame('1,234.000', (string)new LazyInt(fn() => 1234, 3));
    }

    /**
     * @covers \Strictify\Lazy\LazyFloat
     * @covers \Strictify\Lazy\Contract\AbstractLazyValue
     * @uses \Strictify\Lazy\Store\Store
     */
    public function testLazyFloatToString(): void
    {
        self::assertSame('42.73', (string)new LazyFloat(fn() => 42.73));
        self::assertSame('42.7', (string)new LazyFloat(fn() => 42.73, 1));
    }

    /**
     * @covers \Strictify\Lazy\LazyString
     * @covers \Strictify\Lazy\Contract\AbstractLazyValue
     * @uses \Strictify\Lazy\Store\Store
     */
    public function testLazyStringToString(): void
    {
        self::assertSame('42', (string)new LazyString(fn() => '42'));
    }
}
