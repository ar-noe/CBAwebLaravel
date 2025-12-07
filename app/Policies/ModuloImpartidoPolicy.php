<?php

namespace App\Policies;

use App\Models\Usuario;
use App\Models\ModuloImpartido;
use Illuminate\Auth\Access\HandlesAuthorization;

class ModuloImpartidoPolicy
{
    use HandlesAuthorization;

    public function viewAny(Usuario $usuario)
    {
        // Admin ve todo, docente solo ve algunos
        return in_array($usuario->rol_id, [1, 2]);
    }

    public function view(Usuario $usuario, ModuloImpartido $moduloImpartido)
    {
        // Admin ve todo
        if ($usuario->rol_id === 1) {
            return true;
        }
        
        // Docente solo ve módulos donde es el docente asignado
        if ($usuario->rol_id === 2) {
            return $usuario->persona_id === $moduloImpartido->persona_id;
        }
        
        return false;
    }

    public function create(Usuario $usuario)
    {
        // Solo admin asigna módulos a docentes
        return $usuario->rol_id === 1;
    }

    public function update(Usuario $usuario, ModuloImpartido $moduloImpartido)
    {
        return $usuario->rol_id === 1;
    }

    public function delete(Usuario $usuario, ModuloImpartido $moduloImpartido)
    {
        return $usuario->rol_id === 1;
    }
}