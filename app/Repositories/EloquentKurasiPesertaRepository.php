<?php

namespace App\Repositories;

use DB;
use App\Models\Kurasi;
use App\Models\PesertaKurasi;
use App\Models\ProfilPeserta;
use App\Services\WhatsappApi;
use App\Models\PesertaKurasiDetail;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\KurasiPesertaRepository;
use Carbon\Carbon;

/**
 * Class EloquentKurasiPesertaRepository.
 */
class EloquentKurasiPesertaRepository extends EloquentBaseRepository implements KurasiPesertaRepository
{
  /**
   * EloquentKurasiPesertaRepository constructor.
   *
   * @param PesertaKurasi $kurasiPeserta
   */
  public function __construct(PesertaKurasi $kurasiPeserta)
  {
    parent::__construct($kurasiPeserta);
  }

  public function save(PesertaKurasi $kurasiPeserta, array $input)
  {
    $result = DB::transaction(function () use ($kurasiPeserta, $input) {
      try {
        $pesertaKurasi = $kurasiPeserta->updateOrCreate([
          'peserta_id' => $input['peserta_id'],
          'kurasi_id' => $input['kurasi_id']
        ], [
          'status' => $input['status'],
          'created_by' => $input['created_by']
        ]);

        if($pesertaKurasi) {
          $kriterias = $input['kriteria'];
          PesertaKurasiDetail::updateOrCreate([
            'peserta_kurasi_id' => $pesertaKurasi->id,
            'produk_id' => $input['produk_id'],
          ],
          [
            'kriteria_id' => $kriterias,
            'created_by' => $input['created_by'],
          ]);

          if(auth()->user()->is_pendamping){
            $exists = PesertaKurasi::where('peserta_id', $input['peserta_id'])->where('kurasi_id', $input['kurasi_id'])->first();
            if(!$exists) {
              $target = decrypt_params($input['extras']);
              $findKurasi = Kurasi::find($input['kurasi_id']);
              $message = "Hai, {$target['nama']}<br><br>Selamat anda telah di undang untuk mengikuti kurasi:<br>*{$findKurasi->nama_kurasi}*<br><br>Silakan konfirmasi keikutsertaan kurasi pada aplikasi Jakpreneur.<br>Konfirmasi Keikutsertaan pada menu:<br>*Kurasi* > *Verifikasi Keikutsertaan*<br><br><br>Cek sekarang di https://jakpreneur.jakarta.go.id";
              $whatsAppService = new WhatsappApi();
              $post = [
                'phone'   => phone_format($target['ponsel']),
                'message' => $message,
                'spintax' => true
              ];
              $whatsAppService->sendMessage($post);
            }
          }
        }

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Error Simpan Peserta Kurasi! ' . $ex->getMessage());
      }
    });
    return $result;
  }

  public function update(PesertaKurasi $kurasiPeserta, array $input)
  {
    $kurasiPeserta->update($input);

    if (!$kurasiPeserta) {
      throw new GeneralException('Error Edit Peserta Kurasi');
    }

    return $kurasiPeserta;
  }

  public function updateDetail(PesertaKurasiDetail $kurasiPeserta, array $input)
  {
    $kurasiPeserta->update($input);

    if (!$kurasiPeserta) {
      throw new GeneralException('Error Edit Peserta Kurasi Detail');
    }

    return $kurasiPeserta;
  }

  public function validasi(PesertaKurasiDetail $detail, array $input, $type, array $foto_produk = null)
  {
    try {
      $detail->update($input);

      if (!$detail) {
        throw new GeneralException("Error {$type} Peserta Kurasi");
      }

      if ($foto_produk && count($foto_produk) > 0) {  //simpan gambar baru
        foreach ($foto_produk as $file) {
          $detail->addMedia($file['file'])
          ->toMediaCollection('foto_produk_kurasi');
        }
      }

      if($type == 'teruskan') {
        $exists = PesertaKurasi::findBySlug($input['peserta']);
        $target = $exists->peserta;
        if ($exists) {
          $tgl = Carbon::parse($input['tanggal_kurasi'])->format('d M Y');
          $message = "Hai, {$target->nama}<br><br>Selamat pendaftaran kurasi Anda berhasil dan Anda berhak mengikuti kurasi pada tanggal {$tgl} dan lokasi {$input['lokasi']}. Harap hubungi pendamping untuk informasi lebih lanjut";
          $whatsAppService = new WhatsappApi();
          $post = [
            'phone'   => phone_format($target->ponsel),
            'message' => $message,
            'spintax' => true
          ];
          $whatsAppService->sendMessage($post);
        }
      }

      if($type == 'validasi' && $input['status'] == 2) {
        $exists = PesertaKurasi::findBySlug($input['peserta']);
        $target = $exists->peserta;
        $kurasi = $exists->kurasi;
        if ($exists) {
          $message = "Hai, {$target->nama}<br><br>Mohon maaf pendaftaran kurasi telah ditolak<br><br>Nama Kurasi : {$kurasi->nama_kurasi}<br>Produk : {$input['nama_produk']}<br>Catatan: **{$input['catatan']}**";
          $whatsAppService = new WhatsappApi();
          $post = [
            'phone'   => phone_format($target->ponsel),
            'message' => $message,
            'spintax' => true
          ];
          $whatsAppService->sendMessage($post);
        }
      }
      return $detail;
    } catch (\Exception $ex) {
      throw new GeneralException("Error {$type} Kurasi! " . $ex->getMessage());
    }
  }

  public function kurasi(PesertaKurasi $peserta, array $input, $type)
  {
    $peserta->update($input);

    if (!$peserta) {
      throw new GeneralException("Error {$type} Peserta Kurasi");
    }

    return $peserta;
  }
}
