# Upgrade from 1.x to 2.0

Requires Symfony 7.4 or 8.x.

## Priorities: `#[AsTaggedItem]` instead of `getPriority()`

Symfony 8.1 deprecated default priority methods of tagged services. `getPriority()` is removed from
`ModelProviderInterface`, `RequestModifierInterface` and `ResponseModificationInterface`, and the bundle no longer
calls it.

Replace the method with the attribute on the class:

```php
// Before
class MyResponseModifier implements ResponseModificationInterface
{
    public static function getPriority(): int
    {
        return 215;
    }
}

// After
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem(priority: 215)]
class MyResponseModifier implements ResponseModificationInterface
{
}
```

A method returning 0 can just be removed: 0 is the default.

A `getPriority()` method left in place is ignored without an error, so the service gets priority 0:
check every class that returned something else. The service must be autoconfigured (the default) for the
attribute to be read.

## Responses nobody read are read on terminate

New option `process_unread_on_terminate`, default `true`: a response that the code never reads is read on
`kernel.terminate`, `console.terminate` and after each Messenger message, so it is logged, stored in the cache and
its cache lock released. Before, such a request left no log and kept its cache lock. See
[Responses nobody read](docs/configuration/index.md#responses-nobody-read). Set it to `false` to keep the 1.x behaviour.

`BaseRequestHandler::__construct()` gets a last argument `?UnreadResponses $unreadResponses = null`: a custom handler
that overrides the constructor must pass it on to the parent, as `AsyncRequestHandler` does.
