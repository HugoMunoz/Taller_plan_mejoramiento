<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Traits\ApiQueryScopes;

class Hotel extends Model
{
    use HasFactory, ApiQueryScopes;

    protected $table = 'hoteles';

    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
        'año',
        'categoria_id',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function habitaciones()
    {
        return $this->hasMany(Habitacion::class);
    }

    protected $allowIncluded = ['habitaciones', 'categoria'];
    protected $allowFilter = ['id', 'nombre', 'direccion', 'telefono', 'año', 'categoria_id'];
    protected $allowSort = ['id', 'nombre', 'direccion', 'telefono', 'año', 'categoria_id'];
    protected $allowCount = ['habitaciones', 'categoria'];
}