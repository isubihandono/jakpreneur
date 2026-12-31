<?php

namespace App\Http\Controllers\Backend\Peserta;

use Gate;
use App\Models\Skpd;
use App\Models\User;
use App\Models\KatalogUsaha;
use Illuminate\Http\Request;
use App\Models\PesertaPraPkt;
use App\Models\ProfilPeserta;
use App\Utils\RequestSearchQuery;
use App\Exceptions\GeneralException;
use App\Models\PesertaKelompokSasaran;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\EventPesertaIndikatorResource;
use App\Repositories\Contracts\ProfilPesertaRepository;
use App\Http\Resources\PesertaKelompokSasaranInfoResource;
use App\Http\Resources\PesertaKelompokSasaranBerandaResource;
use App\Models\EventPesertaIndikator;
use App\Models\PesertaEvent;
use Illuminate\Http\RedirectResponse;

class PesertaProfilController extends BackendController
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


  public function show()
  {
    $user = auth()->user();
    $peserta = $user ? $user->profilPeserta : null;
    return $peserta;
  }

  public function kelompokSasaran($peserta_profil = null)
  {
    if ($peserta_profil) {
      $peserta = ProfilPeserta::findBySlug($peserta_profil);
    } else {
      $peserta = auth()->user()->profil;
    }
    $out = [];
    if ($peserta instanceof ProfilPeserta) {
      $out = $peserta->kelompokSasarans()->orderBy('created_at', 'desc')->get();
    }
    return response()->json($out);
  }

  public function kelompokSasaranActive()
  {
    $peserta = auth()->user()->profil;
    if (!($peserta instanceof ProfilPeserta)) {
      throw new GeneralException("Profil Anda bukan sebagai Profil Peserta");
    }
    $out = $peserta->kelompokSasarans()->actives()->first();
    // if (! $out) $out = $peserta->kelompokSasarans()->where('periode',date('Y'))->orderBy('created_at','desc')->first();
    return response()->json($out);
  }

  public function kelompokSasaranTerakhir()
  {
    $peserta = auth()->user()->profil;
    if (!($peserta instanceof ProfilPeserta)) {
      throw new GeneralException("Profil Anda bukan sebagai Profil Peserta");
    }
    $out = $peserta->kelompokSasarans()->actives()->first();
    if (!$out) $out = $peserta->kelompokSasarans()->where('periode', date('Y'))->orderBy('created_at', 'desc')->first();
    return response()->json($out);
  }

  public function getPesertaKelompokSasaranTerakhir()
  {
    $peserta = auth()->user()->profil;
    //check peserta kelompok sasaran
    $checkSasaran = $peserta->kelompokSasarans()->actives()->first();
    if (empty($checkSasaran)) {
      //set default peserta kelompok sasaran
      $checkNik = PesertaPraPkt::where('nik', $peserta->nik)->where('terdaftar_pkt', 0)->first();
      $periode = $checkNik ? 2018 : date('Y');

      $pesertaKS = new PesertaKelompokSasaran(); //default
      $pesertaKS->insert([
        'id' => $pesertaKS->max('id') + 1,
        'peserta_id' => $peserta->id,
        'kelompok_sasaran_id' => 2,
        'periode' => $periode,
        'active' => 1,
        'status' => 'ongoing',
        'profil_id' => auth()->user()->profil_id,
        'profil_type' => 'App\Models\ProfilMulaiUsaha',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ]);
    }

    if (!($peserta instanceof ProfilPeserta)) {
      throw new GeneralException("Profil Anda bukan sebagai Profil Peserta");
    }
    $out = $peserta->kelompokSasarans()->actives()->orderBy('created_at', 'desc')->first();
    if (!$out) $out = $peserta->kelompokSasarans()->orderBy('created_at', 'desc')->first();
    return response()->json(new PesertaKelompokSasaranBerandaResource($out));
  }


  public function getInputOmsetPerhari($PesertaEvent, Request $request)
  {
    $peserta = auth()->user()->profil;
    if (!($peserta instanceof ProfilPeserta)) {
      throw new GeneralException("Profil Anda bukan sebagai Profil Peserta");
    }

    $query = EventPesertaIndikator::where('peserta_event_id', $PesertaEvent)->get();
    // dd($query);
    return EventPesertaIndikatorResource::collection($query);
  }

  public function kelompokSasaranDone()
  {
    $peserta = auth()->user()->profil;
    if (!($peserta instanceof ProfilPeserta)) {
      throw new GeneralException("Profil Anda bukan sebagai Profil Peserta");
    }
    $out = $peserta->kelompokSasarans()->done()->get();
    return response()->json($out);
  }

  public function pesertaPelatihan(PesertaKelompokSasaran $kelompok_sasaran)
  {
    if (!$kelompok_sasaran) {
      throw new GeneralException('Peserta Kelompok Sasaran tersebut tidak ada!');
    }

    $peserta = auth()->user()->profil;
    $out = [];
    if ($peserta instanceof ProfilPeserta  && $peserta->id == $kelompok_sasaran->peserta_id) {
      $peserta_pelatihan = $kelompok_sasaran->pesertaPelatihans;
      $peserta_pelatihan_kolab = $kelompok_sasaran->pesertaPelatihanKolabs;
      $peserta_pelatihan_kolab['pelatihan'] = $peserta_pelatihan_kolab ? $peserta_pelatihan_kolab->pelatihanKolaborator : null;

      $pesertaPelatihan = $peserta_pelatihan ? $peserta_pelatihan : $peserta_pelatihan_kolab;
      $out = [
        'jenis_pelatihan' => $peserta_pelatihan ? 'apbd' : 'kolaborator',
        'peserta_pelatihan' => $pesertaPelatihan,
      ];
    }
    return response()->json($out);
  }

  public function pesertakelompokSasaran($kelompok_sasaran)
  {
    $kelompok_sasaran = PesertaKelompokSasaran::findBySlug($kelompok_sasaran);
    if (!$kelompok_sasaran) {
      throw new GeneralException('Peserta Kelompok Sasaran tersebut tidak ada!');
    }

    return response()->json($kelompok_sasaran);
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
      // 'nik' => 'required|string|max:24',
      // 'kk' => 'required|string|max:24',
      // 'email' => 'required|string|email|max:191',
      // 'ponsel' => 'required|string|max:32',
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

   public function update($peserta_profil, Request $request)
  {
    if (!(Gate::check('Manage Peserta Pendamping') || auth()->user()->peserta_id == $peserta_profil->id)) {
      abort(403, 'Akses ditolak!');
    }

    $peserta_profil = ProfilPeserta::findBySlug($peserta_profil);
    if (empty($peserta_profil->id)) { //data is empty
      abort(204, 'Data yang anda maksud tidak ada!');
    }

    $kode_pos = isset($request->domisili_kodepos['kode_pos']) ? $request->domisili_kodepos['kode_pos'] : '';
    $peserta_profil->fill([
      'domisili_ktp' => $request->domisili_ktp,
      'domisili_alamat' => $request->domisili_alamat,
      'domisili_rt' => $request->domisili_rt,
      'domisili_rw' => $request->domisili_rw,
      'domisili_kelurahan' => $request->domisili_kelurahan,
      'domisili_kecamatan' => $request->domisili_kecamatan,
      'domisili_kabupaten' => $request->domisili_kabupaten,
      'domisili_provinsi' => $request->domisili_provinsi,
      'domisili_kodepos' => empty($kode_pos) ? $request->domisili_kodepos : $kode_pos,
    ]);

    $saved = $this->peserta->save($peserta_profil, $request->input());

    return $saved ? $this->redirectResponse($request, 'Profil Peserta BERHASIL diupdate.')
      : $this->redirectResponse($request, 'Profil Peserta GAGAL diupdate!');
  }

  public function hapusKelompokSasaran($kelompok_sasaran, Request $request)
  {
    $kelompok_sasaran = PesertaKelompokSasaran::findBySlug($kelompok_sasaran);
    if (!$kelompok_sasaran) {
      throw new GeneralException('Peserta Kelompok Sasaran yang dimaksud tidak ada!');
    }
    if ($kelompok_sasaran->pendamping) {
      return $this->redirectResponse($request, 'Anda sudah memiliki pendamping, hapus harapan bergabung gagal!', 'error', 'has_pendamping');
    }

    $deleted = $kelompok_sasaran->delete();

    $cek_ktp = ProfilPeserta::where('id', $kelompok_sasaran->peserta_id)->first();
    $isDKI = $cek_ktp->ktp_jakarta;

    if ($deleted && $isDKI) {
      ProfilPeserta::where('id', $kelompok_sasaran->peserta_id)->update([
        'skpd_id' => null
      ]);
    }

    return $deleted ? $this->redirectResponse($request, 'Peserta Kelompok Sasaran BERHASIL dihapus!')
      : $this->redirectResponse($request, 'Peserta Kelompok Sasaran GAGAL dihapus!', 'error');
  }

  public function existOn2018(Request $request)
  {
    $peserta = PesertaPraPkt::query()
      ->select([
        'id',
        'nik',
        'nama',
        'kode_skpd',
        'kelompok_sasaran_id',
        'urutan_tahapan'
      ])
      ->where('nik', $request->nik)
      ->first();

    if ($peserta) {
      $skpd = Skpd::where('kode', $peserta->kode_skpd)->first();
      $peserta['skpd'] = $skpd;
    }

    return $peserta ? [
      'status' => true,
      'data' => [
        // 'nik' => $peserta->nik,
        'skpd_id' => $skpd->id,
        'kode' => $skpd->kode,
        'kelompok_sasaran_id' => $peserta->kelompok_sasaran_id,
        'periode' => 2018,
      ]
    ] : [
      'status' => false,
      'data' => []
    ];
  }
}
