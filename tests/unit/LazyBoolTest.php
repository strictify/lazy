<?php

declare(strict_types=1);

namespace Strictify\Lazy\Tests;

use PHPUnit\Framework\TestCase;
use Strictify\Lazy\LazyBool;

/**
 * @covers \Strictify\Lazy\LazyBool
 * @uses \Strictify\Lazy\LazyValue
 * @uses \Strictify\Lazy\Internal\Store
 */
final class LazyBoolTest extends TestCase
{
    public function testLazyBool(): void
    {
        $lazy = new LazyBool(fn() => true);
        self::assertFalse($lazy->isResolved());

        self::assertTrue($lazy->getValue());
        self::assertTrue($lazy->isResolved());
    }

    public function testKeepsNarrowType(): void
    {
        $lazy = new LazyBool(fn() => $this->loadFlag());

        /** @psalm-check-type-exact $lazy = LazyBool<true> */
        $value = $lazy->getValue();

        /** @psalm-check-type-exact $value = true */
        self::assertTrue($lazy->isResolved());
        self::assertSame(true, $value);
    }

    public function testNarrowTypeIsAcceptedWhereWiderIsExpected(): void
    {
        $lazy = new LazyBool(fn() => $this->loadFlag());

        self::assertTrue($this->acceptWiderType($lazy));
    }

    private function loadFlag(): true
    {
        return true;
    }

    /**
     * @param LazyBool<bool> $lazy
     */
    private function acceptWiderType(LazyBool $lazy): bool
    {
        return $lazy->getValue();
    }
}
