<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Psychotest extends Model
{
    protected $fillable = [
        'question',
        'point',
        'answer',
        'is_active'
    ];

    public function choices ()
    {
        return $this->hasMany(PsychotestChoice::class);
    }

    public function ApplicantPsychotests()
    {
        return $this->hasMany(ApplicantPsychotest::class);
    }
}
