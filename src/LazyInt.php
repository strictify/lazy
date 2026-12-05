<?php

declare(strict_types=1);

namespace Strictify\Lazy;

use Stringable;
use Strictify\Lazy\Contract\AbstractLazyValue;
use function number_format;

/**
 * @extends AbstractLazyValue<int>
 */
final class LazyInt extends AbstractLazyValue implements Stringable
{
    /**
     * @param callable(): int $resolver
     */
    public function __construct(callable $resolver, private readonly int $decimals = 0)
    {
        parent::__construct($resolver);
    }

    #[\Override]
    public function __toString(): string
    {
        return number_format($this->getValue(), $this->decimals);
    }
}
