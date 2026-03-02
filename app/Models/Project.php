<?php

namespace App\Models;

use App\Tenant\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use BelongsToTenant;

    protected $fillable = ['name', 'company_id'];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
