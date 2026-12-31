<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Tahapan;
use App\Models\PesertaTahapan;
use App\Models\AktifitasTahapan;
use App\Exceptions\GeneralException;
use App\Models\PesertaRealisasiTahapan;
use App\Models\KelompokSasaranAktifitas;
use App\Repositories\Contracts\PesertaTahapanRepository;

/**
 * Class EloquentPesertaTahapanRepository.
 */
class EloquentPesertaTahapanRepository extends EloquentBaseRepository implements PesertaTahapanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PesertaTahapan                                              $peserta_tahapan
   */
  public function __construct(PesertaTahapan $peserta_tahapan)
  {
    parent::__construct($peserta_tahapan);
  }

  public function inputTahapan($urutan, $peserta_id, $pks_id)
  {
    $tahapan = Tahapan::where('urutan', $urutan)->first();
    $tahap = [
      'peserta_id' => $peserta_id,
      'peserta_kelompok_sasaran_id' => $pks_id,
      'tahapan_id' => $tahapan ? $tahapan->id : $urutan, //harus sesuai dengan ref_kelompok_sasaran_tahapan yg dipilih peserta tersebut
      'active' => false, //true jika tahapan sudah dimulai (default), false jika sudah selesai/tidak diteruskan
      'status' => 'tervalidasi', //status tiap tahapan:  persiapan: dalam proses/belum diverifikas, terverifikasi, tervalidasi
      'selesai' => true,  //true user menyatakan tahapan ini sudah selesai (active di set false)
      'status_verifikasi' => 'verifikasi_diterima',  //belum: belum diverifikasi, (verifikasi_diterima, verifikasi_ditolak):status->terverifikasi
      'status_validasi' => 'validasi_diterima',  //belum: belum divalidasi, (validasi_diterima, validasi_ditolak):status->tervalidasi
      'tgl_verifikasi' => \Carbon\Carbon::now(),
      'catatan_verifikasi' => 'NAIK TAHAPAN',
      'verified_by' => auth()->user()->id,
      'tgl_validasi' => \Carbon\Carbon::now(),
      'catatan_validasi' => 'NAIK TAHAPAN',
      'validated_by' => auth()->user()->id,
    ];
    $pt = PesertaTahapan::where([
      'peserta_id' => $peserta_id,
      'peserta_kelompok_sasaran_id' => $pks_id,
      'tahapan_id' => $tahapan ? $tahapan->id : $urutan
    ])->first();
    if ($pt) {
      $pt->fill([
        'active' => false,
        'status' => 'tervalidasi',
        'selesai' => true,
        'status_verifikasi' => 'verifikasi_diterima',  //belum: belum diverifikasi, (verifikasi_diterima, verifikasi_ditolak):status->terverifikasi
        'status_validasi' => 'validasi_diterima',  //belum: belum divalidasi, (validasi_diterima, validasi_ditolak):status->tervalidasi
        'tgl_verifikasi' => \Carbon\Carbon::now(),
        'catatan_verifikasi' => 'NAIK TAHAPAN',
        'verified_by' => auth()->user()->id,
        'tgl_validasi' => \Carbon\Carbon::now(),
        'catatan_validasi' => 'NAIK TAHAPAN',
        'validated_by' => auth()->user()->id,
      ]);
      $pt->save();
      return $pt;
    }

    $pt = PesertaTahapan::create($tahap);
    return $pt;
  }

  public function removeTahapan($urutan, $peserta_id, $pks_id)
  {
    $tahapan = Tahapan::where('urutan', $urutan)->first();
    $pt = PesertaTahapan::where('peserta_id', $peserta_id)->where('peserta_kelompok_sasaran_id', $pks_id)->where('tahapan_id', $tahapan ? $tahapan->id : $urutan)->first();
    if ($pt)
    {
      $pta = $pt->realisasi()->delete();  //hapus data realisasai tahapan terlebih dahulu
      $pt->delete();
    }
    return $pt;
  }

  public function activate($id)
  {
    $peserta_tahapan = $this->model->find($id);
    return $peserta_tahapan ? $peserta_tahapan->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $peserta_tahapan = $this->model->find($id);
    return $peserta_tahapan ? $peserta_tahapan->update(['active', false]) : null;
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

      $peserta_tahapans = $query->get();

      foreach ($peserta_tahapans as $peserta_tahapan) {
        $this->destroy($peserta_tahapan);
      }

      return true;
    });

    return true;
  }

  public function batchValidate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $peserta_tahapans = $query->get();

      $validasi = [
        'tgl_validasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
        'validate_by' => auth()->user()->id,
        'status' => 'tervalidasi',
        'selesai' => true,
        'status_validasi' => 'validasi_diterima',
      ];
      foreach ($peserta_tahapans as $peserta_tahapan) {
        $peserta_tahapan->update($validasi);
      }

      return true;
    });

    return true;
  }

  public function batchInvalidate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $peserta_tahapans = $query->get();

      //@todo tanyakan apakah status verifikasi sebelumnya juga perlu direset kembalis??
      $validasi = [
        'tgl_validasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
        'validate_by' => auth()->user()->id,
        'status' => 'persiapan',
        'selesai' => false,
        'status_validasi' => 'belum',
      ];
      foreach ($peserta_tahapans as $peserta_tahapan) {
        $peserta_tahapan->update($validasi);
      }

      return true;
    });

    return true;
  }

  public function batchVerify(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $peserta_tahapans = $query->get();

      $verifikasi = [
        'tgl_verifikasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
        'verified_by' => auth()->user()->id,
        'status' => 'terverifikasi',
        'selesai' => true,
        'status_verifikasi' => 'verifikasi_diterima',
      ];
      foreach ($peserta_tahapans as $peserta_tahapan) {
        $peserta_tahapan->update($verifikasi);
      }

      return true;
    });

    return true;
  }

  public function batchUnverify(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $peserta_tahapans = $query->get();

      $verifikasi = [
        'tgl_verifikasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
        'verified_by' => auth()->user()->id,
        'status' => 'persiapan',
        'selesai' => false,
        'status_verifikasi' => 'belum',
      ];
      foreach ($peserta_tahapans as $peserta_tahapan) {
        $peserta_tahapan->update($verifikasi);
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

      if (Gate::check('Manage Referensi')) {
        if ($query->update(['active' => true])) {
          return true;
        }
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if (Gate::check('Manage Referensi')) {
        if ($query->update(['active' => false])) {
          return true;
        }
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  /**
   * @param PesertaTahapan  $peserta_tahapan
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\PesertaTahapan
   */
  public function save(PesertaTahapan $peserta_tahapan, array $input)
  {
    DB::transaction(function () use ($peserta_tahapan, $input) {
      if (!$peserta_tahapan->save()) {
        // throw new GeneralException('PesertaTahapan tersebut tidak bisa disimpan!');
        return false;
      }

      return true;
    });

    return true;
  }

  public function naikTahapan(PesertaTahapan $peserta_tahapan)
  {
    DB::transaction(function () use ($peserta_tahapan) {
      //naik tahapan jika status_validasi diterima
      //ambil tahapan berikutnya dari tahapan di kelompok_sasaran
      try {
        $current = $peserta_tahapan->tahapan;
        $tahapan_terakhir = $peserta_tahapan->kelompokSasaran->tahapans()->max('urutan');
        // //karena peserta bebas masuk ke tahapan mana saja maka tahapan sesudahnya juga bisa diakses
        // $nexts = $peserta_tahapan->kelompokSasaran->tahapans()->where('urutan', '>', $current->urutan)->orderBy('urutan', 'ASC')->get();
        // if (count($nexts) > 0) {
        //   foreach ($nexts as $next) {
        //     $new = PesertaTahapan::firstOrCreate([
        //       'peserta_id' => $peserta_tahapan->peserta_id,
        //       'peserta_kelompok_sasaran_id' => $peserta_tahapan->peserta_kelompok_sasaran_id,
        //       'tahapan_id' => $next->id,
        //     ]);
        //   }
        // }
        // //sudah ditahapan terakhir
        // //jika ini tahapan terakhir maka set juga status peserta kelompok sasaran menjadi done dan active false
        // if ($peserta_tahapan->status_validasi == 'validasi_diterima' && $current->urutan === $tahapan_terakhir) {
        //   $pks = $peserta_tahapan->pesertaKelompokSasaran;
        //   if ($pks) {
        //     $pks->fill(['status' => 'done', 'active' => false]);
        //     $pks->save();
        //   }
        // }

        $next = $peserta_tahapan->kelompokSasaran->tahapans()->where('urutan', '>', $current->urutan)->orderBy('urutan', 'ASC')->first();
        if ($next) {
          $new = PesertaTahapan::firstOrCreate([
            'peserta_id' => $peserta_tahapan->peserta_id,
            'peserta_kelompok_sasaran_id' => $peserta_tahapan->peserta_kelompok_sasaran_id,
            'tahapan_id' => $next->id,
          ]);
        } else {
          //sudah ditahapan terakhir
          //jika ini tahapan terakhir maka set juga status peserta kelompok sasaran menjadi done dan active false
          if ($peserta_tahapan->status_validasi == 'validasi_diterima' && $current->urutan === $tahapan_terakhir) {
            $pks = $peserta_tahapan->pesertaKelompokSasaran;
            if ($pks) {
              $pks->fill(['status' => 'done', 'active' => false]);
              $pks->save();
            }
          }
        }
      } catch (\Exception $ex) {
        // throw new GeneralException('NAIK TAHAPAN ERROR!'.$ex->getMessage());

        return false;
      }

      return true;
    });

    return true;
  }

  /**
   * @param PesertaTahapan $peserta_tahapan
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PesertaTahapan $peserta_tahapan)
  {
    if (!$peserta_tahapan->delete()) {
      throw new GeneralException('Error Delete Peserta Tahapan');
    }

    return true;
  }

  /**
   * get daftar realisasi aktifitas tahapan baik yg sudah diinput maupun yg belum
   * daftar aktifitas tahapan dibedakan untuk setiap kelompok sasaran
   *
   * @param PesertaTahapan $peserta_tahapan
   * @return void
   */
  public function realisasi(PesertaTahapan $peserta_tahapan)
  {
    //ambil seluruh aktifitas tahapan sesuai kelompokSasaranAktifitas
    $ksa = KelompokSasaranAktifitas::select([
      'ref_aktifitas_tahapan.id as aktifitas_tahapan_id',
      'ref_aktifitas_tahapan.nama as nama_aktifitas',
      'ref_aktifitas_tahapan.keterangan as penjelasan',
    ])
      ->join('ref_aktifitas_tahapan', 'ref_aktifitas_tahapan.id', '=', 'ref_kelompok_sasaran_aktifitas.aktifitas_id')
      ->where('ref_kelompok_sasaran_aktifitas.kelompok_sasaran_id', optional($peserta_tahapan->pesertaKelompokSasaran->kelompokSasaran)->id)
      ->where('ref_kelompok_sasaran_aktifitas.tahapan_id', $peserta_tahapan->tahapan_id)
      ->get();

    //isi realisasi jika ada
    $aktifitas = $ksa->map(function ($v) use ($peserta_tahapan) {
      $aktifitas_tahapan = AktifitasTahapan::find($v->aktifitas_tahapan_id);
      $aktifitas_tahapan_slug = $aktifitas_tahapan ? $aktifitas_tahapan->slug_path : '';
      $realisasi = PesertaRealisasiTahapan::where('peserta_tahapan_id', $peserta_tahapan->id)
        ->where('aktifitas_tahapan_id', $v->aktifitas_tahapan_id)
        ->first();

      return [
        'peserta_tahapan_id' => $peserta_tahapan->id,
        'aktifitas_tahapan_id' => $v->aktifitas_tahapan_id,
        'aktifitas_tahapan_slug' => $aktifitas_tahapan_slug,
        'realisasi_id' => optional($realisasi)->id,
        'realisasi_slug' => optional($realisasi)->slug_path,
        'nama_aktifitas' => $v->nama_aktifitas,
        'penjelasan' => $v->penjelasan,
        'tgl_rencana' => optional($realisasi)->rencana,
        'tgl_realisasi' => optional($realisasi)->realisasi,
        'status_realisasi' => optional($realisasi)->status,
        'selesai' => optional($realisasi)->selesai,
        'keterangan' => optional($realisasi)->keterangan,
        'file_bukti' => optional($realisasi)->file_bukti,
        'has_image' => optional($realisasi)->has_image,
        'image_url' => optional($realisasi)->image_url,
        'thumbnail_image_url' => optional($realisasi)->thumbnail_image_url,
        'has_file' => optional($realisasi)->has_file,
        'has_upload' => optional($realisasi)->has_upload,
        'file_url' => optional($realisasi)->file_url,
        'file_name' => optional($realisasi)->file_name,
        'file_size' => optional($realisasi)->file_size,
      ];
    });

    return $aktifitas->toArray();
  }
}
