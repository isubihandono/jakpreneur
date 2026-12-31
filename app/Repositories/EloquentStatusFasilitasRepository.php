<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Events\StatusFasilitasRegistered;
use App\Models\StatusFasilitas;
use App\Repositories\Contracts\StatusFasilitasRepository;

/**
 * Class EloquentKasatpelRepository.
 */
class EloquentStatusFasilitasRepository extends EloquentBaseRepository implements StatusFasilitasRepository
{
  
  public function __construct(StatusFasilitas $status_fasilitas)
  {
    parent::__construct($status_fasilitas);
  }

  public function store(array $input)
  {
    $proses = DB::transaction(function () use ($input) {
      try {
        $status_fasilitas = new StatusFasilitas();
        $user = new User();

        $profil = $status_fasilitas->create([
          'nik' => $input['nik'], 
          'nama_penyewa' => $input['nama_penyewa'],
          'kode_lokasi' => $input['kode_lokasi'],
          'lokasi_usaha' => $input['lokasi_usaha'],
          'kota_administrasi' => $input['kota_administrasi'],
          'keterangan' => $input['keterangan'],
          'status_sewa' => $input['status_sewa'],
          'username' => $input['username'],
          'nama' => $input['nama'],
          'email' => $input['email'],
          'ponsel' => $input['ponsel']
        ]);
        // $profil->secret = 'jakarta';  //buat random string 10 karakter untuk password
        $profil->secret = str_random(10);  //buat random string 10 karakter untuk password
        //buat user baru dengan username
        $login = $user->create([
          'nik' => $input['nik'],
          'nama_penyewa' => $input['nama_penyewa'],
          'kode_lokasi' => $input['kode_lokasi'],
          'lokasi_usaha' => $input['lokasi_usaha'],
          'kota_administrasi' => $input['kota_administrasi'],
          'keterangan' => $input['keterangan'],
          'keterangan' => $input['nama'],
          'email_verified_at' => now(),
          'password' => bcrypt($profil->secret),
          'active' => true,
          'locale' => app()->getLocale(),
          'timezone' => config('app.timezone'),
          'profil_id' => $profil->id,
          //'profil_type' => ProfilAdminBankDki::class,
        ]);
        //@fix nama role Admin Bank DKI sebaiknya diambil dari config
        $status_fasilitas = Role::where('name', config('pkt.status_fasilitas', 'statusfasilitas'))->first();
        if ($status_fasilitas) {
          $login->roles()->save($status_fasilitas);
        }

        return $profil;
      } catch (\Exception $ex) {
        \Log::debug('Administrator tidak dapat diproses. ' . $ex->getMessage());
        throw new GeneralException('tidak dapat diproses! ' . $ex->getMessage());
      }

      return false;
    });

    if ($proses) {
      //kirim username dan password ke email Admin tersebut
      event(new StatusFasilitasRegistered($proses));
      return true;
    }
    return false;
  }

  public function activate($id)
  {
    $status_fasilitas = $this->model->find($id);
    if ($status_fasilitas) {
      $status_fasilitas->update(['active', true]);
      $user = $status_fasilitas->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    }

  public function deactivate($id)
  {
    $status_fasilitas = $this->model->find($id);
    if ($status_fasilitas) {
      $status_fasilitas->update(['active', false]);
      $user = $status_fasilitas->user;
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

      $status_fasilitas = $query->get();

      foreach ($status_fasilitas as $item) {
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

  public function save(StatusFasilitas $status_fasilitas, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($status_fasilitas, $input, $image) {
      if (!$status_fasilitas->save()) {
        throw new GeneralException('Data tidak bisa disimpan!');
      }
      return true;
    });

    return true;
  }

  public function destroy(StatusFasilitas $status_fasilitas)
  {
    if (!$status_fasilitas->delete()) {
      throw new GeneralException('Error ');
    }

    return true;
  }
}
