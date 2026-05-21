<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assessment extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'question',
        'is_active',
    ];

    public function ApplicantAssessments()
    {
        return $this->hasMany(ApplicantAssessment::class);
    }
}
