<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicProgram extends Model
{
    protected $fillable = ['school_id', 'name', 'code', 'description', 'price', 'total_credits', 'is_offered'];

    protected $casts = [
        'is_offered' => 'boolean',
    ];
}