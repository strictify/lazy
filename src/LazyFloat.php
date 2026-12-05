<?php

declare(strict_types=1);

namespace Strictify\Lazy;

use Stringable;
use Strictify\Lazy\Contract\AbstractLazyValue;
use function number_format;

/**
 * @template-covariant T of float
 *
 * @extends AbstractLazyValue<T>
 */
final class LazyFloat extends AbstractLazyValue implements Stringable
{
    /**
     * @param callable(): T $resolver
     */
    public function __construct(callable $resolver, private readonly int $decimals = 2)
    {
        parent::__construct($resolver);
    }

    #[\Override]
    public function __toString(): string
    {
        return number_format($this->getValue(), $this->decimals);
    }
}
