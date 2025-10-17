<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    use HasFactory;
    protected $table = 'projects';
    protected $guarded = false;

    protected $dates = ['created_at_project', 'finish_at_project', 'contract_signing'];

    public function type() :belongsTo
    {
        return $this->belongsTo(Type::class, 'type_id', 'id');
    }


}
