<?php

namespace Tek2991\BusinessProcessEngine\Registries;

use Tek2991\BusinessProcessEngine\Contracts\ProcessHandler;
use InvalidArgumentException;

class HandlerRegistry
{
    protected array $handlers = [];

    public function register(string $key, string $handlerClass): void
    {
        if (!is_subclass_of($handlerClass, ProcessHandler::class)) {
            throw new InvalidArgumentException("Handler {$handlerClass} must implement ProcessHandler.");
        }
        $this->handlers[$key] = $handlerClass;
    }

    public function get(string $key): ProcessHandler
    {
        if (!isset($this->handlers[$key])) {
            throw new InvalidArgumentException("No handler registered for key: {$key}");
        }

        return app($this->handlers[$key]);
    }
}
