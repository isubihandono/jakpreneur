<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\EventPesertaIndikator;
use App\Models\PesertaEvent;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\EventPesertaIndikatorRepository;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

/**
 * Class EloquentEventPesertaRepository.
 */
class EloquentEventPesertaIndikatorRepository extends EloquentBaseRepository implements EventPesertaIndikatorRepository
{
  /**
   * EloquentEventPesertaRepository constructor.
   *
   * @param EventPesertaIndikator                                              $event
   */
  public function __construct(EventPesertaIndikator $event)
  {
    parent::__construct($event);
  }

  public function activate($id)
  {
    $event = $this->model->find($id);
    if ($event)
    {
      $event->update(['active', true]);
      $user = $event->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    // return $event ? $event->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $event = $this->model->find($id);
    if ($event)
    {
      $event->update(['active', false]);
      $user = $event->user;
      if ($user) $user->update(['active', false]);
      return true;
    }
    return false;
    // return $event ? $event->update(['active', false]) : null;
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

      /** @var PesertaEvent[] $event */
      $event = $query->get();

      foreach ($event as $item) {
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
        return true;
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  public function save(EventPesertaIndikator $indikator, array $input)
  {
    $peserta = PesertaEvent::findBySlug($input['slug_path']);

    DB::transaction(function () use ($indikator, $input) {
      if (!$indikator->save()) {
        throw new GeneralException('Simpan Peserta Indikator GAGAL!');
      }

      return true;
    });

    return true;
  }

  public function update(EventPesertaIndikator $indikator, array $input)
  {
    $new_input = [
      '_method' => $input['_method'],
      'omset' => $input['omset'],
      'jumlah_transaksi' => $input['jumlah_transaksi'],
      'updated_by' => $input['updated_by'],
    ];
    $indikator = $indikator->update($new_input);

    if (!$indikator) {
      throw new GeneralException('Error Edit Event Peserta Indikator');
    }

    return $indikator;
  }

  public function validasi(EventPesertaIndikator $indikator, $request)
  {
    $indikator = $indikator->update([
      'is_validated' => $request->status,
      'catatan_validasi' => $request->catatan,
      'validated_by' => auth()->user()->profil_id
    ]);

    if(!$indikator){
      throw new GeneralException('Gagal validasi peserta event indikator');
    }
  }

  /**
   * @param PesertaEvent $event
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(EventPesertaIndikator $indikator)
  {
    if (!$indikator->delete()) {
      throw new GeneralException('Error Delete Indikator Peserta');
    }

    return true;
  }
}
