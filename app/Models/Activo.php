<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; 
use App\Models\Categoria;


class Activo extends Model
{
    protected $table = 'activos';

    protected $fillable = [
        'numero_producto',
        'numero_serie',
        'ip_actual',
        'caracteristicas',
        'categoria_id',
        'tipo_asignacion',
        'asignado_a',
        'estado', 
    ]; 

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

}
