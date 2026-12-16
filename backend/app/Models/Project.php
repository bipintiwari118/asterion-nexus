<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $fillable = [
        'organisation_id',
        'project_id',
    ];

    public function organisation()
    {
        return $this->belongsTo(Organisation::class);
    }
}
