<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
use App\Models\Traits\TranslatableJson;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

/**
 * App\Models\Role.
 *
 * @property int                                                               $id
 * @property string                                                            $name
 * @property array                                                             $display_name
 * @property array                                                             $description
 * @property int                                                               $order
 * @property \Carbon\Carbon|null                                               $created_at
 * @property \Carbon\Carbon|null                                               $updated_at
 * @property mixed                                                             $can_delete
 * @property mixed                                                             $can_edit
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\Permission[] $permissions
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereDisplayName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Role extends Model
{
  use HasTranslations;
  use TranslatableJson;
  use HasHashSlug;

  /**
   * The attributes that are translatable.
   *
   * @var array
   */
  public $translatable = [
    'display_name',
    'description',
  ];

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'name',
    'order_',
    'menu',
    'home', //home route
    'dashboard',
    'display_name',
    'description',
  ];

  /**
   * The relationship that are eager loaded.
   *
   * @var array
   */
  protected $with = [
    'permissions',
  ];

  protected $appends = ['can_edit', 'can_delete'];

  public const CACHE_TAG = 'role';


  public function getCanEditAttribute()
  {
    return Gate::check('Manage User');
  }

  public function getCanDeleteAttribute()
  {
    //hanya bisa hapus selain role builtin pkt
    if (in_array($this->name, config('pkt.roles'))) return false;
    return Gate::check('Manage User');
  }

  /**
   * Many-to-Many relations with Role.
   *
   * @return \Illuminate\Database\Eloquent\Relations\HasMany
   */
  public function permissions()
  {
    return $this->hasMany(Permission::class);
  }

  public function getPermissionsAttribute()
  {
    return $this->permissions()->getResults()->pluck('name')->toArray();
  }

  public function getHomeRouteAttribute()
  {
    return $this->home;
  }

  public function __toString()
  {
    return $this->display_name ? : $this->name;
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });

    static::deleted(function (self $model) {
      cache()->tags(self::CACHE_TAG)->flush();
    });

  }
}
