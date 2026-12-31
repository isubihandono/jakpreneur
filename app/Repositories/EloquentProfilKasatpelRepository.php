<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Role;
use App\Models\User;
use App\Models\ProfilKasatpel;
use App\Services\SimpegApi;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Events\KasatpelRegister;
use App\Repositories\Contracts\ProfilKasatpelRepository;
use App\Models\Skpd;
use App\Events\KasatpelRegistered;
use App\Models\ProfilAdmin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

/**
 * Class EloquentKasatpelRepository.
 */
class EloquentProfilKasatpelRepository extends EloquentBaseRepository implements ProfilKasatpelRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param ProfilKasatpel                                              $kasatpel
   */
  public function __construct(ProfilKasatpel $kasatpel)
  {
    parent::__construct($kasatpel);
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
        $kode_skpd = $current->profilAdminSkpd->kode_skpd;
        $tahun = $current->profilAdminSkpd->skpd->tahun_aktif;
      } else if ($cek_current['is_kasatpel']) {
        // jika sebelumnya dia kasatpel
        $current = User::query()->where('username', $input['nrk'])
        ->with(['profilKasatpel' => function ($query) {
          $query->with('skpd');
        }])
        ->first();
        $kode_skpd = $current->profilKasatpel->kode_skpd;
        $tahun = $current->profilKasatpel->skpd->tahun_aktif;
      }
    }

    if (!empty($result) && $result['status']) //jika ada data return
    {
      //daftarkan sebagai kasatpel baru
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
          $is_tugas = empty($input['is_tugas']) ? (isset($data->IS_TUGAS) ? $data->IS_TUGAS : 0) : ($input['is_tugas']=="undefined" ? 0 : $input['is_tugas']); 
          $kecamatan_id = $input['kecamatan_id']; 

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

          $profil = $kasatpel->create([
            'nrk' => $data->NRK,
            'nama' => $data->NAMA,   //map to user->name
            'email' => $email,
            'ponsel' => $ponsel, //map to user->ponsel
            'alamat' => $alamat,
            'kode_skpd' => $data->KODEUNIT_SIPKD,
            'jabatan' => $data->NAJABL,
            'eselon' => $data->NESELON,
            'pangkat' => $data->NAPANG,
            'is_tugas' => $is_tugas,
            'kecamatan_id' => $kecamatan_id
          ]);
          $profil->secret = str_random(10);  //buat random string 10 karakter untuk password
          //buat user baru dengan username nrk

          // jika sebelumnya ada dan kode skpd berbeda makan update
          $kasatpelRole = Role::where('name', config('pkt.role_kasatpel', 'kasatpel'))->first();
          if($current){
            if ($data->KODEUNIT_SIPKD != $kode_skpd || $tahun != $this_year) {
              $login = $user->where('id', $current->id)->update([
                'ponsel' => $ponsel,
                'alamat' => $alamat,
                'email' => $email,
                'password' => bcrypt($profil->secret),
                'active' => true,
                'profil_id' => $profil->id,
                'profil_type' => ProfilKasatpel::class,
                'is_tugas' => $is_tugas,
              ]);
            }
            if ($kasatpelRole) {
              DB::table('role_user')->where('user_id', $current->id)->update([
                'role_id' => $kasatpelRole->id,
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
              'profil_type' => ProfilKasatpel::class,
              'is_tugas' => $is_tugas,
            ]);

            //@fix nama role kasatpel sebaiknya diambil dari config
            if ($kasatpelRole) {
              $login->roles()->save($kasatpelRole);
            }
          }

          return $profil;
        } catch (\Exception $ex) {
          \Log::debug('Tambah kasatpel oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
          throw new GeneralException('Registrasi kasatpel tidak dapat diproses! ' . $ex->getMessage());
        }

        return false;
      });

      if ($proses) {
        //kirim username dan password ke email kasatpel tersebut
        event(new KasatpelRegistered($proses));
        return true;
      }

    }
    return false;
  }

  public function activate($id)
  {
    $kasatpel = $this->model->find($id);
    if ($kasatpel)
    {
      $kasatpel->update(['active', true]);
      $user = $kasatpel->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    // return $kasatpel ? $kasatpel->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $kasatpel = $this->model->find($id);
    if ($kasatpel)
    {
      $kasatpel->update(['active', false]);
      $user = $kasatpel->user;
      if ($user) $user->update(['active', false]);
      return true;
    }
    return false;
    // return $kasatpel ? $kasatpel->update(['active', false]) : null;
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

      /** @var ProfilKasatpel[] $kasatpel */
      $kasatpel = $query->get();

      foreach ($kasatpel as $item) {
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

  public function save(ProfilKasatpel $kasatpel, array $input, UploadedFile $image = null)
  {
    // if ($kasatpel->exists) { //do not save empty record
    //   if (!Gate::check('Manage Kasatpel SKPD')) {
    //     throw new GeneralException(__('exceptions.backend.kasatpel.save'));
    //   }
    // }

    DB::transaction(function () use ($kasatpel, $input, $image) {
      // dd($input);
      if (!$kasatpel->save()) {
        throw new GeneralException('Data Kasatpel tidak bisa disimpan!');
      }
      try {
        $user = new User();
        $kasatpel = new ProfilKasatpel();
        if (isset($input['password']) && !empty($input['password'])) {
          $user->password = Hash::make($input['password']);
        }
        if($user->password){
          
          $user->where('username', $input['nrk'])
              ->update(['password' => $user->password]);
        }
        if ($input['email']) {
          $user->where('username', $input['nrk'])
            ->update(['email' => $input['email']]);
        }
        if ($input['ponsel']) {
          $user->where('username', $input['nrk'])
            ->update(['ponsel' => $input['ponsel']]);
        }
        // dd($input['is_tugas']);
        if ($input['is_tugas']) {
          $kasatpel->where('nrk', $input['nrk'])
            ->update(['is_tugas' => $input['is_tugas']]);
        }
      } catch (\Exception $e) {
        throw new GeneralException('Data Kasatpel tidak bisa disimpan!!'.$input['is_tugas'].' NRK:'.$input['nrk']);
      }
      // try {
      //   // Photo image is only on User model
      //   /** @var Media $currentPhotoImage */
      //   $currentPhotoImage = $kasatpel->user->getMedia('avatar image')->first();

      //   // Delete current image if replaced or delete asking
      //   if ($currentPhotoImage && ($image || !$input['has_photo_image'])) {
      //     $currentPhotoImage->delete();
      //   }

      //   if ($image) {
      //     $kasatpel->user->addMedia($image)
      //       ->toMediaCollection('avatar image');
      //   }
      // } catch (\Exception $e) {
      //   throw new GeneralException('Photo Kasatpel tidak bisa disimpan!');
      // }

      return true;
    });

    return true;
  }

  /**
   * @param ProfilKasatpel $kasatpel
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(ProfilKasatpel $kasatpel)
  {
    if (!$kasatpel->delete()) {
      throw new GeneralException('Error Delete Kasatpel');
    }

    return true;
  }

}
