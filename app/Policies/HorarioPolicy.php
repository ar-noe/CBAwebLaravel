<?php
namespace App\Policies;

use App\Models\Usuario;
use App\Models\Horario;
use Illuminate\Auth\Access\HandlesAuthorization;

class HorarioPolicy
{
    use HandlesAuthorization;

    public function viewAny(Usuario $usuario)
    {
        return in_array($usuario->rol_id, [1, 2]);
    }

    public function view(Usuario $usuario, $horario)
    {
        return in_array($usuario->rol_id, [1, 2]);
    }

    public function create(Usuario $usuario)
    {
        return $usuario->rol_id === 1;
    }

    public function update(Usuario $usuario, $horario)
    {
        return $usuario->rol_id === 1;
    }

    public function delete(Usuario $usuario, $horario)
    {
        return $usuario->rol_id === 1;
    }
}