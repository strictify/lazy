<?php

declare(strict_types=1);

namespace Strictify\Lazy\Tests;

use PHPUnit\Framework\TestCase;
use Strictify\Lazy\LazyFloat;

/**
 * @covers \Strictify\Lazy\LazyFloat
 * @uses \Strictify\Lazy\LazyValue
 * @uses \Strictify\Lazy\Internal\Store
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
}
