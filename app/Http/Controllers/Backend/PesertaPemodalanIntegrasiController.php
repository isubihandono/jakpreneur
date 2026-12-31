<?php

namespace App\Http\Controllers\Backend;

use App\Http\Resources\PesertaPemodalanIntegrasiResource;
use App\Http\Resources\PesertaPendampinganIndexResource;
use App\Models\PesertaDokumen;
use App\Models\PesertaPemodalanIntegrasi;
use App\Models\PesertaPemodalan;
use App\Models\PesertaPemodalanIntegrasiStatus;
use App\Models\PesertaPerizinan;
use App\Models\PesertaProfilUsaha;
use App\Models\ProfilPeserta;
use App\Repositories\Contracts\PesertaPemodalanIntegrasiRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\V2\ProfilUsaha;  

class PesertaPemodalanIntegrasiController extends BackendController
{
    /**
   * @var PesertaPemodalanIntegrasiRepository
   */
  protected $pemodalan_usaha;

  /**
   * Create a new controller instance.
   *
   * @param PesertaPemodalanIntegrasiRepository $pemodalan_usaha
   */
  public function __construct(PesertaPemodalanIntegrasiRepository $pemodalan_usaha)
  {
    $this->pemodalan_usaha = $pemodalan_usaha;
  }

  public function searchAll($pks = null, Request $request)
  {
    $query = $request->get('q');
    $cari = $this->pemodalan_usaha
      ->select([
        'id',
        'peserta_id',
        'nomor_pengajuan',
        'tanggal_pengajuan',
        'nominal_pengajuan',
        'tenor_pengajuan',
        'peserta_perizinan_id',
        'investor_id',
        'nominal_approval',
        'tenor_approval',
        'status_pemodalan',
        'tanggal_pencairan',
        'jenis_pemodalan',
        'remarks',
        'cabang_id'
      ])
      ->where("remarks", 'like', "%$query%");

    return [
      'items' => $cari->get(),
    ];
  }

  // JANGAN DIRUBAH LAGI

  // public function index(Request $request)
  // {
  //   $search = $request->get('search');
  //   $page = $request->get('page');
  //   $status = $request->get('status');
  //   $perpage = $request->get('perPage', 9);
  //   $idProfil = $request->get('id_profil');
  //   $idPeserta = $request->get('peserta_id');
  //   $pedamping = auth()->user()->profil->id;
  //   // return $pedamping;
  //   // die();
  //   $column = [
  //     'created_at' => 'peserta_pemodalan_integrasi.created_at',
  //     'status' => 'peserta_pemodalan_integrasi.status',
  //     'nama' => 'profil_peserta.nama',
  //   ];
  //   $orderColumn = empty($column[$request->get('column')]) ? 'peserta_pemodalan_integrasi.created_at' : $column[$request->get('column')];
  //   $orderDirection = $request->get('direction', 'ASC');
  //   // $out = PesertaPemodalan::with('investor', 'statusPemodalan')->select([
  //     $out = PesertaPemodalanIntegrasi::select([
  //     'peserta_pemodalan_integrasi.id',
  //     'peserta_pemodalan_integrasi.peserta_id',
  //     'peserta_pemodalan_integrasi.peserta_kelompok_sasaran_id',
  //     'peserta_pemodalan_integrasi.bulan',
  //     'peserta_pemodalan_integrasi.tahun',
  //     'peserta_pemodalan_integrasi.nilai_modal',
  //     'peserta_pemodalan_integrasi.asal_modal',
  //     'peserta_pemodalan_integrasi.keterangan',
  //     'peserta_pemodalan_integrasi.created_at',
  //     // 'peserta_pemodalan.asal_modal as investor'
  //   ])
  //     ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pemodalan_integrasi.peserta_id')

  //     ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')

  //     ->leftJoin('profil_pendamping', 'peserta_kelompok_sasaran.pendamping_id', '=', 'profil_pendamping.id')
  //     ->where('profil_pendamping.id', '=', $pedamping)
  //     // ->leftJoin('investor_pemodals', 'investor_pemodals.nama', '=', 'peserta_pemodalan.asal_modal')
  //     ->when($search, function ($query, $search) {
  //       return $query->where(function ($q) use ($search) {
  //         $q->whereRaw("UPPER(profil_peserta.nama) like '%" . strtoupper($search) . "%'")
  //           ->orWhereRaw("UPPER(profil_peserta.nik) like '%" . strtoupper($search) . "%'")
  //           ->orWhereRaw("UPPER(remarks) like '%" . strtoupper($search) . "%'");
  //       });
  //     })


