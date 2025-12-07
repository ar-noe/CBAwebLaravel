<?php

namespace App\Policies;

use App\Models\Usuario;
use App\Models\Persona;
use Illuminate\Auth\Access\HandlesAuthorization;

class PersonaPolicy
{
    use HandlesAuthorization;

    public function viewAny(Usuario $usuario)
    {
        // Admin ve todo
        return $usuario->rol_id === 1 || rol_id === 2;
    }

    public function view(Usuario $usuario, Persona $persona)
    {
        return $usuario->rol_id === 1 || rol_id === 2;
    }

    public function create(Usuario $usuario)
    {
        return $usuario->rol_id === 1;
    }

    public function update(Usuario $usuario, Persona $persona)
    {
        return $usuario->rol_id === 1;
    }

    public function delete(Usuario $usuario, Persona $persona)
    {
        return $usuario->rol_id === 1;
    }
}