<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'user_id',
        'faculty_id_number',
        'designation',
        'department',
        'phone_number',
        'status',
        'joining_date'
    ];

    protected $casts = [
        'joining_date' => 'date',
    ];

    /**
     * Get the tenant school context associated with this faculty.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the base authentication identity user record mapping.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}