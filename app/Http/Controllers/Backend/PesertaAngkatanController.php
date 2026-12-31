<?php

namespace App\Http\Controllers\Backend;

use App\Models\PelatihanAngkatan;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\PelatihanAngkatanRepository;
use App\Models\PesertaPelatihan;

class PesertaAngkatanController extends BackendController
{
  /**
   * @var PelatihanAngkatanRepository
   */
  protected $peserta_angkatan;

  /**
   * Create a new controller instance.
   *
   * @param PelatihanAngkatanRepository $peserta_angkatan
   */
  public function __construct(PelatihanAngkatanRepository $peserta_angkatan)
  {
    $this->peserta_angkatan = $peserta_angkatan;
  }

  /**
   * hanya untuk peserta pelatihan yang berkasnya sudah terverifikasi dan angkatannya kosong
   *
   * @param PelatihanAngkatan $pelatihan_angkatan
   * @param Request $request
   * @return void
   */
  public function searchPendaftar(PelatihanAngkatan $pelatihan_angkatan, Request $request)
  {
    $query = $request->get('q');
    $cari = PesertaPelatihan::select(['peserta_pelatihan.id','peserta_pelatihan.peserta_id','peserta_pelatihan.pelatihan_id','peserta_pelatihan.pelatihan_angkatan_id','peserta_pelatihan.peserta_kelompok_sasaran_id','profil_peserta.nama'])
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan.peserta_id')
      ->join('pelatihan_pemberkasan', 'pelatihan_pemberkasan.peserta_pelatihan_id', '=', 'peserta_pelatihan.id')
      ->where('peserta_pelatihan.pelatihan_id', $pelatihan_angkatan->pelatihan_id)
      ->where("pelatihan_pemberkasan.status", '=', "verifikasi_diterima")
      ->whereNull('peserta_pelatihan.pelatihan_angkatan_id')
      ->where(function ($q) use ($query) {
        $q->where("profil_peserta.nama", 'like', "%$query%")
          ->orWhere("profil_peserta.nik", 'like', "%$query%");
      });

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
  public function search(PelatihanAngkatan $pelatihan_angkatan, Request $request)
  {
    $query = PesertaPelatihan::query()
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan.peserta_id')
      ->where('pelatihan_angkatan_id', $pelatihan_angkatan->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'profil_peserta.nama',
      'profil_peserta.nik'
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.alamat',
          'peserta_pelatihan.penilaian',
          'peserta_pelatihan.status',
          'peserta_pelatihan.created_at',
        ],
        [
          'Nama Lengkap',
          'Nomor Induk Kependudukan',
          'Email',
          'Nomor HP',
          'Alamat',
          'Penilaian',
          'Status',
          'Tanggal Mendaftar',
        ],
        'peserta_pelatihan_pkt'

      );
    }

    return $requestSearchQuery->result([
      'peserta_pelatihan.*',
    ]);
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(PelatihanAngkatan $pelatihan_angkatan, Request $request)
  {
    //cek apakah kuota angkatannya cukup
    $in = $request->input();
    if (count($in) > $pelatihan_angkatan->sisa_kuota)
    {
      return $this->redirectResponse($request, 'Peserta Pelatihan GAGAL ditambahkan ke angkatan tersebut karena kuota tidak tersedia atau tidak mencukupi!','error');
    }

    $saved = $this->peserta_angkatan->add($pelatihan_angkatan, $request->input());

    return $saved ? $this->redirectResponse($request, 'Peserta Pelatihan BERHASIL ditambahkan ke angkatan tersebut!')
      : $this->redirectResponse($request, 'Peserta Pelatihan GAGAL ditambahkan ke angkatan tersebut!','error');
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(PelatihanAngkatan $pelatihan_angkatan, Request $request)
  {
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'remove':
        $this->peserta_angkatan->batchRemove($ids); //set angkatan to null and update status back to verified

        return $this->redirectResponse($request, 'Peserta Pelatihan terpilih telah dikeluarkan dari angkatan tersebut!');
        break;
      case 'add':
        $this->peserta_angkatan->batchAdd($pelatihan_angkatan,$ids);

        return $this->redirectResponse($request, 'Peserta Pelatihan terpilih telah ditambahkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function addToggle(PesertaPelatihan $peserta_pelatihan,$angkatan_id)
  {
    $peserta_pelatihan->pelatihan_angkatan_id ? 
    $peserta_pelatihan->update(['pelatihan_angkatan_id'=>null])
    : $peserta_pelatihan->update(['pelatihan_angkatan_id'=>$angkatan_id]);
  }

}
