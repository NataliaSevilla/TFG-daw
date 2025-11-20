<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libros extends Model
{
  protected $fillable = [
        'id_usuario',
        'isbn',
        'Nombre',
        'Editorial',
        'Autor',
        'Dueño',
        'pag_total',
        'pag_actual',
        'Comentario',
        'Tipo',
        'rutaImagen',
    ];
    

    use HasFactory;

    public function usuarios(){
        return $this->belongsTo(Usuarios::class, 'id_usuario', 'id');
    }

    
}
