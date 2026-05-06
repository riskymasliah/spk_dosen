<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kriteria extends Model
{
    protected $table = 'kriteria';
    protected $guarded = ['id'];

    public function subKriteria(): HasMany
    {
        return $this->hasMany(SubKriteria::class);
    }
}
