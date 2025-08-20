<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historia extends Model
{
    protected $fillable = [
        'cliente_id',
        'fecha_consulta',
        'motivo_consulta',
        'sintomas',
        'diagnostico',
        'tratamiento',
        'observaciones',
        'medico_tratante',
        'tipo_consulta', // consulta, control, emergencia, etc.
        'estado'
    ];

    protected $casts = [
        'fecha_consulta' => 'datetime'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
    public function paciente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
}
