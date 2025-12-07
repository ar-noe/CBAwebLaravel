<?php
// Todas estas políticas son idénticas en estructura
namespace App\Policies;

use App\Models\Usuario;
use App\Models\Sucursal; 
use Illuminate\Auth\Access\HandlesAuthorization;

class SucursalPolicy
{
    use HandlesAuthorization;

    public function viewAny(Usuario $usuario)
    {
        return in_array($usuario->rol_id, [1, 2]);
    }

    public function view(Usuario $usuario, $sucursal)
    {
        return in_array($usuario->rol_id, [1, 2]);
    }

    public function create(Usuario $usuario)
    {
        return $usuario->rol_id === 1;
    }

    public function update(Usuario $usuario, $sucursal)
    {
        return $usuario->rol_id === 1;
    }

    public function delete(Usuario $usuario, $sucursal)
    {
        return $usuario->rol_id === 1;
    }
}