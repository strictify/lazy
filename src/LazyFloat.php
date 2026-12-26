<?php

declare(strict_types=1);

namespace Strictify\Lazy;

/**
 * @template-covariant T of float = float
 *
 * @extends LazyValue<T>
 */
final class LazyFloat extends LazyValue
{
    /**
     * @param callable(): T $resolver
     */
    public function __construct(callable $resolver)
    {
        parent::__construct($resolver);
    }
}
