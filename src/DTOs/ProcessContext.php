<?php

namespace Tek2991\BusinessProcessEngine\DTOs;

use Tek2991\BusinessProcessEngine\Models\BusinessProcessInstance;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ProcessContext
{
    public function __construct(
        public readonly BusinessProcessInstance $instance,
        public readonly Model $subject,
        public readonly ?Model $actor = null,
        public readonly Collection $variables,
        public readonly Collection $artifacts
    ) {}

    public function getVariable(string $key, $default = null)
    {
        return $this->variables->get($key, $default);
    }

    public function getArtifact(string $type)
    {
        return $this->artifacts->where('artifact_type', $type)->first();
    }
}
