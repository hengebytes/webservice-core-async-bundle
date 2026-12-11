<?php

namespace Hengebytes\WebserviceCoreAsyncBundle\Handler;

use Hengebytes\WebserviceCoreAsyncBundle\Cache\CacheManager;
use Hengebytes\WebserviceCoreAsyncBundle\Exception\ConnectionInitException;
use Hengebytes\WebserviceCoreAsyncBundle\Middleware\RequestModification;
use Hengebytes\WebserviceCoreAsyncBundle\Middleware\ResponseModification;
use Hengebytes\WebserviceCoreAsyncBundle\Provider\ModelProvider;
use Hengebytes\WebserviceCoreAsyncBundle\Request\WSRequest;
use Hengebytes\WebserviceCoreAsyncBundle\Response\AsyncResponse;
use Hengebytes\WebserviceCoreAsyncBundle\Response\ModelPromise;
use Hengebytes\WebserviceCoreAsyncBundle\Terminate\UnreadResponses;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * @template T
 */
abstract readonly class BaseRequestHandler
{
    public function __construct(
        protected RequestModification $requestModification,
        protected ResponseModification $responseModification,
        protected ModelProvider $modelProvider,
        protected ?CacheManager $cacheManager = null,
        protected ?UnreadResponses $unreadResponses = null,
    ) {
    }

    /** @throws TransportExceptionInterface */
    abstract protected function performRequest(WSRequest $request): ResponseInterface;

    /**
     * @throws ConnectionInitException
     */
    public function request(WSRequest $request): AsyncResponse
    {
        $this->requestModification->modifyRequest($request);

        $isCachableRequest = $this->cacheManager !== null && $request->isCachable();
        if ($isCachableRequest && !$request->isSkipReadCache()) {
            $cacheResponse = $this->cacheManager->getByWSRequest($request);
            if (in_array($cacheResponse->getStatusCode(), [Response::HTTP_OK, Response::HTTP_LOCKED], true)) {
                $asyncResponse = new AsyncResponse($request, $cacheResponse, true);
                $this->responseModification->modifyResponse($asyncResponse);

                return $asyncResponse;
            }
        }

        try {
            $response = $this->performRequest($request);

            $asyncResponse = new AsyncResponse($request, $response);

            $this->responseModification->modifyResponse($asyncResponse);
            // Read on terminate if the caller does not: its logs, cache store and unlock depend on it
            $this->unreadResponses?->add($asyncResponse);

            return $asyncResponse;
        } catch (\Throwable $e) {
            // any failure before the response exists would otherwise leave the lock for its whole TTL
            if ($isCachableRequest) {
                $this->cacheManager->unlockWSRequest($request);
            }
            if ($e instanceof TransportExceptionInterface) {
                throw new ConnectionInitException($e->getMessage(), $e->getCode());
            }
            throw $e;
        }
    }

    /**
     * @param WSRequest $request
     * @param class-string<T> $modelClass
     * @return ModelPromise<T>
     * @throws ConnectionInitException
     */
    public function requestModel(WSRequest $request, string $modelClass): ModelPromise
    {
        return new ModelPromise($this->request($request), $modelClass, $this->modelProvider);
    }
}