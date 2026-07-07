<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DecisionCase extends Model
{
    protected $fillable = [
        'nama_kasus',
        'deskripsi',
    ];
    public function alternatives()
{
    return $this->hasMany(Alternative::class);
}
public function criterias()
{
    return $this->hasMany(Criteria::class);
}
}