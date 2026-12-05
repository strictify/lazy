<?php

declare(strict_types=1);

namespace Strictify\Lazy\Internal;

/**
 * This should not be used outside LazyValue class.
 *
 * @template-covariant T
 *
 * @internal
 * @psalm-internal Strictify\Lazy
 */
final readonly class Store
{
    /**
     * @param T $value
     */
    public function __construct(
        private mixed $value,
    ) {
    }

    /**
     * @return T
     */
    public function fetch()
    {
        return $this->value;
    }
}
