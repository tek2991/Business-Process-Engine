<?php

namespace Tek2991\BusinessProcessEngine\Handlers;

use Tek2991\BusinessProcessEngine\Contracts\ProcessHandler;
use Tek2991\BusinessProcessEngine\DTOs\ProcessContext;
use Tek2991\BusinessProcessEngine\DTOs\StepResult;
use Tek2991\BusinessProcessEngine\Models\BusinessProcessStepInstance;
use App\Domains\Property\Actions\ChangePropertyStatusAction;
use App\Domains\Property\Enums\PropertyStatus;

class ChangePropertyStatusHandler implements ProcessHandler
{
    public function handle(ProcessContext $context, BusinessProcessStepInstance $step): StepResult
    {
        $config = $step->step->config ?? [];
        
        if (isset($config['status'])) {
            $status = PropertyStatus::tryFrom($config['status']);
            if ($status) {
                app(ChangePropertyStatusAction::class)->execute($context->subject, $status);
                return StepResult::completed(['new_status' => $status->value]);
            }
        }
        
        return StepResult::failed('Invalid status configuration');
    }
}
