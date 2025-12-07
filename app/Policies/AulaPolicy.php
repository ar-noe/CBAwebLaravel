<?php

namespace App\Policies;

use App\Models\Usuario;
use App\Models\Aula;

use Illuminate\Auth\Access\HandlesAuthorization;

class AulaPolicy
{
    use HandlesAuthorization;

    public function viewAny(Usuario $usuario)
    {
        // Admin y docente pueden ver aulas
        return in_array($usuario->rol_id, [1, 2]); // 1=Admin, 2=Docente
    }

    public function view(Usuario $usuario, Aula $aula)
    {
        return in_array($usuario->rol_id, [1, 2]);
    }

    public function create(Usuario $usuario)
    {
        // Solo admin
        return $usuario->rol_id === 1;
    }

    public function update(Usuario $usuario, Aula $aula)
    {
        // Solo admin
        return $usuario->rol_id === 1;
    }

    public function delete(Usuario $usuario, Aula $aula)
    {
        // Solo admin
        return $usuario->rol_id === 1;
    }
}