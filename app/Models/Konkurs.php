<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Konkurs extends Model
{
    protected $table = 'konkurs';
    public function kriteriy(): HasMany {
        return $this->hasMany(Kriteriy::class, 'id_konkursa');
    }

    public function uchastniki(): BelongsToMany {
        return $this->belongsToMany(Persona::class, 'uchastnik', 'id_konkursa', 'id_persony');
    }
}
