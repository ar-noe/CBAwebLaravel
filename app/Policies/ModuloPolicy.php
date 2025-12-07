<?php
namespace App\Policies;

use App\Models\Usuario;
use App\Models\Modul; 
use Illuminate\Auth\Access\HandlesAuthorization;

class ModuloPolicy
{
    use HandlesAuthorization;

    public function viewAny(Usuario $usuario)
    {
        return in_array($usuario->rol_id, [1, 2]);
    }

    public function view(Usuario $usuario, $modulo)
    {
        return in_array($usuario->rol_id, [1, 2]);
    }

    public function create(Usuario $usuario)
    {
        return $usuario->rol_id === 1;
    }

    public function update(Usuario $usuario, $modulo)
    {
        return $usuario->rol_id === 1;
    }

    public function delete(Usuario $usuario, $modulo)
    {
        return $usuario->rol_id === 1;
    }
}