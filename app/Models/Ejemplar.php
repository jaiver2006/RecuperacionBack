<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ejemplar extends Model
{
    use HasFactory;

    protected $table = 'ejemplares';

    protected $fillable = [
        'codigo',
        'localizacion',
        'id_libro'
    ];

    public function libro()
    {
        return $this->belongsTo('App\Models\Libro', 'id_libro');
    }

    public function usuarios()
    {
        return $this->belongsToMany('App\Models\Usuario', 'ejemplar_usuario', 'ejemplar_id', 'usuario_id');
    }
}