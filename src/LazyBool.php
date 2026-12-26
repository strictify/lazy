<?php

declare(strict_types=1);

namespace Strictify\Lazy;

/**
 * @template-covariant T of bool = bool
 *
 * @extends LazyValue<T>
 */
final class LazyBool extends LazyValue
{
    /**
     * @param callable(): T $resolver
     */
    public function __construct(callable $resolver)
    {
        parent::__construct($resolver);
    }
}
