<?php

namespace Tek2991\BusinessProcessEngine;

use Illuminate\Support\ServiceProvider;

class BusinessProcessServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(\Tek2991\BusinessProcessEngine\Registries\HandlerRegistry::class, function ($app) {
            $registry = new \Tek2991\BusinessProcessEngine\Registries\HandlerRegistry();
            $registry->register('create_task', \Tek2991\BusinessProcessEngine\Handlers\CreateTaskHandler::class);
            $registry->register('change_property_status', \Tek2991\BusinessProcessEngine\Handlers\ChangePropertyStatusHandler::class);
            return $registry;
        });

        // Setup Event Listener for generic events
        \Illuminate\Support\Facades\Event::listen(
            '*',
            [\Tek2991\BusinessProcessEngine\Events\ProcessTriggerListener::class, 'handle']
        );
        
        // Listen to TaskCompleted specifically, though we could listen for any generic completed event.
        // For decoupled purposes, it's better to pass the completed object to the listener.
        \Illuminate\Support\Facades\Event::listen(
            \App\Domains\Task\Events\TaskCompleted::class,
            function ($event) {
                app(\Tek2991\BusinessProcessEngine\Events\AdvanceProcessListener::class)->handle($event->task);
            }
        );
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }
}
