<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EjemplarUsuario extends Model
{
    use HasFactory;

    protected $table = 'ejemplar_usuario';

    protected $fillable = [
        'usuario_id',
        'ejemplar_id',
        'fecha'
    ];

    public function usuario()
    {
        return $this->belongsTo('App\Models\Usuario');
    }

    public function ejemplar()
    {
        return $this->belongsTo('App\Models\Ejemplar');
    }
}