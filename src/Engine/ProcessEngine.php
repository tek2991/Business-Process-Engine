<?php

namespace Tek2991\BusinessProcessEngine\Engine;

use Tek2991\BusinessProcessEngine\Models\BusinessProcessDefinition;
use Tek2991\BusinessProcessEngine\Models\BusinessProcessInstance;
use Tek2991\BusinessProcessEngine\Repositories\ProcessRepository;
use Illuminate\Database\Eloquent\Model;

class ProcessEngine
{
    public function __construct(protected ProcessRepository $repository) {}

    public function start(string $definitionKey, Model $subject, array $metadata = []): ?BusinessProcessInstance
    {
        $definition = $this->repository->getActiveDefinition($definitionKey);
        
        if (!$definition) {
            return null; // or throw exception
        }

        $instance = $this->repository->createInstance($definition, $subject, $metadata);
        
        // Evaluate stage 1
        $this->evaluateStage($instance, 1);

        return $instance;
    }

    public function evaluateStage(BusinessProcessInstance $instance, int $stage): void
    {
        $pendingSteps = $this->repository->getPendingStepsForStage($instance, $stage);

        if ($pendingSteps->isNotEmpty()) {
            // Dispatch jobs for pending steps in this stage
            foreach ($pendingSteps as $stepInstance) {
                // To prevent duplicate dispatches if already queued, we can mark it 'waiting' or 'queued' but 'pending' is fine for now
                ExecuteStepJob::dispatch($stepInstance->id);
            }
        } else {
            // Stage is completed, are there steps in the next stage?
            $nextStage = $stage + 1;
            
            // Check if there are any steps for the next stage
            $hasNextStage = $instance->stepInstances()->whereHas('step', fn($q) => $q->where('stage', $nextStage))->exists();

            if ($hasNextStage) {
                $this->evaluateStage($instance, $nextStage);
            } else {
                // No more stages, process completed
                $instance->update(['status' => 'completed']);
            }
        }
    }
}
