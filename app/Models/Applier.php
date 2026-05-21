<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applier extends Model
{
    protected $table = 'v_appliers';

    public function applicantJobApplied()
    {
        return $this->belongsTo(ApplicantJobApplied::class, 'applicant_job_applied_id');
    }
    
    public function applicantJobAppliedStep()
    {
        return $this->belongsTo(ApplicantJobAppliedStep::class, 'applicant_job_applied_step_id');
    }
}
