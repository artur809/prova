<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Postagem extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'postagem';

	public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
    public function comentarios()
    {
        return $this->hasMany(Comentario::class, 'postagem_id', 'id');
    }

}
