<?php

declare(strict_types=1);

namespace Strictify\Lazy\Tests;

use LogicException;
use PHPUnit\Framework\TestCase;
use Strictify\Lazy\ResolvedValue;

/**
 * @covers \Strictify\Lazy\ResolvedValue
 *
 * @psalm-suppress PropertyNotSetInConstructor
 */
final class ResolvedValueTest extends TestCase
{
    public function testResolvedValue(): void
    {
        $resolved = new ResolvedValue($this->loadScore());
        self::assertTrue($resolved->isResolved());
        self::assertSame(42, $resolved->getValue());
    }

    public function testCannotBeSerialized(): void
    {
        $this->expectException(LogicException::class);
        serialize(new ResolvedValue(42));
    }

    public function testCannotBeUnserialized(): void
    {
        $this->expectException(LogicException::class);
        unserialize('O:28:"Strictify\\Lazy\\ResolvedValue":0:{}');
    }

    public function testKeepsNarrowType(): void
    {
        $resolved = new ResolvedValue($this->loadScore());

        /** @psalm-check-type-exact $resolved = ResolvedValue<int<1, 100>> */
        $value = $resolved->getValue();

        /** @psalm-check-type-exact $value = int<1, 100> */
        self::assertTrue($resolved->isResolved());
        self::assertSame(42, $value);
    }

    public function testNarrowTypeIsAcceptedWhereWiderIsExpected(): void
    {
        $resolved = new ResolvedValue($this->loadScore());

        self::assertSame(42, $this->acceptWiderType($resolved));
    }

    /**
     * @return int<1, 100>
     */
    private function loadScore(): int
    {
        return 42;
    }

    /**
     * @param ResolvedValue<int> $resolved
     */
    private function acceptWiderType(ResolvedValue $resolved): int
    {
        return $resolved->getValue();
    }
}
