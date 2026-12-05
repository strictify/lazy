<?php

declare(strict_types=1);

namespace Strictify\Lazy;

use Strictify\Lazy\Contract\AbstractLazyValue;

/**
 * @template-covariant T
 *
 * @extends AbstractLazyValue<T>
 */
final class LazyValue extends AbstractLazyValue
{
}
