<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Events\PusdiklatRegistered;
use App\Models\ProfilPusdiklat;
use App\Repositories\Contracts\ProfilPusdiklatRepository;

class EloquentProfilPusdiklatRepository extends EloquentBaseRepository implements ProfilPusdiklatRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param ProfilPusdiklat
   */
  public function __construct(ProfilPusdiklat $pusdiklat)
  {
    parent::__construct($pusdiklat);
  }

  public function store(array $input)
  {
    $proses = DB::transaction(function () use ($input) {
      try {
        $pusdiklat = new ProfilPusdiklat();
        $user = new User();

        $profil = $pusdiklat->create([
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
          'profil_type' => ProfilPusdiklat::class,
        ]);
        $pusdiklat = Role::where('name', config('pkt.role_pusdiklat', 'pusdiklat'))->first();
        if ($pusdiklat) {
          $login->roles()->save($pusdiklat);
        }

        return $profil;
      } catch (\Exception $ex) {
        \Log::debug('Tambah Pusdiklat oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
        throw new GeneralException('Registrasi Pusdiklat tidak dapat diproses! ' . $ex->getMessage());
      }

      return false;
    });

    if ($proses) {
      //kirim username dan password ke email Admin tersebut
      event(new PusdiklatRegistered($proses));
      return true;
    }
    return false;
  }

  public function activate($id)
  {
    $pusdiklat = $this->model->find($id);
    if ($pusdiklat) {
      $pusdiklat->update(['active', true]);
      $user = $pusdiklat->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    
  }

  public function deactivate($id)
  {
    $pusdiklat = $this->model->find($id);
    if ($pusdiklat) {
      $pusdiklat->update(['active', false]);
      $user = $pusdiklat->user;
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

      /** @var ProfilPusdiklat[] $pusdiklat */
      $pusdiklat = $query->get();

      foreach ($pusdiklat as $item) {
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

  public function save(ProfilPusdiklat $pusdiklat, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($pusdiklat, $input, $image) {
      if (!$pusdiklat->save()) {
        throw new GeneralException('Data Pusdiklat tidak bisa disimpan!');
      }
      return true;
    });

    return true;
  }

  public function destroy(ProfilPusdiklat $pusdiklat)
  {
    if (!$pusdiklat->delete()) {
      throw new GeneralException('Error Delete Pusdiklat');
    }

    return true;
  }
}
