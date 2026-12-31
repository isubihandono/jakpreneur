<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Http\Controllers\Backend\BackendController;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\IdentifikasiPeserta;
use App\Models\LinkPemasaraUsaha;
use App\Models\PesertaProfilUsaha;

class IdentifikasiPesertaController extends BackendController
{
  public function stores(Request $request)
  {
    $this->authorize('Identifikasi Peserta');
    // dd($request->pangsa_pasar);
    try {
      $insert_identifikasi = IdentifikasiPeserta::create([
        'pendamping_id' => $request->identifikasiPeserta['pendamping']['id'],
        'peserta_id' => $request->identifikasiPeserta['id'],
        'usaha_operasional' => $request->profil_usaha['usaha_operasional'],
        'profil_usaha_id' => $request->profil_usaha['id'],

        'jk_pangsa_pasar' => $request->pangsa_pasar['jk_pangsa_pasar']['value'],
        'usia_pangsa_pasar' => $request->pangsa_pasar['usia_pangsa_pasar']['value'],
        'ekomoni_pangsa_pasar' => $request->pangsa_pasar['ekomoni_pangsa_pasar']['value'],
        'belum_punya_izin' => $request->pangsa_pasar['belum_punya_izin'],
        'izin_edar_produk' => $request->pangsa_pasar['izin_edar_produk']['value'],
        'izin_edar_produk' => $request->pangsa_pasar['izin_edar_produk']['value'],
        'laporan_keuangan' => $request->pangsa_pasar['laporan_keuangan'],
        'laporan_keuangan_digunakan' => $request->pangsa_pasar['laporan_keuangan_digunakan_lainnya'] ? $request->pangsa_pasar['laporan_keuangan_digunakan_lainnya'] : $request->pangsa_pasar['laporan_keuangan_digunakan']['value'],
        'regist_eorder' => $request->pangsa_pasar['regist_eorder'],
        'akun_eorder' => $request->pangsa_pasar['akun_eorder'],
        'jml_produk_eorder' => $request->pangsa_pasar['jml_produk_eorder']['value'],
        'join_kios' => $request->pangsa_pasar['join_kios'],
        'alamat_kios' => $request->pangsa_pasar['alamat_kios'],
        'fasilitas' => $request->pangsa_pasar['fasilitas'],
        'detail_fasilitas' => $request->pangsa_pasar['detail_fasilitas'],
        'pemodalan' => $request->pangsa_pasar['pemodalan'],
        'nama_pemodalan' => $request->pangsa_pasar['nama_pemodalan_lainnya'] ? $request->pangsa_pasar['nama_pemodalan_lainnya'] : $request->pangsa_pasar['nama_pemodalan']['value'],
        'jumlah_dana' => $request->pangsa_pasar['jumlah_dana'],
        'platform_tambahan' => $request->pangsa_pasar['platform_tambahan'],
        'peralatan_usaha' => $request->pangsa_pasar['peralatan_usaha_lainnya'] ? $request->pangsa_pasar['peralatan_usaha_lainnya'] : $request->pangsa_pasar['peralatan_usaha']['value'],

        'kesimpulan' => $request->kesimpulan_saran['kesimpulan_lainnya'] ? $request->kesimpulan_saran['kesimpulan_lainnya'] : $request->kesimpulan_saran['kesimpulan']['value'],
        'rekomen_pelatihan' => $request->kesimpulan_saran['rekomen_pelatihan_lainnya'] ? $request->kesimpulan_saran['rekomen_pelatihan_lainnya'] : $request->kesimpulan_saran['rekomen_pelatihan'],
        'rekomen_perizinan' => $request->kesimpulan_saran['rekomen_perizinan_lainnya'] ? $request->kesimpulan_saran['rekomen_perizinan_lainnya'] : $request->kesimpulan_saran['rekomen_perizinan'],
        'rekomen_pemasaran' => $request->kesimpulan_saran['rekomen_pemasaran'],
        'pelaporan_keuangan' => $request->kesimpulan_saran['pelaporan_keuangan'],
        'saran_pemodalan' => $request->kesimpulan_saran['saran_pemodalan_lainnya'] ? $request->kesimpulan_saran['saran_pemodalan_lainnya'] : $request->kesimpulan_saran['saran_pemodalan'],
        'use_app_pkt' => $request->kesimpulan_saran['use_app_pkt'],
        'open_app_pkt' => $request->kesimpulan_saran['open_app_pkt'], //1 = 1 hari, 2 = 1 minggu, 3 = 1 bulan, 4 = 1 tahun
        'kendala' => $request->kesimpulan_saran['kendala'],
        'kendala_pengoprasian' => $request->kesimpulan_saran['kendala_pengoprasian'],
        'saran_pengembangan_app' => $request->kesimpulan_saran['saran_pengembangan_app'],
      ]);

      if ($insert_identifikasi) {
        if ($request->profil_usaha['id']) {
          PesertaProfilUsaha::where('id', $request->profil_usaha['id'])->update([
            'jenis_usaha' => $request->profil_usaha['jenis_usaha']['id'],
            'operasional_usaha' => $request->profil_usaha['operasional_usaha']['id']
          ]);
        }

        $currentWebsite = LinkPemasaraUsaha::where('profil_usaha_id', $request->profil_usaha['id']);
        if ($currentWebsite->count() > 0) {
          $currentWebsite = $currentWebsite->delete();
        }

        if ($request->profil_usaha['websites'] && $request->profil_usaha['websites'][0]['jenis'] && count($request->profil_usaha['websites']) > 0) {  //simpan marketplace
          foreach ($request->profil_usaha['websites'] as $web) {
            $webs = new LinkPemasaraUsaha();
            $webs->profil_usaha_id = $request->profil_usaha['id'];
            $webs->jenis = $web["jenis"]["id"];
            $webs->url = $web["url"];
            $webs->save();
          }
        }
      }

      return $this->redirectResponse($request, 'Identifikasi Peserta Berhasil Simpan', 'success');
    } catch (\Throwable $th) {
      //throw $th;
      return $this->redirectResponse($request, 'Identifikasi Peserta Gagal!', 'error');
    }

  }
}
