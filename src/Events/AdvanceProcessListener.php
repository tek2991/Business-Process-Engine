<?php

namespace Tek2991\BusinessProcessEngine\Events;

use Tek2991\BusinessProcessEngine\Engine\ProcessEngine;
use Tek2991\BusinessProcessEngine\Models\BusinessProcessArtifact;
use Illuminate\Database\Eloquent\Model;

class AdvanceProcessListener
{
    public function __construct(protected ProcessEngine $engine) {}

    public function handle(Model $artifact)
    {
        // Find if this artifact is linked to a process step instance
        $bpa = BusinessProcessArtifact::with('stepInstance.instance')
            ->where('artifact_type', $artifact->getMorphClass())
            ->where('artifact_id', $artifact->getKey())
            ->whereNotNull('step_instance_id')
            ->first();

        if ($bpa && $bpa->stepInstance && $bpa->stepInstance->status === 'waiting') {
            $bpa->stepInstance->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            // Re-evaluate the stage
            $this->engine->evaluateStage($bpa->stepInstance->instance, $bpa->stepInstance->step->stage);
        }
    }
}
