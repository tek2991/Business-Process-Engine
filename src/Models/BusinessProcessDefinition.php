<?php
namespace Tek2991\BusinessProcessEngine\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class BusinessProcessDefinition extends Model {
    protected $guarded = ['id'];
    public function steps(): HasMany { return $this->hasMany(BusinessProcessStep::class, 'definition_id')->orderBy('stage'); }
    public function instances(): HasMany { return $this->hasMany(BusinessProcessInstance::class, 'definition_id'); }
}
