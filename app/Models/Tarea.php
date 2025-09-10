<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tarea extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = "tarea";
    protected $primaryKey="id_tarea";
    protected $fillable=[
        'tarea',
        'id_categoria',
        'avance'
    ];

    protected $dates = ['delete_at'];
}
