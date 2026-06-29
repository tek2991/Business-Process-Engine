<?php

namespace Tek2991\BusinessProcessEngine\Builder;

use Tek2991\BusinessProcessEngine\Models\BusinessProcessDefinition;
use Illuminate\Support\Facades\DB;

class BusinessProcessBuilder
{
    protected string $key;
    protected string $name;
    protected int $version = 1;
    protected ?string $description = null;
    protected array $stages = [];
    
    // Internal pointer
    protected int $currentStage = 1;

    public static function make(string $key): self
    {
        $builder = new self();
        $builder->key = $key;
        $builder->name = str_replace('_', ' ', ucfirst($key));
        return $builder;
    }

    public function name(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function version(int $version): self
    {
        $this->version = $version;
        return $this;
    }

    public function description(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function stage(string $name): self
    {
        $this->currentStage++;
        return $this;
    }

    public function task(string $name, string $handler, array $config = []): self
    {
        return $this->action($name, $handler, $config);
    }

    public function approval(string $name, string $handler, array $config = []): self
    {
        return $this->action($name, $handler, $config);
    }

    public function action(string $name, string $handler, array $config = []): self
    {
        $this->stages[$this->currentStage][] = [
            'name' => $name,
            'handler' => $handler,
            'config' => $config,
        ];
        return $this;
    }

    public function register(): BusinessProcessDefinition
    {
        return DB::transaction(function () {
            // Deactivate older versions
            BusinessProcessDefinition::where('key', $this->key)
                ->where('version', '<', $this->version)
                ->update(['is_active' => false]);

            $definition = BusinessProcessDefinition::updateOrCreate(
                ['key' => $this->key, 'version' => $this->version],
                [
                    'name' => $this->name,
                    'is_active' => true,
                    'description' => $this->description,
                ]
            );

            // Recreate steps
            $definition->steps()->delete();

            $stageIndex = 1;
            foreach ($this->stages as $stageSteps) {
                foreach ($stageSteps as $stepDef) {
                    $definition->steps()->create([
                        'name' => $stepDef['name'],
                        'stage' => $stageIndex,
                        'handler' => $stepDef['handler'],
                        'config' => $stepDef['config'],
                    ]);
                }
                $stageIndex++;
            }

            return $definition;
        });
    }
}
