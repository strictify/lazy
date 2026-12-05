<?php

declare(strict_types=1);

namespace Strictify\Lazy\Tests;

use LogicException;
use PHPUnit\Framework\TestCase;
use stdClass;
use Strictify\Lazy\LazyValue;
use WeakReference;

/**
 * @covers \Strictify\Lazy\LazyValue
 * @covers \Strictify\Lazy\Internal\Store
 */
final class LazyValueTest extends TestCase
{
    public function testLazyValue(): void
    {
        $lazy = new LazyValue(fn() => 42);

        self::assertFalse($lazy->isResolved());

        self::assertSame(42, $lazy->getValue());
        self::assertTrue($lazy->isResolved());
    }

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

    public function testInvokableObjectAsResolver(): void
    {
        $invokable = new class {
            /**
             * @return int<1, 100>
             */
            public function __invoke(): int
            {
                return 42;
            }
        };

        $lazy = new LazyValue($invokable);

        /** @psalm-check-type-exact $lazy = LazyValue<int<1, 100>> */
        self::assertFalse($lazy->isResolved());
        self::assertSame(42, $lazy->getValue());
        self::assertTrue($lazy->isResolved());
    }

    public function testCannotBeSerialized(): void
    {
        $lazy = new LazyValue(fn() => 42);
        $lazy->getValue();

        $this->expectException(LogicException::class);
        serialize($lazy);
    }

    public function testCannotBeUnserialized(): void
    {
        $this->expectException(LogicException::class);
        unserialize('O:24:"Strictify\\Lazy\\LazyValue":0:{}');
    }

    public function testKeepsNarrowType(): void
    {
        $lazy = new LazyValue(fn() => $this->loadScore());

        /** @psalm-check-type-exact $lazy = LazyValue<int<1, 100>> */
        $value = $lazy->getValue();

        /** @psalm-check-type-exact $value = int<1, 100> */
        self::assertTrue($lazy->isResolved());
        self::assertSame(42, $value);
    }

    public function testNarrowTypeIsAcceptedWhereWiderIsExpected(): void
    {
        $lazy = new LazyValue(fn() => $this->loadScore());

        self::assertSame(42, $this->acceptWiderType($lazy));
    }

    /**
     * @return int<1, 100>
     */
    private function loadScore(): int
    {
        return 42;
    }

    /**
     * @param LazyValue<int> $lazy
     */
    private function acceptWiderType(LazyValue $lazy): int
    {
        return $lazy->getValue();
    }
}
