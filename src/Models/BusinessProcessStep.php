<?php
namespace Tek2991\BusinessProcessEngine\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class BusinessProcessStep extends Model {
    protected $guarded = ['id'];
    protected $casts = ['config' => 'json'];
    public function definition(): BelongsTo { return $this->belongsTo(BusinessProcessDefinition::class, 'definition_id'); }
}
