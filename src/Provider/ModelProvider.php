<?php

namespace Hengebytes\WebserviceCoreAsyncBundle\Provider;

use Hengebytes\WebserviceCoreAsyncBundle\Exception\NotSupportedModelException;
use Hengebytes\WebserviceCoreAsyncBundle\Request\WSRequest;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

readonly class ModelProvider
{
    /**
     * @param iterable<ModelProviderInterface> $providers
     */
    public function __construct(
        #[AutowireIterator('webservice_core_async.provider.model')]
        private iterable $providers
    ) {
    }

    /**
     * @template T of object
     * @param class-string<T> $className
     * @return T
     * @throws NotSupportedModelException if no provider for $className
     */
    public function getModel(string $className, mixed $data, ?WSRequest $request = null): object
    {
        $supportedProvider = null;
        foreach ($this->providers as $provider) {
            if ($provider->supports($className)) {
                $supportedProvider = $provider;
                break;
            }
        }

        if (!$supportedProvider) {
            throw new NotSupportedModelException($className);
        }

        $model = $supportedProvider->getModel($data, $this, $request);
        if (!$model instanceof $className) {
            throw new \UnexpectedValueException(sprintf(
                '%s returned %s, %s expected.',
                $supportedProvider::class,
                $model::class,
                $className
            ));
        }

        return $model;
    }
}
