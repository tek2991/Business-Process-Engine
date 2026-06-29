<?php

namespace Tek2991\BusinessProcessEngine\Contracts;

use Tek2991\BusinessProcessEngine\DTOs\ProcessContext;
use Tek2991\BusinessProcessEngine\Models\BusinessProcessStepInstance;

interface SupportsRollback
{
    public function rollback(ProcessContext $context, BusinessProcessStepInstance $step): void;
}
