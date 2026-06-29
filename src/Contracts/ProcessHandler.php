<?php

namespace Tek2991\BusinessProcessEngine\Contracts;

use Tek2991\BusinessProcessEngine\DTOs\ProcessContext;
use Tek2991\BusinessProcessEngine\DTOs\StepResult;
use Tek2991\BusinessProcessEngine\Models\BusinessProcessStepInstance;

interface ProcessHandler
{
    public function handle(ProcessContext $context, BusinessProcessStepInstance $step): StepResult;
}
