[![Type Coverage](https://shepherd.dev/github/strictify/lazy/coverage.svg)](https://shepherd.dev/github/strictify/lazy)
[![Psalm level](https://shepherd.dev/github/strictify/lazy/level.svg)](https://shepherd.dev/github/strictify/lazy)

### Add laziness to data evaluation

Wrap an expensive computation in a lazy value: it runs only when the value is first needed, and only once.

Use it when you prepare values that may never be used, like query results passed to a template or counts in a DTO. The code that creates the value doesn't need to know whether it will be read; only the reader decides, and Psalm still knows the exact type.

**Why not native lazy objects?** PHP 8.4 lazy objects (`ReflectionClass::newLazyGhost()`) make an object lazy without changing its type, which is great for frameworks. This library makes laziness explicit and typed (`LazyList<Order>`, `LazyInt`), and works for any value, including integers, strings and lists, not just objects.

#### Requirements
PHP ^8.4

#### Installation

```bash
composer require strictify/lazy
```

#### Usage

```php
use Strictify\Lazy\LazyValue;

function countActiveUsers(): int
{
    sleep(5); // simulates a slow query

    return 42;
}

$lazy = new LazyValue(fn() => countActiveUsers()); // not called yet

$lazy->isResolved(); // false
$lazy->getValue();   // waits 5 seconds, returns 42
$lazy->getValue();   // returns 42 immediately
$lazy->isResolved(); // true
```

The resolver can be any callable: a closure, an arrow function, a first-class callable like `$object->method(...)`, an invokable object or `[$object, 'method']`.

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
use Strictify\Lazy\LazyBool;
use Strictify\Lazy\LazyInt;
use Strictify\Lazy\LazyFloat;
use Strictify\Lazy\LazyString;
use Strictify\Lazy\LazyList;

$bool = new LazyBool(fn() => true);      // getValue() returns bool
$int = new LazyInt(fn() => 1234);        // getValue() returns int
$float = new LazyFloat(fn() => 42.73);   // getValue() returns float
$string = new LazyString(fn() => 'Hi');  // getValue() returns string
$list = new LazyList(fn() => [1, 2, 3]); // getValue() returns a list

echo $string; // "Hi"
```

Typed variants can be used as native type hints, without docblocks: `function render(LazyInt $score)` instead of `@param LazyValue<int> $score`.

`LazyString` implements `Stringable`, so it can be used directly in templates and string contexts.

`LazyList` implements `IteratorAggregate` and `Countable`, so it can be iterated and counted directly. Iterating or counting resolves the list, just like `getValue()`:

```php
$orders = new LazyList(fn() => $repository->findOrders($userId));

count($orders); // runs the query, returns the count
foreach ($orders as $order) {
    // no second query
}
```

Typed variants keep narrower types returned by the resolver:

```php
/** @return non-empty-string */
function loadTitle(): string {}

$title = new LazyString(fn() => loadTitle()); // LazyString<non-empty-string>
$title->getValue();                           // non-empty-string

/** @return int<1, 100> */
function loadScore(): int {}

$score = new LazyInt(fn() => loadScore()); // LazyInt<int<1, 100>>
$score->getValue();                        // int<1, 100>
```

To create your own lazy type, extend `Strictify\Lazy\LazyValue` or implement `Strictify\Lazy\Contract\LazyValueInterface`.

#### Lazy values in DTOs

A DTO can hold lazy values, and one lazy value can depend on another:

```php
use Strictify\Lazy\LazyInt;
use Strictify\Lazy\LazyList;

final readonly class UserProfile
{
    /**
     * @param LazyList<Order> $orders
     */
    public function __construct(
        public string $name,
        public LazyList $orders,
        public LazyInt $orderCount,
    ) {
    }
}

$orders = new LazyList(fn() => $repository->findOrders($userId)); // LazyList<Order>

$profile = new UserProfile(
    name: 'John',
    orders: $orders,
    orderCount: new LazyInt($orders->count(...)),
);

// no query yet

$profile->orderCount->getValue(); // runs the query once, returns the count
$profile->orders->getValue();     // already loaded, no second query
```

Building the DTO is cheap: nothing runs until a value is read. If only `name` is used, orders are never loaded.

#### Lazy values in templates

A controller can pass lazy values to a template without knowing whether the template will use them. With Twig's `{% cache %}` tag (from `twig/cache-extra`), a cached fragment is not rendered again, so the lazy value inside it is never resolved and the query never runs.

```php
use Strictify\Lazy\LazyList;

public function index(ProductRepository $repository): Response
{
    return $this->render('products/index.html.twig', [
        // no query yet
        'products' => new LazyList($repository->findFeatured(...)),
    ]);
}
```

```twig
{% cache 'featured_products' ttl(3600) %}
    <h2>Featured ({{ products|length }})</h2>
    {% for product in products %}
        {{ product.name }}
    {% endfor %}
{% endcache %}
```

- Cache miss: the query runs once, and `|length` and the loop share the result.
- Cache hit: Twig skips the fragment, so the query never runs.

The controller stays the same either way. Only the template decides what is needed.

#### Already known values

When a value is already available, but an API expects `LazyValueInterface`, use `ResolvedValue`:

```php
use Strictify\Lazy\ResolvedValue;
use Strictify\Lazy\LazyValue;
use Strictify\Lazy\Contract\LazyValueInterface;

/** @param LazyValueInterface<int> $value */
function render(LazyValueInterface $value): void {}

render(new LazyValue(countActiveUsers(...)));
render(new ResolvedValue(42));
```

#### Static analysis

Full static analysis: Psalm knows the type returned by `getValue()`, including narrower types like `int<1, 100>` or `non-empty-string`.
