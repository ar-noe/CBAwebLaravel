<?php

namespace App\Policies;

use App\Models\Usuario;
use Illuminate\Auth\Access\HandlesAuthorization;

class UsuarioPolicy
{
    use HandlesAuthorization;

    public function viewAny(Usuario $usuario)
    {
        return $usuario->rol_id === 1;
    }

    public function view(Usuario $usuario, Usuario $model)
    {
        // Admin ve todos, usuarios solo se ven a sí mismos
        if ($usuario->rol_id === 1) {
            return true;
        }
        
        return $usuario->id === $model->id;
    }

    public function create(Usuario $usuario)
    {
        return $usuario->rol_id === 1;
    }

    public function update(Usuario $usuario, Usuario $model)
    {
        if ($usuario->rol_id === 1) {
            return true;
        }
        
        // Usuarios solo pueden actualizar su propio perfil
        return $usuario->id === $model->id;
    }

    public function delete(Usuario $usuario, Usuario $model)
    {
        return $usuario->rol_id === 1;
    }
}