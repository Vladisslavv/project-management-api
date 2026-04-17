<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description'])]
class Project extends Model
{
    /** Owner of project */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /** Get all users that belongs to project */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /** Get all tasks assigned to project */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
