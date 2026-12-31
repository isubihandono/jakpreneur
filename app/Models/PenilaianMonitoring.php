<?php

namespace App\Models;

use Gate;
use Illuminate\Database\Eloquent\Model;

class PenilaianMonitoring extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'penilaian_monitoring';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
      'id',
      'monitoring_bantuan_usaha_id',
      'pertanyaan_monitoring',
      'hasil_monitoring',
      'catatan'
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
      'can_view'
      ,'can_edit'
      ,'can_delete'
    ];

    public function getCanViewAttribute()
    {
      return Gate::check('Manage Monitoring Bantuan Usaha');
    }
    public function getCanEditAttribute()
    {
      return Gate::check('Manage Monitoring Bantuan Usaha');
    }
    public function getCanDeleteAttribute()
    {
      return Gate::check('Manage Monitoring Bantuan Usaha');
    }
}
