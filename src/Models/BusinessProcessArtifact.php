<?php
namespace Tek2991\BusinessProcessEngine\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
class BusinessProcessArtifact extends Model {
    protected $guarded = ['id'];
    protected $casts = ['metadata' => 'json'];
    public function instance(): BelongsTo { return $this->belongsTo(BusinessProcessInstance::class, 'instance_id'); }
    public function stepInstance(): BelongsTo { return $this->belongsTo(BusinessProcessStepInstance::class, 'step_instance_id'); }
    public function artifact(): MorphTo { return $this->morphTo(); }
}
