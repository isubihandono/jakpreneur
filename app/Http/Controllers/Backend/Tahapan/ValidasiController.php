<?php

namespace App\Http\Controllers\Backend\Tahapan;

use App\Models\Tahapan;
use Illuminate\Http\Request;
use App\Models\PesertaTahapan;
use App\Models\PesertaPelatihan;
use App\Utils\RequestSearchQuery;
use App\Utils\RequestSearchQueryOracle;
use App\Exceptions\GeneralException;
use App\Models\PesertaPltKolaborator;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Controllers\Backend\BackendController;
use App\Models\ProfilPendamping;
use App\Repositories\Contracts\PesertaTahapanRepository;

class ValidasiController extends BackendController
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
    return $peserta_tahapan;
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

    if (!$tahapan) {
      throw new GeneralException("Tahapan PKT yang dimaksud tidak ada!");
    }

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

    $kasatpel_id = optional(auth()->user()->profil)->id;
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
      ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_pendamping.skpd_id')
      // ->where('profil_pendamping.kasatpel_id', $kasatpel_id)
      ->where('peserta_tahapan.tahapan_id', $tahapan->id)
      ->where('peserta_tahapan.status_verifikasi', 'verifikasi_diterima');

    if ($tahapan->urutan === 2) {
      $peserta_kolab = PesertaPltKolaborator::select('peserta_id')->where('status_validasi', '!=', 2)->get();
      $query = $query->whereNotIn('peserta_tahapan.peserta_id', $peserta_kolab->pluck('peserta_id'));
      $request->merge(['req_peserta_id' => $peserta_kolab->pluck('peserta_id')]);
    }

    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = optional($skpd)->kode;
    $kode_lama = optional($skpd)->kode_lama;

    $skpd_id = optional(optional(auth()->user()->profil)->skpd)->id;
    $request->merge(['req_skpd_id' => $skpd_id]);

    if (auth()->user()->isKasatpel()) {
      // cek kode lama
      if ($kode_lama) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
        $query = $query->where(function ($q) use ($skpd_id, $skpd_ids) {
          $q = $q->where('profil_pendamping.skpd_id', '=', $skpd_id)
            ->orWhereIn('ref_skpd.id', $skpd_ids);
        });
      }
    }else{
      $query = $query->where('profil_pendamping.kasatpel_id', $kasatpel_id);
    }

    //@todo new way lewat peserta kelompok sasaran (perlu perbaikan di set pendamping dan set kasatpel)
    // $query = $this->peserta_tahapan->query()
    //   ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_tahapan.peserta_kelompok_sasaran_id')
    //   ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
    //   ->where('peserta_kelompok_sasaran.kasatpel_id', $kasatpel_id);


    if ($request->get('exportData')) {
      $query = $this->peserta_tahapan->query()
        ->select([
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.alamat',
          'profil_peserta.kecamatan',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'ref_pelatihan.nama as pelatihan_nama',
          'peserta_tahapan.status_validasi',
          'peserta_tahapan.catatan_validasi',
          'peserta_tahapan.tgl_validasi'
        ])
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_tahapan.peserta_kelompok_sasaran_id')
        ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
        ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->where('profil_pendamping.kasatpel_id', $kasatpel_id)
        ->where('peserta_tahapan.tahapan_id', $tahapan->id)
        ->where('peserta_tahapan.status_verifikasi', 'verifikasi_diterima');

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
          'pelatihan_nama' => "" . $row->pelatihan_nama . " ",
          'status_validasi' => "" . $row->status_validasi . " ",
          'catatan_validasi' => "" . $row->catatan_validasi . " ",
          'tgl_validasi' => "" . $row->tgl_validasi . " ",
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
        'I' => NumberFormat::FORMAT_TEXT,
        'J' => NumberFormat::FORMAT_TEXT
      ];

      return $requestSearchQuery->export(
        [
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.alamat',
          'profil_peserta.kecamatan',
          'ref_pelatihan.nama',
          'peserta_tahapan.status_validasi',
          'peserta_tahapan.catatan_validasi',
          'peserta_tahapan.tgl_validasi',
        ],
        [
          'Nama Lengkap',
          'Nomor Induk Kependudukan',
          'Email',
          'Nomor HP',
          'Alamat',
          'Kecamatan',
          'Pelatihan',
          'Status Validasi',
          'Catatan Pendamping',
          'Tanggal Validasi',
        ],
        'validasi_tahapan_pkt',
        $formats,
        $mapping
      );
    }

    $cache_key = PesertaTahapan::CACHE_TAG . '-search-' . $tahapan->id . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaTahapan::CACHE_TAG, PesertaPltKolaborator::CACHE_TAG, ProfilPendamping::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
      ]);

      return $requestSearchQuery->result([]);
    });

    return $data;
  }

  public function searchPencariKerja(Tahapan $tahapan, Request $request)
  {
    if (!$tahapan) {
      throw new GeneralException("Tahapan PKT yang dimaksud tidak ada!");
    }

    $skpd_id = optional(optional(auth()->user()->profil)->skpd)->id;
    //tampilkan data tahapan peserta dari kelompok sasaran yang sudah diset jadwal untuk pelatihan pencari kerja
    $query = $this->peserta_tahapan->query()
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_tahapan.peserta_kelompok_sasaran_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_kelompok_sasaran_id', '=', 'peserta_tahapan.peserta_kelompok_sasaran_id')
      ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
      ->where('ref_kelompok_sasaran.verifikator', 'kasatpel')
      ->where('ref_pelatihan.skpd_id', $skpd_id)
      ->where('peserta_tahapan.tahapan_id', $tahapan->id)
      ->whereNotNull('peserta_pelatihan.pelatihan_angkatan_id');

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.alamat',
          'profil_peserta.kecamatan',
          'peserta_tahapan.status_validasi',
          'peserta_tahapan.catatan_validasi',
          'peserta_tahapan.tgl_validasi',
        ],
        [
          'Nama Lengkap',
          'Nomor Induk Kependudukan',
          'Email',
          'Nomor HP',
          'Alamat',
          'Kecamatan',
          'Status Validasi',
          'Catatan Pendamping',
          'Tanggal Validasi',
        ],
        'validasi_tahapan_pkt'

      );
    }

    return $requestSearchQuery->result([
      'peserta_tahapan.*',
    ]);
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function update(PesertaTahapan $validasi_tahapan, Request $request)
  {
    //active=false menunjukan tahapan ini sudah selesai
    $request->merge([
      'tgl_validasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
      'validated_by' => auth()->user()->id,
      'active' => $request->status_validasi == 'validasi_diterima' ? false : true,
      'status' => 'tervalidasi',
      'selesai' => $request->status_validasi == 'validasi_diterima' ? true : false,
    ]);
    $validasi_tahapan->fill($request->only(
      'tgl_validasi',
      'status_validasi',
      'catatan_validasi',
      'validated_by',
      'active',
      'status',
      'selesai'
    ));
    $saved = $this->peserta_tahapan->save($validasi_tahapan, $request->input());

    //sesuai SOP tahun 2020 maka naik tahapan tidak harus urut tapi sesuai request peserta
    //jika validasi berhasil diupdate dan status validasi_diterima maka naik tahapan
    // if ($saved && $request->status_validasi == 'validasi_diterima')
    // {
    //   $this->peserta_tahapan->naikTahapan($validasi_tahapan);
    // }

    return $saved ? $this->redirectResponse($request, 'Validasi Peserta Tahapan BERHASIL!')
      : $this->redirectResponse($request, 'Validasi Peserta Tahapan GAGAL!');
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
      case 'validate':  //validasi_diterima
        $this->peserta_tahapan->batchValidate($ids); //set angkatan to null and update status back to verified

        return $this->redirectResponse($request, 'Set Status tahapan tervalidasi BERHASIL!');
        break;
      case 'invalidate':  //belum
        $this->peserta_tahapan->batchInvalidate($ids);

        return $this->redirectResponse($request, 'Set Status tahapan belum tervalidasi BERHASIL!');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function validateToggle(PesertaTahapan $peserta_tahapan)
  {
    $peserta_tahapan->status_validasi == 'belum' ?
      $peserta_tahapan->update(['status_validasi' => 'validasi_diterima'])
      : $peserta_tahapan->update(['status_validasi' => 'belum']);
  }
}
