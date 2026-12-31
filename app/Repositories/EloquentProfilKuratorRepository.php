<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Events\KuratorRegistered;
use App\Models\ProfilKurator;
use App\Repositories\Contracts\ProfilKuratorRepository;

/**
 * Class EloquentKuratorRepository.
 */
class EloquentProfilKuratorRepository extends EloquentBaseRepository implements ProfilKuratorRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param ProfilKurator
   */
  public function __construct(ProfilKurator $kurator)
  {
    parent::__construct($kurator);
  }

  public function store(array $input)
  {
    $proses = DB::transaction(function () use ($input) {
      try {
        $kurator = new ProfilKurator();
        $user = new User();

        $profil = $kurator->create([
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
          'profil_type' => ProfilKurator::class,
        ]);
        //@fix nama role Kurator sebaiknya diambil dari config
        $kurator = Role::where('name', config('pkt.role_kurator', 'kurator'))->first();
        if ($kurator) {
          $login->roles()->save($kurator);
        }

        return $profil;
      } catch (\Exception $ex) {
        \Log::debug('Tambah Kurator oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
        throw new GeneralException('Registrasi Kurator tidak dapat diproses! ' . $ex->getMessage());
      }

      return false;
    });

    if ($proses) {
      //kirim username dan password ke email Admin tersebut
      event(new KuratorRegistered($proses));
      return true;
    }
    return false;
  }

  public function activate($id)
  {
    $kurator = $this->model->find($id);
    if ($kurator) {
      $kurator->update(['active', true]);
      $user = $kurator->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    // return $kurator ? $kurator->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $kurator = $this->model->find($id);
    if ($kurator) {
      $kurator->update(['active', false]);
      $user = $kurator->user;
      if ($user) $user->update(['active', false]);
      return true;
    }
    // return $kurator ? $kurator->update(['active', false]) : null;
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

      /** @var ProfilKurator[] $kurator */
      $kurator = $query->get();

      foreach ($kurator as $item) {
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

  public function save(ProfilKurator $kurator, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($kurator, $input, $image) {
      if (!$kurator->save()) {
        throw new GeneralException('Data Kurator tidak bisa disimpan!');
      }
      return true;
    });

    return true;
  }

  /**
   * @param ProfilKurator $kurator
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(ProfilKurator $kurator)
  {
    if (!$kurator->delete()) {
      throw new GeneralException('Error Delete Kurator');
    }

    return true;
  }
}
