<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KnowledgeResource extends Model
{
    use HasFactory;

    protected $table = 'knowledge_resources';

    protected $fillable = [
        'project_id',
        'title',
        'resource_type',
        'status',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
