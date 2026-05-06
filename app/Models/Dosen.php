<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dataLppm(): HasOne
    {
        return $this->hasOne(DataLppm::class);
    }

    public function hasilWp(): HasOne
    {
        return $this->hasOne(HasilWp::class);
    }

    public function penilaianKuesioner(): HasMany
    {
        return $this->hasMany(PenilaianKuesioner::class);
    }
}
