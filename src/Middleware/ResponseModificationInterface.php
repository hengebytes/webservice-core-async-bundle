<?php

namespace Hengebytes\WebserviceCoreAsyncBundle\Middleware;

use Hengebytes\WebserviceCoreAsyncBundle\Response\AsyncResponse;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

/**
 * Order: #[AsTaggedItem(priority: ...)] on the class, higher first (0 when not set).
 */
#[AutoconfigureTag('webservice_core_async.middleware.response')]
interface ResponseModificationInterface
{
    public function modify(AsyncResponse $response): void;

    public function supports(AsyncResponse $response): bool;
}