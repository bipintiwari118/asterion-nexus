<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organisation extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'organisation_type',
        'is_active',
    ];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
