<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Pais extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    protected $table="paises"; // indicando la tabla
    protected $primaryKey = 'idpais'; // llave primaria
    protected $fillable = ['nombre']; // campos editable.

    /**
     * Get the comments for the blog post.
     */
    public function ciudades(): HasMany
    {
        return $this->hasMany(Ciudad::class,'paises','idpais');
    }
}
