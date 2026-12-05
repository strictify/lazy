<?php

declare(strict_types=1);

namespace Strictify\Lazy\Store;

/**
 * This should not be used outside AbstractLazyValue class.
 *
 * @template-covariant T
 *
 * @internal
 * @psalm-internal Strictify\Lazy
 */
final class Store
{
    /**
     * @param T $value
     */
    public function __construct(
        private readonly mixed $value,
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
