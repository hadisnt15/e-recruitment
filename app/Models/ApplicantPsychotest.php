<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicantPsychotest extends Model
{
    protected $fillable = [
        'applicant_job_applied_id', 'psychotest_id', 'response'
    ];

    public function psychotest()
    {
        return $this->belongsTo(Psychotest::class);
    }

    public function applicantJobApplied()
    {
        return $this->belongsTo(ApplicantJobApplied::class);
    }
}
