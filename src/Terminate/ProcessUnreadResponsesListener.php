<?php

namespace Hengebytes\WebserviceCoreAsyncBundle\Terminate;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Reads the responses nobody read (see UnreadResponses) once the work is done:
 * - kernel.terminate: after the HTTP response is sent, so the client does not wait for it;
 * - console.terminate: at the end of a command;
 * - after each Messenger message, handled or failed (a worker never terminates between messages).
 *
 * Event names are strings: symfony/console and symfony/messenger are not required.
 */
#[AsEventListener(event: 'kernel.terminate', priority: 128)]
#[AsEventListener(event: 'console.terminate', priority: 128)]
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
