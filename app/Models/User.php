<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = ['id'];

    public function dosen(): HasMany
    {
        return $this->hasMany(Dosen::class);
    }

    public function penilaianKuesioner(): HasMany
    {
        return $this->hasMany(PenilaianKuesioner::class, 'evaluator_id');
    }
}
