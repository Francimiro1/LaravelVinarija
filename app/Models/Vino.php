<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vino extends Model
{
    use HasFactory;

    protected $fillable = [
        'naziv',
        'vrsta',
        'cijena',
        'podrum_id'
    ];

    public function podrum()
    {
        return $this->belongsTo(Podrum::class);
    }
}