<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Http\Controllers\Backend\BackendController;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PesertaPraPkt;
use App\Models\PesertaPraProfilUsaha;
use App\Models\ProfilPeserta;
use App\Repositories\Contracts\PesertaPraProfilUsahaRepository;
use App\Utils\RequestSearchQuery;

class PesertaPraProfilUsahaController extends BackendController
{
  protected $profilUsahaPra;

  /**
   * RegisterController constructor.
   *
   * @param AccountRepository $profilUsahaPra
   */
  public function __construct(PesertaPraProfilUsahaRepository $profilUsahaPra)
  {
    $this->profilUsahaPra = $profilUsahaPra;
  }

  public function search(Request $request)
  {
    // $skpd = optional(auth()->user()->profil)->skpd;
    $peserta = PesertaPraPkt::findBySlug($request->peserta);
    $query = PesertaPraProfilUsaha::query()
      ->where('peserta_id', $peserta->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama_usaha',
      'alamat_usaha',
    ]);

    return $requestSearchQuery->result([
      'id',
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
      'alamat_rumah'
    ]);
  }

  public function store(Request $request)
  {
    // $this->authorize('Manage Profil Usaha');
    $peserta = PesertaPraPkt::findBySlug($request->peserta_id);
    $request->merge([
      'peserta_id' => $peserta->id,
      'provinsi_id' => !$request->alamat_rumah ? $request->provinsi['id'] : null,
      'kabupaten_id' => !$request->alamat_rumah ? $request->kabupaten['id'] : null,
      'kecamatan_id' => !$request->alamat_rumah ? $request->kecamatan['id'] : null,
      'kelurahan_id' => !$request->alamat_rumah ? $request->kelurahan['id'] : null,
      'bantuan_id' => $request->bantuan,
      'jenis_usaha' => $request->jenis_usaha['id'],
      'created_by' => auth()->user()->id
    ]);

    $profil_usaha = $this->profilUsahaPra->make(
      $request->only(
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
        'alamat_rumah'
      )
    );
 
    if ($profil_usaha) {
      $saved = PesertaPraPkt::where('id', $request->peserta_id)->update(['is_have_usaha' => true]);
    }

    $saved = $this->profilUsahaPra->save($profil_usaha, $request->input());

    return $saved ? $this->redirectResponse($request, 'Profil Usaha BERHASIL disimpan.')
    : $this->redirectResponse($request, 'Profil Usaha GAGAL disimpan!', 'error');
  }

  public function update($profilUsahaPra, Request $request)
  {
    // $this->authorize('Manage Profil Usaha');
    $profilUsahaPra = PesertaPraProfilUsaha::findBySlug($profilUsahaPra);
    $request->merge([
      'provinsi_id' => !$request->alamat_rumah ? $request->provinsi['id'] : null,
      'kabupaten_id' => !$request->alamat_rumah ? $request->kabupaten['id'] : null,
      'kecamatan_id' => !$request->alamat_rumah ? $request->kecamatan['id'] : null,
      'kelurahan_id' => !$request->alamat_rumah ? $request->kelurahan['id'] : null,
      'bantuan_id' => $request->bantuan,
      'jenis_usaha' => $request->jenis_usaha['id'],
    ]);

    $profilUsahaPra->fill(
      $request->only(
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
        'alamat_rumah'
      )
    );

    if ($profilUsahaPra) {
      $saved = PesertaPraPkt::where('id', $request->peserta_id)->update(['is_have_usaha' => true]);
    }

    $saved = $this->profilUsahaPra->save($profilUsahaPra, $request->input());

    return $saved ? $this->redirectResponse($request, 'Profil Usaha BERHASIL diubah.')
    : $this->redirectResponse($request, 'Profil Usaha GAGAL disimpan!', 'diubah');
  }

  public function show($profilUsahaPra)
  {
    return PesertaPraProfilUsaha::findBySlug($profilUsahaPra);
  }


  public function destroy($profilUsahaPra, Request $request)
  {
    // $this->authorize('Manage Profil Usaha');
    $pesertaProfilUsaha = PesertaPraProfilUsaha::findBySlug($profilUsahaPra);
    $this->profilUsahaPra->destroy($pesertaProfilUsaha);


    $checkProfilUsaha = PesertaPraProfilUsaha::where('peserta_id', $pesertaProfilUsaha->peserta_id)->get();

    if ($pesertaProfilUsaha) {
      $getData = $checkProfilUsaha->toArray();
      // dd($pesertaProfilUsaha->peserta_id);

      if ($getData == []) {
        PesertaPraPkt::where('id', $pesertaProfilUsaha->peserta_id)->update(['is_have_usaha' => 0]);
      }
    }

    return $this->redirectResponse($request, 'Profil Usaha telah dihapus!');
  }

  public function set_profil_usaha_pra(Request $request)
  {
    $saved = PesertaPraPkt::where('id', $request->peserta)->first();
    $saved = PesertaPraPkt::where('id', $request->peserta)->update(['is_have_usaha' => 0]);
    return $saved ? $this->redirectResponse($request, 'Profil Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Profil Usaha GAGAL disimpan!', 'error');
  }

}
