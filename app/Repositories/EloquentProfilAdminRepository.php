<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Role;
use App\Models\User;
use App\Models\ProfilAdmin;
use App\Services\SimpegApi;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\ProfilAdminRepository;
use App\Models\Skpd;
use App\Events\AdminRegistered;
use App\Models\ProfilKasatpel;
use App\Models\ProfilPendamping;
use Carbon\Carbon;

/**
 * Class EloquentProfilAdminRepository.
 */
class EloquentProfilAdminRepository extends EloquentBaseRepository implements ProfilAdminRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param ProfilAdmin                                              $admin_skpd
   */
  public function __construct(ProfilAdmin $admin_skpd)
  {
    parent::__construct($admin_skpd);
  }

  public function store(array $input, $need_validate = false)
  {
    $simpeg = new SimpegApi();
    $result = $simpeg->getPegawai($input['nrk']);

    // cek user sebelumnya sudah terdaftar atau belum dan sebelumnya sebagai apa
    $current = null;
    $kode_skpd = null;
    $tahun = null;
    $this_year = Carbon::now()->format('Y');

    $cek_current = User::query()->where('username', $input['nrk'])->first();
    if ($cek_current) {
      $cek_current = $cek_current->toArray();
      if ($cek_current['is_admin_skpd']) {
        // jika sebelumnya dia admin skpd
        $current = User::query()->where('username', $input['nrk'])
        ->with(['profilAdminSkpd' => function ($query) {
          $query->with('skpd');
        }])
        ->first();
        $kode_skpd = $current->profilAdminSkpd['kode_skpd'];
        $tahun = $current->profilAdminSkpd['skpd']['tahun_aktif'];

      } else if ($cek_current['is_kasatpel']) {
        // jika sebelumnya dia kasatpel
        $current = User::query()->where('username', $input['nrk'])
        ->with(['profilKasatpel' => function ($query) {
          $query->with('skpd');
        }])
        ->first();
        $kode_skpd = $current->profilKasatpel['kode_skpd'];
        $tahun = $current->profilKasatpel['skpd']['tahun_aktif'];
      }
    }

    if (!empty($result) && $result['status']) //jika ada data return
    {
      //daftarkan sebagai Admin SKPD baru
      $data = $result['data'];
      $proses = DB::transaction(function () use ($data, $input, $cek_current, $current, $kode_skpd, $tahun, $this_year) {
        //simpan skpd incase belum masuk
        try {
          $skpd = Skpd::firstOrCreate(['kode' => $data->KODEUNIT_SIPKD, 'nama' => $data->NALOKL]);
        } catch (\Exception $th) {
          //do nothing
        }
        try {
          $admin_skpd = new ProfilAdmin();
          $kasatpel = new ProfilKasatpel();
          $user = new User();

          $email = empty($input['email']) ? $data->EMAIL : $input['email'];
          $ponsel = empty($input['ponsel']) ? $data->NOHP : $input['ponsel'];
          $alamat = empty($input['alamat']) ? $data->ALAMAT : $input['alamat'];

          if ($current) {
            if ($data->KODEUNIT_SIPKD != $kode_skpd || $tahun != $this_year) {
              if ($cek_current['is_admin_skpd']) {
                $login = $admin_skpd->where('nrk', $input['nrk'])->update([
                  'active' => false,
                ]);
              } else if ($cek_current['is_kasatpel']) {
                $login = $kasatpel->where('nrk', $input['nrk'])->update([
                  'active' => false,
                ]);
              }
            }
          }

          $profil = $admin_skpd->create([
            'nrk' => $data->NRK,
            'nama' => $data->NAMA,   //map to user->name
            'email' => $email,
            'ponsel' => $ponsel, //map to user->ponsel
            'alamat' => $alamat,
            'kode_skpd' => $data->KODEUNIT_SIPKD,
            'jabatan' => $data->NAJABL,
            'eselon' => $data->NESELON,
            'pangkat' => $data->NAPANG,
          ]);
          $profil->secret = str_random(10);  //buat random string 10 karakter untuk password
          //buat user baru dengan username nrk
          // jika sebelumnya ada dan kode skpd berbeda makan update
          $admin_skpdRole = Role::where('name', config('pkt.role_admin_skpd', 'admin'))->first();
          if ($current) {
            if ($data->KODEUNIT_SIPKD != $kode_skpd || $tahun != $this_year) {
              $login = $user->where('id', $current->id)->update([
                'ponsel' => $ponsel,
                'alamat' => $alamat,
                'email' => $email,
                'password' => bcrypt($profil->secret),
                'active' => true,
                'profil_id' => $profil->id,
                'profil_type' => ProfilAdmin::class,
              ]);
            }
            if($admin_skpdRole){
              DB::table('role_user')->where('user_id', $current->id)->update([
                'role_id' => $admin_skpdRole->id,
              ]);
            }
          }
          else {
            $login = $user->create([
              'name' => $data->NAMA,
              'username' => $data->NRK,
              'ponsel' => $ponsel,
              'alamat' => $alamat,
              'email' => $email,
              'email_verified_at' => now(),
              'password' => bcrypt($profil->secret),
              'active' => true,
              'locale' => app()->getLocale(),
              'timezone' => config('app.timezone'),
              'profil_id' => $profil->id,
              'profil_type' => ProfilAdmin::class,
              ]);
              //@fix nama role Admin SKPD sebaiknya diambil dari config
            if ($admin_skpdRole) {
              $login->roles()->save($admin_skpdRole);
            }
          }

          return $profil;
        } catch (\Exception $ex) {
          \Log::debug('Tambah Admin SKPD oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
          throw new GeneralException('Registrasi Admin SKPD tidak dapat diproses! ' . $ex->getMessage());
        }

        return false;
      });

      if ($proses) {
        //kirim username dan password ke email Admin SKPD tersebut
        event(new AdminRegistered($proses));
        return true;
      }

    }
    return false;
  }

  public function storeKepalaSkpd(array $input, $need_validate = false)
  {
    $simpeg = new SimpegApi();
    $result = $simpeg->getPegawai($input['nrk']);
    if (!empty($result) && $result['status']) //jika ada data return
    {
      //daftarkan sebagai Kepala SKPD baru
      $data = $result['data'];
      $proses = DB::transaction(function () use ($data, $input) {
        //simpan skpd incase belum masuk
        try {
          $skpd = Skpd::firstOrCreate(['kode' => $data->KODEUNIT_SIPKD, 'nama' => $data->NALOKL]);
        } catch (\Exception $th) {
          //do nothing
        }
        try {
          $kepala_skpd = new ProfilAdmin();
          $user = new User();

          $email = empty($input['email']) ? $data->EMAIL : $input['email'];
          $ponsel = empty($input['ponsel']) ? $data->NOHP : $input['ponsel'];
          $alamat = empty($input['alamat']) ? $data->ALAMAT : $input['alamat'];
          $profil = $kepala_skpd->create([
            'nrk' => $data->NRK,
            'nama' => $data->NAMA,   //map to user->name
            'email' => $email,
            'ponsel' => $ponsel, //map to user->ponsel
            'alamat' => $alamat,
            'kode_skpd' => $data->KODEUNIT_SIPKD,
            'jabatan' => $data->NAJABL,
            'eselon' => $data->NESELON,
            'pangkat' => $data->NAPANG,
          ]);
          $profil->secret = str_random(10);  //buat random string 10 karakter untuk password
          //buat user baru dengan username nrk
          $login = $user->create([
            'name' => $data->NAMA,
            'username' => $data->NRK,
            'ponsel' => $ponsel,
            'alamat' => $alamat,
            'email' => $email,
            'email_verified_at' => now(),
            'password' => bcrypt($profil->secret),
            'active' => true,
            'locale' => app()->getLocale(),
            'timezone' => config('app.timezone'),
            'profil_id' => $profil->id,
            'profil_type' => ProfilAdmin::class,
          ]);
              //@fix nama role Kepala SKPD sebaiknya diambil dari config
          $kepala_skpdRole = Role::where('name', config('pkt.role_kepala', 'kepala'))->first();

          if ($kepala_skpdRole) {
            $login->roles()->save($kepala_skpdRole);
          }

          return $profil;
        } catch (\Exception $ex) {
          \Log::debug('Tambah Kepala SKPD oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
          throw new GeneralException('Registrasi Kepala SKPD tidak dapat diproses! ' . $ex->getMessage());
        }

        return false;
      });

      if ($proses) {
        //kirim username dan password ke email Admin SKPD tersebut
        event(new AdminRegistered($proses));
        return true;
      }

    }
    return false;
  }

  public function storePimpinan(array $input, $need_validate = false)
  {
    $simpeg = new SimpegApi();
    $result = $simpeg->getPegawai($input['nrk']);

    if (!empty($result) && $result['status']) //jika ada data return
    {
      //daftarkan sebagai Pimpinan baru
      $data = $result['data'];
      $proses = DB::transaction(function () use ($data, $input) {
        //simpan skpd incase belum masuk
        try {
          $skpd = Skpd::firstOrCreate(['kode' => $data->KODEUNIT_SIPKD, 'nama' => $data->NALOKL]);
        } catch (\Exception $th) {
          //do nothing
        }
        try {
          $user = new User();

          $email = empty($input['email']) ? $data->EMAIL : $input['email'];
          $ponsel = empty($input['ponsel']) ? $data->NOHP : $input['ponsel'];
          $alamat = empty($input['alamat']) ? $data->ALAMAT : $input['alamat'];

          $secret = str_random(10);  //buat random string 10 karakter untuk password
          //buat user baru dengan username nrk
          $login = $user->create([
            'name' => $data->NAMA,
            'username' => $data->NRK,
            'ponsel' => $ponsel,
            'alamat' => $alamat,
            'email' => $email,
            'email_verified_at' => now(),
            'password' => bcrypt($secret),
            'active' => true,
            'locale' => app()->getLocale(),
            'timezone' => config('app.timezone'),
            'profil_id' => NULL,
            'profil_type' => NULL,
          ]);
          // dd($login);
            //@fix nama role Pimpinan sebaiknya diambil dari config
          $pimpinan_Role = Role::where('name', config('pkt.role_pimpinan', 'pimpinan'))->first();

          if ($pimpinan_Role) {
            $login->roles()->save($pimpinan_Role);
          }

          return $login;
        } catch (\Exception $ex) {
          \Log::debug('Tambah Pimpinan oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
          throw new GeneralException('Registrasi Pimpinan tidak dapat diproses! ' . $ex->getMessage());
        }

        return false;
      });

      if ($proses) {
        return true;
      }

    }
    return false;
  }

  public function activate($id)
  {
    $admin_skpd = $this->model->find($id);
    if ($admin_skpd)
    {
      $admin_skpd->update(['active', true]);
      $user = $admin_skpd->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    // return $admin_skpd ? $admin_skpd->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $admin_skpd = $this->model->find($id);
    if ($admin_skpd)
    {
      $admin_skpd->update(['active', false]);
      $user = $admin_skpd->user;
      if ($user) $user->update(['active', false]);
      return true;
    }
    // return $admin_skpd ? $admin_skpd->update(['active', false]) : null;
  }

  /**
   * @param array $ids
   *
   * @return \Illuminate\Database\Eloquent\Builder
   */
  private function batchQuery(array $ids)
  {
    $query = $this->query()->whereIn('id', $ids);
    return $query;
  }

  /**
   * @param array $ids
   *
   * @throws \Exception|\Throwable
   *
   * @return mixed
   */
  public function batchDestroy(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      /** @var ProfilAdmin[] $admin_skpd */
      $admin_skpd = $query->get();

      foreach ($admin_skpd as $item) {
        $this->destroy($item);
      }

      return true;
    });

    return true;
  }

  /**
   * @param array $ids
   *
   * @throws \Throwable
   * @throws \Exception
   *
   * @return mixed
   */
  public function batchActivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if ($query->update(['active' => true])) {
        $this->syncActiveUser($ids,true);
        return true;
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if ($query->update(['active' => false])) {
        $this->syncActiveUser($ids,false);
        return true;
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  private function syncActiveUser(array $ids,$status)
  {
    DB::transaction(function () use ($ids,$status) {
      $items = $this->query()->whereIn('id', $ids)
        ->get();
      $items->each(function($item){
        $user = $item->user;
        if ($user && isset($user->active))
        {
          $user->update(['active'=>$status]);
        }
      });
    });
  }

  public function save(ProfilAdmin $admin_skpd, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($admin_skpd, $input, $image) {
      if (!$admin_skpd->save()) {
        throw new GeneralException('Data Admin SKPD tidak bisa disimpan!');
      }

      // try {
      //   // Photo image is only on User model
      //   /** @var Media $currentPhotoImage */
      //   $currentPhotoImage = $admin_skpd->user->getMedia('avatar image')->first();

      //   // Delete current image if replaced or delete asking
      //   if ($currentPhotoImage && ($image || !$input['has_photo_image'])) {
      //     $currentPhotoImage->delete();
      //   }

      //   if ($image) {
      //     $admin_skpd->user->addMedia($image)
      //       ->toMediaCollection('avatar image');
      //   }
      // } catch (\Exception $e) {
      //   throw new GeneralException('Photo Admin SKPD tidak bisa disimpan!');
      // }

      return true;
    });

    return true;
  }

  /**
   * @param ProfilAdmin $admin_skpd
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(ProfilAdmin $admin_skpd)
  {
    if (!$admin_skpd->delete()) {
      throw new GeneralException('Error Delete Admin SKPD');
    }

    return true;
  }

  public function destroyPimpinan(User $admin_skpd)
  {
    if (!$admin_skpd->delete()) {
      throw new GeneralException('Error Delete Pimpinan');
    }

    return true;
  }

}
