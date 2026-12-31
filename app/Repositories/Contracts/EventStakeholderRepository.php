<?php

namespace App\Repositories\Contracts;

use App\Models\EventStakeholder;
use Illuminate\Http\UploadedFile;


/**
 * Interface TagRepository.
 */
interface EventStakeholderRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(EventStakeholder $event, array $input);

  public function confirm(EventStakeholder $stakeholder);

  public function update(EventStakeholder $event, array $input);

  public function destroy(EventStakeholder $event);
}
