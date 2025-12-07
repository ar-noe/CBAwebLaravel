<?php

namespace App\Policies;

use App\Models\Usuario;
use App\Models\EstudianteInscrito;
use Illuminate\Auth\Access\HandlesAuthorization;

class EstudianteInscritoPolicy
{
    use HandlesAuthorization;

    public function viewAny(Usuario $usuario)
    {
        // Admin ve todo, docente ve estudiantes de sus módulos
        return in_array($usuario->rol_id, [1, 2]);
    }

    public function view(Usuario $usuario, EstudianteInscrito $estudianteInscrito)
    {
        if ($usuario->rol_id === 1) {
            return true;
        }
        
        if ($usuario->rol_id === 2) {
            return true;
        }
        
        return false;
    }

    public function create(Usuario $usuario)
    {
        return $usuario->rol_id === 1;
    }

    public function update(Usuario $usuario, EstudianteInscrito $estudianteInscrito)
    {
        return $usuario->rol_id === 1;
    }

    public function delete(Usuario $usuario, EstudianteInscrito $estudianteInscrito)
    {
        return $usuario->rol_id === 1;
    }
}