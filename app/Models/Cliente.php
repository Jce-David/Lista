<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'dni',           // Nuevo
        'fecha_nacimiento', // Nuevo
        'direccion',     // Nuevo
        'contacto_emergencia', // Nuevo
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'fecha_nacimiento' => 'date'
    ];

    public function historia()  // ← Método singular
    {
        return $this->hasMany(Historia::class);
    }

    // Método helper para obtener edad
    public function getEdadAttribute()
    {
        return $this->fecha_nacimiento ? $this->fecha_nacimiento->age : null;
    }
}
