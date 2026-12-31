<?php

namespace App\Http\Controllers\Backend\Peserta;

use Gate;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\PesertaPraPkt;
use App\Models\ProfilPeserta;
use App\Utils\RequestSearchQuery;
use App\Models\PesertaProfilUsaha;
use App\Exceptions\GeneralException;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ProfilUsahaResource;
use App\Http\Resources\ProfilUsahaShowResource;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\ProfilUsahaDetailWilayahResource;
use App\Http\Resources\UserProfilUsahaResource;
use App\Models\V2\ProfilUsaha;
use App\Repositories\Contracts\PesertaProfilUsahaRepository;

class PesertaProfilUsahaController extends BackendController
{
  protected $profilUsaha;

  /**
   * RegisterController constructor.
   *
   * @param AccountRepository $profilUsaha
   */
  public function __construct(PesertaProfilUsahaRepository $profilUsaha)
  {
    $this->profilUsaha = $profilUsaha;
  }

  public function search(Request $request)
  {
    // $skpd = optional(auth()->user()->profil)->skpd;
    if (auth()->user()->is_peserta) {
      $peserta_id = auth()->user()->id;
    }
    else {
      $peserta = ProfilPeserta::findBySlug($request->peserta);
      $peserta_id = $peserta ? $peserta->id : null;
    }
    $query = ProfilUsaha::where('user_id', $peserta_id);
    $cache_key = 'pesertaprofilusaha-' . $peserta_id . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'nama_lengkap_perusahaan',
        'alamat_usaha',
    ]);
    // dd($requestSearchQuery->result(['*']));
    $result = $requestSearchQuery->result(['*']);

    return UserProfilUsahaResource::collection($result);
  }

  public function store(Request $request)
  {
    if ($request->has('from_pendaftaran')) {
      $input = new Request($request->profil_usaha);
    } else {
      $input = $request;
    }

    // $this->authorize('Manage Profil Usaha');
    $peserta = ProfilPeserta::findBySlug($input->peserta_id);
    $input->merge([
      'peserta_id' => $peserta->id,
      'provinsi_id' => !$input->alamat_rumah ? $input->provinsi['id'] : null,
      'kabupaten_id' => !$input->alamat_rumah ? $input->kabupaten['id'] : null,
      'kecamatan_id' => !$input->alamat_rumah ? $input->kecamatan['id'] : null,
      'kelurahan_id' => !$input->alamat_rumah ? $input->kelurahan['id'] : null,
      'bantuan_id' => $input->bantuan,
      'jenis_usaha' => $input->jenis_usaha['id'],
      'created_by' => auth()->user()->id
    ]);

    $profil_usaha = $this->profilUsaha->make(
      $input->only(
        'peserta_id',
        'nama_usaha',
        'jenis_usaha',
        'mulai_beroperasi',
        'email',
        'ponsel',
        'komoditi_usaha',
        'provinsi_id',
        'kabupaten_id',
        'kecamatan_id',
        'kelurahan_id',
        'no_rt',
        'no_rw',
        'alamat_usaha',
        'bantuan_id',
        'bantuan_desc',
        'created_by',
        'alamat_rumah',
        'operasional_usaha'
      )
    );

    $saved = $this->profilUsaha->save($profil_usaha, $input->input());

    if ($request->has('from_pendaftaran')) {
      return $saved['status'] ? $saved
      : [
          'profil_usaha_id' => null,
          'status' => false
        ];
    }
    else {
      return $saved['status'] ? $this->redirectResponse($input, 'Profil Usaha BERHASIL disimpan.', 'success')
      : $this->redirectResponse($input, 'Profil Usaha GAGAL disimpan!', 'error');
    }
  }

  public function update($profilUsaha, Request $request)
  {
    if ($request->has('from_pendaftaran')) {
      $input = new Request($request->profil_usaha);
    } else {
      $input = $request;
    }

    // $this->authorize('Manage Profil Usaha');
    $pesertaProfilUsaha = PesertaProfilUsaha::findBySlug($profilUsaha);
    $input->merge([
      'provinsi_id' => !$input->alamat_rumah ? $input->provinsi['id'] : null,
      'kabupaten_id' => !$input->alamat_rumah ? $input->kabupaten['id'] : null,
      'kecamatan_id' => !$input->alamat_rumah ? $input->kecamatan['id'] : null,
      'kelurahan_id' => !$input->alamat_rumah ? $input->kelurahan['id'] : null,
      'bantuan_id' => $input->bantuan,
      'jenis_usaha' => $input->jenis_usaha['id'],
    ]);

    $pesertaProfilUsaha->fill(
      $input->only(
        'peserta_id',
        'nama_usaha',
        'jenis_usaha',
        'mulai_beroperasi',
        'email',
        'ponsel',
        'komoditi_usaha',
        'provinsi_id',
        'kabupaten_id',
        'kecamatan_id',
        'kelurahan_id',
        'no_rt',
        'no_rw',
        'alamat_usaha',
        'bantuan_id',
        'bantuan_desc',
        'created_by',
        'alamat_rumah',
        'operasional_usaha'
      )
    );

    $saved = $this->profilUsaha->save($pesertaProfilUsaha, $input->input());

    if ($request->has('from_pendaftaran')) {
      return $saved['status'] ? $saved
        : [
          'profil_usaha_id' => null,
          'status' => false
        ];
    } else {
      return $saved ? $this->redirectResponse($input, 'Profil Usaha BERHASIL diubah.')
      : $this->redirectResponse($input, 'Profil Usaha GAGAL disimpan!', 'diubah');
    }
  }

  public function destroy($profilUsaha, Request $request)
  {
    // $this->authorize('Manage Profil Usaha');
    $pesertaProfilUsaha = PesertaProfilUsaha::findBySlug($profilUsaha);
    $remove = $this->profilUsaha->destroy($pesertaProfilUsaha);
    if($remove) {
      $count = PesertaProfilUsaha::where('peserta_id', $pesertaProfilUsaha->peserta_id)->count();

      if ($count == 0) {
        ProfilPeserta::where('id', $pesertaProfilUsaha->peserta_id)->update(['is_have_usaha' => 0]);
      }
    }


    return $this->redirectResponse($request, 'Profil Usaha telah dihapus!');
  }

  public function getProfilUsaha($peserta_id)
  {
    $peserta = ProfilPeserta::findBySlug($peserta_id);
    if (!$peserta) {
      throw new GeneralException('Peserta tersebut tidak ditemukan!');
    }

    return PesertaProfilUsaha::where('peserta_id',$peserta->id)->orderBy('updated_at', 'DESC')->first();
  }


  public function getMulaiOprasi(Request $request)
  {
    $peserta = $request->peserta_id;

    if (!$peserta) {
      throw new GeneralException('Peserta tersebut tidak ditemukan!');
    }


    $table = \DB::connection(config('database.replica'))->table('peserta_profil_usaha');

    $query = $table->select(
      'peserta_profil_usaha.id',
      'peserta_profil_usaha.peserta_id',
      'peserta_profil_usaha.nama_usaha',
      'peserta_profil_usaha.mulai_beroperasi'
    )
    ->where('peserta_profil_usaha.peserta_id', $peserta)
    ->orderBy('peserta_profil_usaha.mulai_beroperasi', 'DESC')
    ->first();

    return response()->json($query);

  }

  public function getProfilUsahaAll($peserta_id)
  {
    $user = auth()->user();
    // $peserta = ProfilPeserta::findBySlug($peserta_id);
    // if (!$peserta) {
    if (!$user) {
      throw new GeneralException('Peserta tersebut tidak ditemukan!');
    }
    //$reaktivasi = "select user_id from users_reaktivasi";
    // return PesertaProfilUsaha::where('peserta_id',$peserta->id)->orderBy('updated_at', 'DESC')->get();
  $query = ProfilUsaha::with('produk', 'produk.foto', 'user', 'qrisDetail', 'alamatUsahaOnline', 'reaktivasi')
  ->where('users_profil_usaha.user_id', $user->id)
  ->where('users_profil_usaha.verifikasi', 1)
  ->whereHas('reaktivasi', function($q) {
    $q->where('aktivasi_whatsapp', 1);
  })
  ->orderBy('users_profil_usaha.created_at', 'DESC')
  ->get();

  //return $query;
  return UserProfilUsahaResource::collection($query);
   

  }

  public function getAll($peserta_id)
  {
    $peserta = ProfilPeserta::findBySlug($peserta_id);
    if (!$peserta) {
      throw new GeneralException('Peserta tersebut tidak ditemukan!');
    }

    $ppu = PesertaProfilUsaha::where('peserta_id', $peserta->id)->orderBy('updated_at', 'DESC')->get();
    return ProfilUsahaDetailWilayahResource::collection($ppu);
  }


  public function show($profilUsaha)
  {
    $profilUsaha = $profilUsaha;
    return PesertaProfilUsaha::findBySlug($profilUsaha);
  }

  public function showDetail($profilUsaha)
  {
    $ppu = PesertaProfilUsaha::findBySlug($profilUsaha);
    $result = PesertaProfilUsaha::where('id', $ppu->id)->first();

    return new ProfilUsahaShowResource($result);
  }

  public function set_profil_usaha(Request $request)
  {
    $saved = ProfilPeserta::where('id', $request->peserta)->update(['is_have_usaha' => 0]);
    return $saved ? $this->redirectResponse($request, 'Profil Usaha BERHASIL disimpan.')
    : $this->redirectResponse($request, 'Profil Usaha GAGAL disimpan!', 'error');
  }

  /**
   * get semua profil usaha yang sudah di verifikasi oleh pendamping
   */

  public function getAllProfilUsaha($peserta_id)
  {
    $peserta = ProfilPeserta::with('user')->where('id', $peserta_id)->first();
    if (!$peserta) {
      throw new GeneralException('Peserta tersebut tidak ditemukan!');
    }

    $query = ProfilUsaha::where('user_id', $peserta->user->id)
    ->whereNotNull('nib')
    ->where('verifikasi', 1)
    ->orderBy('updated_at', 'DESC')->get();
    return UserProfilUsahaResource::collection($query);
  }
} 