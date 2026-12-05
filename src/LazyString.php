<?php

declare(strict_types=1);

namespace Strictify\Lazy;

use Stringable;
use Strictify\Lazy\Contract\AbstractLazyValue;

/**
 * @template-covariant T of string
 *
 * @extends AbstractLazyValue<T>
 */
final class LazyString extends AbstractLazyValue implements Stringable
{
    /**
     * @param callable(): T $resolver
     */
    public function __construct(callable $resolver)
    {
        parent::__construct($resolver);
    }

    #[\Override]
    public function __toString(): string
    {
        return $this->getValue();
    }
}
