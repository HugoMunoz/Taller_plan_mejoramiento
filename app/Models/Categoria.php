<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiQueryScopes;

class Categoria extends Model
{
    use HasFactory, ApiQueryScopes;

    protected $table = 'categorias';

    protected array $allowIncluded = ['hoteles'];
    protected array $allowFilter = ['id', 'iva','codigo', 'descripcion'];
    protected array $allowSort = ['id', 'iva','codigo', 'descripcion'];
    protected array $allowCount = ['hoteles'];

    protected $fillable = ['codigo', 'iva', 'descripcion'];

    public function hoteles()
    {
        return $this->hasMany(Hotel::class, 'categoria_id');
    }
}