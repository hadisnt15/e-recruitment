<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecruitmentStep extends Model
{
    protected $fillable = [
        'step', 'order',
    ];

    public function applicantJobAppliedSteps()
    {
        return $this->hasMany(ApplicantJobAppliedStep::class);
    }
}
