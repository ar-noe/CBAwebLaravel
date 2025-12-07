<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModuloImpartido extends Model
{
    use HasFactory;
    
    protected $table = 'modulos_impartidos';//especifica el nomnbre de la tabla

    protected $fillable = [
        'modulo_id',
        'aula_id',
        'persona_id',
        'horario_id',
        'bimestre_id'
    ];

     protected static function boot()
    {
        parent::boot();

        // Evento cuando se crea un nuevo módulo impartido
        static::created(function ($moduloImpartido) {
            // Cambiar estado del aula a "Ocupado" (estado_aula_id = 2)
            if ($moduloImpartido->aula) {
                $moduloImpartido->aula->update(['estado_aula_id' => 2]);
            }
        });

        // Evento cuando se actualiza un módulo impartido
        static::updated(function ($moduloImpartido) {
            // Si se cambió el aula_id
            if ($moduloImpartido->isDirty('aula_id')) {
                $oldAulaId = $moduloImpartido->getOriginal('aula_id');
                
                // Verificar si el aula anterior está siendo usada en otros módulos
                $isOldAulaUsed = self::where('aula_id', $oldAulaId)
                    ->where('id', '!=', $moduloImpartido->id)
                    ->exists();
                
                // Si no está siendo usada, cambiar a "Disponible" (estado_aula_id = 1)
                if (!$isOldAulaUsed && $oldAula = Aula::find($oldAulaId)) {
                    $oldAula->update(['estado_aula_id' => 1]);
                }
                
                // Actualizar nueva aula a "Ocupado"
                if ($moduloImpartido->aula) {
                    $moduloImpartido->aula->update(['estado_aula_id' => 2]);
                }
            }
        });

        // Evento cuando se elimina un módulo impartido
        static::deleted(function ($moduloImpartido) {
            // Verificar si el aula sigue siendo usada en otros módulos
            $isAulaUsed = self::where('aula_id', $moduloImpartido->aula_id)->exists();
            
            // Si no está siendo usada, cambiar a "Disponible"
            if (!$isAulaUsed && $aula = Aula::find($moduloImpartido->aula_id)) {
                $aula->update(['estado_aula_id' => 1]);
            }
        });
    }

    /**
     * Método auxiliar para verificar si un aula está disponible
     */
    public static function isAulaDisponible($aulaId, $horarioId, $bimestreId, $excludeId = null)
    {
        $query = self::where('aula_id', $aulaId)
            ->where('horario_id', $horarioId)
            ->where('bimestre_id', $bimestreId);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return !$query->exists();
    }

    /**
     * Método auxiliar para verificar si un docente está disponible
     */
    public static function isDocenteDisponible($personaId, $horarioId, $bimestreId, $excludeId = null)
    {
        $query = self::where('persona_id', $personaId)
            ->where('horario_id', $horarioId)
            ->where('bimestre_id', $bimestreId);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return !$query->exists();
    }

    public function modulo(){ 
        return $this->belongsTo(Modulo::class);
    }
    
    public function aula(){ 
        return $this->belongsTo(Aula::class);
    }
    
    public function persona(){ 
        return $this->belongsTo(Persona::class);
    }
    
    public function horario(){ 
        return $this->belongsTo(Horario::class);
    }
    
    public function bimestre(){ 
        return $this->belongsTo(Bimestre::class);
    }

    public function estudianteInscrito(){ 
        return $this->hasMany(EstudianteInscrito::class, 'modulo_impartido_id');
    }
}
