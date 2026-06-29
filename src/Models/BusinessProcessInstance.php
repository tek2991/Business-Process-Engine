<?php
namespace Tek2991\BusinessProcessEngine\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
class BusinessProcessInstance extends Model {
    use SoftDeletes;
    protected $guarded = ['id'];
    protected $casts = ['metadata' => 'json'];
    public function definition(): BelongsTo { return $this->belongsTo(BusinessProcessDefinition::class, 'definition_id'); }
    public function subject(): MorphTo { return $this->morphTo(); }
    public function stepInstances(): HasMany { return $this->hasMany(BusinessProcessStepInstance::class, 'instance_id'); }
    public function variables(): HasMany { return $this->hasMany(BusinessProcessVariable::class, 'instance_id'); }
    public function artifacts(): HasMany { return $this->hasMany(BusinessProcessArtifact::class, 'instance_id'); }
}
