<?php

namespace App\Models;

use App\Tenant\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use BelongsToTenant;

    protected $fillable = ['name', 'project_id', 'company_id'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
