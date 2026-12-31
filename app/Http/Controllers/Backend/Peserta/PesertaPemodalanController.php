<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Exceptions\GeneralException;
use App\Models\Skpd;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PesertaDokumen;
use App\Models\PesertaPemodalan;
use App\Models\RefPemodalan;
use App\Models\PesertaPerizinan;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Models\PesertaProfilUsaha;
use App\Models\PesertaKelompokSasaran;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PesertaPemodalanIndexResource;
use App\Repositories\Contracts\PesertaTahapanRepository;
use App\Repositories\Contracts\PesertaPemodalanRepository;

class PesertaPemodalanController extends BackendController
{
  /**
   * @var PesertaPemodalanRepository
   */
  protected $pemodalan_usaha;
  protected $peserta_tahapan;

  /**
   * Create a new controller instance.
   *
   * @param PesertaPemodalanRepository $pemodalan_usaha
   */
  public function __construct(PesertaPemodalanRepository $pemodalan_usaha, PesertaTahapanRepository $peserta_tahapan)
  {
    $this->pemodalan_usaha = $pemodalan_usaha;
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function searchAll($pks = null, Request $request)
  {
    $query = $request->get('q');
    $cari = $this->pemodalan_usaha
      ->select([
        'id',
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'bulan',
        'tahun',
        'nilai_modal',
        'asal_modal',
        'keterangan',
        'created_at',
        'updated_at',
      ])
      ->where("keterangan", 'like', "%$query%");

    $pks = $pks ? PesertaKelompokSasaran::findBySlug($pks) : null;
    if ($pks) {
      $cari = $cari->where('peserta_kelompok_sasaran_id', $pks->id);
    }

    return [
      'items' => $cari->get(),
    ];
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
  public function search($pks, Request $request)
  {
    $pks = PesertaKelompokSasaran::findBySlug($pks);
    if (!$pks) {
      throw new GeneralException('Parameter Peserta Kelompok Sasaran tidak ada/tidak ditemukan.');
    }

    $query = $this->pemodalan_usaha
      ->query()
      ->where('peserta_id', auth()->user()->profil->id)
      ->where('peserta_kelompok_sasaran_id', $pks->id);

    //   return getqueries($query);
    // die();

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'bulan',
      'tahun',
      'nilai_modal',
      'asal_modal',
      'keterangan',
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'bulan',
          'tahun',
          'asal_modal',
          'nilai_modal',
          'keterangan',
        ],
        [
          'Bulan',
          'Tahun',
          'Pemberi Kredit',
          'Nilai',
          'Keterangan',
        ],
        'pemodalan_usaha'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'peserta_id',
      'peserta_kelompok_sasaran_id',
      'bulan',
      'tahun',
      'nilai_modal',
      'asal_modal',
      'keterangan',
      'created_at',
      'updated_at',
      'status',
    ]);

  }

  public function index(Request $request)
  {
    $search = $request->get('search');
    $page = $request->get('page');
    $status = $request->get('status');
    // $skpd_id =  $request->get('skpd', optional(auth()->user()->profil->skpd)->id);  //id skpd
    $tahun = $request->get('tahun');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'peserta_pemodalan.created_at',
      'status' => 'peserta_pemodalan.status',
      'nama' => 'profil_peserta.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'peserta_pemodalan.created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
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
      'peserta_pemodalan.updated_at'
    ])
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pemodalan.peserta_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->when($tahun, function ($query, $tahun) {
        return $query->where("peserta_pemodalan.tahun", '=', $tahun);
      })
      // ->when($skpd_id, function ($query, $skpd_id) {
      //   $skpd = Skpd::find($skpd_id);
      //   $skpd_ids = $this->mappingSkpd($skpd->kode);
      //   return $query->whereIn('ref_skpd.id', $skpd_ids);
      // })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(profil_peserta.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.nik) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(keterangan) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    // $request->merge(['req_skpd_id' => $skpd_id]);
    $cache_key = PesertaPemodalan::CACHE_TAG . '-indexlist-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaPemodalan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PesertaPemodalanIndexResource::collection($data);
  }

  public function validasi(PesertaPemodalan $model, Request $request)
  {
    // $this->authorize('Cek Perizinan PTSP Sendiri');

    $model->fill(
      $request->only(
        'status'
      )
    );

    // $saved = $this->laporan_keuangan->save($laporan_keuangan, $request->input());
    $saved = $model->save();

    if ($saved && $request->status == 'tervalidasi') {
      $this->peserta_tahapan->inputTahapan(7, $model->peserta_id, $model->peserta_kelompok_sasaran_id);
    }
    if ($saved && $request->status != 'tervalidasi') {
      $pemodalan = PesertaPemodalan::where('peserta_id',$model->peserta_id)->where('status','tervalidasi')->first();
      if (!$pemodalan) $this->peserta_tahapan->removeTahapan(7, $model->peserta_id, $model->peserta_kelompok_sasaran_id);
    }

    return $saved ? response()->json(['status' => true, 'data' => new PesertaPemodalanIndexResource($model), 'message' => 'Update Status Validasi Sumber Pemodalan Usaha BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Update Status Validasi Sumber Pemodalan Usaha GAGAL disimpan!'], 504);
  }

  /**
   * @param PesertaPemodalan $pemodalan_usaha
   *
   * @return PesertaPemodalan
   */
  public function show($pemodalan_usaha)
  {
    return PesertaPemodalan::findBySlug($pemodalan_usaha);
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $data = new PesertaPemodalan;
    $data->peserta_id = $request->peserta_id;
    $data->peserta_kelompok_sasaran_id = $request->peserta_kelompok_sasaran_id;
    $data->bulan = $request->bulan;
    $data->tahun = $request->tahun;
    $data->nilai_modal = $request->nilai_modal;
    $data->asal_modal = $request->referensi_nama;
    $data->keterangan = $request->keterangan;
    $data->save();
    // $this->authorize('Cek Perizinan PTSP Sendiri');

    // $pemodalan_usaha = ([
    //     'peserta_id' => $request->peserta_id,
    //     'peserta_kelompok_sasaran_id' => $request->peserta_kelompok_sasaran_id,
    //     'bulan' => $request->bulan,
    //     'tahun' => $request->tahun,
    //     'nilai_modal' => $request->nilai_modal,
    //     'asal_modal' => $request->tipe,
    //     'keterangan' => $request->keterangan
    // ]);

    // $saved = $this->pemodalan_usaha->save($pemodalan_usaha);

    return $data ? $this->redirectResponse($request, 'Pemodalan Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Pemodalan Usaha GAGAL disimpan.', 'error');
  }

  /**
   * @param PesertaPemodalan              $pemodalan_usaha
   * @param Request $request
   *
   * @return mixed
   */
  public function update($pemodalan_usaha, Request $request)
  {
    // $this->authorize('Cek Perizinan PTSP Sendiri');
    $pemodalan_usaha = PesertaPemodalan::findBySlug($pemodalan_usaha);
    $pemodalan_usaha->fill(
      $request->only(
        'bulan',
        'tahun',
        'nilai_modal',
        'asal_modal',
        'keterangan'
      )
    );

    $saved = $this->pemodalan_usaha->save($pemodalan_usaha, $request->input());

    return $saved ? $this->redirectResponse($request, 'Pemodalan Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Pemodalan Usaha GAGAL disimpan.', 'error');
  }

  /**
   * @param PesertaPemodalan    $pemodalan_usaha
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($pemodalan_usaha, Request $request)
  {
    // $this->authorize('Cek Perizinan PTSP Sendiri');
    $pemodalan_usaha = PesertaPemodalan::findBySlug($pemodalan_usaha);

    $this->pemodalan_usaha->destroy($pemodalan_usaha);

    return $this->redirectResponse($request, 'Pemodalan Usaha telah dihapus!');
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    // $this->authorize('Cek Perizinan PTSP Sendiri');

    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->pemodalan_usaha->batchDestroy($ids);

        return $this->redirectResponse($request, 'Pemodalan Usaha terpilih telah dihapus!');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function detailPesertaPemodalan(Request $request)
  {
    dd($request->all());
    // check nasabah dulu
    $dataNasabah = [
      'no_rekening' => $request->no_rekening,
      'no_ktp' => $request->nik
    ];
    $this->pemodalan_usaha->checkNasabah($dataNasabah);

    $profil = ProfilPeserta::with(['kelompokSasarans' => function ($ks) {
      return $ks->with('profil');
    }])
      ->where('nik', $request->nik)->first();
    // dd($profil);

    $ktp = PesertaDokumen::where('peserta_id', $profil->id)
      ->where('jenis_dokumen_id', 1)
      ->first()->toArray();
    // dd($ktp);
    $ktp = (object) $ktp;
    $fotoSelfie = PesertaDokumen::where('peserta_id', $profil->id)
      ->where('jenis_dokumen_id', 15)
      ->first()->toArray();
    $fotoSelfie = (object) $fotoSelfie;
    // dd($fotoSelfie);

    $npwp = $profil ? (!$profil->kelompokSasarans->isEmpty() ? $profil->kelompokSasarans[0]->profil->npwp : null) : null;
    $perizinan = $profil ? PesertaPerizinan::where('peserta_id', $profil->id)->where('id', $request->perizinan)->first() : null;
    $profil_usaha = $profil ? PesertaProfilUsaha::where('peserta_id', $profil->id)->where('id', $request->profil_usaha)->first() : null;
    dd($profil_usaha);


    $result = $profil_usaha ?
      [
        'status' => 'success',
        'message' => 'Data ditemukan',
        'data' =>
        [
          // 'peserta_id' => '192069',
          'peserta_id' => (string) $profil->id,
          'nik' => $profil->nik,
          'email' => $profil->email,
          'npwp' => $request->npwp,
          'ponsel' => $profil->ponsel,
          'alamat' => $profil->alamat,
          'plafond' => $request->nominal,
          'jangka_waktu' => $request->tenor,
          'id_cabang' => $request->id_cabang,
          'id_produk' => 1,
          'id_sub_produk' => 1,
          'foto_ktp' => $ktp->image_url_large,
          'foto_selfie' => $fotoSelfie->image_url_large,

          // 'nama' => $profil->nama,
          // 'jns_kelamin' => $profil->jenis_kelamin,
          // 'tempat_lahir' => $profil->tempat_lahir,
          // 'tgl_lahir' => $profil->tgl_lahir->toDateString(),
          // 'pendidikan' => $profil->pendidikan,
          // 'status_kawin' => $profil->status_kawin,
          // 'no_rt' => $profil->no_rt,
          // 'no_rw' => $profil->no_rw,
          // 'kelurahan' => $profil->kelurahan,
          // 'kecamatan' => $profil->kecamatan,
          // 'kabupaten' => $profil->kabupaten,
          // 'provinsi' => $profil->provinsi,
          // 'kode_pos' => $profil->kode_pos,
          // 'ktp_pasangan' => $ktp_pasangan->image_url_large,
          'profil_usaha' => [[
            'perizinan_id' => 1,
            'npwp' => $npwp,
            'nama_usaha' => $profil_usaha->nama_usaha,
            'profil_usaha' => $profil_usaha->nomor,
            'alamat_usaha' => $profil_usaha->alamat_usaha,
            'mulai_operasi' => $profil_usaha->mulai_beroperasi,
            'lat' => '',
            'lng' => ''
          ]]
        ]
      ] : [
        'status' => 'error',
        'message' => 'Data tidak ditemukan',
        'data' => NULL
      ];

    if ($result['status'] == 'success') {
      return $this->pemodalan_usaha->pengajuanProcess($result['data']);
    } else {
      return $result;
    }
  }

  public function searchRefenrensi(Request $request)
  {
    $cari = RefPemodalan::orderBy('id', 'asc');
    if ($request->search) {
      $cari = $cari->where('id', $request->search);
    }

    return [
      'items' => $cari->get(),
    ];
  }

}
