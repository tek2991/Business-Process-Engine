<?php
namespace Tek2991\BusinessProcessEngine\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class BusinessProcessStepInstance extends Model {
    protected $guarded = ['id'];
    protected $casts = ['metadata' => 'json', 'completed_at' => 'datetime'];
    public function instance(): BelongsTo { return $this->belongsTo(BusinessProcessInstance::class, 'instance_id'); }
    public function step(): BelongsTo { return $this->belongsTo(BusinessProcessStep::class, 'step_id'); }
}
