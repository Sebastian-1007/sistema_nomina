<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    // ... código existente
    use HasFactory, Notifiable;  // 👈 agrega Notifiable aquí

    protected $fillable = [
        'name',
        'email', 
        'password',
        'role',
        'coordinaciones_id' // AGREGAR ESTO
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relación: Un usuario pertenece a una coordinación (opcional)
     */
    public function coordinacion()
    {
        return $this->belongsTo(Coordinacion::class);
    }

    /**
     * Verificar si el usuario es admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Verificar si el usuario es profesor
     */
    public function isProfesor()
    {
        return $this->role === 'profesor';
    }

    /**
     * Verificar si el usuario es coordinación
     */
    public function isCoordinacion()
    {
        return $this->role === 'coordinacion';
    }

    /**
     * Obtener el nombre de la coordinación
     */
    public function getNombreCoordinacionAttribute()
    {
        return $this->coordinacion ? $this->coordinacion->display_name : 'Sin coordinación';
    }
}