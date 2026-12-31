<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
// use App\Events\PenerimaBantuanRegistered;
use App\Models\PenerimaBantuan;
use App\Repositories\Contracts\PenerimaBantuanRepository;

/**
 * Class EloquentKasatpelRepository.
 */
class EloquentPenerimaBantuanRepository extends EloquentBaseRepository implements PenerimaBantuanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PenerimaBantuan
   */
  public function __construct(PenerimaBantuan $penerima_bantuan)
  {
    parent::__construct($penerima_bantuan);
  }

  public function store(array $input)
  {
    $proses = DB::transaction(function () use ($input) {
      try {
        $penerima_bantuan = new PenerimaBantuan();
        $user = new User();

        $profil = $penerima_bantuan->create([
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
          'profil_type' => PenerimaBantuan::class,
        ]);
       
        $penerima_bantuan = Role::where('name', config('pkt.role_penerima_bantuan', 'penerimabantuan'))->first();
        if ($penerima_bantuan) {
          $login->roles()->save($penerima_bantuan);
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
      event(new PenerimaBantuanRegistered($proses));
      return true;
    }
    return false;
  }

  public function activate($id)
  {
    $penerima_bantuan = $this->model->find($id);
    if ($penerima_bantuan) {
      $penerima_bantuan->update(['active', true]);
      $user = $penerima_bantuan->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    
  }

  public function deactivate($id)
  {
    $penerima_bantuan = $this->model->find($id);
    if ($penerima_bantuan) {
      $penerima_bantuan->update(['active', false]);
      $user = $penerima_bantuan->user;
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

      
      $penerima_bantuan = $query->get();

      foreach ($penerima_bantuan as $item) {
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

  public function save(PenerimaBantuan $penerima_bantuan, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($penerima_bantuan, $input, $image) {
      if (!$penerima_bantuan->save()) {
        throw new GeneralException('tidak bisa disimpan!');
      }
      return true;
    });

    return true;
  }

  
  public function destroy(PenerimaBantuan $penerima_bantuan)
  {
    if (!$penerima_bantuan->delete()) {
      throw new GeneralException('Error Delete');
    }

    return true;
  }
}
