<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicantJobAppliedStep extends Model
{
    protected $fillable = [
        'applicant_job_applied_id', 'recruitment_step_id', 'recruitment_step_status', 'recruiter_note', 'reviewer_user_id'
    ];

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_user_id');
    }

    public function applicantJobApplied()
    {
        return $this->belongsTo(ApplicantJobApplied::class);
    }

    public function steps()
    {
        return $this->belongsTo(RecruitmentStep::class, 'recruitment_step_id');
    }

    public function appliers()
    {
        return $this->hasMany(Applier::class);
    }
}
