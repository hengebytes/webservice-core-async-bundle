<?php

namespace Hengebytes\WebserviceCoreAsyncBundle\Terminate;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: 'kernel.terminate', priority: 128)]
#[AsEventListener(event: 'console.terminate', priority: 128)]
// we are using strings for the event names to avoid a hard dependency on the Messenger component, which is optional
#[AsEventListener(event: 'Symfony\Component\Messenger\Event\WorkerMessageHandledEvent', priority: 128)]
#[AsEventListener(event: 'Symfony\Component\Messenger\Event\WorkerMessageFailedEvent', priority: 128)]
readonly class ProcessUnreadResponsesListener
{
    public function __construct(private UnreadResponses $unreadResponses)
    {
    }

    public function __invoke(): void
    {
        $this->unreadResponses->process();
    }
}
