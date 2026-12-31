<?php

namespace App\Http\Controllers\Backend\Tahapan;

use App\Models\Tahapan;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PesertaTahapan;
use App\Models\PesertaPelatihan;
use App\Utils\RequestSearchQuery;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PesertaTahapanVerifikasiResource;
use App\Repositories\Contracts\PesertaTahapanRepository;

class VerifikasiController extends BackendController
{
  /**
   * @var PesertaTahapanRepository
   */
  protected $peserta_tahapan;

  /**
   * Create a new controller instance.
   *
   * @param PesertaTahapanRepository $peserta_tahapan
   */
  public function __construct(PesertaTahapanRepository $peserta_tahapan)
  {
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function show(PesertaTahapan $peserta_tahapan)
  {
    // return $peserta_tahapan;
    $pt = $peserta_tahapan->toArray();
    $return = [
      'id' => $pt['id'],
      'slug_path' => $pt['slug_path'],
      'peserta_id' => $pt['peserta_id'],
      'peserta_kelompok_sasaran_id' => $pt['peserta_kelompok_sasaran_id'],
      'tahapan_id' => $pt['tahapan_id'],
      'active' => $pt['active'],
      'status' => $pt['status'],
      'status_verifikasi' => $pt['status_verifikasi'],
      'tgl_verifikasi' => $pt['tgl_verifikasi'],
      'catatan_verifikasi' => $pt['catatan_verifikasi'],
      'verified_by' => $pt['verified_by'],
      'peserta' => $pt['peserta'],
      'tahapan' => $pt['tahapan'],
      'kelompok_sasaran' => $pt['kelompok_sasaran'],
      'realisasi' => $this->peserta_tahapan->realisasi($peserta_tahapan),
    ];
    return $return;
  }

  /**
   * Menampilkan daftar peserta by tahapan untuk peserta dibawah pendamping tersebut
   *
   * @param Request $request
   *
   * @throws \Exception
   *
   * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Symfony\Component\HttpFoundation\BinaryFileResponse
   */
  public function search(Tahapan $tahapan, Request $request)
  {
    if ($request->has('column')) {
      $pt = ['status_validasi', 'tgl_validasi'];
      if (in_array($request->column, $pt)) {
        $request->merge(['column' => 'peserta_tahapan.' . $request->column]);
      } else if ($request->column == 'pelatihan') {
        $request->merge(['column' => null]);
      } else {
        $request->merge(['column' => 'profil_peserta.' . $request->column]);
      }
    }

    $pendamping_id = optional(auth()->user()->profil)->id;
    $query = $this->peserta_tahapan->select([
      'peserta_tahapan.id',
      'peserta_tahapan.peserta_id',
      'peserta_tahapan.peserta_kelompok_sasaran_id',
      'peserta_tahapan.tahapan_id', //harus sesuai dengan ref_kelompok_sasaran_tahapan yg dipilih peserta tersebut
      'peserta_tahapan.active', //true jika tahapan sudah dimulai (default), false jika sudah selesai/tidak diteruskan
      'peserta_tahapan.status', //status tiap tahapan:  persiapan: dalam proses/belum diverifikas, terverifikasi, tervalidasi
      'peserta_tahapan.status_verifikasi',  //belum: belum diverifikasi, (verifikasi_diterima, verifikasi_ditolak):status->terverifikasi
      'peserta_tahapan.status_validasi',  //belum: belum divalidasi, (validasi_diterima, validasi_ditolak):status->tervalidasi
      'peserta_tahapan.selesai',  //true user menyatakan tahapan ini sudah selesai (active di set false)
      'peserta_tahapan.tgl_verifikasi',
      'peserta_tahapan.catatan_verifikasi',
      'peserta_tahapan.verified_by',
      'peserta_tahapan.tgl_validasi',
      'peserta_tahapan.catatan_validasi',
      'peserta_tahapan.validated_by',
    ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_tahapan.peserta_kelompok_sasaran_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
      ->where('peserta_kelompok_sasaran.pendamping_id', $pendamping_id)
      ->where('peserta_tahapan.tahapan_id', $tahapan->id);



    if ($request->get('exportData')) {
      $query = $this->peserta_tahapan->query()
        ->select([
          'profil_peserta.id',
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.alamat',
          'profil_peserta.kecamatan',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'peserta_tahapan.status_verifikasi',
          'peserta_tahapan.catatan_verifikasi',
          'ref_kelompok_sasaran.nama as kelompok_sasaran_nama',
          'peserta_tahapan.tgl_verifikasi'
        ])
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_tahapan.peserta_kelompok_sasaran_id')
        ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('peserta_kelompok_sasaran.pendamping_id', $pendamping_id)
        ->where('peserta_tahapan.tahapan_id', $tahapan->id);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
      ]);

      $mapping = function ($row) {
        return [
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'nik' => "" . $row->nik . " ",
          'email' => "" . $row->email . " ",
          'ponsel' => "" . $row->ponsel . " ",
          'alamat' => "" . $row->alamat . " ",
          'kecamatan' => "" . $row->kecamatan . " ",
          'kelompok_sasaran' => "" . $row->kelompok_sasaran_nama . " ",
          'status_verifikasi' => "" . $row->status_verifikasi . " ",
          'catatan_verifikasi' => "" . $row->catatan_verifikasi . " ",
          'tgl_verifikasi' => "" . $row->tgl_verifikasi . " ",
        ];
      };

      $formats =         [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_TEXT,
        'D' => NumberFormat::FORMAT_TEXT,
        'E' => NumberFormat::FORMAT_TEXT,
        'F' => NumberFormat::FORMAT_TEXT,
        'G' => NumberFormat::FORMAT_TEXT,
        'F' => NumberFormat::FORMAT_TEXT,
        'I' => NumberFormat::FORMAT_TEXT
      ];

      return $requestSearchQuery->export(
        [
          'nama',
          'nik',
          'email',
          'ponsel',
          'alamat',
          'kecamatan',
          'kelompok_sasaran_nama',
          'status_verifikasi',
          'catatan_verifikasi',
          'tgl_verifikasi',
        ],
        [
          'Nama Lengkap',
          'Nomor Induk Kependudukan',
          'Email',
          'Nomor HP',
          'Alamat',
          'Kecamatan',
          'Kelompok Sasaran',
          'Status Verifikasi',
          'Catatan Pendamping',
          'Tanggal Verifikasi',
        ],
        'verifikasi_tahapan_pkt',
        $formats,
        $mapping
      );
    }

    $cache_key = PesertaTahapan::CACHE_TAG . '-vertahsearch-' . $tahapan->id . $pendamping_id . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG, PesertaTahapan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
      ]);
      $result = $requestSearchQuery->result([]);

