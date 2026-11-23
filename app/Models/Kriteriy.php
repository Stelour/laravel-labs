<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kriteriy extends Model
{
    protected $table = 'kriteriy';

    public function konkurs(): BelongsTo {
        return $this->belongsTo(Konkurs::class, 'id_konkursa');
    }
}
