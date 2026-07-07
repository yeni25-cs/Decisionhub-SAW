<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    protected $fillable = [
        'decision_case_id',
        'kode',
        'nama',
        'atribut',
        'bobot',
    ];

    public function scores()
{
    return $this->hasMany(Score::class);
}
public function decisionCase()
{
    return $this->belongsTo(DecisionCase::class);
}

}