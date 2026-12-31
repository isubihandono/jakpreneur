<?php

/*
 * This file is part of the IndoRegion package.
 *
 * (c) Azis Hapidin <azishapidin.com | azishapidin@gmail.com>
 *
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kecamatan;

/**
 * Kelurahan Model.
 */
class Kelurahan extends Model
{

    /**
     * Table name.
     *
     * @var string
     */
    protected $table = 'ref_kelurahan';

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'kecamatan_id'
    ];

    public $timestamps = false;
	/**
     * Kelurahan belongs to Kecamatan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
    }

    /**
     * Check if kelurahan is sub provinsi.
     *
     * @param int $id Id of provinsi
     * @return bool
     */
    public function isProvince($id)
    {
        return $this->kecamatan->kabupaten->provinsi_id == $id ? true : false;
    }

    /**
     * Check if kelurahan is sub kabupaten.
     *
     * @param int $id Id of kabupaten
     * @return bool
     */
    public function isKabupaten($id)
    {
        return $this->kecamatan->kabupaten_id == $id ? true : false;
    }

    /**
     * Check if kelurahan is sub kecamatan.
     *
     * @param int $id Id of kecamatan
     * @return bool
     */
    public function isKecamatan($id)
    {
        return $this->kecamatan_id == $id ? true : false;
    }

    /**
     * Kelurahan belongs to Kabupaten.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function kabupaten()
    {
        return $this->kecamatan->kabupaten();
    }

    /**
     * Kelurahan belongs to Province.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function provinsi()
    {
        return $this->kecamatan->kabupaten->provinsi();
    }
}
