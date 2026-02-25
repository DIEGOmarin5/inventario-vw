<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; 
use App\Models\Activo; 


class Responsiva extends Model
{
    protected $table = 'responsivas';

    protected $fillable = [
        'activo_id',
        'recibo_descripcion',
        'estatus',
        'firma_base64',
        'pdf_path',
    ];

    public function activo()
    {
        return $this->belongsTo(Activo::class, 'activo_id');
    }


    use HasFactory;
}
