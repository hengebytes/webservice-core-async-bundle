## Configuration

The bundle requires a bunch of configuration parameters to be set.
___

You can select the configuration provider you want to use. The bundle supports the following providers:
- `symfony_params`: The bundle will look for the parameters in the Symfony param bag.
- `settings_bundle`: The bundle will look for the parameters in the `hengebytes/settings-bundle`.
- `foo.bar.service_name`: The bundle will look for the parameters in the service `foo.bar.service_name`. This service should implement `Hengebytes\WebserviceCoreAsyncBundle\Provider\ParamsProviderInterface`.

____
### Configuration parameters
- Configure with [Symfony parameters](symfonyParams.md)
- Configure with [Settings Bundle](settingBundle.md)
- Configure with [Service](service.md)

#
____
### Responses nobody read

Requests are asynchronous: the response middleware (logs, cache store, cache unlock and invalidation) runs when the
response is read, by `toArray()`, `getStatusCode()`, `getHeaders()` or `ModelPromise::getModel()`. A request whose
response is never read would leave no log, no cache entry, and its cache lock until the lock TTL.

With `process_unread_on_terminate: true` (the default) the bundle reads such responses:
- on `kernel.terminate`, after the HTTP response is sent;
- on `console.terminate`, at the end of a command;
- after each Messenger message, handled or failed;
- when the container is reset between requests of a long-running server (RoadRunner, FrankenPHP worker).

```yaml
# config/packages/hb_webservice_core_async.yaml
hb_webservice_core_async:
  process_unread_on_terminate: false # read only what the code reads
```

A response is dropped from the list as soon as it is read, so long commands do not keep response bodies in memory.
Errors of responses read this way are not thrown (nobody would catch them); the logs show them.
