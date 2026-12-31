<?php

namespace App\Repositories\Contracts;

use App\Models\InkubasiUsaha;
use Illuminate\Http\UploadedFile;

/**
 * Interface InkubasiUsaha.
 */
interface InkubasiUsahaRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function save(InkubasiUsaha $item, array $input, UploadedFile $image = null);

  public function destroy(InkubasiUsaha $item);
}
