<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Role;
use App\Models\User;
use App\Models\ProfilAdmin;
use App\Services\SimpegApi;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\ProfilAdminUmkmRepository;
use App\Models\Skpd;
use App\Events\AdminRegistered;

/**
 * Class EloquentKasatpelRepository.
 */
class EloquentProfilAdminUmkmRepository extends EloquentBaseRepository implements ProfilAdminUmkmRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param ProfilAdmin                                              $admin_umkm
   */
  public function __construct(ProfilAdmin $admin_umkm)
  {
    parent::__construct($admin_umkm);
  }

  public function store(array $input, $need_validate = false)
  {
    $simpeg = new SimpegApi();
    $result = $simpeg->getPegawai($input['nrk']);
    if (!empty($result) && $result['status']) //jika ada data return
    {
      //daftarkan sebagai Admin UMKM baru
      $data = $result['data'];
      $proses = DB::transaction(function () use ($data, $input) {
        //simpan skpd incase belum masuk
        try {
          $skpd = Skpd::firstOrCreate(['kode' => $data->KODEUNIT_SIPKD, 'nama' => $data->NALOKL]);
        } catch (\Exception $th) {
          //do nothing
        }
        try {
          $admin_umkm = new ProfilAdmin();
          $user = new User();

          $email = empty($input['email']) ? $data->EMAIL : $input['email'];
          $ponsel = empty($input['ponsel']) ? $data->NOHP : $input['ponsel'];
          $alamat = empty($input['alamat']) ? $data->ALAMAT : $input['alamat'];
          $profil = $admin_umkm->create([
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
              //@fix nama role Admin SKPD sebaiknya diambil dari config
          $admin_umkm_role = Role::where('name', config('pkt.role_admin_umkm', 'adminumkm'))->first();
          if ($admin_umkm_role) {
            $login->roles()->save($admin_umkm_role);
          }

          return $profil;
        } catch (\Exception $ex) {
          \Log::debug('Tambah Admin UMKM oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
          throw new GeneralException('Registrasi Admin UMKM tidak dapat diproses! ' . $ex->getMessage());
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

  public function activate($id)
  {
    $admin_umkm = $this->model->find($id);
    if ($admin_umkm)
    {
      $admin_umkm->update(['active', true]);
      $user = $admin_umkm->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    // return $admin_umkm ? $admin_umkm->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $admin_umkm = $this->model->find($id);
    if ($admin_umkm)
    {
      $admin_umkm->update(['active', false]);
      $user = $admin_umkm->user;
      if ($user) $user->update(['active', false]);
      return true;
    }
    // return $admin_umkm ? $admin_umkm->update(['active', false]) : null;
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

      /** @var ProfilAdmin[] $admin_umkm */
      $admin_umkm = $query->get();

      foreach ($admin_umkm as $item) {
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

  public function save(ProfilAdmin $admin_umkm, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($admin_umkm, $input, $image) {
      if (!$admin_umkm->save()) {
        throw new GeneralException('Data Admin SKPD tidak bisa disimpan!');
      }
      return true;
    });

    return true;
  }

  /**
   * @param ProfilAdmin $admin_umkm
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(ProfilAdmin $admin_umkm)
  {
    if (!$admin_umkm->delete()) {
      throw new GeneralException('Error Delete Admin UMKM');
    }

    return true;
  }

}
