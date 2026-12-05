<?php

declare(strict_types=1);

namespace Strictify\Lazy;

use Strictify\Lazy\Contract\LazyValueInterface;

/**
 * @template T
 *
 * @implements LazyValueInterface<T>
 */
final class ResolvedValue implements LazyValueInterface
{
    /**
     * @param T $value
     */
    public function __construct(private readonly mixed $value)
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
}
