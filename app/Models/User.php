<?php

namespace App\Models;

use App\Models\Post;
use App\Models\Role;
use App\Models\ProfilUmum;
use App\Models\ProfilAdminBankDki;
use App\Models\ProfilKurator;
use App\Models\ProfilPusdiklat;
use App\Models\ProfilAdminPtsp;
use App\Models\ProfilAdminPasarJaya;
use App\Models\ProfilAdmin;
use App\Models\SocialLogin;
use App\Models\ProfilPeserta;
use App\Models\ProfilKasatpel;
use App\Models\ProfilPendamping;
use App\Models\ProfilAdminBpk;
use App\Models\RekrutmenPendaftar;
use App\Models\Traits\HasHashSlug;
use Laravel\Passport\HasApiTokens;
use App\Models\TahapanMundurPeserta;
use Illuminate\Support\Facades\Gate;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Notifications\ResetPassword as ResetPasswordNotification;

/**
 * App\Models\User.
 *
 * @property int                                                                                                       $id
 * @property string                                                                                                    $name
 * @property string                                                                                                    $email
 * @property \Carbon\Carbon|null                                                                                       $email_verified_at
 * @property string|null                                                                                               $password
 * @property bool                                                                                                      $active
 * @property string|null                                                                                               $remember_token
 * @property string                                                                                                    $locale
 * @property string                                                                                                    $timezone
 * @property string                                                                                                    $slug
 * @property \Carbon\Carbon|null                                                                                       $last_access_at
 * @property \Carbon\Carbon|null                                                                                       $created_at
 * @property \Carbon\Carbon|null                                                                                       $updated_at
 * @property mixed                                                                                                     $avatar
 * @property mixed                                                                                                     $can_delete
 * @property mixed                                                                                                     $can_edit
 * @property mixed                                                                                                     $can_impersonate
 * @property mixed                                                                                                     $formatted_roles
 * @property mixed                                                                                                     $is_super_admin
 * @property \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\SocialLogin[]                                        $providers
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\Role[]                                               $roles
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User actives()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User findSimilarSlugs($attribute, $config, $slug)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereLastAccessAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereTimezone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Post[] $posts
 */
class User extends Authenticatable implements HasMedia
{
  use Notifiable,
    HasHashSlug,
    HasMediaTrait,
    HasApiTokens;

  /**
   * The relationship that are eager loaded.
   *
   * @var array
   */
  protected $with = [
    'roles',
    'media',
    'profil'
  ];

