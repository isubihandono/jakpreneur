<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Events;
use App\Models\EventIndikator;
use App\Models\EventStakeholder;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\EventsRepository;
use Illuminate\Support\Facades\Hash;

/**
 * Class EloquentEventsRepository.
 */
class EloquentEventsRepository extends EloquentBaseRepository implements EventsRepository
{
  /**
   * EloquentEventsRepository constructor.
   *
   * @param Events                                              $event
   */
  public function __construct(Events $event)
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

  public function save(Events $event, array $input, UploadedFile $file = null, UploadedFile $image_banner = null)
  {
    $result = DB::transaction(function () use ($event, $input, $file, $image_banner) {
      if (!$event->save()) {
        throw new GeneralException('Simpan Event GAGAL!');
      }

      /** @var Media $currentDok */
      $currentDok = $event->getMedia('undangan event')->first();

      // Delete current file if replaced or delete asking
      if ($currentDok && $file) {
        $currentDok->delete();
      }

      if ($file) {
        $event->addMedia($file)
          ->toMediaCollection('undangan event');
      }

      $banner_image = $event->getMedia('banner event')->first();

      // Delete current image if replaced or delete asking
      if ($banner_image && ($image_banner || !$input['has_image_banner'])) {
        $banner_image->delete();
      }

      if ($image_banner) {
        $event->addMedia($image_banner)
          ->toMediaCollection('banner event');
      }

      return $event;
    });

    return $result;
  }

  public function update(Events $event, array $input, UploadedFile $file = null, UploadedFile $image = null)
  {
    $event->update($input);

    if (!$event) {
      throw new GeneralException('Error Edit Event');
    }

    return $event;
  }

  public function updateIndikator(Events $event, array $input)
  {
    $event->update($input);

    if (!$event) {
      throw new GeneralException('Error Edit Event Indikator');
    }

    return $event;
  }

  public function validasiEvent(Events $event, $request)
  {
    $event = $event->update([
      'is_validated' => $request->status,
      'jumlah_pengunjung' => $request->jumlah_pengunjung,
      'coverage_media' => $request->coverage_media,
      'catatan_validasi' => $request->catatan,
      'validated_by' => auth()->user()->profil_id
    ]);

    if (!$event) {
      throw new GeneralException('Validasi Event gagal!');
    }
  }

  /**
   * @param Events $event
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(Events $event)
  {
    if (!$event->delete()) {
      throw new GeneralException('Error Delete Event');
    }

    return true;
  }
}
