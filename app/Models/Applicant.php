<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    protected $fillable = [
        'user_id',
        'fullname',
        'nickname',
        'national_id',
        'birth_place',
        'birth_date',
        'gender',
        'address',
        'phone',
        'file',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appliedJobVacansies()
    {
        return $this->belongsToMany(JobVacancy::class, 'applicant_job_applieds');
    }
}
