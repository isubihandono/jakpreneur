<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Events\AdminBankDkiRegistered;
use App\Models\ProfilAdminBankDki;
use App\Repositories\Contracts\ProfilAdminBankDkiRepository;

/**
 * Class EloquentKasatpelRepository.
 */
class EloquentProfilAdminBankDkiRepository extends EloquentBaseRepository implements ProfilAdminBankDkiRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param ProfilAdminBankDki
   */
  public function __construct(ProfilAdminBankDki $admin_bank_dki)
  {
    parent::__construct($admin_bank_dki);
  }

  public function store(array $input)
  {
    $proses = DB::transaction(function () use ($input) {
      try {
        $admin_bank_dki = new ProfilAdminBankDki();
        $user = new User();

        $profil = $admin_bank_dki->create([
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
          'profil_type' => ProfilAdminBankDki::class,
        ]);
        //@fix nama role Admin Bank DKI sebaiknya diambil dari config
        $admin_bank_dki = Role::where('name', config('pkt.role_admin_bank_dki', 'adminbankdki'))->first();
        if ($admin_bank_dki) {
          $login->roles()->save($admin_bank_dki);
        }

        return $profil;
      } catch (\Exception $ex) {
        \Log::debug('Tambah Admin Bank DKI oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
        throw new GeneralException('Registrasi Admin Bank DKI tidak dapat diproses! ' . $ex->getMessage());
      }

      return false;
    });

    if ($proses) {
      //kirim username dan password ke email Admin tersebut
      event(new AdminBankDkiRegistered($proses));
      return true;
    }
    return false;
  }

  public function activate($id)
  {
    $admin_bank_dki = $this->model->find($id);
    if ($admin_bank_dki) {
      $admin_bank_dki->update(['active', true]);
      $user = $admin_bank_dki->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    // return $admin_bank_dki ? $admin_bank_dki->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $admin_bank_dki = $this->model->find($id);
    if ($admin_bank_dki) {
      $admin_bank_dki->update(['active', false]);
      $user = $admin_bank_dki->user;
      if ($user) $user->update(['active', false]);
      return true;
    }
    // return $admin_bank_dki ? $admin_bank_dki->update(['active', false]) : null;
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

      /** @var ProfilAdminBankDki[] $admin_bank_dki */
      $admin_bank_dki = $query->get();

      foreach ($admin_bank_dki as $item) {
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

  public function save(ProfilAdminBankDki $admin_bank_dki, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($admin_bank_dki, $input, $image) {
      if (!$admin_bank_dki->save()) {
        throw new GeneralException('Data Admin Bank DKI tidak bisa disimpan!');
      }
      return true;
    });

    return true;
  }

  /**
   * @param ProfilAdminBankDki $admin_bank_dki
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(ProfilAdminBankDki $admin_bank_dki)
  {
    if (!$admin_bank_dki->delete()) {
      throw new GeneralException('Error Delete Admin Bank DKI');
    }

    return true;
  }
}
