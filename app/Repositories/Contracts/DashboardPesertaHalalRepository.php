<?php

namespace App\Repositories\Contracts;

use App\Models\DashboardPesertaHalalController;
use Illuminate\Http\UploadedFile;


/**
 * Interface TagRepository.
 */
interface DashboardPesertaHalalRepository extends BaseRepository
{
  public function store(array $input);

  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(DashboardPesertaHalal $dashboard_peserta_halal, array $input, UploadedFile $image = null);

  public function destroy(DashboardPesertaHalal $dashboard_peserta_halal);
}
