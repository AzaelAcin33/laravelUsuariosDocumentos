<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'tipo',
        'estado'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
