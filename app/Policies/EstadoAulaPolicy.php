<?php
namespace App\Policies;

use App\Models\Usuario;
use App\Models\EstadoAula; 
use Illuminate\Auth\Access\HandlesAuthorization;

class EstadoAulaPolicy
{
    use HandlesAuthorization;

    public function viewAny(Usuario $usuario)
    {
        return in_array($usuario->rol_id, [1, 2]);
    }

    public function view(Usuario $usuario, $estado_aula)
    {
        return in_array($usuario->rol_id, [1, 2]);
    }

    public function create(Usuario $usuario)
    {
        return $usuario->rol_id === 1;
    }

    public function update(Usuario $usuario, $estado_aula)
    {
        return $usuario->rol_id === 1;
    }

    public function delete(Usuario $usuario, $estado_aula)
    {
        return $usuario->rol_id === 1;
    }
}