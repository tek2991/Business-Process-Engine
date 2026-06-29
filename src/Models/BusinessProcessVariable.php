<?php
namespace Tek2991\BusinessProcessEngine\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class BusinessProcessVariable extends Model {
    protected $guarded = ['id'];
    protected $casts = ['value' => 'json'];
    public function instance(): BelongsTo { return $this->belongsTo(BusinessProcessInstance::class, 'instance_id'); }
}
