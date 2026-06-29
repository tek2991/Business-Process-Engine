<?php

namespace Tek2991\BusinessProcessEngine\Events;

use Tek2991\BusinessProcessEngine\Engine\ProcessEngine;
use Tek2991\BusinessProcessEngine\Models\BusinessProcessTrigger;

class ProcessTriggerListener
{
    public function __construct(protected ProcessEngine $engine) {}

    public function handle(string $eventName, array $payload): void
    {
        // Many generic events are strings, and payload might be empty.
        if (empty($payload) || !is_object($payload[0])) {
            return;
        }

        $event = $payload[0];
        $eventClass = get_class($event);

        // Skip internal Laravel/Symfony events to prevent DB queries during boot
        if (str_starts_with($eventClass, 'Illuminate\\') || str_starts_with($eventClass, 'Symfony\\')) {
            return;
        }

        try {
            $triggers = BusinessProcessTrigger::where('event_class', $eventClass)->get();

        foreach ($triggers as $trigger) {
            // Check condition if needed...
            
            // Assuming the event has a property that represents the "subject" (e.g. $event->property)
            // We need a standard way to get the subject. For now, we'll try to find a public property that is a Model.
            $subject = $this->extractSubject($event);

            if ($subject) {
                $this->engine->start($trigger->definition_key, $subject);
            }
        }
        } catch (\Exception $e) {
            // Ignore DB errors during early boot
        }
    }

    protected function extractSubject($event)
    {
        $reflection = new \ReflectionClass($event);
        foreach ($reflection->getProperties() as $property) {
            $value = $property->getValue($event);
            if ($value instanceof \Illuminate\Database\Eloquent\Model) {
                return $value;
            }
        }
        return null;
    }
}
