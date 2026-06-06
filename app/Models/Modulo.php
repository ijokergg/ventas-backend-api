<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modulo extends Model
{
    protected $table =
    'gestion_ventas.modulos';

    protected $primaryKey =
    'id_modulo';

    public $timestamps = false;
}
