<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Persona extends Model
{
    protected $table = 'persona';
    public function konkursy(): BelongsToMany {
        return $this->belongsToMany(Konkurs::class, 'uchastnik', 'id_persony', 'id_konkursa');
    }
}
