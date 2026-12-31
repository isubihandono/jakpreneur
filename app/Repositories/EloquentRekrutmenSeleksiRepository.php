<?php

namespace App\Repositories;

use App\Events\PartisipanSeleksiRegistered;
use DB;
use App\Models\RekrutmenSeleksi;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\RekrutmenSeleksiRepository;

/**
 * Class EloquentRekrutmenSeleksiRepository.
 */
class EloquentRekrutmenSeleksiRepository extends EloquentBaseRepository implements RekrutmenSeleksiRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param RekrutmenSeleksi $record
   */
  public function __construct(RekrutmenSeleksi $record)
  {
    parent::__construct($record);
  }

  public function publish($id)
  {
    $record = $this->model->find($id);
    return $record ? $record->update(['published', true]) : null;
  }

  public function unpublish($id)
  {
    $record = $this->model->find($id);
    return $record ? $record->update(['published', false]) : null;
  }

  public function save(RekrutmenSeleksi $record, array $input, UploadedFile $file = null)
  {
    $result = DB::transaction(function () use ($record, $input, $file) {
      if (!$record->save()) {
        throw new GeneralException('Simpan Seleksi Pendamping GAGAL!');
      }

      /** @var Media $currentDok */
      $currentDok = $record->getMedia('pengumuman rekrutmen')->first();

      // Delete current file if replaced or delete asking
      if ($currentDok && $file) {
        $currentDok->delete();
      }

      if ($file) {
        $record->addMedia($file)
          ->toMediaCollection('pengumuman rekrutmen');
      }

      return $record;
    });

    return $result;
  }

  public function mendaftar(RekrutmenSeleksi $record, $pendaftar)
  {
    $terdaftar = DB::transaction(function () use ($record, $pendaftar) {
      //jika sedang mengikuti seleksi di tahun berjalan maka tidak bisa mendaftar seleksi lagi
      $boleh = $pendaftar ? !$pendaftar->sedang_rekrutmen : false;
      if (!$boleh) throw new GeneralException('Tidak bisa proses pendaftaran seleksi. Peserta tersebut sedang mengikuti seleksi. Setiap peserta hanya boleh mengikuti satu seleksi dalam waktu bersamaan.');

      if (empty($record->id)) {
        throw new GeneralException('Pendaftaran seleksi tidak bisa diproses!');
      }

      $tahap = $record->tahapan->sortBy('urutan')->first();

      //cek jika sudah mendaftar sebelumnya maka abaikan
      $old = $tahap->partisipan->firstWhere('user_id', $pendaftar->id);
      if ($old) return $old;

      $profil = $pendaftar->profil;
      $in = [
        'user_id' => $pendaftar->id,
        'nik' => $profil->nik ? $profil->nik : '',
        'rekrutmen_tahapan_id' => $tahap->id,
      ];
      $out = $tahap->partisipan()->create($in);
      if ($out) {
        //kirim email bahwa peserta tersebut sudah terdaftar di seleksi tersebut
        event(new PartisipanSeleksiRegistered($pendaftar, $record));
      }
      return $out;
    });

    return $terdaftar;
  }

  /**
   * @param RekrutmenSeleksi $record
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(RekrutmenSeleksi $record)
  {
    if (!$record->delete()) {
      throw new GeneralException('Error Delete Seleksi Pendamping');
    }

    return true;
  }
}
