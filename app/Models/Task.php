<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    protected $primaryKey = 'task_id';

    protected $guarded = [];

    public $timestamps = false;

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'proj_id', 'project_id');   
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'pos_id', 'position_id');
    }
}
