<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicantAssessment extends Model
{
    protected $fillable = [
        'applicant_job_applied_id', 'assessment_id', 'response'
    ];

    public function assessment()
    {
        return $this->belongsTo(Assessment::class);
    }

    public function applicantJobApplied()
    {
        return $this->belongsTo(ApplicantJobApplied::class);
    }
}
