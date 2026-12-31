<?php

namespace App\Http\Controllers\Frontend;

use Hash;
use App\Models\Tahapan;
use Illuminate\Http\Request;
use App\Models\PesertaPraPkt;
use App\Models\ProfilPeserta;
use App\Models\PesertaDokumen;
use App\Models\PesertaTahapan;
use App\Models\PesertaPelatihan;
use App\Models\PesertaPerizinan;
use Illuminate\Support\Facades\DB;
use App\Models\PesertaKelompokSasaran;

class PesertaController extends FrontendController
{
  public function pesertaAll(Request $request)
  {
    $tags = [PesertaTahapan::CACHE_TAG, PesertaPelatihan::CACHE_TAG, PesertaKelompokSasaran::CACHE_TAG];
    $cache_key = 'fp-peserta-all-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request) {
      //Tahun 2018
      $out_pra = $this->getPraPkt();

      $out_pkt = DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        'DISTINCT profil_peserta.id'
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', 'profil_peserta.skpd_id')
      ->where('ref_kelompok_sasaran.active', true)
      ->count();

      // total semua
      return $out_pra + $out_pkt;
    });

    return response()->json(['data' => $data]);
  }

  public function getPraPkt()
  {
    $out_pra = DB::connection(config('database.replica'))->table('peserta_pra_pkt')
    ->select([
      'DISTINCT peserta_pra_pkt.id'
    ])
    ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
    ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
    ->where('ref_tahapan.active', true)
    ->where('ref_kelompok_sasaran.active', true)
    ->where('ref_skpd.tahun_aktif', 2019)
    ->where('peserta_pra_pkt.terdaftar_pkt', 0)
    ->where('is_active', 1)
    ->count();

    return $out_pra;
  }

  public function getSkpdTahapan($tid)
  {
    $tahapan = Tahapan::where('urutan', $tid)->first();

    $out_pkt = new PesertaTahapan;
    $out_pkt = $out_pkt->setConnection(config('database.replica'));
    $out_pkt = $out_pkt->select([
      'peserta_tahapan.peserta_id',
      \DB::raw('max(tahapan_id) as tid')
    ])
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->leftJoin('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_skpd', function ($skpd) {
        $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
          ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
      })
      ->whereNotIn('profil_peserta.id', function ($q) {
        $q->select('peserta_id')->from('peserta_pelatihan_antrians');
      })
      ->where('ref_kelompok_sasaran.active', true)
      ->where('peserta_tahapan.tahapan_id', $tahapan->id)
      ->where('peserta_tahapan.status', 'persiapan')
      ->groupBy('peserta_tahapan.peserta_id')
      ->get()
      ->count();

    return $out_pkt;
  }

  public function detailPesertaPemodalan(Request $request)
  {
    $profil = ProfilPeserta::with(['kelompokSasarans' => function ($ks) {
      return $ks->with('profil');
    }])
      ->with('profilUsaha')
      ->where('nik', $request->nik)->first();

    // $ktp = PesertaDokumen::where('peserta_id', $profil->id)
    //   ->where('jenis_dokumen_id', 1)
    //   ->first()->toArray();
    // $ktp = (object) $ktp;

    $npwp = $profil ? (!$profil->kelompokSasarans->isEmpty() ? $profil->kelompokSasarans[0]->profil->npwp : null) : null;
    $perizinan = $profil ? PesertaPerizinan::where('peserta_id', $profil->id)->get() : null;
    return $perizinan ?
      [
        'status' => 'success',
        'message' => 'Data ditemukan',
        'data' =>
        [
          'peserta_id' => $profil->id,
          'nik' => $profil->nik,
          'nama' => $profil->nama,
          'jenis_kelamin' => $profil->jenis_kelamin,
          'email' => $profil->email,
          'ponsel' => $profil->ponsel,
          'tempat_lahir' => $profil->tempat_lahir,
          'tgl_lahir' => $profil->tgl_lahir->toDateString(),
          'pendidikan' => $profil->pendidikan,
          'status_kawin' => $profil->status_kawin,
          'alamat' => $profil->alamat,
          'no_rt' => $profil->no_rt,
          'no_rw' => $profil->no_rw,
          'kelurahan' => $profil->kelurahan,
          'kecamatan' => $profil->kecamatan,
          'kabupaten' => $profil->kabupaten,
          'provinsi' => $profil->provinsi,
          'kode_pos' => $profil->kode_pos,
          'profil_usaha' => $perizinan->map(function ($data) use ($npwp, $profil) {
            return [
              'perizinan_id' => $data->id,
              'npwp' => $npwp,
              'nama_usaha' => $data->nama_usaha,
              'profil_usaha' => $data->nomor,
              'alamat_usaha' => $data->alamat_usaha,
              // 'mulai_beroperasi' => !$profil->profilUsaha->isEmpty() ? $profil->profilUsaha->mulai_beroperasi : null,
            ];
          })
        ]
      ] : [
        'status' => 'error',
        'message' => 'Data tidak ditemukan',
        'data' => NULL
      ];
  }
}
