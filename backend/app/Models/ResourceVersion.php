<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceVersion extends Model
{
    use HasFactory;

     protected $table = 'resource_versions';

    protected $fillable = [
        'knowledge_resource_id',
        'version_number',
        'file_path',
        'status',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function knowledgeResource()
    {
        return $this->belongsTo(KnowledgeResource::class);
    }
}
