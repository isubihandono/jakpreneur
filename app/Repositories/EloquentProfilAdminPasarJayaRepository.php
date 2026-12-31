<?php

namespace App\Repositories;

use App\Events\AdminPasarJayaRegistered;
use Gate, DB;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\ProfilAdminPasarJaya;
use App\Repositories\Contracts\ProfilAdminPasarJayaRepository;

/**
 * Class EloquentKasatpelRepository.
 */
class EloquentProfilAdminPasarJayaRepository extends EloquentBaseRepository implements ProfilAdminPasarJayaRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param ProfilAdminPasarJaya
   */
  public function __construct(ProfilAdminPasarJaya $admin_pasar_jaya)
  {
    parent::__construct($admin_pasar_jaya);
  }

  public function store(array $input)
  {
    $proses = DB::transaction(function () use ($input) {
      try {
        $admin_pasar_jaya = new ProfilAdminPasarJaya();
        $user = new User();

        $profil = $admin_pasar_jaya->create([
          'username' => $input['username'],
          'nama' => $input['nama'],
          'email' => $input['email'],
          'ponsel' => $input['ponsel']
        ]);
        // $profil->secret = 'jakarta';  //buat random string 10 karakter untuk password
        $profil->secret = str_random(10);  //buat random string 10 karakter untuk password
        //buat user baru dengan username
        $login = $user->create([
          'name' => $input['nama'],
          'username' => $input['username'],
          'ponsel' => $input['ponsel'],
          'email' => $input['email'],
          'email_verified_at' => now(),
          'password' => bcrypt($profil->secret),
          'active' => true,
          'locale' => app()->getLocale(),
          'timezone' => config('app.timezone'),
          'profil_id' => $profil->id,
          'profil_type' => ProfilAdminPasarJaya::class,
        ]);
        //@fix nama role Admin Pasar jaya sebaiknya diambil dari config
        $admin_pasar_jaya = Role::where('name', config('pkt.role_admin_pasar_jaya', 'adminpasarjaya'))->first();
        if ($admin_pasar_jaya) {
          $login->roles()->save($admin_pasar_jaya);
        }

        return $profil;
      } catch (\Exception $ex) {
        \Log::debug('Tambah Admin Pasar Jaya oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
        throw new GeneralException('Registrasi Admin Pasar Jaya tidak dapat diproses! ' . $ex->getMessage());
      }

      return false;
    });

    if ($proses) {
      //kirim username dan password ke email Admin tersebut
      event(new AdminPasarJayaRegistered($proses));
      return true;
    }
    return false;
  }

  public function activate($id)
  {
    $admin_pasar_jaya = $this->model->find($id);
    if ($admin_pasar_jaya) {
      $admin_pasar_jaya->update(['active', true]);
      $user = $admin_pasar_jaya->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
  }

  public function deactivate($id)
  {
    $admin_pasar_jaya = $this->model->find($id);
    if ($admin_pasar_jaya) {
      $admin_pasar_jaya->update(['active', false]);
      $user = $admin_pasar_jaya->user;
      if ($user) $user->update(['active', false]);
      return true;
    }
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

      /** @var ProfilAdminPasarJaya[] $admin_pasar_jaya */
      $admin_pasar_jaya = $query->get();

      foreach ($admin_pasar_jaya as $item) {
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
        $this->syncActiveUser($ids, true);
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
        $this->syncActiveUser($ids, false);
        return true;
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  private function syncActiveUser(array $ids, $status)
  {
    DB::transaction(function () use ($ids, $status) {
      $items = $this->query()->whereIn('id', $ids)
        ->get();
      $items->each(function ($item) {
        $user = $item->user;
        if ($user && isset($user->active)) {
          $user->update(['active' => $status]);
        }
      });
    });
  }

  public function save(ProfilAdminPasarJaya $admin_pasar_jaya, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($admin_pasar_jaya, $input, $image) {
      if (!$admin_pasar_jaya->save()) {
        throw new GeneralException('Data Admin Pasar Jaya tidak bisa disimpan!');
      }
      return true;
    });

    return true;
  }

  /**
   * @param ProfilAdminPasarJaya $admin_pasar_jaya
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(ProfilAdminPasarJaya $admin_pasar_jaya)
  {
    if (!$admin_pasar_jaya->delete()) {
      throw new GeneralException('Error Delete Admin Pasar Jaya');
    }

    return true;
  }
}