      return PesertaTahapanVerifikasiResource::collection($result);
    });
    return $data;
  }




  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function update(PesertaTahapan $verifikasi_tahapan, Request $request)
  {
    if ($request->status != 'tervalidasi') {
      //jika hasil verifikasi ditolak maka ubah selesai menjadi false
      //ubah juga status tahapan menjadi terverifikasi
      $request->merge([
        'tgl_verifikasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
        'verified_by' => auth()->user()->id,
        'status' => 'terverifikasi',
        'selesai' => $request->status_verifikasi == 'verifikasi_diterima' ? true : false
      ]);
    } else {
      $request->merge([
        'tgl_verifikasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
        'verified_by' => auth()->user()->id,
        'selesai' => $request->status_verifikasi == 'verifikasi_diterima' ? true : false
      ]);
    }

    $verifikasi_tahapan->fill($request->only(
      'tgl_verifikasi',
      'status_verifikasi',
      'catatan_verifikasi',
      'verified_by',
      'status',
      'selesai'
    ));
    $saved = $this->peserta_tahapan->save($verifikasi_tahapan, $request->input());

    return $saved ? $this->redirectResponse($request, 'Verifikasi Peserta Tahapan BERHASIL!')
      : $this->redirectResponse($request, 'Verifikasi Peserta Tahapan GAGAL!');
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(PesertaTahapan $peserta_tahapan, Request $request)
  {
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'verify':  //verifikasi_diterima
        $this->peserta_tahapan->batchVerify($ids); //set angkatan to null and update status back to verified

        return $this->redirectResponse($request, 'Set Status tahapan sudah terverifikasi BERHASIL!');
        break;
      case 'unverify':  //belum
        $this->peserta_tahapan->batchUnverify($ids);

        return $this->redirectResponse($request, 'Set Status tahapan belum terverifikasi BERHASIL!');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function verifyToggle(PesertaTahapan $peserta_tahapan)
  {
    $peserta_tahapan->status_verifikasi == 'belum' ?
      $peserta_tahapan->update(['status_verifikasi' => 'verifikasi_diterima'])
      : $peserta_tahapan->update(['status_verifikasi' => 'belum']);
  }
}
