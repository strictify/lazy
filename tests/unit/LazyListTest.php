<?php

declare(strict_types=1);

namespace Strictify\Lazy\Tests;

use PHPUnit\Framework\TestCase;
use Strictify\Lazy\LazyList;

/**
 * @covers \Strictify\Lazy\LazyList
 * @covers \Strictify\Lazy\Contract\AbstractLazyValue
 * @uses \Strictify\Lazy\Internal\Store
 *
 * @psalm-suppress PropertyNotSetInConstructor
 */
final class LazyListTest extends TestCase
{
    public function testLazyList(): void
    {
        $lazy = new LazyList(fn() => [42, 73]);
        self::assertFalse($lazy->isResolved());

        self::assertSame([42, 73], $lazy->getValue());
        self::assertTrue($lazy->isResolved());
    }

    public function testKeepsNarrowType(): void
    {
        $lazy = new LazyList(fn() => $this->loadScores());

        /** @psalm-check-type-exact $lazy = LazyList<int<1, 100>> */
        $value = $lazy->getValue();

        /** @psalm-check-type-exact $value = list<int<1, 100>> */
        self::assertTrue($lazy->isResolved());
        self::assertSame([42, 73], $value);
    }

    public function testNarrowTypeIsAcceptedWhereWiderIsExpected(): void
    {
        $lazy = new LazyList(fn() => $this->loadScores());

        self::assertSame(2, $this->acceptWiderType($lazy));
    }

    /**
     * @return list<int<1, 100>>
     */
    private function loadScores(): array
    {
        return [42, 73];
    }

    /**
     * @param LazyList<int> $lazy
     */
    private function acceptWiderType(LazyList $lazy): int
    {
        return count($lazy->getValue());
    }
}
