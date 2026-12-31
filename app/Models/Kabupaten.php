<?php

/*
 * This file is part of the IndoRegion package.
 *
 * (c) Azis Hapidin <azishapidin.com | azishapidin@gmail.com>
 *
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Kabupaten Model.
 */
class Kabupaten extends Model
{

    /**
     * Table name.
     *
     * @var string
     */
    protected $table = 'ref_kabupaten';

    public $timestamps = false;

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'provinsi_id'
    ];

    /**
     * Kabupaten belongs to Province.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class);
    }

    /**
     * Kabupaten has many kecamatan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function kecamatan()
    {
        return $this->hasMany(Kecamatan::class);
    }

    /**
     * kabupaten has many kelurahan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough
     */
    public function kelurahan()
    {
        return $this->hasManyThrough(Kelurahan::class, Kecamatan::class);
    }

    /**
     * check if kabupaten has kelurahan by name.
     *
     * @param string|array $name kelurahan name or array of kelurahan names.
     * @param bool $requireAll All kelurahan in the array are required.
     *
     * @return bool
     */
    public function hasKelurahanName($name, $requireAll = false)
    {
        if (is_array($name)) {
            foreach ($name as $villageName) {
                $hasKelurahan = $this->hasKelurahanName(strtoupper($villageName));
                if ($hasKelurahan && !$requireAll) {
                    return true;
                } elseif (!$hasKelurahan && $requireAll) {
                    return false;
                }
            }

            // If we've made it this far and $requireAll is FALSE, then NONE of the kelurahan were found
            // If we've made it this far and $requireAll is TRUE, then ALL of the kelurahan were found.
            // Return the value of $requireAll;
            return $requireAll;
        } else {
            $getKelurahanName = array_column($this->kelurahan->toArray(), "name");
            if (in_array(strtoupper($name), $getKelurahanName)) {
                return true;
            }
        }
        return false;
    }

    /**
     * check if kabupaten has kelurahan by ID.
     *
     * @param string|array $name Kelurahans name or array of kelurahan names.
     * @param bool $requireAll All kelurahan in the array are required.
     *
     * @return bool
     */
    public function hasKelurahanId($id, $requireAll = false)
    {
        if (is_array($id)) {
            foreach ($id as $villageId) {
                $hasKelurahan = $this->hasKelurahanId($villageId);
                if ($hasKelurahan && !$requireAll) {
                    return true;
                } elseif (!$hasKelurahan && $requireAll) {
                    return false;
                }
            }

            // If we've made it this far and $requireAll is FALSE, then NONE of the kelurahan were found
            // If we've made it this far and $requireAll is TRUE, then ALL of the kelurahan were found.
            // Return the value of $requireAll;
            return $requireAll;
        } else {
            $getKelurahanId = array_column($this->kelurahan->toArray(), "id");
            if (in_array(strtoupper($id), $getKelurahanId)) {
                return true;
            }
        }
        return false;
    }
}
