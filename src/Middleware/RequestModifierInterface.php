<?php

namespace Hengebytes\WebserviceCoreAsyncBundle\Middleware;

use Hengebytes\WebserviceCoreAsyncBundle\Request\WSRequest;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

/**
 * Order: #[AsTaggedItem(priority: ...)] on the class, higher first (0 when not set).
 */
#[AutoconfigureTag('webservice_core_async.middleware.request')]
interface RequestModifierInterface
{
    public function modify(WSRequest $request): void;

    public function supports(WSRequest $request): bool;
}