<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiQueryScopes;

class Particular extends Model
{
    use HasFactory, ApiQueryScopes;

    protected $table = 'particulares';

    protected $table = 'particulares';

    protected array $allowIncluded = ['habitaciones'];
    protected array $allowFilter = ['id', 'codigo', 'nombre', 'direccion', 'telefono'];
    protected array $allowSort = ['id', 'codigo', 'nombre', 'direccion', 'telefono'];
    protected array $allowCount = ['habitaciones'];

    protected $fillable = ['codigo', 'nombre', 'direccion', 'telefono'];

    public function habitaciones()
    {
        return $this->belongsToMany(Habitacion::class, 'reserva_particular', 'particular_id', 'habitacion_id')
            ->withPivot('fecha_ini', 'fecha_fin')
            ->withTimestamps();
    }
}