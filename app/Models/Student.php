<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'school_id',
        'student_id_number',
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'status',
    ];

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function ledgers()
    {
        return $this->hasMany(StudentLedger::class);
    }

    // Quick access helper for their current enrolled program
    public function currentProgram()
    {
        return $this->hasOneThrough(
            AcademicProgram::class,
            Enrollment::class,
            'student_id', // Foreign key on enrollments table
            'id', // Foreign key on academic_programs table
            'id', // Local key on students table
            'academic_program_id' // Local key on enrollments table
        )->where('enrollments.status', 'enrolled');
    }

    // Calculates outstanding financial dues
    public function getOutstandingBalanceAttribute()
    {
        $debits = $this->ledgers()->where('transaction_type', 'debit')->sum('amount');
        $credits = $this->ledgers()->where('transaction_type', 'credit')->sum('amount');

        return $debits - $credits;
    }
}