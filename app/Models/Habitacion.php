<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use function request;
use function collect;

class Habitacion extends Model
{
    use HasFactory;
    
    protected $table = 'habitaciones';

    protected array $allowIncluded = ['hotel', 'agencias', 'particulares'];
    protected array $allowFilter = ['codigo', 'tipo'];
    protected array $allowSort = ['codigo', 'tipo'];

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

    public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(request('included'))) {
            return $query;
        }

        $relations = explode(',', request('included'));

        $allowIncluded = collect($this->allowIncluded);

        foreach ($relations as $key => $relationship) {
            if (!$allowIncluded->contains($relationship)) {
                unset($relations[$key]);
            }
        }

        return $query->with($relations);
    }

    public function scopeFilter(Builder $query)
    {
        if (empty($this->allowFilter) || empty(request('filter'))) {
            return $query;
        }

        $filters = request('filter');

        $allowFilter = collect($this->allowFilter);

        foreach ($filters as $filter => $value) {
            if ($allowFilter->contains($filter)) {
                $query->where($filter, 'LIKE', '%' . $value . '%');
            }
        }

        return $query;
    }

    public function scopeSort(Builder $query)
    {
        if (empty($this->allowSort) || empty(request('sort'))) {
            return $query;
        }

        $sortFields = explode(',', request('sort'));
        $allowSort = collect($this->allowSort);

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
        if (request('perPage')) {
            $perPage = intval(request('perPage'));

            if ($perPage) {
                return $query->paginate($perPage);
            }
        }
        return $query->get();
    }
}