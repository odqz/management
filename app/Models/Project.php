<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    /** @use HasFactory<\Database\Factories\ProjectFactory> */
    use HasFactory;

    protected $primaryKey = 'proj_id';

    protected $guarded = [];

    public $timestamps = false;

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'proj_id', 'project_id');
    }

    public function positions(): HasMany
    {
        return $this->hasMany(Position::class, 'proj_id', 'project_id');
    }

    public function pictures(): HasMany
    {
        return $this->hasMany(Picture::class, 'proj_id', 'project_id');
    }
}
