<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasFactory;

    protected $table = 'certifications';

    protected $fillable = [
        'person_id',
        'certification_name',
        'valid_until',
    ];

    protected $casts = [
        'valid_until' => 'date',
    ];

    public function person()
    {
        return $this->belongsTo(Person::class);
    }
}
