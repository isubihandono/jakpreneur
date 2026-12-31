<?php

namespace App\Repositories;

use App\Events\AdminBpkRegistered;
use App\Events\AdminPasarJayaRegistered;
use Gate, DB;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\ProfilAdminBpk;
use App\Repositories\Contracts\ProfilBpkRepository;

/**
 * Class EloquentKasatpelRepository.
 */
class EloquentProfilBpkRepository extends EloquentBaseRepository implements ProfilBpkRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param ProfilAdminBpk
   */
  public function __construct(ProfilAdminBpk $admin_bpk)
  {
    parent::__construct($admin_bpk);
  }

  public function store(array $input)
  {
    $proses = DB::transaction(function () use ($input) {
      try {
        $admin_bpk = new ProfilAdminBpk();
        $user = new User();

        $profil = $admin_bpk->create([
          'username' => $input['username'],
          'nama' => $input['nama'],
          'email' => $input['email'],
          'ponsel' => $input['ponsel']
        ]);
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
          'profil_type' => ProfilAdminBpk::class,
        ]);
        //@fix nama role Admin BPK sebaiknya diambil dari config
        $admin_bpk = Role::where('name', config('pkt.role_admin_bpk', 'adminbpk'))->first();
        if ($admin_bpk) {
          $login->roles()->save($admin_bpk);
        }

        return $profil;
      } catch (\Exception $ex) {
        \Log::debug('Tambah Admin BPK oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
        throw new GeneralException('Registrasi Admin BPK tidak dapat diproses! ' . $ex->getMessage());
      }

      return false;
    });

    if ($proses) {
      //kirim username dan password ke email Admin tersebut
      event(new AdminBpkRegistered($proses));
      return true;
    }
    return false;
  }

  public function activate($id)
  {
    $admin_bpk = $this->model->find($id);
    if ($admin_bpk) {
      $admin_bpk->update(['active', true]);
      $user = $admin_bpk->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
  }

  public function deactivate($id)
  {
    $admin_bpk = $this->model->find($id);
    if ($admin_bpk) {
      $admin_bpk->update(['active', false]);
      $user = $admin_bpk->user;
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

      /** @var ProfilAdminBpk[] $admin_bpk */
      $admin_bpk = $query->get();

      foreach ($admin_bpk as $item) {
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
      $items->each(function ($item) use ($status){
        $user = $item->user;
        if ($user && isset($user->active)) {
          $user->update(['active' => $status]);
        }
      });
    });
  }

  public function save(ProfilAdminBpk $admin_bpk, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($admin_bpk, $input, $image) {
      if (!$admin_bpk->save()) {
        throw new GeneralException('Data Admin BPK tidak bisa disimpan!');
      }
      return true;
    });

    return true;
  }

  /**
   * @param ProfilAdminBpk $admin_bpk
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(ProfilAdminBpk $admin_bpk)
  {
    if (!$admin_bpk->delete()) {
      throw new GeneralException('Error Delete Admin BPK');
    }

    return true;
  }
}
