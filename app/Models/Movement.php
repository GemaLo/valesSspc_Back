<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    protected $connection = 'oracle_primary';
    protected $table = 'MOVEMENTS';
    protected $primaryKey = 'ID_MOVEMENT';

    protected $fillable = [
        'MOVEMENT',
        'ID_USER',
        'FECHA_MOVIMIENTO',
        'REGISTRO_AFECTADO',
    ];
}
