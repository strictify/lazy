<?php

declare(strict_types=1);

namespace Strictify\Lazy;

use LogicException;
use Strictify\Lazy\Contract\LazyValueInterface;

/**
 * @template-covariant T
 *
 * @implements LazyValueInterface<T>
 */
final readonly class ResolvedValue implements LazyValueInterface
{
    /**
     * @param T $value
     */
    public function __construct(private mixed $value)
    {
    }

    #[\Override]
    public function getValue()
    {
        return $this->value;
    }

    #[\Override]
    public function isResolved(): bool
    {
        return true;
    }

    /**
     * @throws LogicException
     */
    public function __serialize(): array
    {
        throw new LogicException('Lazy values cannot be serialized.');
    }

    /**
     * @throws LogicException
     */
    public function __unserialize(array $_data): void
    {
        throw new LogicException('Lazy values cannot be unserialized.');
    }
}
