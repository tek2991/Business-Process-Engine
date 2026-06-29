<?php

namespace Tek2991\BusinessProcessEngine\Repositories;

use Tek2991\BusinessProcessEngine\Models\BusinessProcessDefinition;
use Tek2991\BusinessProcessEngine\Models\BusinessProcessInstance;
use Tek2991\BusinessProcessEngine\Models\BusinessProcessStepInstance;
use Tek2991\BusinessProcessEngine\Models\BusinessProcessVariable;
use Tek2991\BusinessProcessEngine\Models\BusinessProcessArtifact;
use Illuminate\Database\Eloquent\Model;

class ProcessRepository
{
    public function getActiveDefinition(string $key): ?BusinessProcessDefinition
    {
        return BusinessProcessDefinition::with('steps')
            ->where('key', $key)
            ->where('is_active', true)
            ->orderByDesc('version')
            ->first();
    }

    public function createInstance(BusinessProcessDefinition $definition, Model $subject, array $metadata = []): BusinessProcessInstance
    {
        $instance = $definition->instances()->create([
            'subject_type' => $subject->getMorphClass(),
            'subject_id' => $subject->getKey(),
            'status' => 'running',
            'metadata' => $metadata,
        ]);

        foreach ($definition->steps as $step) {
            $instance->stepInstances()->create([
                'step_id' => $step->id,
                'status' => 'pending',
            ]);
        }

        return $instance;
    }

    public function getPendingStepsForStage(BusinessProcessInstance $instance, int $stage): \Illuminate\Support\Collection
    {
        return $instance->stepInstances()
            ->whereHas('step', function ($query) use ($stage) {
                $query->where('stage', $stage);
            })
            ->where('status', 'pending')
            ->get();
    }

    public function setVariable(BusinessProcessInstance $instance, string $key, $value, string $type = 'string'): BusinessProcessVariable
    {
        return $instance->variables()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'type' => $type]
        );
    }

    public function addArtifact(BusinessProcessStepInstance $stepInstance, Model $artifact, array $metadata = []): BusinessProcessArtifact
    {
        return $stepInstance->instance->artifacts()->create([
            'step_instance_id' => $stepInstance->id,
            'artifact_type' => $artifact->getMorphClass(),
            'artifact_id' => $artifact->getKey(),
            'metadata' => $metadata,
        ]);
    }
}
