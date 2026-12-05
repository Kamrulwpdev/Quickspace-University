<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentLedger extends Model
{
    protected $fillable = [
        'student_id',
        'academic_period_id',
        'transaction_type',
        'fee_category',
        'amount',
        'transaction_date',
        'payment_method',
        'reference_no',
        'notes',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function period()
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }
}