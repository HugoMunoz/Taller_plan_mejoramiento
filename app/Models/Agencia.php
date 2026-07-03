<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiQueryScopes;

class Agencia extends Model
{
    use HasFactory, ApiQueryScopes;

    protected $table = 'agencias';

    protected array $allowIncluded = ['habitaciones'];
    protected array $allowFilter = ['id', 'codigo', 'nombre', 'direccion', 'telefono', 'nombre_persona'];
    protected array $allowSort = ['id', 'codigo', 'nombre','direccion', 'telefono', 'nombre_persona'];
    protected array $allowCount = ['habitaciones'];

    protected $fillable = ['codigo', 'nombre', 'direccion', 'telefono', 'nombre_persona'];

    public function habitaciones()
    {
        return $this->belongsToMany(Habitacion::class, 'reserva_agencia', 'agencia_id', 'habitacion_id')
            ->withPivot('fecha_ini', 'fecha_fin')
            ->withTimestamps();
    }
}