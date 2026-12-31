<?php

namespace App\Repositories;

use App\Events\AdminPtspRegistered;
use Gate, DB;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\ProfilAdminPtsp;
use App\Repositories\Contracts\ProfilAdminPtspRepository;

/**
 * Class EloquentKasatpelRepository.
 */
class EloquentProfilAdminPtspRepository extends EloquentBaseRepository implements ProfilAdminPtspRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param ProfilAdminPtsp
   */
  public function __construct(ProfilAdminPtsp $admin_ptsp)
  {
    parent::__construct($admin_ptsp);
  }

  public function store(array $input)
  {
    $proses = DB::transaction(function () use ($input) {
      try {
        $admin_ptsp = new ProfilAdminPtsp();
        $user = new User();

        $profil = $admin_ptsp->create([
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
          'profil_type' => ProfilAdminPtsp::class,
        ]);
        //@fix nama role Admin PTSP sebaiknya diambil dari config
        $admin_ptsp = Role::where('name', config('pkt.role_admin_ptsp', 'adminptsp'))->first();
        if ($admin_ptsp) {
          $login->roles()->save($admin_ptsp);
        }

        return $profil;
      } catch (\Exception $ex) {
        \Log::debug('Tambah Admin PTSP oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
        throw new GeneralException('Registrasi Admin PTSP tidak dapat diproses! ' . $ex->getMessage());
      }

      return false;
    });

    if ($proses) {
      //kirim username dan password ke email Admin tersebut
      event(new AdminPtspRegistered($proses));
      return true;
    }
    return false;
  }

  public function activate($id)
  {
    $admin_ptsp = $this->model->find($id);
    if ($admin_ptsp) {
      $admin_ptsp->update(['active', true]);
      $user = $admin_ptsp->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    // return $admin_ptsp ? $admin_ptsp->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $admin_ptsp = $this->model->find($id);
    if ($admin_ptsp) {
      $admin_ptsp->update(['active', false]);
      $user = $admin_ptsp->user;
      if ($user) $user->update(['active', false]);
      return true;
    }
    // return $admin_ptsp ? $admin_ptsp->update(['active', false]) : null;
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

      /** @var ProfilAdminPtsp[] $admin_ptsp */
      $admin_ptsp = $query->get();

      foreach ($admin_ptsp as $item) {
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

  public function save(ProfilAdminPtsp $admin_ptsp, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($admin_ptsp, $input, $image) {
      if (!$admin_ptsp->save()) {
        throw new GeneralException('Data Admin PTSP tidak bisa disimpan!');
      }
      return true;
    });

    return true;
  }

  /**
   * @param ProfilAdminPtsp $admin_ptsp
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(ProfilAdminPtsp $admin_ptsp)
  {
    if (!$admin_ptsp->delete()) {
      throw new GeneralException('Error Delete Admin PTSP');
    }

    return true;
  }
}
