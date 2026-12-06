<?php

declare(strict_types=1);

namespace Strictify\Lazy\Tests;

use PHPUnit\Framework\TestCase;
use Strictify\Lazy\LazyList;

/**
 * @covers \Strictify\Lazy\LazyList
 * @uses \Strictify\Lazy\LazyValue
 * @uses \Strictify\Lazy\Internal\Store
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

    public function testIterationResolves(): void
    {
        $lazy = new LazyList(fn() => $this->loadScores());

        $values = [];
        foreach ($lazy as $key => $value) {
            /** @psalm-check-type-exact $value = int<1, 100> */
            $values[$key] = $value;
        }

        self::assertTrue($lazy->isResolved());
        self::assertSame([42, 73], $values);
    }

    public function testCountResolves(): void
    {
        $lazy = new LazyList(fn() => $this->loadScores());

        self::assertSame(2, $lazy->count());
        self::assertSame(2, count($lazy));
        self::assertTrue($lazy->isResolved());
    }

    public function testResolverRunsOnceAcrossIterationAndCount(): void
    {
        $calls = 0;
        $lazy = new LazyList(function () use (&$calls): array {
            ++$calls;

            return [42, 73];
        });

        self::assertSame(2, count($lazy));
        self::assertSame([42, 73], iterator_to_array($lazy));
        self::assertSame([42, 73], iterator_to_array($lazy));
        self::assertSame(1, $calls);
    }

    public function testEmptyList(): void
    {
        $lazy = new LazyList(fn() => []);

        self::assertSame(0, count($lazy));
        self::assertSame([], iterator_to_array($lazy));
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
