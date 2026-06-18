<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comentario extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'comentario';
    public function postagem()
    {
        return $this->belongsTo(Postagem::class);
    }
}
