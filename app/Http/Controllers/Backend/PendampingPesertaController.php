<?php

namespace App\Http\Controllers\Backend;

use Gate;
use Illuminate\Http\Request;
use App\Models\ProfilPendamping;
use App\Models\PesertaKelompokSasaran;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PesertaPendampingInfoResource;
use App\Models\ProfilPeserta;
use App\Repositories\Contracts\PendampingPesertaRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class PendampingPesertaController extends BackendController
{

  protected $pendamping_peserta;

  public function __construct(PendampingPesertaRepository $pendamping_peserta)
  {
    $this->pendamping_peserta = $pendamping_peserta;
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
  public function search(Request $request, $pendamping)
  {
    $pendamping = ProfilPendamping::findBySlug($pendamping);

    if ($request->has('column')) {
      $column = $request->get('column');
      $search = str_replace('peserta','profil_peserta',$column);
      $search = ($search == 'created_at') ? 'profil_peserta.created_at' : $search;
      $request->merge(['column' => $search]);
    }

    //pendamping peserta disatukan di tabel peserta kelompok sasaran
    //tabel pendamping_peserta sudah obsolete
    $query = (new PesertaKelompokSasaran)->newQuery()
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kelompok_sasaran.peserta_id')
      ->where('peserta_kelompok_sasaran.pendamping_id', $pendamping->id);
    // $requestSearchQuery = new RequestSearchQuery($request, $query, [
    //   'profil_peserta.nama',
    //   'profil_peserta.nik',
    //   'profil_peserta.email',
    //   'profil_peserta.ponsel',
    //   'profil_peserta.alamat',
    // ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.alamat',
          'profil_peserta.created_at',
          'profil_peserta.active',
        ],
        [
          'Nama Lengkap',
          'NIK',
          'Email',
          'Nomor HP',
          'Alamat',
          'Tanggal Didaftarkan',
          'Aktif',
        ],
        'pendamping_pkt'
      );
    }

    // return $requestSearchQuery->result([
    //   'peserta_kelompok_sasaran.*',
    //   // 'peserta_kelompok_sasaran.peserta_id',
    //   // 'peserta_kelompok_sasaran.pendamping_id',
    //   // 'profil_peserta.nik',
    //   // 'profil_peserta.nama',
    //   // 'profil_peserta.email',
    //   // 'profil_peserta.ponsel',
    //   // 'profil_peserta.created_at',
    //   // 'profil_peserta.active',
    // ]);

    $cache_key = ProfilPeserta::CACHE_TAG . md5($pendamping->id) . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG, PesertaKelompokSasaran::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
      ]);
      $result = $requestSearchQuery->result();
      return PesertaPendampingInfoResource::collection($result);
    });
    return $data;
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
      'pendamping' => 'required',
      'tambah_peserta' => 'required',
    ]);
  }

  public function store(Request $request)
  {
    // $this->validator($request->input());
    //cek kuota pendamping tersebut apakah mencukupi atau tidak
    $pendamping = ProfilPendamping::find($request->pendamping['id']);
    if ($pendamping && $pendamping->sisa_kuota < count($request->tambah_peserta))
    {
      return $this->redirectResponse($request, 'Peserta TIDAK BISA ditambahkan ke pendamping tersebut karena kuota tidak mencukupi atau sudah penuh! ', 'error');
    }
    if (!$request->has('kasatpel_id'))  //jika kasatpel yang input pendamping
    {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $request->merge(['kasatpel_id'=>$kasatpel_id]);
    }
    $saved = $this->pendamping_peserta->save($request->pendamping,$request->input());
    if ($saved) {
      return $this->redirectResponse($request, 'Peserta baru berhasil ditambahkan ke pendamping tersebut!');
    }
    return $this->redirectResponse($request, 'Peserta baru TIDAK BISA ditambahkan ke pendamping tersebut! ', 'error');
  }

  /**
   * @param Pendamping              $user
   * @param UpdatePendampingRequest $request
   *
   * @throws \Illuminate\Database\Eloquent\MassAssignmentException
   *
   * @return mixed
   */
  public function update($pendamping, Request $request)
  {
    $pendamping = ProfilPendamping::findBySlug($pendamping);

    $this->pendamping->update($pendamping, $request->input());

    return $this->redirectResponse($request, 'Pendamping berhasil diupdate!');
  }

  /**
   * @param Pendamping    $user
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($pendamping, Request $request)
  {
    $pendamping = ProfilPendamping::findBySlug($pendamping);

    $this->pendamping->destroy($pendamping);

    return $this->redirectResponse($request, 'Pendamping telah dihapus!');
  }

  public function activeToggle($pendamping)
  {
    $pendamping = ProfilPendamping::findBySlug($pendamping);

    $pendamping->update(['active' => !$pendamping->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $action = $request->get('action');
    $ids = $request->get('ids');
    switch ($action) {
      case 'destroy':
        $del = $this->pendamping_peserta->batchDestroy($ids);

        return $del ? $this->redirectResponse($request, 'Hapus masal data Peserta Pendamping telah BERHASIL dilakukan!')
        : $this->redirectResponse($request, 'Hapus masal data Peserta Pendamping telah GAGAL dilakukan!');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