  //     ->when($idProfil, function($query, $search){
  //       return $query->where('peserta_pemodalan_integrasi.peserta_id', $search);
  //     })
  //     ->orderBy($orderColumn, $orderDirection);
  //     return getqueries($out);
  //     die();
  //   $cache_key = PesertaPemodalan::CACHE_TAG . '-indexlist-' . md5(json_encode($request->all()));
  //   $cache_time = 1;
  //   $data = cache()->tags([PesertaPemodalan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
  //     if (!$page) {
  //       return $out->get();
  //     }
  //     return $out->paginate($perpage);
  //   });


  //   // return $pedamping;

  //    return PesertaPendampinganIndexResource::collection($data);
  // }

  public function index(Request $request)
  {
    $search = $request->get('search');
    $page = $request->get('page');
    $status = $request->get('status');
    $perpage = $request->get('perPage', 9);
    $idProfil = $request->get('id_profil');
    $column = [
      'created_at' => 'peserta_pemodalan_integrasi.created_at',
      'status' => 'peserta_pemodalan_integrasi.status_pemodalan',
      'nama' => 'profil_peserta.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'peserta_pemodalan_integrasi.created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaPemodalanIntegrasi::with('investor', 'statusPemodalan')->select([
      'peserta_pemodalan_integrasi.id',
      'peserta_pemodalan_integrasi.peserta_id',
      'peserta_pemodalan_integrasi.nomor_pengajuan',
      'peserta_pemodalan_integrasi.nominal_pengajuan',
      'peserta_pemodalan_integrasi.tanggal_pengajuan',
      'peserta_pemodalan_integrasi.tenor_pengajuan',
      'peserta_pemodalan_integrasi.peserta_perizinan_id',
      'peserta_pemodalan_integrasi.investor_id',
      'peserta_pemodalan_integrasi.cabang_id',
      'peserta_pemodalan_integrasi.status_pemodalan',
      'peserta_pemodalan_integrasi.created_at',
      'peserta_pemodalan_integrasi.updated_at',
      'peserta_pemodalan_integrasi.nominal_approval',
      'peserta_pemodalan_integrasi.tenor_approval',
      'investor_pemodals.nama as investor',
    ])
      // ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pemodalan_integrasi.peserta_id')
      ->join('investor_pemodals', 'investor_pemodals.id', '=', 'peserta_pemodalan_integrasi.investor_id')
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(profil_peserta.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.nik) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(remarks) like '%" . strtoupper($search) . "%'");
        });
      })
      ->when($idProfil, function($query, $search){
        return $query->where('peserta_id', $search);
      })
      ->orderBy($orderColumn, $orderDirection);

    $cache_key = PesertaPemodalanIntegrasi::CACHE_TAG . '-indexlist-' . md5(json_encode($request->all()));
    $cache_time = 1;
    $data = cache()->tags([PesertaPemodalanIntegrasi::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PesertaPemodalanIntegrasiResource::collection($data);
  }

  public function modal($profilUsahaID, Request $request)
  {
    
    $getPesertaID = ProfilUsaha::select([
      'users.profil_id as peserta_id'
    ])
    ->join('users', 'users_profil_usaha.user_id','=','users.id')
    ->where('users_profil_usaha.id', $profilUsahaID)->first();
  // dd($request);
  $idSaya = $getPesertaID->peserta_id;
  
    $search = $request->get('search');
    $page = $request->get('page');
    $status = $request->get('status');
    $perpage = $request->get('perPage', 9);
    $idProfil = $request->get('id_profil');
    $idPeserta = $request->get('peserta_id');
    // $pedamping = auth()->user()->profil->id;
    // return $pedamping;
    // die();
    $column = [
      'created_at' => 'peserta_pemodalan.created_at',
      'status' => 'peserta_pemodalan.status',
      'nama' => 'profil_peserta.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'peserta_pemodalan.created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    // $out = PesertaPemodalan::with('investor', 'statusPemodalan')->select([
      $out = PesertaPemodalan::select([
      'peserta_pemodalan.id',
      'peserta_pemodalan.peserta_id',
      'peserta_pemodalan.peserta_kelompok_sasaran_id',
      'peserta_pemodalan.bulan',
      'peserta_pemodalan.tahun',
      'peserta_pemodalan.nilai_modal',
      'peserta_pemodalan.asal_modal',
      'peserta_pemodalan.keterangan',
      'peserta_pemodalan.status',
      'peserta_pemodalan.created_at',
      // 'peserta_pemodalan.asal_modal as investor'
    ])
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pemodalan.peserta_id')

      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')

      ->leftJoin('profil_pendamping', 'peserta_kelompok_sasaran.pendamping_id', '=', 'profil_pendamping.id')
      ->where('peserta_pemodalan.peserta_id', '=', $idSaya)
      // ->leftJoin('investor_pemodals', 'investor_pemodals.nama', '=', 'peserta_pemodalan.asal_modal')
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(profil_peserta.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.nik) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(remarks) like '%" . strtoupper($search) . "%'");
        });
      })


      ->when($idProfil, function($query, $search){
        return $query->where('peserta_id', $search);
      })
      ->orderBy($orderColumn, $orderDirection);
      // return getqueries($out);
      // die();
    $cache_key = PesertaPemodalan::CACHE_TAG . '-indexlist-' . md5(json_encode($request->all()));
    $cache_time = 1;
    $data = cache()->tags([PesertaPemodalan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });


    // return $pedamping;

     return PesertaPendampinganIndexResource::collection($data);
  }


  public function processPemodalanBankDki(Request $request)
  {
    // check nasabah dulu
    $dataNasabah = [
      'nomor_rekening' => $request->nomor_rekening,
      'nik' => $request->nik
    ];
    if(env('CHECK_NASABAH', false)) {
      $check = $this->pemodalan_usaha->checkNasabah($dataNasabah);
      if($check['status'] === 0){
        return response()->json([
          'status' => 'error',
          'message' => 'Data Nasabah tidak terdaftar di Bank DKI',
          'messageAPI' => @$check['errorDescription'],
          'data' => NULL
        ], 404);
      }
    }

    $profil = ProfilPeserta::with(['kelompokSasarans' => function ($ks) {
      return $ks->with('profil');
    }])
    ->where('nik', $request->nik)->first();

    // ktp
    $base64Ktp = $this->base64ImageNew($request->file('ktp')->path());
    // Cek Foto Selfie
    $selfie = $request->foto_selfie;
    $pecah = explode(",", $selfie);
    $base64Selfie = $pecah[1];
    //$base64Selfie = $this->base64ImageNew($request->foto_selfie->path());


    // ktp pasangan
    $base64KtpPasangan = $request->hasFile('foto_ktp_pasangan') ? $this->base64ImageNew($request->file('foto_ktp_pasangan')->path()) : '';

    // $npwp = $profil ? (!$profil->kelompokSasarans->isEmpty() ? $profil->kelompokSasarans[0]->profil->npwp : null) : null;
    //$perizinan = $request->perizinan;
    $profil_usaha = $request->profil_usaha;
    $geotagging = explode(',',$profil_usaha['geotagging']);
    $lat = $geotagging[0];
    $long = $geotagging[1];
    $result = $profil_usaha ?
      [
        'status' => 'success',
        'message' => 'Data ditemukan',
        'data' =>
        [
          'nik' => $profil->nik,
          'nama' => $profil->nama,
          'tempat_lahir' => $profil->tempat_lahir,
          'tgl_lahir' => $profil->tgl_lahir->format('Y-m-d'),
          'no_hp' => $profil->ponsel,
          'id_jenis_kelamin' => $request->jenis_kelamin['id'],
          'id_agama' => $request->agama['id'],
          'alamat' => $profil->alamat,
          'email' => $profil->email,
          'no_rekening' => $request->nomor_rekening,
          'npwp' => str_replace('.', '', $request->npwp),
          'id_status_perkawinan' => $request->status_kawin['id'],

          // pasangan
          'nik_pasangan' => $request->nik_pasangan,
          'nama_pasangan' => $request->nama_pasangan,
          'id_jenis_kelamin_pasangan' => $request->jenis_kelamin_pasangan,
          'tempat_lahir_pasangan' => $request->tempat_lahir_pasangan,
          'tgl_lahir_pasangan' => $request->tgl_lahir_pasangan,
          'alamat_pasangan' => $request->alamat_pasangan,
          'no_hp_pasangan' => $request->no_hp_pasangan,
          'id_agama_pasangan' => $request->agama_pasangan,
          'npwp_pasangan' => $request->npwp_pasangan,
          'foto_ktp_pasangan' => $base64KtpPasangan,

          'foto_ktp' => $base64Ktp,
          'foto_selfie' => $base64Selfie,
          'foto_selfie_fr' => $base64Selfie,
          'plafond' => $request->plafond,
          'alamat_usaha' => $profil_usaha['alamat_usaha'],
          'id_produk' => 1,
          'id_sub_produk' => $request->subProduk,
          'id_cabang' => $request->cabang,
          'jangka_waktu' => $request->tenor,

          'profil_usaha' => [[
            'id_perizinan' => $profil_usaha['nib'],
            'npwp' => str_replace('.', '', $request->npwp),
            'nama_usaha' => $profil_usaha['nama_komersil'],
            'profil_usaha' => $profil_usaha['nib'],
            'id_propinsi' => null,
            'id_kabupaten' => null,
            'id_kecamatan' => null,
            'id_kelurahan' => null,
            'kodepos' => null,
            'alamat_usaha' => $profil_usaha['alamat_usaha'],
            'mulai_operasi' => $profil_usaha['mulai_beroperasi'],
            'lat' => $lat,
            'lng' => $long
          ]]
        ]
      ] : [
        'status' => 'error',
        'message' => 'Data tidak ditemukan',
        'data' => NULL
      ];
    if ($result['status'] == 'success') {

      $pengajuanUsaha = $this->pemodalan_usaha->pengajuanProcess($result['data']);
      
      if($pengajuanUsaha['status'] === 0){
        return response()->json([
          'status' => 0,
          'message' => 'Gagal mengirim data ke Bank DKI',
          'messageAPI' => $pengajuanUsaha['message'],
          'data' => NULL
        ], 500);
      }
      $nomorAplikasiBankDki = $pengajuanUsaha['data']->nomor_aplikasi;
      // insert ke tabel
      $pemodalanUsaha = new PesertaPemodalanIntegrasi();
      $pemodalanUsaha->peserta_id = (string) $profil->id;
      $pemodalanUsaha->nomor_pengajuan = $nomorAplikasiBankDki;
      $pemodalanUsaha->tanggal_pengajuan = now('Asia/jakarta');
      $pemodalanUsaha->nominal_pengajuan = $request->plafond;
      $pemodalanUsaha->tenor_pengajuan = $request->tenor;
      $pemodalanUsaha->peserta_perizinan_id = $request->profil_usaha['nib'];
      $pemodalanUsaha->investor_id = 2;
      $pemodalanUsaha->cabang_id = $request->cabang;
      $pemodalanUsaha->status_pemodalan = 0;
      $pemodalanUsaha->sub_produk = $request->subProduk;
      $pemodalanUsaha->save();

      // check tracking status
      $dataTracking = [
        'nik' => $profil->nik,
        'nomor_aplikasi' => $pemodalanUsaha->nomor_pengajuan
      ];
      $tracking = $this->pemodalan_usaha->trackingStatus($dataTracking);
      if($tracking['status'] === 1){
        $step = collect($tracking['data']->step);
        $dataInsertBatch = $step->map(function($row) use($pemodalanUsaha){
          return [
            'pemodalan_id' => $pemodalanUsaha->id,
            'kode' => $row->kode,
            'label' => $row->label,
            'tanggal' => $row->tanggal,
            'status' => $row->status,
            'id_status' => @$row->id_status,
            'keterangan' => $row->keterangan,
            'step' => $row->step,
            'created_at' => now('Asia/Jakarta'),
          ];
        })->toArray();
        $insertBatch = PesertaPemodalanIntegrasiStatus::insert($dataInsertBatch);
      }
      $pengajuanUsaha['data'] = [
        'responseCode' => '200',
      ];
      return response()->json([
        'status' => 1,
        'responseCode' => '200',
        'message' => 'Data berhasil dikirim ke Bank DKI',
        'messageAPI' => $pengajuanUsaha['message'],
        'data' => $pengajuanUsaha['data']
      ], 200);
    } else {
      return $result;
    }
  }

  public function getStatusPemodalan(Request $request){
    setlocale(LC_ALL, 'indonesian');
    $idPemodalan = $request->id;
    $pemodalan = PesertaPemodalanIntegrasi::with('peserta', 'statusPemodalan', 'investor', 'cabangBankDki')->where('id', $idPemodalan)->first();
    if(!$pemodalan){
      return response()->json([
        'status' => false,
        'message' => 'Data not found',
        'data' => null
      ], 404);
    }
    $statusPemodalan = collect($pemodalan->statusPemodalan);
    $statusPemodalan = $statusPemodalan->map(function($row){
      return [
        'kode' => $row->kode,
        'label' => $row->label,
        'tanggal' => Carbon::parse($row->tanggal)->formatLocalized('%A, %d %B %Y'),
        'status' => $row->status,
        'keterangan' => $row->keterangan,
        'step' => $row->step,
      ];
    });
    $pemodalan = [
      'peserta' => [
        'nik' => @$pemodalan->peserta->nik,
        'nama' => @$pemodalan->peserta->nama,
        'email' => @$pemodalan->peserta->email,
        'alamat' => @$pemodalan->peserta->alamat,
      ],
      'nomor_pengajuan' => $pemodalan->nomor_pengajuan,
      'tanggal_pengajuan' => Carbon::parse($pemodalan->tanggal_pengajuan)->formatLocalized('%A, %d %B %Y') . ' ' . Carbon::parse($pemodalan->tanggal_pengajuan)->format('H:i:s'),
      'nominal_pengajuan' => $pemodalan->nominal_pengajuan,
      'tenor_pengajuan' => $pemodalan->tenor_pengajuan,
      'asal_modal' => @$pemodalan->investor->nama . " (". @$pemodalan->cabangBankDki->nama_cabang .")",
      'status_pemodalan' => $statusPemodalan,
      'nominal_approval' => $pemodalan->nominal_approval,
      'tenor_approval' => $pemodalan->tenor_approval
    ];

    return response()->json([
      'status' => true,
      'message' => 'Data found',
      'data' => $pemodalan
    ]);
  }

  public function updateStatusPemodalan(Request $request){
    try {
      $idPemodalan = $request->id;
      $pemodalan = PesertaPemodalanIntegrasi::with('peserta')->findOrFail($idPemodalan);
      $data = [
        'nik' => $pemodalan->peserta->nik,
        'nomor_pengajuan' => $pemodalan->nomor_pengajuan,
        'id' => $pemodalan->id
      ];
      $updateData = $this->updateStatusPemodalanBankDki($data);
      return response()->json([
        'status' => $updateData
      ]);
    } catch (\Throwable $th) {
      return response()->json([
        'status' => false
      ], 404);
    }
  }

  public function updateStatusPemodalanBankDki($data){
    try {
      $dataTracking = [
        'nik' => $data['nik'],
        'nomor_aplikasi' => $data['nomor_pengajuan']
      ];
      $tracking = $this->pemodalan_usaha->trackingStatus($dataTracking);
      //return $tracking;
      //die();
      if($tracking['status'] === 1){
        $step = collect($tracking['data']->step);
        $dataUpdate = $step->each(function($row) use($data){
          $where = [
            'pemodalan_id' => $data['id'],
            'kode' => $row->kode,
          ];
          $dataUpdate = [
            'label' => $row->label,
            'tanggal' => $row->tanggal,
            'status' => $row->status,
            'id_status' => @$row->id_status,
            'keterangan' => $row->keterangan,
            'step' => $row->step,
            'updated_at' => now('Asia/Jakarta'),
          ];
          $updateStatus = PesertaPemodalanIntegrasiStatus::where($where)->update($dataUpdate);

        });
        // $dataUpdate
        if($tracking['data']->nominal_persetujuan == null) {
          $nominal_persetujuan = 0;
        }else{
          $nominal_persetujuan = $tracking['data']->nominal_persetujuan;
        }
        $updateNominalApprov = PesertaPemodalanIntegrasi::where('id', $data['id'])->update([
          'nominal_approval' => $nominal_persetujuan,
          'tenor_approval' => $tracking['data']->tenor
        ]);
        }
       // return $updateNominalApprov;
      return true;
    } catch (\Throwable $th) {
      return $th;
    }
  }

  private function base64Image($url){
    $path = $url;
    $type = pathinfo($path, PATHINFO_EXTENSION);
    $data = file_get_contents($path);
    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
    return $base64;
  }

  private function base64ImageNew($url){
    $path = $url;
    $type = pathinfo($path, PATHINFO_EXTENSION);
    $data = file_get_contents($path);
    $base64 = base64_encode($data);
    return $base64;
  }
}
