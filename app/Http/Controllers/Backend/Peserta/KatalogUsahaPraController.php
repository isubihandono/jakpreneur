<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Http\Controllers\Backend\BackendController;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\KatalogUsahaPra;
use App\Models\PesertaPraProfilUsaha;
use App\Repositories\Contracts\KatalogUsahaPraRepository;
use App\Utils\RequestSearchQuery;

class KatalogUsahaPraController extends BackendController
{
  protected $katalog_usaha_pra;

  public function __construct(KatalogUsahaPraRepository $katalog_usaha_pra)
  {
    $this->katalog_usaha_pra = $katalog_usaha_pra;
  }

  public function searchByProfilUsaha($profil_usaha_pra, Request $request)
  {
    $profil_usaha_pra = PesertaPraProfilUsaha::findBySlug($profil_usaha_pra);
    if (!$profil_usaha_pra) {
      throw new GeneralException('Parameter Profil Usaha tidak ada/tidak ditemukan.');
    }

    $query = $this->katalog_usaha_pra
      ->query()
      // ->where('peserta_id', auth()->user()->profil->id)
      ->where('profil_usaha_id', $profil_usaha_pra->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'nama_produk',
          'alamat',
          'website',
          'telp',
          'harga_min',
          'harga_max',
          'keterangan',
          'active'
        ],
        [
          'Nama Produk',
          'Alamat Usaha',
          'Website',
          'Telepon',
          'Harga Minimum',
          'Harga Maksimum',
          'Keterangan',
          'Aktif',
        ],
        'katalog_usaha'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'peserta_id',
      'peserta_kelompok_sasaran_id',
      'nama_produk',
      'alamat',
      'website',
      'telp',
      'harga_min',
      'harga_max',
      'keterangan',
      'active',
      'profil_usaha_id',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param KatalogUsahaPra $katalog_usaha_pra
   *
   * @return KatalogUsahaPra
   */
  public function show($katalog_usaha_pra)
  {
    return KatalogUsahaPra::findBySlug($katalog_usaha_pra);
  }

  public function store(Request $request)
  {
    // dd($request->file('foto_produk'));
    $this->authorize('Manage Katalog Sendiri');

    $katalog_usaha_pra = $this->katalog_usaha_pra->make(
      $request->only(
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'nama_produk',
        'harga_min',
        'keterangan',
        'active',
        'profil_usaha_id'
      )
    );

    $saved = $this->katalog_usaha_pra->save($katalog_usaha_pra, $request->input(), $request->file('foto_produk'));

    return $saved ? $this->redirectResponse($request, 'Katalog Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Katalog Usaha GAGAL disimpan!', 'error');
  }

  public function updateV2($profil_usaha, $katalog_usaha_pra, Request $request)
  {
    $this->authorize('Manage Katalog Sendiri');
    $katalog_usaha_pra = KatalogUsahaPra::findBySlug($katalog_usaha_pra);

    if ($request->has('gambarProduk')) {  //needed for pkt mobile
      $request->merge(['gambar' => (array) json_decode($request->gambarProduk)]);
    }

    $katalog_usaha_pra->fill(
      $request->only(
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'nama_produk',
        'harga_min',
        'keterangan',
        'active',
        'profil_usaha_id'
      )
    );

    $saved = $this->katalog_usaha_pra->save($katalog_usaha_pra, $request->input(), $request->file('foto_produk'));

    return $saved ? $this->redirectResponse($request, 'Katalog Usaha BERHASIL disimpan.')
    : $this->redirectResponse($request, 'Katalog Usaha GAGAL disimpan!', 'error');
  }

  /**
   * @param KatalogUsahaPra    $katalog_usaha_pra
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($katalog_usaha_pra, Request $request)
  {
    $this->authorize('Manage Katalog Sendiri');

    $katalog_usaha_pra = KatalogUsahaPra::findBySlug($katalog_usaha_pra);

    $this->katalog_usaha_pra->destroy($katalog_usaha_pra);

    return $this->redirectResponse($request, 'Katalog Usaha telah dihapus!');
  }

  public function activeToggle(KatalogUsahaPra $katalog_usaha_pra)
  {
    $this->authorize('Manage Katalog Sendiri');
    $katalog_usaha_pra->update(['active' => !$katalog_usaha_pra->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Manage Katalog Sendiri');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->katalog_usaha_pra->batchDestroy($ids);

        return $this->redirectResponse($request, 'Katalog Usaha terpilih telah dihapus!');
        break;
      case 'activate':
        $this->katalog_usaha_pra->batchActivate($ids);

        return $this->redirectResponse($request, 'Katalog Usaha terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->katalog_usaha_pra->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Katalog Usaha terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

}
