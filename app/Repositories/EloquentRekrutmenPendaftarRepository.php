<?php

namespace App\Repositories;

use DB;
use App\Models\RekrutmenPendaftar;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\RekrutmenPendaftarRepository;

/**
 * Class EloquentRekrutmenPendaftarRepository.
 */
class EloquentRekrutmenPendaftarRepository extends EloquentBaseRepository implements RekrutmenPendaftarRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param RekrutmenPendaftar $record
   */
  public function __construct(RekrutmenPendaftar $record)
  {
    parent::__construct($record);
  }

  public function passed(RekrutmenPendaftar $record)
  {
    // return $record ? $record->update(['lulus', true]) : null;
    return DB::transaction(function () use ($record) {
      $prev_lulus = $record->lulus;
      $record->lulus = true;
      $result =  $record->save();

      //ambil tahapan berikutnya
      $tahapan = $record->tahapan;
      $seleksi = optional($tahapan)->seleksi;
      $tahapans = optional($seleksi)->tahapan;
      $next_tahapan = $tahapans ? $tahapans->firstWhere('urutan', '>', $tahapan->urutan) : null;
      if (!$next_tahapan) return $result;
      if (!$prev_lulus)
      {  //sebelumnya tidak lulus maka add ke tahapan berikutnya
        $pendaftar = [
          'user_id' => $record->user_id,
          'nik' => $record->nik,
          'rekrutmen_tahapan_id' => $next_tahapan->id,
        ];
        $next_tahapan->partisipan()->firstOrCreate($pendaftar);
      }

      return $result;
    });
  }

  public function failed(RekrutmenPendaftar $record)
  {
    // return $record ? $record->update(['lulus', false]) : null;
    return DB::transaction(function () use ($record) {
      $prev_lulus = $record->lulus;
      $record->lulus = false;
      $result =  $record->save();

      //ambil tahapan berikutnya
      $tahapan = $record->tahapan;
      $seleksi = optional($tahapan)->seleksi;
      $tahapans = optional($seleksi)->tahapan;
      $next_tahapan = $tahapans ? $tahapans->firstWhere('urutan', '>', $tahapan->urutan) : null;
      if (!$next_tahapan) return $result;
      if ($prev_lulus) //sebelumnya lulus maka remove dari tahapan berikutnya
      {
        $next_tahapan->partisipan()->where('user_id', $record->user_id)->delete();
      }

      return $result;
    });
  }

  public function save(RekrutmenPendaftar $record, array $input)
  {
    DB::transaction(function () use ($record, $input) {
      if (!$record->save()) {
        throw new GeneralException('Simpan Peserta Seleksi Pendamping GAGAL!');
      }

      return true;
    });

    return true;
  }

  public function lulusToggle(RekrutmenPendaftar $record)
  {
    return DB::transaction(function () use ($record) {
      $prev_lulus = $record->lulus;
      $record->lulus = !$record->lulus;
      $result =  $record->save();

      //ambil tahapan berikutnya
      $tahapan = $record->tahapan;
      $seleksi = optional($tahapan)->seleksi;
      $tahapans = optional($seleksi)->tahapan;
      $next_tahapan = $tahapans ? $tahapans->firstWhere('urutan', '>', $tahapan->urutan) : null;
      if (!$next_tahapan) return $result;
      if ($prev_lulus) //sebelumnya lulus maka remove dari tahapan berikutnya
      {
        $next_tahapan->partisipan()->where('user_id', $record->user_id)->delete();
      } else {  //sebelumnya belum lulus maka add ke tahapan berikutnya
        $pendaftar = [
          'user_id' => $record->user_id,
          'nik' => $record->nik,
          'rekrutmen_tahapan_id' => $next_tahapan->id,
        ];
        $next_tahapan->partisipan()->create($pendaftar);
      }

      return $result;
    });
  }

  /**
   * @param RekrutmenPendaftar $record
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(RekrutmenPendaftar $record)
  {
    if (!$record->delete()) {
      throw new GeneralException('Error Delete Peserta Seleksi Pendamping');
    }

    return true;
  }
}
