<?php

declare(strict_types=1);

namespace Strictify\Lazy;

use ArrayIterator;
use Countable;
use IteratorAggregate;
use Traversable;

/**
 * @template-covariant T
 *
 * @extends LazyValue<list<T>>
 * @implements IteratorAggregate<int, T>
 */
final class LazyList extends LazyValue implements IteratorAggregate, Countable
{
    /**
     * @param callable(): list<T> $resolver
     */
    public function __construct(callable $resolver)
    {
        parent::__construct($resolver);
    }

    /**
     * @return Traversable<int, T>
     */
    #[\Override]
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->getValue());
    }

    #[\Override]
    public function count(): int
    {
        return count($this->getValue());
    }
}
