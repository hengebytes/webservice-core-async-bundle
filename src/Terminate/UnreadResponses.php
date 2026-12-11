<?php

namespace Hengebytes\WebserviceCoreAsyncBundle\Terminate;

use Countable;
use Hengebytes\WebserviceCoreAsyncBundle\Response\AsyncResponse;
use Symfony\Contracts\Service\ResetInterface;
use Throwable;

class UnreadResponses implements ResetInterface, Countable
{
    /** @var array<int, AsyncResponse> by spl_object_id() */
    private array $responses = [];

    public function add(AsyncResponse $response): void
    {
        if ($response->isProcessed()) {
            return;
        }
        $id = spl_object_id($response);
        $this->responses[$id] = $response;
        $response->onProcessed(function () use ($id): void {
            unset($this->responses[$id]);
        });
    }

    public function count(): int
    {
        return count($this->responses);
    }

    public function reset(): void
    {
        $this->process();
    }

    public function process(): void
    {
        while ($this->responses) {
            $id = array_key_first($this->responses);
            $response = $this->responses[$id];
            // Taken off first: a response whose middleware throws is not read again and again
            unset($this->responses[$id]);
            try {
                $response->process();
            } catch (Throwable) {
            }
        }
    }
}
