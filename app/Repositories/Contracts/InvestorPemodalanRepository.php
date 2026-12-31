<?php

namespace App\Repositories\Contracts;

use App\Models\InvestorPemodal;
use Illuminate\Http\UploadedFile;


interface InvestorPemodalanRepository extends BaseRepository
{
  // public function activate($id);

  // public function deactivate($id);

  public function batchDestroy(array $ids);

  // public function batchActivate(array $ids);

  // public function batchDeactivate(array $ids);

  public function save(InvestorPemodal $item, array $input);

  public function destroy(InvestorPemodal $item);
}
