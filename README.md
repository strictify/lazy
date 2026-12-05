[![Type Coverage](https://shepherd.dev/github/strictify/lazy/coverage.svg)](https://shepherd.dev/github/strictify/lazy)
[![Psalm level](https://shepherd.dev/github/strictify/lazy/level.svg)](https://shepherd.dev/github/strictify/lazy)

### Add laziness to data evaluation

Wrap an expensive computation in a lazy value: it runs only when the value is first needed, and only once.

#### Requirements
PHP ^8.2

#### Installation

```bash
composer require strictify/lazy
```

#### Usage

```php
use Strictify\Lazy\LazyValue;

function someSlowFunction(): int
{
    sleep(5);

    return 42;
}

// assigning the value does nothing
$lazy = new LazyValue(fn() => someSlowFunction());

$lazy->isResolved(); // false

// waits 5 seconds, returns 42
$lazy->getValue();

// immediately returns 42
$lazy->getValue();

$lazy->isResolved(); // true
```

The resolver can be any callable: a closure, an arrow function, an invokable object or `[$object, 'method']`.

```php
final class LoadUsers
{
    public function __construct(private UserRepository $repository)
    {
    }

    /** @return list<User> */
    public function __invoke(): array
    {
        return $this->repository->findAll();
    }
}

$users = new LazyValue(new LoadUsers($repository)); // LazyValue<list<User>>
```

Once resolved, the resolver is released, together with everything it captured (repositories, services, large arrays...). Only the resolved value is kept in memory.

Lazy values cannot be serialized; serialize the result of `getValue()` instead.

#### Typed variants

```php
use Strictify\Lazy\LazyInt;
use Strictify\Lazy\LazyFloat;
use Strictify\Lazy\LazyString;
use Strictify\Lazy\LazyList;

$int = new LazyInt(fn() => 1234);        // getValue() returns int
$float = new LazyFloat(fn() => 42.73);   // getValue() returns float
$string = new LazyString(fn() => 'Hi');  // getValue() returns string
$list = new LazyList(fn() => [1, 2, 3]); // getValue() returns a list

echo $string; // "Hi"
```

Typed variants can be used as native type hints, without docblocks: `function render(LazyInt $score)` instead of `@param LazyValue<int> $score`.

`LazyString` implements `Stringable`, so it can be used directly in templates and string contexts.

Typed variants keep narrower types returned by the resolver:

```php
/** @return non-empty-string */
function loadTitle(): string {}

$title = new LazyString(fn() => loadTitle()); // LazyString<non-empty-string>
$title->getValue();                            // non-empty-string

/** @return int<1, 100> */
function loadScore(): int {}

$score = new LazyInt(fn() => loadScore()); // LazyInt<int<1, 100>>
$score->getValue();                        // int<1, 100>
```

To create your own lazy type, extend `Strictify\Lazy\LazyValue` or implement `Strictify\Lazy\Contract\LazyValueInterface`.

#### Already known values

When a value is already available, but an API expects `LazyValueInterface`, use `ResolvedValue`:

```php
use Strictify\Lazy\ResolvedValue;
use Strictify\Lazy\LazyValue;
use Strictify\Lazy\Contract\LazyValueInterface;

/** @param LazyValueInterface<int> $value */
function render(LazyValueInterface $value): void {}

render(new LazyValue(fn() => someSlowFunction()));
render(new ResolvedValue(42));
```

#### Static analysis

Full static analysis: psalm knows the type returned by `getValue()`, including narrower types like `int<1, 100>` or `non-empty-string`.
