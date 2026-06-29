<?php

namespace Tek2991\BusinessProcessEngine\Handlers;

use Tek2991\BusinessProcessEngine\Contracts\ProcessHandler;
use Tek2991\BusinessProcessEngine\DTOs\ProcessContext;
use Tek2991\BusinessProcessEngine\DTOs\StepResult;
use Tek2991\BusinessProcessEngine\Models\BusinessProcessStepInstance;
// We inject the domain action
use App\Domains\Task\Actions\CreateTaskAction;
use App\Domains\Task\Enums\TaskType;

class CreateTaskHandler implements ProcessHandler
{
    public function handle(ProcessContext $context, BusinessProcessStepInstance $step): StepResult
    {
        $config = $step->step->config ?? [];
        
        // Use CreateTaskAction here if it exists. For now we just create using the model to keep it simple,
        // but architecturally we should use the action. Let's assume the action exists or we can just invoke model.
        // Actually, the user explicitly asked to use Actions. Let's create CreateTaskAction.
        $task = app(CreateTaskAction::class)->execute(
            propertyId: $context->subject->id,
            title: $config['title'] ?? 'Automated Task',
            type: TaskType::tryFrom($config['task_type'] ?? '') ?? TaskType::GENERAL,
            dueDate: now()->addDays(3)
        );

        // Record the artifact
        app(\Tek2991\BusinessProcessEngine\Repositories\ProcessRepository::class)
            ->addArtifact($step, $task);

        // A task requires a human to complete it, so this step is waiting.
        return StepResult::waiting(['task_id' => $task->id]);
    }
}
