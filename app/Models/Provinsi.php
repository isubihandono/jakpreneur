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
 * Province Model.
 */
class Provinsi extends Model
{
    /**
     * Table name.
     *
     * @var string
     */
    protected $table = 'ref_provinsi';

    public $timestamps = false;
    /**
     * Province has many regencies.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function kabupaten()
    {
        return $this->hasMany(Kabupaten::class);
    }

    /**
     * Province has many districts.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough
     */
    public function kecamatan()
    {
        return $this->hasManyThrough(Kecamatan::class, Regency::class);
    }

    /**
     * check if province has kecamatan by name.
     *
     * @param string|array $name Kecamatan name or array of district names.
     * @param bool $requireAll All district in the array are required.
     *
     * @return bool
     */
    public function hasKecamatanName($name, $requireAll = false)
    {
        if (is_array($name)) {
            foreach ($name as $districtName) {
                $hasKecamatan = $this->hasKecamatanName(strtoupper($districtName));
                if ($hasKecamatan && !$requireAll) {
                    return true;
                } elseif (!$hasKecamatan && $requireAll) {
                    return false;
                }
            }

            // If we've made it this far and $requireAll is FALSE, then NONE of the kecamatan were found
            // If we've made it this far and $requireAll is TRUE, then ALL of the kecamatan were found.
            // Return the value of $requireAll;
            return $requireAll;
        } else {
            $getKecamatanName = array_column($this->kecamatan->toArray(), "name");
            if (in_array(strtoupper($name), $getKecamatanName)) {
                return true;
            }
        }
        return false;
    }

    /**
     * check if province has kecamatan by ID.
     *
     * @param string|array $name Kecamatan name or array of district names.
     * @param bool $requireAll All district in the array are required.
     *
     * @return bool
     */
    public function hasKecamatanId($id, $requireAll = false)
    {
        if (is_array($id)) {
            foreach ($id as $districtId) {
                $hasKecamatan = $this->hasKecamatanId($districtId);
                if ($hasKecamatan && !$requireAll) {
                    return true;
                } elseif (!$hasKecamatan && $requireAll) {
                    return false;
                }
            }

            // If we've made it this far and $requireAll is FALSE, then NONE of the kecamatan were found
            // If we've made it this far and $requireAll is TRUE, then ALL of the kecamatan were found.
            // Return the value of $requireAll;
            return $requireAll;
        } else {
            $getKecamatanId = array_column($this->kecamatan->toArray(), "id");
            if (in_array(strtoupper($id), $getKecamatanId)) {
                return true;
            }
        }
        return false;
    }
}
