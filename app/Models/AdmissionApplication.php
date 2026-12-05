<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\BelongsToTenant;

class AdmissionApplication extends Model
{
    use BelongsToTenant; // Keeps applications isolated per school/tenant

    protected $fillable = [
    'user_id',
    'application_number',
    'status',
    'full_name',
    'academic_semester',
    'intended_program',
    'phone_number',
    'date_of_birth',
    'permanent_address',
    'academic_transcript_path',
    'identity_proof_path',
    'applicant_photo_path'
];

    /**
     * Relationship: An application belongs to a user candidate.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}