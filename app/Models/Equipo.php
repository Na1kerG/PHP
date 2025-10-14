<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = []; // Permite la asignación masiva de forma segura

    // --- RELACIONES ---

    /**
     * Un equipo PERTENECE A una Marca.
     */
    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }

    /**
     * Un equipo PERTENECE A una Categoría.
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * Un equipo PERTENECE A un Cliente.
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Un equipo PERTENECE A una Estantería.
     */
    public function estanteria()
    {
        return $this->belongsTo(Estanteria::class);
    }
}