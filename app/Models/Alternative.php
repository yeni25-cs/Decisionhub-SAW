<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alternative extends Model
{
    protected $fillable = [
        'decision_case_id',
        'kode',
        'nama',
    ];

    public function decisionCase()
    {
        return $this->belongsTo(DecisionCase::class);
    }

    public function scores()
{
    return $this->hasMany(Score::class);
}
}