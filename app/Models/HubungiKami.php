<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class HubungiKami extends Model
{
    use HasHashSlug;

    protected $table = 'contact_us';

    protected $fillable = [
        'nama',
        'ponsel',
        'jenis_usaha',
        'deskripsi_jenis_usaha',
        'kecamatan',
        'kabupaten',
        'status',
        'updated_by',
        'active',
        'deskripsi_penyelesaian'
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    protected $appends = [
        'can_edit',
        'can_delete',
    ];

    public const CACHE_TAG = 'HubungiKami';

    public function getCanEditAttribute()
    {
        return Gate::check('Manage Content');
    }

    public function getCanDeleteAttribute()
    {
        return Gate::check('Manage Referensi');
    }

    public function scopeActives(Builder $query)
    {
        return $query->where('active', '=', 1);
    }
}
