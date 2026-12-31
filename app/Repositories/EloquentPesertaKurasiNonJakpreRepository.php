<?php

namespace App\Repositories;

use App\Events\PesertaKurasiNonJakpreRegistered;
// use App\Events\AdminPasarJayaRegistered;
use Gate, DB;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\PesertaKurasiNonJakpre;
use App\Repositories\Contracts\PesertaKurasiNonJakpreRepository;

/**
 * Class EloquentKasatpelRepository.
 */
class EloquentPesertaKurasiNonJakpreRepository extends EloquentBaseRepository implements PesertaKurasiNonJakpreRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PesertaKurasiNonJakpre
   */
  public function __construct(PesertaKurasiNonJakpre $pesertakurasinonjakpre)
  {
    parent::__construct($pesertakurasinonjakpre);
  }

  public function store(array $input)
  {
    $proses = DB::transaction(function () use ($input) {
      try {
        $pesertakurasinonjakpre = new PesertaKurasiNonJakpre();
        $user = new User();

        $profil = $pesertakurasinonjakpre->create([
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
          'profil_type' => PesertaKurasiNonJakpre::class,
        ]);
       
        $pesertakurasinonjakpre = Role::where('name', config('pkt.role_pesertakurasinonjakpre', 'pesertakurasinonjakpre'))->first();
        if ($pesertakurasinonjakpre) {
          $login->roles()->save($pesertakurasinonjakpre);
        }

        return $profil;
      } catch (\Exception $ex) {
        \Log::debug('Tambah pesertakurasinonjakpre oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
        throw new GeneralException('Registrasi pesertakurasinonjakpre tidak dapat diproses! ' . $ex->getMessage());
      }

      return false;
    });

    if ($proses) {
      //kirim username dan password ke email Admin tersebut
      event(new PesertaKurasiNonJakpreRegistered($proses));
      return true;
    }
    return false;
  }

  public function activate($id)
  {
    $pesertakurasinonjakpre = $this->model->find($id);
    if ($pesertakurasinonjakpre) {
      $pesertakurasinonjakpre->update(['active', true]);
      $user = $pesertakurasinonjakpre->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
  }

  public function deactivate($id)
  {
    $pesertakurasinonjakpre = $this->model->find($id);
    if ($pesertakurasinonjakpre) {
      $pesertakurasinonjakpre->update(['active', false]);
      $user = $pesertakurasinonjakpre->user;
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

      /** @var PesertaKurasiNonJakpre[] $pesertakurasinonjakpre */
      $pesertakurasinonjakpre = $query->get();

      foreach ($pesertakurasinonjakpre as $item) {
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

  public function save(PesertaKurasiNonJakpre $pesertakurasinonjakpre, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($pesertakurasinonjakpre, $input, $image) {
      if (!$pesertakurasinonjakpre->save()) {
        throw new GeneralException('Data PESERTA NON KURASI tidak bisa disimpan!');
      }
      return true;
    });

    return true;
  }

  /**
   * @param PesertaKurasiNonJakpre $pesertakurasinonjakpre
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PesertaKurasiNonJakpre $pesertakurasinonjakpre)
  {
    if (!$pesertakurasinonjakpre->delete()) {
      throw new GeneralException('Error Delete peserta kurasi nonjakpre');
    }

    return true;
  }
}
