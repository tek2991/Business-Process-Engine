<?php
namespace Tek2991\BusinessProcessEngine\Models;
use Illuminate\Database\Eloquent\Model;
class BusinessProcessTrigger extends Model {
    protected $guarded = ['id'];
    protected $casts = ['condition' => 'json'];
}
