<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Events;
use App\Models\EventIndikator;
use App\Models\EventStakeholder;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\EventStakeholderRepository;
use Illuminate\Support\Facades\Hash;

/**
 * Class EloquentEventStakeholderRepository.
 */
class EloquentEventStakeholderRepository extends EloquentBaseRepository implements EventStakeholderRepository
{
  /**
   * EloquentEventStakeholderRepository constructor.
   *
   * @param EventStakeholder                                              $event
   */
  public function __construct(EventStakeholder $event)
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

      /** @var Events[] $event */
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

  public function save(EventStakeholder $event, array $input)
  {
    $stk = is_array($input['stakeholder']) ? $input['stakeholder']['id'] : $input['stakeholder'];
    $event['stakeholder'] = $stk;
    $input['stakeholder'] = $stk;
    $result = DB::transaction(function () use ($event, $input) {
      if (!$event->save()) {
        throw new GeneralException('Simpan Stakeholder GAGAL!');
      }

      return $event;
    });

    return $result;
  }

  public function update(EventStakeholder $event, array $input)
  {
    $stk = is_array($input['stakeholder']) ? $input['stakeholder']['id'] : $input['stakeholder'];
    $event['stakeholder'] = $stk;
    $input['stakeholder'] = $stk;

    $event = $event->update($input);
    if (!$event) {
      throw new GeneralException('Error Edit Stakeholder');
    }

    return $event;
  }

  public function confirm(EventStakeholder $stakeholder)
  {
    DB::transaction(function () use ($stakeholder) {
      if ($stakeholder->update(['is_confirmed' => true])) {
        return true;
      }

      throw new GeneralException('Konfirmasi peserta gagal!');
    });
  }

  /**
   * @param EventStakeholder $event
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */

  public function destroy(EventStakeholder $event)
  {
    if (!$event->delete()) {
      throw new GeneralException('Error Delete Stakeholder');
    }

    return true;
  }

}
