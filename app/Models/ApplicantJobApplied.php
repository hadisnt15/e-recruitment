<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicantJobApplied extends Model
{
    protected $fillable = [
        'applicant_id', 'job_vacancy_id'
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function jobVacancy()
    {
        return $this->belongsTo(JobVacancy::class);
    }

    public function applicantAssessments()
    {
        return $this->hasMany(ApplicantAssessment::class);
    }
    
    public function applicantPsychotests()
    {
        return $this->hasMany(ApplicantPsychotest::class);
    }

    public function applicantJobAppliedSteps()
    {
        return $this->hasMany(ApplicantJobAppliedStep::class);
    }

    public function applier()
    {
        return $this->hasOne(Applier::class);
    }

}
