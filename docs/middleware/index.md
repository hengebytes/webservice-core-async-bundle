## Middleware

Request middleware implements `RequestModifierInterface`, response middleware `ResponseModificationInterface`.
They are registered by autoconfiguration and run in priority order, higher first. The priority is set with Symfony's
`#[AsTaggedItem]` attribute on the class (0 when not set):

```php
use Hengebytes\WebserviceCoreAsyncBundle\Middleware\ResponseModificationInterface;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

// After ResponseParserResponseModifier (220), before LogResponseModifier (210)
#[AsTaggedItem(priority: 215)]
class MyResponseModifier implements ResponseModificationInterface
{
    // modify(), supports()
}
```


### Default Bundle Request Modifier Priorities

Higher priority will be executed first

| Key                       | Value |
|---------------------------|-------|
| `BaseUrlRequestModifier`  | 0     |
| `CacheTTLRequestModifier` | 0     |

### Default Bundle Response Modifier Priorities

Higher priority will be executed first

| Key                                    | Value | Condition                                                             | Could be disabled |
|----------------------------------------|-------|-----------------------------------------------------------------------|-------------------|
| `LockResponseLoaderResponseModifier`   | 250   | `$response->isCached`                                                 | With Cache        |
| `ReloadLockedResponseResponseModifier` | 240   | `$response->isCached`                                                 | With Cache        |
| `ResponseParserResponseModifier`       | 220   | Always                                                                | -                 |
| `LogResponseModifier`                  | 210   | `!$response->isCached`                                                | With Logs         |
| `StoreToCacheResponseModifier`         | -200  | `!$response->isCached`                                                | With Cache        |
| `RequestUnlockResponseModifier`        | -210  | `!$response->isCached && $response->WSRequest->isCachable()`          | With Cache        |
| `InvalidateCacheResponseModifier`      | -220  | `!$response->isCached && !$response->WSRequest->isGETRequestMethod()` | With Cache        |

`ResponseParserResponseModifier` decodes the answer as JSON, unless a `ResponseBodyParserInterface` supports the
request: see [Responses that are not JSON](bodyParser.md).
