<?php

declare(strict_types=1);

namespace Strictify\Lazy\Tests;

use PHPUnit\Framework\TestCase;
use Strictify\Lazy\LazyFloat;

/**
 * @covers \Strictify\Lazy\LazyFloat
 * @covers \Strictify\Lazy\Contract\AbstractLazyValue
 * @uses \Strictify\Lazy\Internal\Store
 *
 * @psalm-suppress PropertyNotSetInConstructor
 */
final class LazyFloatTest extends TestCase
{
    public function testLazyFloat(): void
    {
        $lazy = new LazyFloat(fn() => 42.73);
        self::assertFalse($lazy->isResolved());

        self::assertSame(42.73, $lazy->getValue());
        self::assertTrue($lazy->isResolved());
    }

    public function testToString(): void
    {
        self::assertSame('42.73', (string)new LazyFloat(fn() => 42.73));
        self::assertSame('42.7', (string)new LazyFloat(fn() => 42.73, 1));
    }
}
