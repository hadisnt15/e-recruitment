<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PsychotestChoice extends Model
{
    protected $fillable = [
        'psychotest_id',
        'choice',
        'description'
    ];

    public function question()
    {
        return $this->belongsTo(Psychotest::class);
    }
}
