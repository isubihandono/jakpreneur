<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\HubungiKami;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\HubungiKamiRepository;

/**
 * Class EloquentHubungiKamiRepository.
 */
class EloquentHubungiKamiRepository extends EloquentBaseRepository implements HubungiKamiRepository
{
  public function __construct(HubungiKami $HubungiKami)
  {
    parent::__construct($HubungiKami);
  }

  public function activate($id)
  {
    $HubungiKami = $this->model->find($id);
    return $HubungiKami ? $HubungiKami->update(['active',true]) : null;
  }

  public function deactivate($id)
  {
    $HubungiKami = $this->model->find($id);
    return $HubungiKami ? $HubungiKami->update(['active',false]) : null;
  }

  public function store(array $input)
  {
    $HubungiKami = $this->make($input);

    if (!$this->save($HubungiKami, $input)) {
      throw new GeneralException('Error Create HubungiKami!');
    }

    return $HubungiKami;
  }

  public function update(HubungiKami $HubungiKami, array $input)
  {
    $HubungiKami->fill($input);

    if (! $this->save($HubungiKami, $input)) {
      throw new GeneralException('Error Edit HubungiKami');
    }

    return $HubungiKami;
  }

  private function save(HubungiKami $HubungiKami, array $input)
  {
    if (! $HubungiKami->save($input)) {
      return false;
    }
    return true;
  }

  public function destroy(HubungiKami $HubungiKami)
  {
    if (! $HubungiKami->delete()) {
      throw new GeneralException('Error Delete HubungiKami');
    }

    return true;
  }
}
