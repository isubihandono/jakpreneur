<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CabangDki extends Model
{
    protected $table = "cabang_dki";

    protected $fillable = [
        'id',
        'id_cabang',
        'nama_cabang',
        'active',
    ];
  
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'active' => 'boolean',
    ];

    public function scopeActives(Builder $query)
    {
        return $query->where('active', '=', true);
    }
}
