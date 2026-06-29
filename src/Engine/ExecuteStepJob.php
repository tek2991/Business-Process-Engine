<?php

namespace Tek2991\BusinessProcessEngine\Engine;

use Tek2991\BusinessProcessEngine\DTOs\ProcessContext;
use Tek2991\BusinessProcessEngine\Models\BusinessProcessStepInstance;
use Tek2991\BusinessProcessEngine\Registries\HandlerRegistry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ExecuteStepJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $stepInstanceId
    ) {}

    public function handle(HandlerRegistry $registry, ProcessEngine $engine)
    {
        $stepInstance = BusinessProcessStepInstance::with(['instance.variables', 'instance.artifacts', 'instance.subject', 'step'])->find($this->stepInstanceId);
        
        if (!$stepInstance || $stepInstance->status !== 'pending') {
            return;
        }

        $context = new ProcessContext(
            $stepInstance->instance,
            $stepInstance->instance->subject,
            null, // actor (not available in queue usually unless stored)
            $stepInstance->instance->variables,
            $stepInstance->instance->artifacts
        );

        $handler = $registry->get($stepInstance->step->handler);

        try {
            $result = $handler->handle($context, $stepInstance);
            
            $stepInstance->update([
                'status' => $result->status,
                'metadata' => array_merge($stepInstance->metadata ?? [], $result->metadata, ['reason' => $result->reason]),
                'completed_at' => $result->status === 'completed' ? now() : null,
            ]);

            // If completed, ask engine to evaluate if the stage is done
            if ($result->status === 'completed') {
                $engine->evaluateStage($stepInstance->instance, $stepInstance->step->stage);
            }

        } catch (\Exception $e) {
            Log::error("Process Step Execution Failed: " . $e->getMessage(), ['exception' => $e]);
            $stepInstance->update([
                'status' => 'failed',
                'metadata' => array_merge($stepInstance->metadata ?? [], ['error' => $e->getMessage()]),
            ]);
        }
    }
}
