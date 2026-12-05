<?php

declare(strict_types=1);

namespace Strictify\Lazy\Contract;

use Closure;
use LogicException;
use Strictify\Lazy\Store\Store;

/**
 * @template T
 *
 * @implements LazyValueInterface<T>
 */
abstract class AbstractLazyValue implements LazyValueInterface
{
    /**
     * @var ?Closure(): T
     */
    private ?Closure $resolver;

    /**
     * @var ?Store<T>
     */
    private ?Store $store = null;

    /**
     * @param callable(): T $resolver
     */
    public function __construct(callable $resolver)
    {
        $this->resolver = $resolver(...);
    }

    #[\Override]
    public function isResolved(): bool
    {
        return $this->store !== null;
    }

    /**
     * @return T
     */
    #[\Override]
    public function getValue()
    {
        return ($this->store ??= $this->resolve())->fetch();
    }

    /**
     * @return Store<T>
     */
    private function resolve(): Store
    {
        $resolver = $this->resolver ?? throw new LogicException('Resolver already released.');
        $value = $resolver();
        $this->resolver = null;

        return new Store($value);
    }
}
