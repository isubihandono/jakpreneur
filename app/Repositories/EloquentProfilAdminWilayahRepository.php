<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Role;
use App\Models\User;
use App\Models\ProfilAdmin;
use App\Services\SimpegApi;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\ProfilAdminWilayahRepository;
use App\Models\Skpd;
use App\Events\AdminRegistered;

/**
 * Class EloquentKasatpelRepository.
 */
class EloquentProfilAdminWilayahRepository extends EloquentBaseRepository implements ProfilAdminWilayahRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param ProfilAdmin                                              $admin_wilayah
   */
  public function __construct(ProfilAdmin $admin_wilayah)
  {
    parent::__construct($admin_wilayah);
  }

  public function store(array $input, $need_validate = false)
  {
    $simpeg = new SimpegApi();
    $result = $simpeg->getPegawai($input['nrk']);
    if (!empty($result) && $result['status']) //jika ada data return
    {
      //daftarkan sebagai Admin Wilayah baru
      $data = $result['data'];
      $proses = DB::transaction(function () use ($data, $input) {
        //simpan skpd incase belum masuk
        try {
          $wilayah = substr($data->KODEUNIT_SIPKD, 5, 1);
          $skpd = Skpd::firstOrCreate(['kode' => $data->KODEUNIT_SIPKD, 'nama' => $data->NALOKL, 'wilayah' => $wilayah]);
        } catch (\Exception $th) {
          //do nothing
        }
        try {
          $admin_wilayah = new ProfilAdmin();
          $user = new User();

          $email = empty($input['email']) ? $data->EMAIL : $input['email'];
          $ponsel = empty($input['ponsel']) ? $data->NOHP : $input['ponsel'];
          $alamat = empty($input['alamat']) ? $data->ALAMAT : $input['alamat'];
          $profil = $admin_wilayah->create([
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
          $admin_wilayah = Role::where('name', config('pkt.role_admin_wilayah', 'adminwilayah'))->first();
          if ($admin_wilayah) {
            $login->roles()->save($admin_wilayah);
          }

          return $profil;
        } catch (\Exception $ex) {
          \Log::debug('Tambah Admin Wilayah oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
          throw new GeneralException('Registrasi Admin Wilayah tidak dapat diproses! ' . $ex->getMessage());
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
    $admin_wilayah = $this->model->find($id);
    if ($admin_wilayah)
    {
      $admin_wilayah->update(['active', true]);
      $user = $admin_wilayah->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    // return $admin_wilayah ? $admin_wilayah->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $admin_wilayah = $this->model->find($id);
    if ($admin_wilayah)
    {
      $admin_wilayah->update(['active', false]);
      $user = $admin_wilayah->user;
      if ($user) $user->update(['active', false]);
      return true;
    }
    // return $admin_wilayah ? $admin_wilayah->update(['active', false]) : null;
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

      /** @var ProfilAdmin[] $admin_wilayah */
      $admin_wilayah = $query->get();

      foreach ($admin_wilayah as $item) {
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

  public function save(ProfilAdmin $admin_wilayah, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($admin_wilayah, $input, $image) {
      if (!$admin_wilayah->save()) {
        throw new GeneralException('Data Admin SKPD tidak bisa disimpan!');
      }
      return true;
    });

    return true;
  }

  /**
   * @param ProfilAdmin $admin_wilayah
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(ProfilAdmin $admin_wilayah)
  {
    if (!$admin_wilayah->delete()) {
      throw new GeneralException('Error Delete Admin Wilayah');
    }

    return true;
  }

}
