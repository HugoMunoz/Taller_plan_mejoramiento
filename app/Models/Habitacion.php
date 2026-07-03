<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiQueryScopes;

class Habitacion extends Model
{
    use HasFactory, ApiQueryScopes;

    protected $table = 'habitaciones';

    protected array $allowIncluded = ['hotel', 'agencias', 'particulares'];
    protected array $allowFilter = ['id', 'codigo', 'tipo', 'hotel_id'];
    protected array $allowSort = ['id', 'codigo', 'tipo', 'hotel_id'];
    protected array $allowCount = ['hotel', 'agencias', 'particulares'];

    protected $fillable = ['codigo', 'tipo', 'hotel_id'];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    public function agencias()
    {
        return $this->belongsToMany(Agencia::class, 'reserva_agencia', 'habitacion_id', 'agencia_id')
            ->withPivot('fecha_ini', 'fecha_fin')
            ->withTimestamps();
    }

    public function particulares()
    {
        return $this->belongsToMany(Particular::class, 'reserva_particular', 'habitacion_id', 'particular_id')
            ->withPivot('fecha_ini', 'fecha_fin')
            ->withTimestamps();
    }
}