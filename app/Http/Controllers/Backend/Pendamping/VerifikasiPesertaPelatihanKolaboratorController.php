<?php

namespace App\Http\Controllers\Backend\Pendamping;

use DB;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PesertaTahapan;
use App\Models\PltKolaborator;
use App\Models\PesertaPelatihan;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Controller;
use App\Models\PesertaPltKolaborator;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Controllers\Backend\Kasatpel\PemberkasanVerifiedController;
use App\Models\Tahapan;

class VerifikasiPesertaPelatihanKolaboratorController extends BackendController
{
  protected $verifiedController;
  public function __construct(PemberkasanVerifiedController $verifiedController)
  {
    $this->verifiedController = $verifiedController;
  }

  public function search(Request $request)
  {
    $pendamping_id = optional(auth()->user()->profil)->id;
    $query = PesertaPltKolaborator::query()
    ->select([
        'peserta_pelatihan_kolaborasi.id',
        'profil_peserta.nik',
        'profil_peserta.nama',
        'ref_pelatihan_kolaborator.nama_penyelenggara',
        'ref_pelatihan_kolaborator.nama_pelatihan',
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan as lokasi_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.lokasi_pelatihan) as lokasi_pelatihan'),
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan as keterangan_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.keterangan_pelatihan) as keterangan_pelatihan'),
        'peserta_pelatihan_kolaborasi.status_validasi'
    ])
    ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan_kolaborasi.peserta_id')
    ->join('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', '=', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
    ->leftJoin('ref_penyelenggara', 'ref_penyelenggara.id', '=', 'ref_pelatihan_kolaborator.nama_penyelenggara')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->where('peserta_kelompok_sasaran.pendamping_id', $pendamping_id);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'profil_peserta.nik',
      'profil_peserta.nama',
      'ref_penyelenggara.nama_penyelenggara',
      'ref_pelatihan_kolaborator.nama_pelatihan',
      'ref_pelatihan_kolaborator.lokasi_pelatihan'
    ]);

    return $requestSearchQuery->result([
      'peserta_pelatihan_kolaborasi.id',
      'profil_peserta.nik',
      'profil_peserta.nama',
      'ref_penyelenggara.nama_penyelenggara',
      'ref_pelatihan_kolaborator.nama_pelatihan',
      'ref_pelatihan_kolaborator.tanggal_pelatihan',
      'ref_pelatihan_kolaborator.lokasi_pelatihan',
      'ref_pelatihan_kolaborator.keterangan_pelatihan',
      'peserta_pelatihan_kolaborasi.status_validasi'
    ]);
  }

  public function validasi(Request $request)
  {
    $data = [
      "status_validasi" => $request->status,
      "catatan" =>  $request->catatan_validasi,
    ];

    // $check = PesertaPltKolaborator::where('id', $request->peserta_pelatihan);
    // $update = $check->update($data);

    try {
      DB::transaction(function () use ($data, $request) {
        $check = PesertaPltKolaborator::where('id', $request->peserta_pelatihan);
        $update = $check->update($data);
        $peserta_id = $check->first()->peserta_id;
        // $pelatihan_apbd = PesertaPelatihan::where('peserta_id', $peserta_id)->count();

        $tahapan_pelatihan = config('pkt.tahapan_pelatihan', 2);
        $tahapan = Tahapan::where('urutan', $tahapan_pelatihan)->first();
        $tahapanExist = PesertaTahapan::where('peserta_id', $peserta_id)->where('tahapan_id', $tahapan->id)->count();

      // jika belum pernah ikut pelatihan apbd maka bisa naik tahapan
      if ($tahapanExist == 0) {
        if ($update) {
          if ($request->status == 1) {
            $peserta_tahapan = PesertaTahapan::where('peserta_id', $peserta_id)->orderBy('created_at', 'DESC')->first();
            $peserta_tahapan->fill([
              'tgl_validasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
              'validated_by' => auth()->user()->id,
              'active' => false,
              'status' => 'tervalidasi',
              'selesai' => true,
            ]);
            $peserta_tahapan->save();

            $naik = $this->verifiedController->prosesNaikTahapan($peserta_tahapan);

            $updateVerif = PesertaTahapan::where('peserta_id', $peserta_id)->orderBy('created_at', 'DESC')->first();
            $updateVerif->fill([
              'tgl_verifikasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
              'verified_by' => auth()->user()->id,
              'status_verifikasi' => 'verifikasi_diterima',
            ]);
            $updateVerif->save();

            if ($naik) {
              \Log::notice('Telah diverifikasi dan berhasil naik tahapan berikutnya.');
            } else {
              \Log::notice('Telah diverifikasi namun gagal naik tahapan berikutnya.');
            }
          }
        }
      }
      });

      return $this->redirectResponse($request, 'Verifikasi berhasil tersimpan.', 'success');
    } catch (\Throwable $th) {
      return $this->redirectResponse($request, 'Verifikasi gagal di simpan.', 'error');
    }


    // if ($update) {
    //   if($request->status == 0) {
    //     $id_kolab = $check->pluck('pelatihan_kolab_id');
    //     $cek_kuota = PltKolaborator::find($id_kolab)->first();

    //     $jumlah_kuota = $cek_kuota->jumlah_kuota + 1;
    //     PltKolaborator::where('id', $id_kolab)->update(['jumlah_kuota' => $jumlah_kuota]);
    //   }
    // }

    // return $update ? $this->redirectResponse($request, 'Validasi berhasil tersimpan.', 'success') : $this->redirectResponse($request, 'Validasi gagal di simpan.', 'error');
  }
}
