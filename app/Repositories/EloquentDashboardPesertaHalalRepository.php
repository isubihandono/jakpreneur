<?php

namespace App\Repositories;

use Gate, DB;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\DashboardPesertaHalal;
use App\Repositories\Contracts\DashboardPesertaHalalRepository;

/**
 * Class EloquentKasatpelRepository.
 */
class EloquentDashboardPesertaHalalRepository extends EloquentBaseRepository implements DashboardPesertaHalalRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param ProfilAdminBankDki
   */
  public function __construct(DashboardPesertaHalal $dashboard_peserta_halal)
  {
    parent::__construct($dashboard_peserta_halal);
  }

  public function store(array $input)
  {
    $proses = DB::transaction(function () use ($input) {
      try {
        $dashboard_peserta_halal = new DashboardPesertaHalal();
        $user = new User();

        $profil = $dashboard_peserta_halal->create([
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
          'profil_type' => DashboardPesertaHalal::class,
        ]);
        //@fix nama role Admin Bank DKI sebaiknya diambil dari config
        $dashboard_peserta_halal = Role::where('name', config('pkt.role_admin_bank_dki', 'adminbankdki'))->first();
        if ($dashboard_peserta_halal) {
          $login->roles()->save($dashboard_peserta_halal);
        }

        return $profil;
      } catch (\Exception $ex) {
        \Log::debug('Tambah Admin Bank DKI oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
        throw new GeneralException('Registrasi Admin Bank DKI tidak dapat diproses! ' . $ex->getMessage());
      }

      return false;
    });

   
  }

  public function activate($id)
  {
    $dashboard_peserta_halal = $this->model->find($id);
    if ($dashboard_peserta_halal) {
      $dashboard_peserta_halal->update(['active', true]);
      $user = $dashboard_peserta_halal->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    // return $admin_bank_dki ? $admin_bank_dki->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $dashboard_peserta_halal = $this->model->find($id);
    if ($dashboard_peserta_halal) {
      $dashboard_peserta_halal->update(['active', false]);
      $user = $dashboard_peserta_halal->user;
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
      $dashboard_peserta_halal = $query->get();

      foreach ($dashboard_peserta_halal as $item) {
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

  
 
}