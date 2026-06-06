<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuario';

    public $timestamps = false;

    protected $fillable = [

        'name',

        'email',

        'password',

        'foto',

        'id_rol'

    ];

    protected $hidden = [
        'password'
    ];

    // JWT
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    // Password personalizada
    public function getAuthPassword()
    {
        return $this->password;
    }

    public function rol()
    {
        return $this->belongsTo(
            Role::class,
            'id_rol',
            'id_rol'
        );
    }   

    public function modulos()
    {
        return $this->belongsToMany(
            Modulo::class,
            'gestion_ventas.usuario_modulo',
            'id_usuario',
            'id_modulo'
        )
            ->wherePivot('activo', true);
    }
}
