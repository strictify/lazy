<?php

declare(strict_types=1);

namespace Strictify\Lazy;

/**
 * @template-covariant T
 *
 * @extends LazyValue<list<T>>
 */
final class LazyList extends LazyValue
{
    /**
     * @param callable(): list<T> $resolver
     */
    public function __construct(callable $resolver)
    {
        parent::__construct($resolver);
    }
}
