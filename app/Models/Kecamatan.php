<?php

/*
 * This file is part of the IndoRegion package.
 *
 * (c) Azis Hapidin <azishapidin.com | azishapidin@gmail.com>
 *
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kabupaten;
use App\Models\Kelurahan;

/**
 * District Model.
 */
class Kecamatan extends Model
{

    /**
     * Table name.
     *
     * @var string
     */
    protected $table = 'ref_kecamatan';

    public $timestamps = false;
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'kabupaten_id'
    ];

    /**
     * District belongs to Kabupaten.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class);
    }

    /**
     * District has many villages.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function kelurahan()
    {
        return $this->hasMany(Village::class);
    }

    public function isProvinsi($id)
    {
        return $this->kabupaten->provinsi_id == $id ? true : false;
    }

    /**
     * Check if district is sub kabupaten.
     *
     * @param int $id Id of kabupaten
     * @return bool
     */
    public function isKabupaten($id)
    {
        return $this->kabupaten_id == $id ? true : false;
    }

    /**
     * District belongs to Province.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function provinsi()
    {
        return $this->kabupaten->provinsi();
    }
}
