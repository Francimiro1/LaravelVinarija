<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Podrum extends Model
{
    use HasFactory;

    protected $fillable = [
        'naziv',
        'lokacija'
    ];

    public function vinos()
    {
        return $this->hasMany(Vino::class);
    }
}