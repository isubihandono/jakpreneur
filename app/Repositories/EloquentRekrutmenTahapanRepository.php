<?php

namespace App\Repositories;

use DB;
use App\Models\RekrutmenTahapan;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\RekrutmenTahapanRepository;

/**
 * Class EloquentRekrutmenTahapanRepository.
 */
class EloquentRekrutmenTahapanRepository extends EloquentBaseRepository implements RekrutmenTahapanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param RekrutmenTahapan $record
   */
  public function __construct(RekrutmenTahapan $record)
  {
    parent::__construct($record);
  }

  public function save(RekrutmenTahapan $record, array $input, UploadedFile $file = null)
  {
    DB::transaction(function () use ($record, $input, $file) {
      if (!$record->save()) {
        throw new GeneralException('Simpan Tahapan Seleksi Pendamping GAGAL!');
      }

      /** @var Media $currentDok */
      $currentDok = $record->getMedia('kelulusan rekrutmen')->first();

      // Delete current file if replaced or delete asking
      if ($currentDok && ($file || $input['has_upload'] == 0)) {
        $currentDok->delete();
      }
      if ($file) {
        $record->addMedia($file)
          ->toMediaCollection('kelulusan rekrutmen');
      }

      return true;
    });

    return true;
  }

  public function register(RekrutmenTahapan $record, $pendaftar)
  {
    //cek jika sudah mendaftar sebelumnya maka abaikan
    $old = $record->partisipan->firstWhere('user_id', $pendaftar->user_id);
    if ($old) return $old;

    $out = $record->partisipan()->create($pendaftar);

    return $out;
  }

  public function unregister(RekrutmenTahapan $record, $pendaftar)
  {
    return $record->partisipan()->detach($pendaftar->id);
  }

  /**
   * @param RekrutmenTahapan $record
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(RekrutmenTahapan $record)
  {
    if (!$record->delete()) {
      throw new GeneralException('Error Delete Tahapan Seleksi Pendamping');
    }

    return true;
  }

}
