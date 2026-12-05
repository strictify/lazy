<?php

declare(strict_types=1);

namespace Strictify\Lazy;

use Closure;
use LogicException;
use Strictify\Lazy\Contract\LazyValueInterface;
use Strictify\Lazy\Internal\Store;

/**
 * @template-covariant T
 *
 * @implements LazyValueInterface<T>
 */
class LazyValue implements LazyValueInterface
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
    final public function isResolved(): bool
    {
        return $this->store !== null;
    }

    /**
     * @return T
     */
    #[\Override]
    final public function getValue()
    {
        return ($this->store ??= $this->resolve())->fetch();
    }

    /**
     * @throws LogicException
     */
    final public function __serialize(): array
    {
        throw new LogicException('Lazy values cannot be serialized.');
    }

    /**
     * @throws LogicException
     */
    final public function __unserialize(array $_data): void
    {
        throw new LogicException('Lazy values cannot be unserialized.');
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
