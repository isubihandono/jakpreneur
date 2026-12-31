<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Events\DataKurasiRegistered;
use App\Models\DataKurasi;
use App\Repositories\Contracts\DataKurasiRepository;

/**
 * Class EloquentKasatpelRepository.
 */
class EloquentDataKurasiRepository extends EloquentBaseRepository implements DataKurasiRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param DataKurasi
   */
  public function __construct(DataKurasi $data_kurasi)
  {
    parent::__construct($data_kurasi);
  }

  public function store(array $input)
  {
    $proses = DB::transaction(function () use ($input) {
      try {
        $data_kurasi = new DataKurasi();
        $user = new User();

        $profil = $data_kurasi->create([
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
          'profil_type' => DataKurasi::class,
        ]);
       
        $data_kurasi = Role::where('name', config('pkt.role_data_kurasi', 'data_kurasi'))->first();
        if ($data_kurasi) {
          $login->roles()->save($data_kurasi);
        }

        return $profil;
      } catch (\Exception $ex) {
        \Log::debug('Tambah Administrator tidak dapat diproses. ' . $ex->getMessage());
        throw new GeneralException('Registrasi tidak dapat diproses! ' . $ex->getMessage());
      }

      return false;
    });

    if ($proses) {
      //kirim username dan password ke email Admin tersebut
      event(new DataKurasiRegistered($proses));
      return true;
    }
    return false;
  }

  public function activate($id)
  {
    $data_kurasi = $this->model->find($id);
    if ($data_kurasi) {
      $data_kurasi->update(['active', true]);
      $user = $data_kurasi->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    
  }

  public function deactivate($id)
  {
    $data_kurasi = $this->model->find($id);
    if ($data_kurasi) {
      $data_kurasi->update(['active', false]);
      $user = $data_kurasi->user;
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

      
      $data_kurasi = $query->get();

      foreach ($data_kurasi as $item) {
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

  public function save(DataKurasi $data_kurasi, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($data_kurasi, $input, $image) {
      if (!$data_kurasi->save()) {
        throw new GeneralException('tidak bisa disimpan!');
      }
      return true;
    });

    return true;
  }

  
  public function destroy(DataKurasi $data_kurasi)
  {
    if (!$data_kurasi->delete()) {
      throw new GeneralException('Error Delete');
    }

    return true;
  }
}
