<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ciudad extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    protected $table="ciudades"; // indicando la tabla
    protected $primaryKey = 'idciudad'; // llave primaria
    protected $fillable = ['nombre','paises']; // campos editable.

    public function pais(): BelongsTo
    {
        return $this->belongsTo(Pais::class,"paises","idpais");
    }
}
