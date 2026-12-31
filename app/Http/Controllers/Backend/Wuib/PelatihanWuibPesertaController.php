<?php

namespace App\Http\Controllers\Backend\Wuib;

use App\Http\Resources\PelatihanWuibAkanInfoResource;
use App\Http\Resources\PelatihanWuibSudahInfoResource;
use App\Models\PelatihanWUIB;
use App\Models\PelatihanWuibAngkatan;
use App\Models\PesertaPelatihanWuib;
use App\Models\ProfilPeserta;
use App\Models\V2\ProfilUsaha;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Kecamatan;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class PelatihanWuibPesertaController extends Controller
{
    /**
     * Display a listing of the resource.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getPelatihanAkan(Request $request)
    {
      // ambil kecamatan peserta
      $profil = auth()->user()->profil->id;
      $dataKecamatan = ProfilPeserta::select([
        'profil_kasatpel.kecamatan_id'
      ])->join('peserta_kelompok_sasaran', 'profil_peserta.id','=','peserta_kelompok_sasaran.peserta_id')
      ->join('profil_pendamping','peserta_kelompok_sasaran.pendamping_id','=','profil_pendamping.id')
      ->join('profil_kasatpel','profil_pendamping.kasatpel_id','=','profil_kasatpel.id')
      ->where('profil_peserta.id', $profil)->first();

      $str_arr = explode (",", $dataKecamatan->kecamatan_id);

      $search = $request->get('search');
      $jenis = $request->get('jenis');  //jenis pendampingan (offline/online) dari pilihan filter
      $skpd_id =  $request->get('skpd');  //id skpd
      $date = \Carbon\Carbon::now();
      $year = $date->format('Y');
      $today = $date->format('Y-m-d');
      $page = $request->get('page');
      $perpage = $request->get('perPage', 9);
      $column = [
        'created_at' => 'ref_pelatihan_wuib.tanggal_mulai_pendaftaran',
        'nama_event' => 'ref_pelatihan_wuib.nama_pelatihan',
        'nama_penyelenggara' => 'ref_skpd.nama',
        'penanggung_jawab' => 'ref_pelatihan_wuib.penanggung_jawab',
        'jadwal_pemberkasan' => 'ref_pelatihan_wuib.tanggal_mulai_pemberkasan',
        'jadwal_pelatihan' => 'ref_pelatihan_wuib.tanggal_mulai_pelatihan',
      ];
      $orderColumn = empty($column[$request->get('column')]) ? 'ref_pelatihan_wuib.tanggal_mulai_pendaftaran' : $column[$request->get('column')];
      $orderDirection = $request->get('direction', 'ASC');
        $query = PelatihanWUIB::select([
            'ref_pelatihan_wuib.id',
            'ref_pelatihan_wuib.nama_pelatihan',
            'ref_pelatihan_wuib.jenis_usaha',
            'ref_pelatihan_wuib.jenis_barang',
            'ref_pelatihan_wuib.nama_barang',
            'ref_pelatihan_wuib.kuota_peserta',
            'ref_pelatihan_wuib.penanggung_jawab',
            'ref_pelatihan_wuib.ponsel_pj',
            'ref_pelatihan_wuib.tanggal_mulai_pendaftaran',
            'ref_pelatihan_wuib.tanggal_selesai_pendaftaran',
            'ref_pelatihan_wuib.created_by'
        ])
        ->join('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'ref_pelatihan_wuib.jenis_usaha')
        ->join('ref_bantuan_usaha', 'ref_bantuan_usaha.id', '=', 'ref_pelatihan_wuib.nama_barang')
        ->where('ref_pelatihan_wuib.active', 1)
        ->when($str_arr, function($query,$str_arr){
          $query->where(function ($q) use ($str_arr) {
            foreach ($str_arr as $value) {
              $q->orwhere('REF_PELATIHAN_WUIB.kecamatan', 'like', '%'.$value.'%');
          }
          });

      })
        ->when($search, function ($query, $search) {
          return $query->where(function ($q) use ($search) {
            $q->whereRaw("UPPER(ref_pelatihan_wuib.nama_pelatihan) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pelatihan_wuib.lokasi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pelatihan_wuib.penanggung_jawab) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection)->get()->paginate($perpage);

      // HAPUS CACHE

    //   $request->merge(['req_today' => $today]);
    //   $cache_key = PelatihanWUIB::CACHE_TAG . '-wuiblistakan-' . md5(json_encode($request->all()));
    //   $cache_time = config('cache.timeout', 60 * 24 * 7);
    //   $tags = [PelatihanWUIB::CACHE_TAG];
    //   $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($page, $query, $perpage) {
    //   if (!$page) {
    //     return $query->get();
    //   }
    //   return $query->paginate($perpage);
    // });

    return PelatihanWuibAkanInfoResource::collection($query);



    }

    /**
     * Display a listing of the resource.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getPelatihanSudah($peserta_id, Request $request)
    {

      $peserta = ProfilPeserta::find($peserta_id);

      $search = $request->get('search');
      $page = $request->get('page');
      $perpage = $request->get('perPage', 9);
      $column = [
        'peserta_pelatihan_wuib.nik',
        'created_at' => 'peserta_pelatihan_wuib.created_at',
        'nama_pelatihan' => 'ref_pelatihan_wuib.nama_pelatihan',
        'nama_penyelenggara' => 'ref_pelatihan_wuib.nama_penyelenggara',
        'penanggung_jawab' => 'ref_pelatihan_wuib.penanggung_jawab',
        'jadwal' => 'ref_pelatihan_wuib.jadwal_pendaftaran_mulai',
      ];
      $orderColumn = empty($column[$request->get('column')]) ? 'ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan' : $column[$request->get('column')];
      $orderDirection = $request->get('direction', 'ASC');
      $out = PesertaPelatihanWuib::select([
        'peserta_pelatihan_wuib.id',
        'peserta_pelatihan_wuib.nik',
        'peserta_pelatihan_wuib.kk',
        'peserta_pelatihan_wuib.nib',
        'peserta_pelatihan_wuib.nama',
        'peserta_pelatihan_wuib.ponsel',
        'peserta_pelatihan_wuib.jenis_kelamin',
        'peserta_pelatihan_wuib.tempat_lahir',
        'peserta_pelatihan_wuib.tgl_lahir',
        'peserta_pelatihan_wuib.agama',
        'peserta_pelatihan_wuib.status_kawin',
        'peserta_pelatihan_wuib.status_keluarga',
        'peserta_pelatihan_wuib.pendidikan',
        'peserta_pelatihan_wuib.pekerjaan',
        'peserta_pelatihan_wuib.alamat',
        'peserta_pelatihan_wuib.alamat_usaha',
        'peserta_pelatihan_wuib.nama_usaha',
        'peserta_pelatihan_wuib.jenis_usaha',
        'peserta_pelatihan_wuib.skpd_pembina',
        'peserta_pelatihan_wuib.pelatihan_wuib_id',
        'peserta_pelatihan_wuib.terdaftar_pkt',
        'peserta_pelatihan_wuib.profil_usaha_id',
        'peserta_pelatihan_wuib.is_validated',
        'peserta_pelatihan_wuib.ikut_pelatihan',
        'peserta_pelatihan_wuib.pelatihan_wuib_angkatan_id',
        'peserta_pelatihan_wuib.created_at',
        'ref_pelatihan_wuib_angkatan.tanggal_mulai_pemberkasan',
        'ref_pelatihan_wuib_angkatan.tanggal_selesai_pemberkasan',
        'ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan',
        'ref_pelatihan_wuib_angkatan.tanggal_selesai_pelatihan',
        'ref_pelatihan_wuib.penanggung_jawab',
        'ref_pelatihan_wuib.ponsel_pj',
        'profil_admin.nama as penyelenggara'
      ])
      ->join('ref_pelatihan_wuib', 'ref_pelatihan_wuib.id', '=', 'peserta_pelatihan_wuib.pelatihan_wuib_id')
      ->leftjoin('profil_admin', 'ref_pelatihan_wuib.created_by','=','profil_admin.nrk')
      ->leftjoin('ref_pelatihan_wuib_angkatan', 'ref_pelatihan_wuib_angkatan.id', '=', 'peserta_pelatihan_wuib.pelatihan_wuib_angkatan_id')
      ->where("peserta_pelatihan_wuib.nik", $peserta->nik)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_pelatihan_wuib.nama_event) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_events.nama_penyelenggara) like '%" . strtoupper($search) . "%'");
        });
      })
      ->groupBy(
        'peserta_pelatihan_wuib.id',
        'peserta_pelatihan_wuib.nik',
        'peserta_pelatihan_wuib.kk',
        'peserta_pelatihan_wuib.nib',
        'peserta_pelatihan_wuib.nama',
        'peserta_pelatihan_wuib.ponsel',
        'peserta_pelatihan_wuib.jenis_kelamin',
        'peserta_pelatihan_wuib.tempat_lahir',
        'peserta_pelatihan_wuib.tgl_lahir',
        'peserta_pelatihan_wuib.agama',
        'peserta_pelatihan_wuib.status_kawin',
        'peserta_pelatihan_wuib.status_keluarga',
        'peserta_pelatihan_wuib.pendidikan',
        'peserta_pelatihan_wuib.pekerjaan',
        'peserta_pelatihan_wuib.alamat',
        'peserta_pelatihan_wuib.alamat_usaha',
        'peserta_pelatihan_wuib.nama_usaha',
        'peserta_pelatihan_wuib.jenis_usaha',
        'peserta_pelatihan_wuib.skpd_pembina',
        'peserta_pelatihan_wuib.pelatihan_wuib_id',
        'peserta_pelatihan_wuib.terdaftar_pkt',
        'peserta_pelatihan_wuib.profil_usaha_id',
        'peserta_pelatihan_wuib.is_validated',
        'peserta_pelatihan_wuib.ikut_pelatihan',
        'peserta_pelatihan_wuib.pelatihan_wuib_angkatan_id',
        'peserta_pelatihan_wuib.created_at',
        'ref_pelatihan_wuib_angkatan.tanggal_mulai_pemberkasan',
        'ref_pelatihan_wuib_angkatan.tanggal_selesai_pemberkasan',
        'ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan',
        'ref_pelatihan_wuib_angkatan.tanggal_selesai_pelatihan',
        'ref_pelatihan_wuib.penanggung_jawab',
        'ref_pelatihan_wuib.ponsel_pj',
        'profil_admin.nama',
      )
      ->orderBy($orderColumn, $orderDirection);


      $request->merge(['req_peserta' => $peserta->nik]);
      $cache_key = PesertaPelatihanWuib::CACHE_TAG . '-list-sudah-' . md5(json_encode($request->all()));
      $cache_time = config('cache.timeout', 60 * 24 * 7);
      $data = cache()->tags([PesertaPelatihanWuib::CACHE_TAG . $peserta->nik, PelatihanWUIB::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
        if (!$page) {
          return $out->get();
        }
        return $out->paginate($perpage);
      });

      return PelatihanWuibSudahInfoResource::collection($data);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
    // dd($request->all());
    $data = request()->validate([
      'peserta_id' => 'required',
      'pelatihan_wuib_id' => 'required',
      'stakeholder_id' => 'nullable',
      'profil_usaha_id' => 'required',
    ]);
    $user_id = auth()->user()->id;


    $peserta = ProfilPeserta::find($request->peserta_id);
    $usaha = ProfilUsaha::where('user_id', $user_id)->first();

    $wuib = PelatihanWUIB::find($request->pelatihan_wuib_id);
    $daftar = Carbon::parse($wuib->tanggal_selesai_pendaftaran);
    $isDaftar = PesertaPelatihanWuib::where('nik', $peserta->nik)->orWhere('kk', $peserta->kk)->first();
    if ($daftar->lte(Carbon::now())) return response()->json(['status' => false, 'message' => 'Pendaftaran Pelatihan WUIB Tidak Dapat Diproses! Jadwal Pemberkasan sudah dimulai.'], 504);
    if ($isDaftar) return response()->json(['status' => false, 'message' => 'Pendaftaran Pelatihan WUIB Tidak Dapat Diproses! NIK KTP atau NIK KK sudah terdaftar pada pelatihan .'], 504);


    try {
      $in = [
        'nik' => $peserta->nik,
        'kk' => $peserta->kk,
        'nib' => $usaha->nib,
        'nama' => $peserta->nama,
        'ponsel' => $peserta->ponsel,
        'jenis_kelamin' => $peserta->jenis_kelamin,
        'tempat_lahir' => $peserta->tempat_lahir,
        'tgl_lahir' => $peserta->tgl_lahir,
        'agama' => $peserta->agama,
        'status_kawin' => $peserta->status_kawin,
        'status_keluarga' => $peserta->status_keluarga,
        'pendidikan' => $peserta->pendidikan,
        'pekerjaan' => $peserta->pekerjaan,
        'alamat' => $peserta->alamat,
        'alamat_usaha' => $usaha->alamat_usaha,
        'nama_usaha' => $usaha->nama_komersil,
        'jenis_usaha' => $usaha->jenis_usaha,
        'pelatihan_wuib_id' => $request->pelatihan_wuib_id,
        'terdaftar_pkt' => true,
        'created_by' => $user_id,
        'profil_usaha_id' => $request->profil_usaha_id
      ];
      $saved = PesertaPelatihanWuib::create($in);
      $file = $request->file('file');
      // dd($file);

      if ($file) {
        $saved->addMedia($file)
          ->toMediaCollection('surat pernyataan wuib');
      }
    } catch (\Exception $ex) {
      // \Log::debug('Error Saving data Pendaftaran Pendampingan! ' . $ex->getMessage());
      return response()->json(['status' => false, 'message' => 'Pendaftaran Pendampingan Peserta GAGAL disimpan! ' . $ex->getMessage()], 504);
    }

    return $saved ? response()->json(['status' => true, 'message' => 'Pendaftaran Pendampingan Peserta BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Pendaftaran Pendampingan Peserta GAGAL disimpan!'], 504);
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function verifPelatihan($slug_path, Request $request)
    {
      $peserta = PesertaPelatihanWuib::findBySlug($slug_path)->first();


      try {
        $data = [
          'ikut_pelatihan' => $request->verif
        ];

      $peserta->update($data);
      } catch (\Throwable $th) {
          return response()->json(['status' => false, 'message' => 'Verifikasi gagal disimpan! ' . $th->getMessage()], 504);
      }

      return $peserta ? response()->json(['status' => 'success', 'message' => 'Verifikasi berhasil di simpan!'], 200) : response()->json(['status' => 504, 'message' => 'Verifikasi gagal disimpan!'], 504);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyPendaftaran($id)
    {
        $data = PesertaPelatihanWuib::findBySlug($id);
        $data->delete();
        $hasil = [
          'status' => 'success',
          'message' => 'Berhasil Hapus Pendaftaran'
        ];
        return $hasil;
    }

    public function uploadPernyataan(Request $request){
      $file = $request->file('file');
      $date = Carbon::now();
      $saved = PesertaPelatihanWuib::where('id', $request->id)->first();
      $saved->updated_at = $date;
      $saved->update();
      $saved->addMedia($file)
      ->toMediaCollection('surat pernyataan wuib');

      $hasil = [
        'status' => 'success',
        'message' => 'Berhasil Upload Surat Pernyataan'
      ];
      return $hasil;
      //return $request->file('file');
      // if ($file) {
      //   $saved->addMedia($file)
      //     ->toMediaCollection('surat pernyataan wuib');
      // }
    }
}
