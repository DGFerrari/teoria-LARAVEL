<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Autor extends Model
{
    protected $table = 'autores';   // Laravel pluralizaría en inglés ("autors")

    protected $fillable = ['nombre', 'nacionalidad'];

    public function libros(): HasMany
    {
        return $this->hasMany(Libro::class, 'autor_id');
    }
}
