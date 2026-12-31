<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Pelatihan;
use App\Models\PesertaTahapan;
use App\Models\PesertaPelatihan;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\PelatihanPemberkasan;
use App\Repositories\Contracts\PelatihanPemberkasanRepository;

/**
 * Class EloquentPelatihanPemberkasanRepository.
 */
class EloquentPelatihanPemberkasanRepository extends EloquentBaseRepository implements PelatihanPemberkasanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PelatihanPemberkasan                                              $pelatihan_pemberkasan
   */
  public function __construct(PelatihanPemberkasan $pelatihan_pemberkasan)
  {
    parent::__construct($pelatihan_pemberkasan);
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

      /** @var PelatihanPemberkasan[] $pelatihan_pemberkasans */
      $pelatihan_pemberkasans = $query->get();

      foreach ($pelatihan_pemberkasans as $pelatihan_pemberkasan) {
        $this->destroy($pelatihan_pemberkasan);
      }

      return true;
    });

    return true;
  }

  public function save(PelatihanPemberkasan $pelatihan_pemberkasan, array $input, UploadedFile $file = null)
  {

    DB::transaction(function () use ($pelatihan_pemberkasan, $input, $file) {
      if (!$pelatihan_pemberkasan->save()) {
        throw new GeneralException('Dokumen Pemberkasan Pelatihan GAGAL disimpan!');
      }

      if (isset($input['ceklis'])) {
        $pelatihan_pemberkasan->ceklisDokumen()->delete();
        foreach ($input['ceklis'] as $dok_id) {
          $pelatihan_pemberkasan->ceklisDokumen()->create([
            'pelatihan_dokumen_ceklis_id' => $dok_id,
            'ceklis' => true,
          ]);
        }
      }

      //jika dari peserta dokumen
      if (isset($input['dokumen_pemberkasan'])) {
        $berkas = [];
        foreach ($input['dokumen_pemberkasan'] as $dok) {
          $berkas[] = [
            'pelatihan_pemberkasan_id' => $pelatihan_pemberkasan->id,
            'peserta_dokumen_id' => $dok['id'],
          ];
        }
        $pelatihan_pemberkasan->berkasDokumens()->delete();

        $pelatihan_pemberkasan->berkasDokumens()->createMany($berkas);
      }

      //jika sekalian set jadwal oleh kasatpel
      if (isset($input['pelatihan_angkatan_id']) && $input['status_verifikasi_berkas'] == 'verifikasi_diterima')
      {
        $pp = $pelatihan_pemberkasan->pesertaPelatihan;
        if ($pp)
        {
          // $pp->update(['pelatihan_angkatan_id'=> $input['pelatihan_angkatan_id']]);
          $pp->pelatihan_angkatan_id= $input['pelatihan_angkatan_id'];
          $pp->save();
        }

        //maka juga naik tahapan
        $peserta_tahapan = optional(optional($pelatihan_pemberkasan->pesertaPelatihan)->pesertaKelompokSasaran)->pesertaTahapans()->orderBy('created_at', 'ASC')->first();
        if ($peserta_tahapan) {
          $peserta_tahapan->fill([
            'tgl_validasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
            'validated_by' => auth()->user()->id,
            'active' => false,
            'status' => 'tervalidasi',
            'selesai' => true,
          ]);
          $peserta_tahapan->save();
          $naik = $this->naikTahapan($peserta_tahapan);
          if ($naik) {
            //@todo notifikasi peserta bahwa telah dijadwalkan pelatihan dan telah naik ke tahapan pelatihan
            \Log::notice('Pemberkasan Berhasi diverifikasi dan berhasi naik tahapan berikutnya.');
          } else {
            \Log::notice('Pemberkasan Berhasi diverifikasi namun gagal naik tahapan berikutnya.');
          }
        } else {
          \Log::notice('Pemberkasan Berhasi diverifikasi namun gagal naik tahapan berikutnya.');
        }
      }
      //jika ada berkas tambahan
      if ($file) {
        // Pelatihan Pemberkasan image
        $currentBerkasFile = $pelatihan_pemberkasan->getMedia('file berkas pelatihan')->first();

        // Delete current file if replaced
        if ($currentBerkasFile) {
          $currentBerkasFile->delete();
        }

        $pelatihan_pemberkasan->addMedia($file)
          ->toMediaCollection('file berkas pelatihan');
      }


      //jika berkas ditolak dan jadwal sebelumnya belum diset maka masukkan peserta baru dari daftar antrian jika ada
      //dan hapus peserta ini dari peserta_pelatihan
      // if ($input['status_verifikasi_berkas'] == 'verifikasi_ditolak')
      // {
      //   $pesertaPelatihan = $pelatihan_pemberkasan->pesertaPelatihan;
      //   $pelatihan = $pelatihan_pemberkasan->pelatihan;
      //   //antrian naik ke pendaftaran jika sebelumnya belum di set angkatan
      //   if ($pesertaPelatihan && $pesertaPelatihan->pelatihan_angkatan_id === null && $pelatihan)
      //   {
      //     $dari_antrian = $this->antrianNaikPendaftaran($pelatihan);
      //     //saat hapus peserta pelatihan maka peserta kelompok sasaran juga harusnya ikut dihapus
      //     //hapus peserta kelompok sasaran juga hapus peserta pelatihan
      //     // if ($dari_antrian) $pesertaPelatihan->delete();
      //     if ($dari_antrian)
      //     {
      //       $pks = $pesertaPelatihan->pesertaKelompokSasaran()->delete();
      //     }
      //   }
      // }

      return true;
    });

    return true;
  }

  public function antrianNaikPendaftaran(Pelatihan $pelatihan)
  {
    //ambil antrian dengan nomor urut terkecil
    $next = $pelatihan->antrians()->orderBy('urutan','ASC')->first();
    if ($next)
    {
      $ps = PesertaPelatihan::create([
        'peserta_id' => $next->peserta_id,
        'pelatihan_id' => $next->pelatihan_id,
        'peserta_kelompok_sasaran_id' => $next->peserta_kelompok_sasaran_id,
        'status' => 'menunggu', //menunggu verifikasi berkas
      ]);

      //hapus antrian setelah dipindah ke peserta pelatihan
      if ($ps)
      {
        $next->delete();
        //@todo notifikasi peserta bahwa telah naik antrian ke pendaftaran untuk melakukan pemberkasan
      }
      return $ps;
    }

    return false;
  }

  /**
   * @param PelatihanPemberkasan $pelatihan_pemberkasan
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PelatihanPemberkasan $pelatihan_pemberkasan)
  {
    if (!$pelatihan_pemberkasan->delete()) {
      throw new GeneralException('Error Delete Pelatihan Pemberkasan');
    }

    return true;
  }

  public function naikTahapan(PesertaTahapan $peserta_tahapan)
  {
    DB::transaction(function () use ($peserta_tahapan) {
      //@todo naik tahapan jika status_validasi diterima
      //ambil tahapan berikutnya dari tahapan di kelompok_sasaran
      try {
        $current = $peserta_tahapan->tahapan;
        $next = $peserta_tahapan->kelompokSasaran->tahapans()->where('urutan', '>', $current->urutan)->orderBy('urutan', 'ASC')->first();
        if ($next) {
          $new = PesertaTahapan::firstOrCreate([
            'peserta_id' => $peserta_tahapan->peserta_id,
            'peserta_kelompok_sasaran_id' => $peserta_tahapan->peserta_kelompok_sasaran_id,
            'tahapan_id' => $next->id,
            'active'=>true,
          ]);
        }
      } catch (\Exception $ex) {
        // throw new GeneralException('NAIK TAHAPAN ERROR!'.$ex->getMessage());

        return false;
      }

      return true;
    });

    return true;
  }
}
