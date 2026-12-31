<?php

namespace App\Http\Controllers\Backend\Peserta;

use Gate;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\ProfilPesertaRepository;

class TrackingStatusController extends BackendController
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new peserta as well as their
    | validation and creation.
   */

  protected $peserta;

  /**
   * RegisterController constructor.
   *
   * @param AccountRepository $peserta
   */
  public function __construct(ProfilPesertaRepository $peserta)
  {
    // $this->middleware('auth');

    $this->peserta = $peserta;
  }

  /**
   * Show the application dashboard.
   *
   * @param Request $request
   *
   * @throws \Exception
   *
   * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Symfony\Component\HttpFoundation\BinaryFileResponse
   */
  public function search(Request $request)
  {
    $q = $request->get('q');
    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;

    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }
    // $kode_lama = optional($skpd)->kode_lama;
    $query = $this->peserta->select([
      'profil_peserta.id',
      'profil_peserta.registrasi_id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.kk',
      'profil_peserta.email',  //map to user->email
      'profil_peserta.ponsel', //map to user->ponsel
      'profil_peserta.jenis_kelamin',
      'profil_peserta.tempat_lahir',
      'profil_peserta.tgl_lahir',
      'profil_peserta.agama',
      'profil_peserta.status_kawin',
      'profil_peserta.status_keluarga',
      'profil_peserta.pendidikan',
      'profil_peserta.pekerjaan',
      'profil_peserta.kewarganegaraan',
      'profil_peserta.alamat', //map to user->alamat
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.kelurahan',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.provinsi',
      'profil_peserta.kode_pos',
      'profil_peserta.domisili_ktp',
      'profil_peserta.domisili_alamat',
      'profil_peserta.domisili_rt',
      'profil_peserta.domisili_rw',
      'profil_peserta.domisili_kelurahan',
      'profil_peserta.domisili_kecamatan',
      'profil_peserta.domisili_kabupaten',
      'profil_peserta.domisili_provinsi',
      'profil_peserta.domisili_kodepos',
      'profil_peserta.ktp_jakarta',
      'ref_kelompok_sasaran.nama as nama_kelompok_sasaran',
      'ref_skpd.nama as skpd',
      'profil_kasatpel.nama as kasatpel_nama',
      'profil_pendamping.nama as pendamping_nama',
      'ref_pelatihan.nama as pelatihan',
      'ref_pelatihan_angkatan.nama as angkatan',
      'ref_skpd.kode_lama',
      'ref_skpd.kode_baru'
    ])
    ->from('profil_peserta')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
    ->join('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ;

    // if (!empty($kode_skpd)) {
    //   if (!auth()->user()->isAdminUmkm()) {
    //     $kode_skpd = str_replace('000', '%', $kode_skpd);
    //     $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);

    //     // cek kode lama
    //     if ($kode_lama) {
    //       $kodes = explode(',', $kode_lama);
    //       foreach ($kodes as $kode) {
    //         $kode_l = str_replace('000', '%', $kode);
    //         $query = $query->orWhere('ref_skpd.kode', 'like', trim($kode_l));
    //       }
    //     }
    //   }
    // }

    if ($skpd_id) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()->is_pendamping) {
      $query = $query->where("peserta_kelompok_sasaran.pendamping_id", optional(auth()->user()->profil)->id);
    }

    if (auth()->user()->is_kasatpel) {
      // $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      $query = $query->where("profil_pendamping.kasatpel_id", optional(auth()->user()->profil)->id);
    }

    // if (auth()->user()->is_admin_skpd) {
    //   $query = $query->where("ref_pelatihan.skpd_id", $skpd_id);
    // }

    $query = $query->where(function ($qry) use ($q) {
      $qry->whereRaw("UPPER(profil_peserta.nama) like '%".strtoupper($q)."%'")
          ->orWhere('profil_peserta.nik', 'like', '%'.$q.'%');
    });

    $result = $query->get();
    // $sql = str_replace_array('?', $query->getBindings(), $query->toSql());
    // dd($sql);
    $out = $result->map(function($item) {
      return [
        'id'=>$item->id,
        'nama'=>$item->nama,
        'nik'=>$item->nik,
        'kk'=>$item->kk,
        'ktp_jakarta'=>$item->ktp_jakarta,
        'email'=>$item->email,
        'ponsel'=>$item->ponsel,
        'alamat'=>$item->alamat,
        'photo'=>$item->photo,
        'tempat_lahir'=>$item->tempat_lahir,
        'tgl_lahir'=>optional($item->tgl_lahir)->format('d M Y'),
        'jenis_kelamin'=>$item->jenis_kelamin,
        'kelompok_sasaran'=>$item->nama_kelompok_sasaran,
        'pelatihan_peserta'=>$item->pelatihan_peserta,
        'tahapan_peserta'=> $item->tahapan_peserta,
        'skpd'=> $item->skpd,
        'kasatpel'=> $item->kasatpel_nama,
        'pendamping'=> $item->pendamping_nama,
        'pelatihan'=> $item->pelatihan,
        'angkatan'=> $item->angkatan,
      ];
    });

    // dd($out);
    //untuk peserta non dki
    // $query2 = $this->peserta->select([
    //   'profil_peserta.id',
    //   'profil_peserta.registrasi_id',
    //   'profil_peserta.nama',
    //   'profil_peserta.nik',
    //   'profil_peserta.kk',
    //   'profil_peserta.email',  //map to user->email
    //   'profil_peserta.ponsel', //map to user->ponsel
    //   'profil_peserta.jenis_kelamin',
    //   'profil_peserta.tempat_lahir',
    //   'profil_peserta.tgl_lahir',
    //   'profil_peserta.agama',
    //   'profil_peserta.status_kawin',
    //   'profil_peserta.status_keluarga',
    //   'profil_peserta.pendidikan',
    //   'profil_peserta.pekerjaan',
    //   'profil_peserta.kewarganegaraan',
    //   'profil_peserta.alamat', //map to user->alamat
    //   'profil_peserta.no_rt',
    //   'profil_peserta.no_rw',
    //   'profil_peserta.kelurahan',
    //   'profil_peserta.kecamatan',
    //   'profil_peserta.kabupaten',
    //   'profil_peserta.provinsi',
    //   'profil_peserta.kode_pos',
    //   'profil_peserta.domisili_ktp',
    //   'profil_peserta.domisili_alamat',
    //   'profil_peserta.domisili_rt',
    //   'profil_peserta.domisili_rw',
    //   'profil_peserta.domisili_kelurahan',
    //   'profil_peserta.domisili_kecamatan',
    //   'profil_peserta.domisili_kabupaten',
    //   'profil_peserta.domisili_provinsi',
    //   'profil_peserta.domisili_kodepos',
    //   'profil_peserta.ktp_jakarta',
    //   'ref_kelompok_sasaran.nama as nama_kelompok_sasaran',
    //   'ref_skpd.nama as skpd',
    //   'profil_kasatpel.nama as kasatpel_nama',
    //   'profil_pendamping.nama as pendamping_nama',
    // ])
    // ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    // ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    // ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    // // ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    // ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    // ;


    // if ($skpd_id) {
    //   $skpd_ids = $this->mappingSkpd($kode_skpd);
    //   if (!auth()->user()->isAdminUmkm()) {
    //     $query = $query->whereIn('ref_skpd.id', $skpd_ids);
    //   }
    // }

    // if (auth()->user()->is_pendamping) {
    //   $query2 = $query2->where("peserta_kelompok_sasaran.pendamping_id", optional(auth()->user()->profil)->id);
    // }

    // if (auth()->user()->is_kasatpel) {
    //   $query2 = $query2->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    //     ->where("profil_pendamping.kasatpel_id", optional(auth()->user()->profil)->id);
    // }

    // // if (auth()->user()->is_admin_skpd) {
    // //   $query2 = $query2->where("profil_peserta.skpd_id", $skpd_id);
    // // }

    // $query2 = $query2->where(function ($qry) use ($q) {
    //   $qry->where('profil_peserta.nama', 'like', '%' . $q . '%')
    //       ->orWhere('profil_peserta.nik', 'like', '%' . $q . '%');
    // });

    // $result2 = $query2->get();
    // // die($result);
    // $out2 = $result2->map(function($item) {
    //   return [
    //     'id'=>$item->id,
    //     'nama'=>$item->nama,
    //     'nik'=>$item->nik,
    //     'kk'=>$item->kk,
    //     'ktp_jakarta'=>$item->ktp_jakarta,
    //     'email'=>$item->email,
    //     'ponsel'=>$item->ponsel,
    //     'alamat'=>$item->alamat,
    //     'photo'=>$item->photo,
    //     'tempat_lahir'=>$item->tempat_lahir,
    //     'tgl_lahir'=>optional($item->tgl_lahir)->format('d M Y'),
    //     'jenis_kelamin'=>$item->jenis_kelamin,
    //     'kelompok_sasaran'=>$item->nama_kelompok_sasaran,
    //     'pelatihan_peserta'=>null,
    //     'tahapan_peserta'=> $item->tahapan_peserta,
    //     'skpd'=> $item->skpd,
    //     'kasatpel'=> $item->kasatpel_nama,
    //     'pendamping'=> $item->pendamping_nama,
    //     'pelatihan'=> null,
    //     'angkatan'=> null,
    //   ];
    // });
    $output = array_merge($out->toArray());
    return [
      'items' => $output
    ];
  }

}