  /**
   * The attributes that should be mutated to dates.
   *
   * @var array
   */
  protected $dates = [
    'last_access_at',
  ];

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'name',
    'username',
    'password',
    'alamat',
    'email',
    'email_verified_at',
    'ponsel',
    'active',
    'locale',
    'timezone',
    'profil_id',
    'profil_type',
    'partisipan_seleksi',
  ];

  /**
   * The attributes that should be hidden for arrays.
   *
   * @var array
   */
  protected $hidden = [
    'password',
    'remember_token',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'active' => 'boolean',
    'partisipan_seleksi' => 'boolean',
    'has_avatar_image' => 'boolean',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = [
    'has_avatar_image',
    'avatar_image_path',
    'thumbnail_avatar_path',
    'avatar',
    'can_edit',
    'can_delete',
    'can_impersonate',
    'is_pimpinan',
    'is_kasatpel',
    'is_pendamping',
    'is_admin_skpd',
    'is_peserta',
    'is_super_admin',
    'is_admin_umkm',
    'is_admin_wilayah',
    'is_admin_bank_dki',
    'is_pusdiklat',
	  'is_kurator',
     'is_admin_ptsp',
    'is_admin_pasar_jaya',
    'is_admin_bpk',
    'is_staff_admin',
    'ikut_rekrutmen', //sudah pernah ikut rekrutmen
    'sedang_rekrutmen', //sedang ikut rekrutmen di tahun berjalan
  ];


  //======================RELATIONS=========================

  /**
   * Many-to-Many relations with Role.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
   */
  public function roles()
  {
    return $this->belongsToMany(Role::class);
  }

  public function posts()
  {
    return $this->hasMany(Post::class);
  }

  /**
   * @return mixed
   */
  public function providers()
  {
    return $this->hasMany(SocialLogin::class);
  }

  public function profilPeserta()
  {
    return $this->belongsTo(ProfilPeserta::class, 'profil_id', 'id');
  }

  public function profilAdminSkpd()
  {
    return $this->belongsTo(ProfilAdmin::class, 'profil_id', 'id');
  }

  public function profilAdminBankDki()
  {
    return $this->belongsTo(ProfilAdminBankDki::class, 'profil_id', 'id');
  }

  public function profilPusdiklat()
  {
    return $this->belongsTo(profilPusdiklat::class, 'profil_id', 'id');
  }

  public function profilKurator()
  {
    return $this->belongsTo(ProfilKurator::class, 'profil_id', 'id');
  }

  public function profilAdminPtsp()
  {
    return $this->belongsTo(ProfilAdminPtsp::class, 'profil_id', 'id');
  }

  public function profilAdminPasarJaya()
  {
    return $this->belongsTo(ProfilAdminPasarJaya::class, 'profil_id', 'id');
  }

  public function profilAdminBpk()
  {
    return $this->belongsTo(ProfilAdminBpk::class, 'profil_id', 'id');
  }

  public function profilKasatpel()
  {
    return $this->belongsTo(ProfilKasatpel::class, 'profil_id', 'id');
  }

  public function profilPendamping()
  {
    return $this->belongsTo(ProfilPendamping::class, 'profil_id', 'id');
  }

  public function profilUmum()
  {
    return $this->belongsTo(ProfilUmum::class, 'profil_id', 'id');
  }

  public function rekrutmen()
  {
    return $this->hasMany(RekrutmenPendaftar::class, 'user_id', 'id');
  }

  /**
   * untuk menyimpan profil user sesuai jenis profilnya (masyarakat/peserta, pns/kasatpel, phl/pendamping, umum)
   *
   * @return void
   */
  public function profil()
  {
    return $this->morphTo();
  }

  public function UserprofilUsaha()
  {
    return $this->hasMany('App\Models\V2\ProfilUsaha', 'user_id');
  }

  public function UserWilayahPendamping()
  {
    return $this->hasOne('App\Models\V2PilihWilayahPendamping', 'user_id');
  }

  public function rekomendasiPeserta()
  {
    return $this->hasMany('App\Models\RekomendasiPelatihan', 'user_id');
  }

  public function qris()
  {
    return $this->hasMany('App\Models\UsersQris', 'user_id');
  }

  //======================ATTRIBUTES=========================

  public function getHasAvatarImageAttribute()
  {
    /* @var Media $media */
    return (bool) $this->getMedia('avatar image')->first();
  }

  public function getAvatarImagePathAttribute()
  {
    /** @var Media $media */
    if ($media = $this->getMedia('avatar image')->first()) {
      // return $media->getUrl();
      // return str_replace(config('app.url'), '', $media->getUrl());
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }

    return '/images/avatar.png';
  }

  public function getThumbnailAvatarPathAttribute()
  {
    return image_template_url('small', $this->avatar_image_path);
  }

  public function getAvatarAttribute()
  {
    if ($this->has_avatar_image) {
      return image_template_url('medium', $this->avatar_image_path);
    }

    $hash = md5($this->email);
    return '/assets/jakpreneur/img-avatar.png';
  }

  public function getIsSuperAdminAttribute()
  {
    return 1 === $this->id || $this->hasRole('superadmin');
    // return 1 === $this->id;
  }

  public function getIsAdminUmkmAttribute()
  {
    return $this->hasRole('adminumkm');
  }

  public function getIsAdminWilayahAttribute()
  {
    return $this->hasRole('adminwilayah');
  }

  public function getIsAdminBankDkiAttribute()
  {
    return $this->hasRole('adminbankdki');
  }

  public function getIsPusdiklatAttribute()
  {
    return $this->hasRole('pusdiklat');
  }

  public function getIsKuratorAttribute()
  {
    return $this->hasRole('kurator');
  }
  public function getIsAdminBpkAttribute()
  {
    return $this->hasRole('adminbpk');
  }

  public function getIsAdminPtspAttribute()
  {
    return $this->hasRole('adminptsp');
  }

  public function getIsAdminPasarJayaAttribute()
  {
    return $this->hasRole('adminpasarjaya');
  }

    public function getIsStaffAdminAttribute()
  {
    return $this->hasRole('staffadmin');
  }

  public function getIsPesertaAttribute()
  {
    return $this->isPeserta();
  }

  public function getIsKasatpelAttribute()
  {
    return $this->isKasatpel();
  }

  public function getIsPendampingAttribute()
  {
    return $this->isPendamping();
  }

  public function getIsPimpinanAttribute()
  {
    return $this->isPimpinan();
  }

  public function getIsAdminSkpdAttribute()
  {
    return $this->isAdminSkpd();
  }

  public function getIkutRekrutmenAttribute()
  {
    return $this->rekrutmen->count() > 0;
  }

  /**
   * Sedang ikut rekrutmen
   *
   * @return void
   */
  public function getSedangRekrutmenAttribute()
  {
    //belum terdaftar jika
    //jika tidak terdaftar direkrutmen manapun
    if ($this->rekrutmen->count() <= 0) return false;
    $now = \Carbon\Carbon::now(); //->format('yyyy-mm-dd H:i:s');
    $r = $this->rekrutmen()
      ->join('rekrutmen_tahapan', 'rekrutmen_tahapan.id', '=', 'rekrutmen_pendaftar.rekrutmen_tahapan_id')
      ->join('rekrutmen_seleksi', 'rekrutmen_seleksi.id', '=', 'rekrutmen_tahapan.seleksi_id')
      ->where('rekrutmen_seleksi.tgl_published', '<=', $now)
      ->where('rekrutmen_seleksi.tgl_unpublished', '>=', $now)
      ->where('rekrutmen_seleksi.published', true)
      ->get();
    if (!$r) return false;
    $belum_diumumkan = $r->filter(function($item) {
      return !$item->tahapan->has_upload;
    });
    //sedang rekrutmen jika ikut rekrutmen yang tahapannya belum diumumkan
    if (count($belum_diumumkan) <= 0) return false;
    return true;

  }

  /**
   * sudah lulus rekrutmen di tahun ini
   *
   * @return void
   */
  public function getSudahLulusRekrutmenAttribute()
  {
    //jika sedang rekrutmen berarti belum lulus
    if ($this->getSedangRekrutmenAttribute()) return false;

    //ambil semua seleksi_id yang diikuti tahun ini
    $r = $this->rekrutmen()
    ->join('rekrutmen_tahapan', 'rekrutmen_tahapan.id', '=', 'rekrutmen_pendaftar.rekrutmen_tahapan_id')
    ->join('rekrutmen_seleksi', 'rekrutmen_seleksi.id', '=', 'rekrutmen_tahapan.seleksi_id')
    ->whereYear('rekrutmen_seleksi.tgl_published', date('Y'))
    ->where('rekrutmen_seleksi.published', true)
    ->get();

    $seleksi_id = $r->unique('seleksi_id');
    $usid = $seleksi_id->pluck('seleksi_id');

    //ambil tahapan terakhir semua seleksi yang dibukan di tahun ini
    $tsid = RekrutmenTahapan::select([\DB::raw('max(rekrutmen_tahapan.id) as rtid'), 'seleksi_id', \DB::raw('max(tahapan_seleksi_id) as tsid')])
      ->join('rekrutmen_seleksi', 'rekrutmen_seleksi.id', '=', 'rekrutmen_tahapan.seleksi_id')
      ->groupBy('rekrutmen_tahapan.seleksi_id')
      ->whereIn('rekrutmen_tahapan.seleksi_id', $usid)
      ->get();

    if (!$tsid) return false;

    //ambil seleksi yang diikuti peserta tersebut di tahun ini dengan tahapan terakhir statusnya lulus
    $lulus = $this->rekrutmen()
      ->whereIn('rekrutmen_tahapan_id', $tsid->pluck('rtid'))
      ->where('lulus', true)
      ->count();

    if ($lulus <= 0) return false;
    return true;
  }

  public function getCanEditAttribute()
  {
    if (auth()->guest()) return false;
    return !$this->is_super_admin || 1 === auth()->id() || (Gate::check('Manage User'));
  }

  public function getCanDeleteAttribute()
  {
    if (auth()->guest()) return false;
    return !$this->is_super_admin && $this->id !== auth()->id() && (Gate::check('Manage User'));
  }

  public function getCanImpersonateAttribute()
  {
    if (auth()->guest()) return false;
    if (Gate::check('Manage User')) {
      return !$this->is_super_admin
        && session()->get('admin_user_id') !== $this->id
        && $this->id !== auth()->id();
    }

    return false;
  }

  public function getFormattedRolesAttribute()
  {
    return $this->is_super_admin
      ? __('labels.user.super_admin')
      : $this->roles->implode('display_name', ', ');
  }

  public function getUserProfilTypeAttribute()
  {
    return $this->profil_type;
  }

  public function getUserTypeAttribute()
  {
    if ($this->is_super_admin) return 'superadmin';
    if ($this->is_peserta) return 'peserta';
    if ($this->is_pendamping) return 'pendamping';
    if ($this->is_kasatpel) return 'peserta';
    if ($this->is_admin_skpd) return 'skpd';
    return 'guest';
  }

  public function getPesertaIdAttribute()
  {
    $profil_id = $this->profil ? $this->profil->id : null;
    return $this->isPeserta() ? $profil_id : null;
  }

  public function getHomeRouteAttribute()
  {
    if ($this->isPeserta()) {
      //belum pernah ikut maka arahkan ke ikut program pkt (/peserta-pendaftaran/create)
      //sudah ikut pencari kerja maka ke lanjut wirausaha pemula (/peserta-pendaftaran)
      //   atau daftar wirausahan naik kelas (/peserta-pendaftaran-wnk/create)
      //sudah ikut wirausaha pemula maka ke lanjut wirausaha naik kelas (/peserta-pendaftaran-wnk/create)
      //sudah ikut wirausaha naik kelas tidak bisa lagi ikut program pkt (/dashboard)

      $peserta = $this->profil;
      $pks = $peserta->kelompokSasarans()->where('active', true)->orderBy('created_at', 'DESC')->first();
      if (!$pks) $pks = $peserta->kelompokSasarans()->orderBy('created_at', 'DESC')->first();
      if (!$pks)  //belum pernah ikut program pkt
      {
        // return 'peserta-pendaftaran/create';
        // return 'dashboard';
        return 'peserta/beranda';
      }

      $checkExistMundur = TahapanMundurPeserta::where('peserta_id', $peserta['id'])->min('tahapan_ke');
      if ($checkExistMundur == 1) { //pernah tahapan mundur sampai ke tahap PENDAFTARAN
        return 'peserta/beranda';
        // return 'dashboard';
        // return 'peserta-pendaftaran';
      }

      if ($pks->active) //sedang mengikuti program pkt
      {
        return 'peserta/beranda';
        // return 'dashboard';
      }

      $kelompok_sasaran_id = optional($pks->kelompokSasaran)->id;
      if ($kelompok_sasaran_id == config('pkt.sasaran_pencari_kerja'))  //sudah selesai pencari kerja
      {
        return 'peserta/beranda';
        // return 'dashboard';
        // return 'peserta-pendaftaran';
      }

      if ($kelompok_sasaran_id == config('pkt.sasaran_wirausaha'))  //sudah selesai wirausa pemula
      {
        return 'peserta/beranda';
        // return 'dashboard';
        // return 'peserta-pendaftaran-wnk/create';
      }

      return 'peserta/beranda';
      // return 'dashboard';
    }

    $role = $this->roles()->first();
    return $role ? $role->home_route : null;
  }

  //======================METHODS=========================

  public function isPeserta()
  {
    return $this->profil_type == ProfilPeserta::class;
  }

  public function isKasatpel()
  {
    return $this->profil_type == ProfilKasatpel::class;
    // return $this->profil_type == ProfilKasatpel::class && $this->hasRole(config('pkt.role_kasatpel'));
  }

  public function isPendamping()
  {
    return $this->profil_type == ProfilPendamping::class;
  }

  public function isPimpinan()
  {
    // return $this->profil_type == ProfilAdmin::class;
    return $this->hasRole('pimpinan');
  }

  public function isAdminSkpd()
  {
    return $this->profil_type == ProfilAdmin::class;
    // return ($this->profil_type == ProfilKasatpel::class && $this->hasRole(config('pkt.role_admin_skpd'))) || $this->profil_type == ProfilAdmin::class;
  }

  public function isAdminUmkm()
  {
    return $this->hasRole('adminumkm');
  }

  public function isAdminWilayah()
  {
    return $this->hasRole('adminwilayah');
  }

  public function isAdminBankDki()
  {
    return $this->hasRole('adminbankdki');
  }

  public function isPusdiklat()
  {
    return $this->hasRole('pusdiklat');
  }

  public function isKurator()
  {
    return $this->hasRole('kurator');
  }

  public function isAdminPtsp()
  {
    return $this->hasRole('adminptsp');
  }

  public function isAdminPasarJaya()
  {
    return $this->hasRole('adminpasarjaya');
  }

  public function IsAdminBpk()
  {
    return $this->hasRole('adminbpk');
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  /**
   * @param $name
   *
   * @return bool
   */
  public function hasRole($name)
  {
    return $this->roles->contains('name', $name);
  }

  /**
   * @return array
   */
  public function getPermissions()
  {
    $permissions = [];

    foreach ($this->roles as $role) {
      foreach ($role->permissions as $permission) {
        if (!\in_array($permission, $permissions, true)) {
          $permissions[] = $permission;
        }
      }
    }

    // Add children permissions
    foreach (config('permissions') as $name => $permission) {
      if (isset($permission['children']) && \in_array($name, $permissions, true)) {
        $permissions = array_merge($permissions, $permission['children']);
      }
    }

    return collect($permissions);
  }

  /**
   * Send the password reset notification.
   *
   * @param string $token
   */
  public function sendPasswordResetNotification($token)
  {
    $this->notify(new ResetPasswordNotification($token));
  }

  /**
   * override reset password key form email to username
   *
   * @return void
   */
  public function getEmailForPasswordReset()
  {
    return $this->username;
  }

  public function findForPassport($username)
  {
    return $this->where('username', $username)->first();
  }

  /**
   * @param $provider
   *
   * @return bool
   */
  public function getProvider($provider)
  {
    return $this->providers->first(function (SocialLogin $item) use ($provider) {
      return $item->provider === $provider;
    });
  }

  public function hasAttribute($key)
  {
    return array_key_exists($key, $this->attributesToArray());
  }

  public static function boot()
  {
    parent::boot();

    // static::saving(function (self $model) {
    //   $model->slug = str_slug($model->name);
    // });

    static::deleted(function (self $model) {
      if ($model->profil) {
        try {
          $model->profil()->delete();
        } catch (\Exception $ex) {
          //error when delete profil
        }
      }
    });
  }


  /**
   * @return string
   */
  public function __toString()
  {
    return $this->name;
  }
}
