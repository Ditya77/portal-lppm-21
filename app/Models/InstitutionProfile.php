<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstitutionProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'chairman_name',
        'greeting',
        'vision',
        'missions',
        'study_programs',
        'facilities',
    ];

    protected function casts(): array
    {
        return [
            'missions' => 'array',
            'study_programs' => 'array',
            'facilities' => 'array',
        ];
    }
}
