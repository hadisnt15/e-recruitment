<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{
    protected $fillable = [
        'job_title',
        'job_description',
        'valid_from',
        'valid_to',
        'status'
    ];

    public function applicants()
    {
        return $this->belongsToMany(Applicant::class, 'applicant_job_applieds');
    }
}
