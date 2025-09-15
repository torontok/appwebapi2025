<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Tymon\JWTAuth\Contracts\JWTSubject;

class TUser extends Authenticatable implements JWTSubject
{
    protected $table = 'tuser';
    protected $primaryKey = 'idUser';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    const CREATED_AT = 'createdAt';
    const UPDATED_AT = 'updatedAT';

    public function getJWTIdentifier()
    {
        return $this->getKey(); // devuelve el ID del usuario
    }

    public function getJWTCustomClaims()
    {
        return []; // puedes añadir info extra al token si quieres
    }
}
