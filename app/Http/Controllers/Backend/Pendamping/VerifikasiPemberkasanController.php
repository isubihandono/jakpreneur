<?php

namespace App\Http\Controllers\Backend\Pendamping;

use Gate;
use Illuminate\Http\Request;
use App\Models\PesertaPelatihan;
use App\Utils\RequestSearchQuery;
use App\Models\PelatihanPemberkasan;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Backend\BackendController;
use App\Models\Skpd;
use App\Repositories\Contracts\PesertaTahapanRepository;
use App\Repositories\Contracts\PelatihanPemberkasanRepository;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class VerifikasiPemberkasanController extends BackendController
{

  protected $pelatihan_pemberkasan;
  protected $peserta_tahapan;

  public function __construct(PelatihanPemberkasanRepository $pelatihan_pemberkasan, PesertaTahapanRepository $peserta_tahapan)
  {
    $this->pelatihan_pemberkasan = $pelatihan_pemberkasan;
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function show($verifikasi_pemberkasan)
  {
    return PesertaPelatihan::findBySlug($verifikasi_pemberkasan);
  }

  public function search(Request $request)
  {
    //hanya peserta yang jenis pelatihannya itu di verifikasi oleh pendamping
    //dan yang didampingi oleh user tersebut
    //peserta tidak harus menginput berkas tetap bisa langsung di verifikasi
    $profil = auth()->user()->profil;
    $skpd_id = optional($profil->skpd)->id;
    $kode_lama = optional($profil->skpd)->kode_lama;
    if (auth()->user()->isPendamping()) {
      // $query = $this->pelatihan_pemberkasan->query()
      $pendamping_id = optional(auth()->user()->profil)->id;
      $query = PesertaPelatihan::query()
        ->leftJoin('pelatihan_pemberkasan', 'pelatihan_pemberkasan.peserta_pelatihan_id', '=', 'peserta_pelatihan.id')
        ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan.peserta_id')
        ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_pelatihan.peserta_kelompok_sasaran_id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.verifikator', 'pendamping')
        ->where('peserta_kelompok_sasaran.pendamping_id', $pendamping_id);
      // ->orWhere('peserta_kelompok_sasaran.pendamping_id',optional($profil)->id)
      // ->where('ref_pelatihan.skpd_id', optional($profil->skpd)->id);

      if (!empty($kode_lama)) {
        $kodes = explode(",", $kode_lama);
        $ids = Skpd::whereIn('kode', $kodes)->get()->pluck('id');
        $skpd_ids = $ids->merge($skpd_id);
        $query = $query->where(function ($q) use ($skpd_ids) {
          $q->whereIn('ref_pelatihan.skpd_id', $skpd_ids)
            ->orWhereIn('profil_peserta.skpd_id', $skpd_ids);
        });
      } else {
        $query = $query->where(function ($q) use ($skpd_id) {
          $q->where('ref_pelatihan.skpd_id', $skpd_id)
            ->orWhere('profil_peserta.skpd_id', $skpd_id);
        });
      }
    }
    if (auth()->user()->isKasatpel()) {
      // $query = $this->pelatihan_pemberkasan->query()
      $query = PesertaPelatihan::query()
        ->leftJoin('pelatihan_pemberkasan', 'pelatihan_pemberkasan.peserta_pelatihan_id', '=', 'peserta_pelatihan.id')
        ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan.peserta_id')
        ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_pelatihan.peserta_kelompok_sasaran_id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.verifikator', 'kasatpel');
        // ->where('ref_pelatihan.skpd_id', optional($profil->skpd)->id);

      if (!empty($kode_lama)) {
        $kodes = explode(",", $kode_lama);
        $ids = Skpd::whereIn('kode', $kodes)->get()->pluck('id');
        $skpd_ids = $ids->merge($skpd_id);
        $query = $query->where(function ($q) use ($skpd_ids) {
          $q->whereIn('ref_pelatihan.skpd_id', $skpd_ids)
            ->orWhereIn('profil_peserta.skpd_id', $skpd_ids);
        });
      } else {
        $query = $query->where(function ($q) use ($skpd_id) {
          $q->where('ref_pelatihan.skpd_id', $skpd_id)
            ->orWhere('profil_peserta.skpd_id', $skpd_id);
        });
      }
    }

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'profil_peserta.nama',
      'nik',
      'email',
      'ponsel',
      'alamat',
      'kecamatan'
    ]);

    if ($request->get('exportData')) {
      if (auth()->user()->isPendamping()) {
         // $query = $this->pelatihan_pemberkasan->query()
       $query = PesertaPelatihan::query()
          ->select([
            'profil_peserta.nama',
            'profil_peserta.nik',
            'profil_peserta.email',
            'profil_peserta.ponsel',
            'profil_peserta.alamat',
            'profil_peserta.kecamatan',
            'pelatihan_pemberkasan.created_at',
          ])
          ->leftJoin('pelatihan_pemberkasan', 'pelatihan_pemberkasan.peserta_pelatihan_id', '=', 'peserta_pelatihan.id')
          ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan.peserta_id')
          ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
          ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_pelatihan.peserta_kelompok_sasaran_id')
          ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
          ->where('ref_kelompok_sasaran.verifikator', 'pendamping');
          // ->where('ref_pelatihan.skpd_id', optional($profil->skpd)->id);

        if (!empty($kode_lama)) {
          $kodes = explode(",", $kode_lama);
          $ids = Skpd::whereIn('kode', $kodes)->get()->pluck('id');
          $skpd_ids = $ids->merge($skpd_id);
          $query = $query->where(function ($q) use ($skpd_ids) {
            $q->whereIn('ref_pelatihan.skpd_id', $skpd_ids)
              ->orWhereIn('profil_peserta.skpd_id', $skpd_ids);
          });
        } else {
          $query = $query->where(function ($q) use ($skpd_id) {
            $q->where('ref_pelatihan.skpd_id', $skpd_id)
              ->orWhere('profil_peserta.skpd_id', $skpd_id);
          });
        }
      }
      if (auth()->user()->isKasatpel()) {
        // $query = $this->pelatihan_pemberkasan->query()
        $query = PesertaPelatihan::query()
          ->select([
            'profil_peserta.nama',
            'profil_peserta.nik',
            'profil_peserta.email',
            'profil_peserta.ponsel',
            'profil_peserta.alamat',
            'profil_peserta.kecamatan',
            'pelatihan_pemberkasan.created_at',
          ])
          ->leftJoin('pelatihan_pemberkasan', 'pelatihan_pemberkasan.peserta_pelatihan_id', '=', 'peserta_pelatihan.id')
          ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan.peserta_id')
          ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
          ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_pelatihan.peserta_kelompok_sasaran_id')
          ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
          ->where('ref_kelompok_sasaran.verifikator', 'kasatpel');
        // ->where('ref_pelatihan.skpd_id', optional($profil->skpd)->id);

        if (!empty($kode_lama)) {
          $kodes = explode(",", $kode_lama);
          $ids = Skpd::whereIn('kode', $kodes)->get()->pluck('id');
          $skpd_ids = $ids->merge($skpd_id);
          $query = $query->where(function ($q) use ($skpd_ids) {
            $q->whereIn('ref_pelatihan.skpd_id', $skpd_ids)
              ->orWhereIn('profil_peserta.skpd_id', $skpd_ids);
          });
        } else {
          $query = $query->where(function ($q) use ($skpd_id) {
            $q->where('ref_pelatihan.skpd_id', $skpd_id)
              ->orWhere('profil_peserta.skpd_id', $skpd_id);
          });
        }
      }

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'peserta_pelatihan.id',
        'peserta_pelatihan.peserta_id',
        'peserta_pelatihan.pelatihan_id',
        'peserta_pelatihan.pelatihan_angkatan_id',
        'peserta_pelatihan.peserta_kelompok_sasaran_id',
        'peserta_pelatihan.created_at',
      ]);

      $mapping = function ($row) {
        return [
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'nik' => "" . $row->nik . " ",
          'email' => $row->email . " ",
          'ponsel' => $row->ponsel . " ",
          'alamat' => $row->alamat . " ",
          'kecamatan' => $row->kecamatan . " ",
          'tgl_dibuat' => $row->created_at
        ];
      };

      $formats =         [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_TEXT,
        'D' => NumberFormat::FORMAT_TEXT,
        'E' => NumberFormat::FORMAT_TEXT,
        'F' => NumberFormat::FORMAT_TEXT,
        'G' => NumberFormat::FORMAT_TEXT
      ];

      return $requestSearchQuery->export(
        [
          'profil_peserta.nama',
          'nik',
          'email',
          'ponsel',
          'alamat',
          'kecamatan',
          'tgl_dibuat',
        ],
        [
          'Nama Lengkap',
          'Nomor Induk Kependudukan',
          'Email',
          'Nomor HP',
          'Alamat',
          'Kecamatan',
          'Tanggal Dibuat',
        ],
        'peserta_pemberkasan_pkt',
        $formats,
        $mapping
      );
    }

    return $requestSearchQuery->result([
      'peserta_pelatihan.id',
      'peserta_pelatihan.peserta_id',
      'peserta_pelatihan.pelatihan_id',
      'peserta_pelatihan.pelatihan_angkatan_id',
      'peserta_pelatihan.peserta_kelompok_sasaran_id',
      'peserta_pelatihan.created_at',
    ]);

  }

  /**
   * Get a validator for an incoming registration request.
   *
   * @param array $data
   *
   * @return \Illuminate\Contracts\Validation\Validator
   */
  protected function validator(array $data)
  {
    return Validator::make($data, [
      'peserta_pelatihan_id' => 'required',
      'pelatihan_dokumen_id' => 'required',
      'file' => 'required',
    ]);
  }

  /**
   * @param User              $user
   * @param UpdateUserRequest $request
   *
   * @throws \Illuminate\Database\Eloquent\MassAssignmentException
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    // $this->validator($request->all());  //this will throw error 422 if validation fail

    $pelatihan_dokumen_id = isset($request->pelatihan['dokumen']['id']) ? $request->pelatihan['dokumen']['id'] : '';
    $pemberkasan = $this->pelatihan_pemberkasan->make([
      'peserta_pelatihan_id' => $request->id,
      'pelatihan_dokumen_id' => $pelatihan_dokumen_id,
      'status' => $request->status_verifikasi_berkas,
      'catatan_verifikasi' => $request->catatan_verifikasi_berkas,
      'verifikator' => auth()->user()->id,
      'tgl_verifikasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
    ]);

    $saved = $this->pelatihan_pemberkasan->save($pemberkasan, $request->input(), null);

    return $saved ? $this->redirectResponse($request, 'Verifikasi Dokumen Pemberkasan BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Verifikasi Dokumen Pemberkasan GAGAL disimpan!');

  }

  public function update($verifikasi_pemberkasan, Request $request)
  {
    $verifikasi_pemberkasan = PelatihanPemberkasan::findBySlug($verifikasi_pemberkasan);
    $verifikasi_pemberkasan->fill([
      'status' => $request->status_verifikasi_berkas,
      'catatan_verifikasi' => $request->catatan_verifikasi_berkas,
      'verifikator' => auth()->user()->id
    ]);

    $saved = $this->pelatihan_pemberkasan->save($verifikasi_pemberkasan, $request->input(), null);

    return $saved ? $this->redirectResponse($request, 'Verifikasi Dokumen Pemberkasan BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Verifikasi Dokumen Pemberkasan GAGAL disimpan!');
  }

  public function destroy($verifikasi_pemberkasan, Request $request)
  {
    $verifikasi_pemberkasan = PesertaPelatihan::findBySlug($verifikasi_pemberkasan);

    if (! $verifikasi_pemberkasan) abort(403, 'Data yang anda maksud tidak ada!');

    $repo = $this->pelatihan_pemberkasan;
    \DB::transaction(function () use ($verifikasi_pemberkasan, $repo) {
      // $verifikasi_pemberkasan->berkasPendaftaran->delete();
      $pelatihan = $verifikasi_pemberkasan->pelatihan;
      // dihapus saja dari PesertaKelompokSasaran karena mesti pilih pelatihan baru
      if ($verifikasi_pemberkasan->pesertaKelompokSasaran()->delete())
      {
        //@todo notifikasi peserta bahwa pendaftaran pelatihan/kelompok sasaran telah dibatalkan oleh admin pkt
        $dari_antrian = $repo->antrianNaikPendaftaran($pelatihan);
      }
    });

    return $this->redirectResponse($request, 'Berkas Pendaftaran telah BERHASIL dihapus!');
  }
}
