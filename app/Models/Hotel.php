<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Hotel extends Model
{
    use HasFactory;

    protected $table = 'hoteles';

    protected array $allowIncluded = ['categoria', 'habitaciones'];
    protected array $allowFilter = ['nombre', 'direccion', 'telefono', 'año'];
    protected array $allowSort = ['nombre', 'categoria_id', 'año'];

    protected $fillable = ['nombre', 'direccion', 'telefono', 'año', 'categoria_id'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function habitaciones()
    {
        return $this->hasMany(Habitacion::class, 'hotel_id');
    }

    public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(\request('included'))) {
            return $query;
        }

        $relations = explode(',', \request('included'));

        $allowIncluded = \collect($this->allowIncluded);

        foreach ($relations as $key => $relationship) {
            if (!$allowIncluded->contains($relationship)) {
                unset($relations[$key]);
            }
        }

        return $query->with($relations);
    }

    public function scopeFilter(Builder $query)
    {
        if (empty($this->allowFilter) || empty(\request('filter'))) {
            return $query;
        }

        $filters = \request('filter');

        $allowFilter = \collect($this->allowFilter);

        foreach ($filters as $filter => $value) {
            if ($allowFilter->contains($filter)) {
                $query->where($filter, 'LIKE', '%' . $value . '%');
            }
        }

        return $query;
    }

    public function scopeSort(Builder $query)
    {
        if (empty($this->allowSort) || empty(\request('sort'))) {
            return $query;
        }

        $sortFields = explode(',', \request('sort'));
        $allowSort = \collect($this->allowSort);

        foreach ($sortFields as $sortField) {
            $direction = 'asc';

            if (substr($sortField, 0, 1) == '-') {
                $direction = 'desc';
                $sortField = substr($sortField, 1);
            }
            if ($allowSort->contains($sortField)) {
                $query->orderBy($sortField, $direction);
            }
        }

        return $query;
    }

    public function scopeGetOrPaginate(Builder $query)
    {
        if (\request('perPage')) {
            $perPage = intval(\request('perPage'));

            if ($perPage) {
                return $query->paginate($perPage);
            }
        }
        return $query->get();
    }
}
