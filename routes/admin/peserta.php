<?php
/*
|--------------------------------------------------------------------------
| Peserta Routes
|--------------------------------------------------------------------------
|
| Here is where you can register Peserta routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "web" middleware group and inside Peserta namespace.
|
*/

//admin.peserta
Route::group([
  'namespace' => 'Peserta',
], function () {
  Route::get('peserta/test','PesertaController@tesPeserta')->name('peserta.tes-peserta');
  Route::get('peserta/cek-peserta/{peserta}', 'PesertaController@cekPeserta')->name('peserta.cek-peserta');
  Route::get('peserta/search', 'PesertaController@search')->name('peserta.search');
  Route::get('peserta/peserta-ganti-skpd', 'PesertaController@pesertaGantiSkpd')->name('peserta.pesertaGantiSkpd');
  //new
  Route::get('peserta/peserta-ganti-skpd/get', 'PesertaController@getPesertaGantiSkpd')->name('peserta.getPesertaGantiSkpd');

  Route::get('peserta/search-pasar-jaya', 'PesertaController@searchPasarJaya')->name('peserta.pasar-jaya');
  Route::get('peserta/search-profil-usaha', 'PesertaController@searchProfilUsaha')->name('peserta.search-profil-usaha');
  Route::get('peserta/search-non-dki', 'PesertaController@searchNonDki')->name('peserta.search-non-dki');
  Route::get('peserta/search_nondkinopendamping', 'PesertaController@searchNonDkiNoPendamping')->name('peserta.search_nondkinopendamping');
  Route::get('peserta/count', 'PesertaController@count')->name('peserta.count');
  Route::get('peserta/search-pivot/{params}', 'PesertaController@searchPivot')->name('peserta.search_pivot');
  Route::get('peserta/{peserta}/show', 'PesertaController@show')->name('peserta.show');
  Route::get('peserta/{peserta}/show-min', 'PesertaController@showMinimum')->name('peserta.show-minimum-res');
  Route::post('peserta/phone-check', 'PesertaController@checkPhone')->name('peserta.phone-check');
  Route::post('peserta/email-check', 'PesertaController@checkMail')->name('peserta.email-check');
  Route::post('peserta', 'PesertaController@store')->name('peserta.store');
  Route::post('peserta/{pks}/set-pendamping', 'PesertaController@setPendamping')->name('peserta.set_pendamping');
  Route::match(['put','patch'],'peserta/{peserta}/update', 'PesertaController@update')->name('peserta.update');
  Route::match(['put','patch'],'peserta/{peserta}/ganti-skpd', 'PesertaController@gantiSkpd')->name('peserta.gantiSkpd');
  Route::post('peserta/proses-pengajuan', 'PesertaController@pindahSkpd')->name('peserta.pindahSkpd');
  Route::post('peserta/pengajuan-pindah-skpd', 'PesertaController@pengajuanPindahSkpd')->name('peserta.pengajuanPindahSkpd');
  Route::delete('peserta/{peserta}/delete', 'PesertaController@destroy')->name('peserta.destroy');
  Route::match(['put', 'patch'], 'peserta/{peserta}/update-bio', 'PesertaController@updateBiodata')->name('peserta.update-bio');
  Route::post('peserta/update-domisili/{peserta}', 'PesertaController@updateDomisili')->name('peserta.update_domisili');
  // Route::resource('peserta', 'PesertaController', [
  //   'only' => ['store', 'update', 'destroy'],
  // ]);

  Route::post('peserta/exist', 'PesertaController@exist')->name('peserta.exist');
  Route::post('peserta/batch_action', 'PesertaController@batchAction')->name('peserta.batch_action');
  Route::post('peserta/{peserta}/active', 'PesertaController@activeToggle')->name('peserta.active');
  Route::get('peserta/peserta-capaian-indikator/{params}/list', 'PesertaController@pesertaCapaianIndikator')->name('peserta.capaian_indikator');
  Route::get('peserta/{peserta}/dokumen', 'PesertaController@pesertaDokumen')->name('peserta.peserta_dokumen');
  Route::get('peserta/activity', 'PesertaController@activityHistory')->name('peserta.activity');

  Route::get('referensi-bank', 'UmkmHijauController@getBank')->name('referensi-bank');
  Route::get('umkm-hijau/exist', 'UmkmHijauController@getUmkmExist')->name('getExist.umkm-hijau');
  Route::get('ref-pertanyaan/umkm-hijau', 'UmkmHijauController@getPertanyaan')->name('getPertanyaan.umkm-hijau');
  Route::post('ref-pertanyaan/umkm-hijau/store', 'UmkmHijauController@store')->name('umkm-hijau.store');
  //
  Route::get('ref-pertanyaan/pemodalan', 'UmkmHijauController@getPertanyaanPemodalan')->name('getPertanyaan.pemodalan');

  Route::get('namabank/search', 'UmkmHijauController@searchBank')->name('namabank.search');
});

//admin.peserta-profil
Route::group([
  'namespace' => 'Peserta',
  'as'=>'peserta-profil.'
], function () {
  Route::get('peserta-profil/kelompok-sasaran/{peserta_profil?}', 'PesertaProfilController@kelompokSasaran')->name('kelompok_sasaran');
  Route::get('peserta-profil/kelompok-sasaran-aktif', 'PesertaProfilController@kelompokSasaranActive')->name('kelompok_sasaran_active');
  Route::get('peserta-profil/kelompok-sasaran-terakhir', 'PesertaProfilController@kelompokSasaranTerakhir')->name('kelompok_sasaran_terakhir');
  Route::get('peserta-profil/kelompok-sasaran-done', 'PesertaProfilController@kelompokSasaranDone')->name('kelompok_sasaran_done');
  Route::get('peserta-profil/{kelompok_sasaran}/pelatihans', 'PesertaProfilController@pesertaPelatihan')->name('peserta_pelatihan');
  Route::get('peserta-profil/{kelompok_sasaran}/show', 'PesertaProfilController@pesertaKelompokSasaran')->name('peserta_kelompok_sasaran');
  Route::get('peserta-profil/show', 'PesertaProfilController@show')->name('show');
  Route::put('peserta-profil/{peserta_profil}', 'PesertaProfilController@update')->name('update');
  Route::delete('peserta-profil/{kelompok_sasaran}/delete', 'PesertaProfilController@hapusKelompokSasaran')->name('hapus_kelompok_sasaran');

  Route::get('peserta-profil/pks-latest', 'PesertaProfilController@getPesertaKelompokSasaranTerakhir')->name('pks_latest');
  Route::get('peserta-profil/{pesertaEvent}/list-input-omset', 'PesertaProfilController@getInputOmsetPerhari')->name('get_input_omset_perhari');
  Route::get('peserta-profil/{nik}/before-jakpreneur', 'PesertaProfilController@existOn2018')->name('before-jakpreneur');
});

//admin.peserta-pendaftaran
Route::group([
  'namespace' => 'Peserta',
  'as'=>'peserta-pendaftaran.'
], function () {
  Route::post('peserta-pendaftaran/create', 'PesertaPendaftaranController@store')->name('store');
});

//admin.peserta-identifikasi
Route::group([
  'namespace' => 'Peserta',
  'as'=> 'peserta-identifikasi.'
], function () {
  Route::post('peserta-identifikasi/create', 'IdentifikasiPesertaController@stores')->name('store');
});

//admin.peserta-pelatihan
Route::group([
  'namespace' => 'Peserta',
  'as'=>'peserta-pelatihan.'
], function () {
  Route::get('peserta-pelatihan/kelompok-pelatihan/{pks}', 'PesertaPelatihanController@kelompokSasaranPelatihan')->name('kelompok_pelatihan');
  Route::get('peserta-pelatihan/search-pelatihan/{jenis}/s/{skpd_id?}', 'PesertaPelatihanController@searchPelatihanAktif')->name('search_pelatihan');
  Route::get('peserta-pelatihan/get-pelatihan-aktif/{peserta_id}', 'PesertaPelatihanController@getPelatihanAktif')->name('get_pelatihan_aktif');
  Route::get('peserta-pelatihan/get-pelatihan-sudah/{peserta_id}', 'PesertaPelatihanController@getPelatihanSudah')->name('get_pelatihan_sudah');
  Route::get('peserta-pelatihan/kelompok-pelatihan-all', 'PesertaPelatihanController@pelatihanAll')->name('pelatihan_all');
  Route::post('peserta-pelatihan/create', 'PesertaPelatihanController@store')->name('store');
  Route::post('peserta-pelatihan/mendaftar-apbd', 'PesertaPelatihanController@mendaftarPelatihanApbd')->name('mendaftar_apbd');
  Route::delete('peserta-pelatihan/{model}/batalkan', 'PesertaPelatihanController@batalkanPendaftaran')->name('cancel_pendaftaran');

  //Cancel Pengajuan
  Route::delete('peserta-pelatihan/{peserta}/{is_apbd}/cancel', 'PesertaPelatihanController@cancelPengajuan')->name('cancel');

  //Peserta Antrian
  Route::get('peserta-pelatihan/peserta-antrian', 'PesertaPelatihanController@pesertaAntrian')->name('peserta-antrian');
  Route::post('peserta-pelatihan/peserta-antrian-proses', 'PesertaPelatihanController@pesertaAntrianProses')->name('peserta-antrian-proses');

  //pelatihan digital
  Route::get('peserta/pelatihan-digital/akan', 'PesertaPelatihanController@getDigitalAkan')->name('pelatihan-digital-akan');
  Route::get('peserta/pelatihan-digital/exist', 'PesertaPelatihanController@getDigitalExist')->name('pelatihan-digital-exist');
  Route::get('peserta/pelatihan-digital/sudah', 'PesertaPelatihanController@getDigitalSudah')->name('pelatihan-digital-sudah');
  Route::post('peserta/pelatihan-digital/mendaftar', 'PesertaPelatihanController@mendaftarPelatihanDigital')->name('pelatihan-digital-mendaftar');
});

//admin.pelatihan-pemberkasan
Route::group([
  'namespace' => 'Peserta',
  'as'=>'pelatihan-pemberkasan.'
], function () {
  Route::get('pelatihan-pemberkasan/{pelatihan_pemberkasan}/show', 'PelatihanPemberkasanController@show')->name('show');
  Route::post('pelatihan-pemberkasan/create', 'PelatihanPemberkasanController@store')->name('store');
  Route::patch('pelatihan-pemberkasan/{pelatihan_pemberkasan}/update', 'PelatihanPemberkasanController@update')->name('update');
  Route::delete('pelatihan-pemberkasan/{pelatihan_pemberkasan}/delete', 'PelatihanPemberkasanController@destroy')->name('destroy');
});

//admin.lihat-peserta
Route::group([
  'namespace' => 'Peserta',
  'as'=>'lihat-peserta.'
], function () {
  Route::get('lihat-peserta/search', 'LihatPesertaController@search')->name('search');
  Route::get('lihat-peserta/search-have-usaha', 'LihatPesertaController@searchHaveUsahaOnly')->name('search-have-usaha');
  Route::post('lihat-peserta/batch_action', 'LihatPesertaController@batchAction')->name('batch_action');
  Route::post('lihat-peserta/{lihat_peserta}/active', 'LihatPesertaController@activeToggle')->name('active');
  Route::get('lihat-peserta/identifikasi-peserta', 'LihatPesertaController@identifikasiProfilPeserta')->name('identifikasiProfilPeserta');
  Route::post('lihat-peserta/validasi-peserta', 'LihatPesertaController@validasiPeserta')->name('validasi-peserta');
});

//admin.tracking-status
Route::group([
  'namespace' => 'Peserta',
  'as'=>'tracking-status.'
], function () {
  Route::get('tracking-status/search', 'TrackingStatusController@search')->name('search');
});

//admin.peserta-dok
Route::group([
  'namespace' => 'Peserta',
], function () {
  Route::get('peserta-dok/{peserta}/search', 'PesertaDokumenController@search')->name('peserta-dok.search');
  Route::get('peserta-dok/{peserta}/search-all', 'PesertaDokumenController@searchAll')->name('peserta-dok.search_all');
  Route::get('peserta-dok/{peserta_dok}/show', 'PesertaDokumenController@show')->name('peserta-dok.show');

  Route::resource('peserta-dok', 'PesertaDokumenController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('peserta-dok/batch_action', 'PesertaDokumenController@batchAction')->name('peserta-dok.batch_action');
  Route::post('peserta-dok/{peserta_dok}/active', 'PesertaDokumenController@activeToggle')->name('peserta-dok.active');
  Route::post('peserta-dok/upload-ktp', 'PesertaDokumenController@uploadKtp')->name('peserta-dok.upload-ktp');
});

//admin.peserta-realisasi
Route::group([
  'namespace' => 'Peserta',
], function () {
  Route::get('peserta-realisasi/search', 'PesertaRealisasiController@search')->name('peserta-realisasi.search');
  Route::get('peserta-realisasi/{peserta_realisasi}/show', 'PesertaRealisasiController@show')->name('peserta-realisasi.show');

  Route::resource('peserta-realisasi', 'PesertaRealisasiController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('peserta-realisasi/batch_action', 'PesertaRealisasiController@batchAction')->name('peserta-realisasi.batch_action');
  Route::post('peserta-realisasi/{peserta_realisasi}/active', 'PesertaRealisasiController@activeToggle')->name('peserta-realisasi.active');
});

//admin.peserta-perizinan
Route::group([
  'namespace' => 'Peserta',
], function () {
  Route::get('peserta-perizinan/list-perizinan/{peserta_id}', 'PesertaPerizinanController@listPerizinan')->name('peserta-perizinan.list_perizinan');
  Route::get('peserta-perizinan/{pks}/cek-ptsp', 'PesertaPerizinanController@cekPerizinanPtsp')->name('peserta-perizinan.cek_ptsp');
  Route::get('peserta-perizinan/{pks}/search', 'PesertaPerizinanController@search')->name('peserta-perizinan.search');
  Route::get('peserta-perizinan/{pks?}/search-all', 'PesertaPerizinanController@searchAll')->name('peserta-perizinan.search-all');
  Route::get('peserta-perizinan/{peserta_perizinan}/show', 'PesertaPerizinanController@show')->name('peserta-perizinan.show');
  Route::get('peserta-perizinan/{pks}/get', 'PesertaPerizinanController@getPerijinanPtsp')->name('peserta-perizinan.all');
  Route::get('peserta-perizinan/{pks}/list', 'PesertaPerizinanController@getPerizinan')->name('peserta-perizinan.list');

  Route::resource('peserta-perizinan', 'PesertaPerizinanController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('peserta-perizinan/batch_action', 'PesertaPerizinanController@batchAction')->name('peserta-perizinan.batch_action');
});

//admin.peserta-tahapan
Route::group([
  'namespace' => 'Peserta',
], function () {
  Route::get('peserta-tahapan/search', 'PesertaTahapanController@search')->name('peserta-tahapan.search');
  Route::get('peserta-tahapan/search-tahapan/{urutan}', 'PesertaTahapanController@searchPesertaByTahapan')->name('peserta-tahapan.search-tahapan');
  Route::get('peserta-tahapan/search-tahapan/{urutan}/v2', 'PesertaTahapanController@searchPesertaByTahapanV2')->name('peserta-tahapan.search-tahapan-v2');
  Route::get('peserta-tahapan/search-tahapan/{urutan}/v3', 'PesertaTahapanController@searchPesertaByTahapanV3')->name('peserta-tahapan.search-tahapan-v3');
  Route::get('peserta-tahapan/search-realisasi/{urutan}', 'PesertaTahapanController@searchPesertaByRealisasiV2')->name('peserta-tahapan.search-realisasi-v2');
  Route::get('peserta-tahapan/{peserta_tahapan}/show', 'PesertaTahapanController@show')->name('peserta-tahapan.show');

  Route::resource('peserta-tahapan', 'PesertaTahapanController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('peserta-tahapan/batch_action', 'PesertaTahapanController@batchAction')->name('peserta-tahapan.batch_action');
  Route::post('peserta-tahapan/{peserta_tahapan}/active', 'PesertaTahapanController@activeToggle')->name('peserta-tahapan.active');
  Route::get('peserta-tahapan/active/{peserta}', 'PesertaTahapanController@tahapanPesertaActive')->name('peserta-tahapan.tahapan_active');
  Route::get('peserta-tahapan/{peserta}', 'PesertaTahapanController@tahapanPesertaPendaftaran')->name('peserta-tahapan.tahapan_pendaftaran');
});

//admin.katalog-usaha
Route::group([
  'namespace' => 'Peserta',
], function () {
  Route::get('katalog-usaha/all-product', 'KatalogUsahaController@allProduct')->name('katalog-usaha.all-product');
  Route::get('katalog-usaha/{katalog_usaha}/view-product', 'KatalogUsahaController@viewProduct')->name('katalog-usaha.view_product');
  Route::patch('katalog-usaha/{katalog_usaha}/verify', 'KatalogUsahaController@verifyProduct')->name('katalog-usaha.verify_product');
  Route::get('katalog-usaha/{pks}/search', 'KatalogUsahaController@search')->name('katalog-usaha.search');
  Route::get('katalog-usaha/{pks?}/search-all', 'KatalogUsahaController@searchAll')->name('katalog-usaha.search_all');
  Route::get('katalog-usaha/{katalog_usaha}/show', 'KatalogUsahaController@show')->name('katalog-usaha.show');
  Route::post('katalog-usaha/{katalog_usaha}', 'KatalogUsahaController@post')->name('katalog-usaha.post');

  Route::get('katalog-usaha/{profil_usaha}/search-produk', 'KatalogUsahaController@searchByProfilUsaha')->name('katalog-usaha.search-by-profil-usaha');
  Route::post('katalog-usaha/{profil_usaha}/simpan-katalog', 'KatalogUsahaController@storeV2')->name('katalog-usaha.store-v2');
  Route::patch('katalog-usaha/{profil_usaha}/{katalog_usaha}/update-katalog', 'KatalogUsahaController@updateV2')->name('katalog-usaha.update-v2');
  Route::delete('profil-usaha', 'UserProfilUsahaController@destroy')->name('profil-usaha.destroy');
  Route::resource('katalog-usaha', 'UserProfilUsahaController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('katalog-usaha/batch_action', 'KatalogUsahaController@batchAction')->name('katalog-usaha.batch_action');
  Route::post('katalog-usaha/{katalog_usaha}/active', 'KatalogUsahaController@activeToggle')->name('katalog-usaha.active');
  Route::get('katalog-usaha/terbaru', 'KatalogUsahaController@newProduct')->name('katalog-usaha.terbaru');
});

//admin.katalog-usaha-pra
Route::group([
  'namespace' => 'Peserta',
], function () {
  Route::get('katalog-usaha-pra/{katalog_usaha}/show', 'KatalogUsahaPraController@show')->name('katalog-usaha-pra.show');
  Route::get('katalog-usaha-pra/{profil_usaha}/search-produk', 'KatalogUsahaPraController@searchByProfilUsaha')->name('katalog-usaha-pra.search-by-profil-usaha');
  Route::post('katalog-usaha-pra/{profil_usaha}/simpan-katalog', 'KatalogUsahaPraController@storeV2')->name('katalog-usaha-pra.store-v2');
  Route::patch('katalog-usaha-pra/{profil_usaha}/{katalog_usaha}/update-katalog', 'KatalogUsahaPraController@updateV2')->name('katalog-usaha-pra.update-v2');

  Route::resource('katalog-usaha-pra', 'KatalogUsahaPraController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('katalog-usaha-pra/batch_action', 'KatalogUsahaPraController@batchAction')->name('katalog-usaha-pra.batch_action');
  Route::post('katalog-usaha-pra/{katalog_usaha}/active', 'KatalogUsahaPraController@activeToggle')->name('katalog-usaha-pra.active');
});

//admin.laporan-keuangan
Route::group([
  'namespace' => 'Peserta',
], function () {
  Route::get('laporan-keuangan/{pks}/search', 'PesertaLaporanKeuanganController@search')->name('laporan-keuangan.search');
  Route::get('laporan-keuangan/{pks}/list', 'PesertaLaporanKeuanganController@list')->name('laporan-keuangan.list');

  Route::get('laporan-keuangan/daftar/{peserta_id}', 'PesertaLaporanKeuanganController@daftar')->name('laporan-keuangan.daftar');

  Route::get('laporan-keuangan/{pks}/listRekomendasi', 'PesertaLaporanKeuanganController@listRekomendasi')->name('laporan-keuangan.listRekomendasi');

  Route::get('laporan-keuangan/index', 'PesertaLaporanKeuanganController@index')->name('laporan-keuangan.index');
  Route::get('laporan-keuangan/{pks?}/search-all', 'PesertaLaporanKeuanganController@searchAll')->name('laporan-keuangan.search_all');
  Route::get('laporan-keuangan/{laporan_keuangan}/show', 'PesertaLaporanKeuanganController@show')->name('laporan-keuangan.show');

  Route::resource('laporan-keuangan', 'PesertaLaporanKeuanganController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('laporan-keuangan/batch_action', 'PesertaLaporanKeuanganController@batchAction')->name('laporan-keuangan.batch_action');
  Route::post('laporan-keuangan/{model}/validasi', 'PesertaLaporanKeuanganController@validasi')->name('laporan-keuangan.validate');
});

Route::group(
  [
    'namespace' => 'Peserta',
    'as' => 'pemodalan-usaha.',
    // 'middleware' => ['can:Manage Referensi']
  ],
  function () {
    Route::get('pemodalan-usaha/index', 'PesertaPemodalanController@index')->name('index');
    Route::get('pemodalan-usaha/{pks}/search', 'PesertaPemodalanController@search')->name('search');
    Route::get('pemodalan-usaha/{pks?}/search-all', 'PesertaPemodalanController@searchAll')->name('search_all');
    Route::get('pemodalan-usaha/{pemodalan_usaha}/show', 'PesertaPemodalanController@show')->name('show');
    Route::get('pemodalan-usaha/search-referensi', 'PesertaPemodalanController@searchRefenrensi')->name('search-referensi');

    Route::resource('pemodalan-usaha', 'PesertaPemodalanController', [
      'only' => ['store', 'update', 'destroy'],
    ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

  Route::post('pemodalan-usaha/batch_action', 'PesertaPemodalanController@batchAction')->name('batch_action');
  Route::post('modalan-usaha/{model}/validasi', 'PesertaPemodalanController@validasi')->name('validate');
  Route::post('modalan-usaha/{model}/validasi', 'PesertaPemodalanController@validasi')->name('validate');

}
);

// pemodalan integrasi
Route::group(
  [
    'as' => 'pemodalan-usaha-integrasi.',
  ],
  function () {
    Route::get('pemodalan-usaha-integrasi/index', 'PesertaPemodalanIntegrasiController@index')->name('index');
    Route::get('pemodalan-usaha-integrasi/modal/{peserta_id}', 'PesertaPemodalanIntegrasiController@modal')->name('modal');
    Route::get('pemodalan-usaha-integrasi/{pks}/search', 'PesertaPemodalanIntegrasiController@search')->name('search');
    Route::get('pemodalan-usaha-integrasi/{pks?}/search-all', 'PesertaPemodalanIntegrasiController@searchAll')->name('search_all');
    Route::get('pemodalan-usaha-integrasi/{pemodalan_usaha}/show', 'PesertaPemodalanIntegrasiController@show')->name('show');

    Route::resource('pemodalan-usaha-integrasi', 'PesertaPemodalanIntegrasiController', [
      'only' => ['store', 'update', 'destroy'],
    ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

    Route::post('pemodalan-usaha-integrasi/batch_action', 'PesertaPemodalanIntegrasiController@batchAction')->name('batch_action');
    Route::post('pemodalan-usaha-integrasi/process', 'PesertaPemodalanIntegrasiController@processPemodalanBankDki')->name('process');
});

//admin.ganti-sasaran
Route::group([
  'namespace' => 'Peserta',
  'as' => 'ganti-sasaran.'
], function () {
  Route::get('ganti-sasaran/search', 'GantiKelompokSasaranController@search')->name('search');
  Route::get('ganti-sasaran/kelompoks-sasaran', 'GantiKelompokSasaranController@kelompokSasaranPengganti')->name('kelompok_sasaran_pengganti');
  Route::get('ganti-sasaran/{model}/show', 'GantiKelompokSasaranController@show')->name('show');
  Route::post('ganti-sasaran/create', 'GantiKelompokSasaranController@store')->name('store');
  Route::patch('ganti-sasaran/{model}/update', 'GantiKelompokSasaranController@update')->name('update');
  Route::delete('ganti-sasaran/{model}/delete', 'GantiKelompokSasaranController@destroy')->name('destroy');
  Route::post('ganti-sasaran/batch_action', 'GantiKelompokSasaranController@batchAction')->name('batch_action');
});

//admin.pemasaran-usaha
Route::group([
  'namespace' => 'Peserta',
], function () {
  Route::get('pemasaran-usaha/{pks}/search', 'PesertaPemasaranController@search')->name('pemasaran-usaha.search');
  Route::get('pemasaran-usaha/{pks?}/search-all', 'PesertaPemasaranController@searchAll')->name('pemasaran-usaha.search_all');
  Route::get('pemasaran-usaha/{pemasaran_usaha}/show', 'PesertaPemasaranController@show')->name('pemasaran-usaha.show');
  Route::post('pemasaran-usaha/{pemasaran_usaha}', 'PesertaPemasaranController@post')->name('pemasaran-usaha.post'); //needed for pkt-mobile

  Route::resource('pemasaran-usaha', 'PesertaPemasaranController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('pemasaran-usaha/batch_action', 'PesertaPemasaranController@batchAction')->name('pemasaran-usaha.batch_action');
});

//admin.peserta-indikator
Route::group([
  'namespace' => 'Peserta',
  'as'=>'peserta-indikator.'
], function () {
  Route::post('peserta-indikator/create', 'PesertaIndikatorController@store')->name('store');
  Route::get('peserta-indikator/checkData', 'PesertaIndikatorController@checkData')->name('check');
  Route::get('peserta-indikator/getData', 'PesertaIndikatorController@getData')->name('getData');
  Route::get('peserta-indikator/getDetail/{peserta}/{ispkt}/{jenis}', 'PesertaIndikatorController@getDetail')->name('getDetail');
  Route::put('peserta-indikator/update', 'PesertaIndikatorController@update')->name('update');
  Route::get('peserta-indikator/checkKS', 'PesertaIndikatorController@checkKS')->name('checkKS');
  Route::delete('peserta-indikator/delete', 'PesertaIndikatorController@delete')->name('delete');
  Route::get('peserta-indikator/Cheking-Indikator-Peserta', 'PesertaIndikatorController@checkingIndikatorPeserta')->name('chekingIndikatorPeserta');
  Route::get('peserta-indikator/checkDataAktif', 'PesertaIndikatorController@checkDataAktif')->name('check-aktif');
  Route::get('peserta-indikator/getSysdate', function(){
    return now();
  })->name('getsysdate');
});


//admin.peserta-pelatihan-kolaborators
Route::group([
  'namespace' => 'Peserta',
  'as'=>'pesertapltkolaborators.'
], function () {
  Route::get('pelatihan-kolaborators/list', 'PesertaPltKolaboratorsController@list')->name('list');
  Route::get('pelatihan-kolaborators/list-akan', 'PesertaPltKolaboratorsController@getPelatihanAkan')->name('list_akan');
  Route::get('pelatihan-kolaborators/list-wuib/{peserta_id}', 'PesertaPltKolaboratorsController@getPelatihanWuib')->name('list_wuib');
  Route::get('pelatihan-kolaborators/list-sudah/{peserta_id}', 'PesertaPltKolaboratorsController@getPelatihanSudah')->name('list_sudah');
  Route::get('pelatihan-kolaborators/search', 'PesertaPltKolaboratorsController@search')->name('search');
  Route::get('pelatihan-kolaborators/search-penyelenggara', 'PesertaPltKolaboratorsController@search_penyelenggara')->name('search-penyelenggara');
  // Route::get('pelatihan-kolaborators/search-pelatihan/{penyelenggara}', 'PesertaPltKolaboratorsController@search_pelatihan')->name('search-pelatihan');
  Route::get('pelatihan-kolaborators/search-pelatihan', 'PesertaPltKolaboratorsController@search_pelatihan')->name('search-pelatihan');
  Route::post('pelatihan-kolaborators/post-pelatihan', 'PesertaPltKolaboratorsController@store_peserta')->name('store_peserta');
  Route::post('pelatihan-kolaborators/mendaftar-pelatihan', 'PesertaPltKolaboratorsController@mendaftarPelatihan')->name('mendaftar_pelatihan');
  Route::get('pelatihan-kolaborators/{id}/show', 'PesertaPltKolaboratorsController@show')->name('show');
  Route::resource('pelatihan-kolaborators', 'PesertaPltKolaboratorsController', [
    'only' => ['store','update','destroy'],
  ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);
  Route::delete('pelatihan-kolaborators/{model}/delete', 'PesertaPltKolaboratorsController@batalkanPendaftaran')->name('cancel_pendaftaran');
});

//admin.peserta-profil-usaha
Route::group([
  'namespace' => 'Peserta',
  'as' => 'peserta-profil-usaha.'
], function () {
  Route::get('peserta-profil-usaha/list', 'PesertaProfilUsahaController@list')->name('list');
  Route::get('peserta-profil-usaha/search', 'PesertaProfilUsahaController@search')->name('search');
  Route::get('peserta-profil-usaha/{id}/show', 'PesertaProfilUsahaController@show')->name('show');
  Route::get('peserta-profil-usaha/{id}/show-detail', 'PesertaProfilUsahaController@showDetail')->name('show-detail');
  Route::get('peserta-profil-usaha/{id}/get-profil-usaha', 'PesertaProfilUsahaController@getProfilUsaha')->name('get-profil-usaha');

  Route::get('peserta-profil-usaha/get-operasional-usaha', 'PesertaProfilUsahaController@getMulaiOprasi')->name('get-mulai-beroperasi');

  Route::get('peserta-profil-usaha/{id}/get-all-profil-usaha', 'PesertaProfilUsahaController@getProfilUsahaAll')->name('get-all-profil-usaha');
  Route::post('peserta-profil-usaha/set-profil-usaha', 'PesertaProfilUsahaController@set_profil_usaha')->name('set-profil-usaha');
  Route::resource('peserta-profil-usaha', 'PesertaProfilUsahaController', [
    'only' => ['store', 'update', 'destroy'],
  ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);
  Route::get('peserta-profil-usaha/{id}/get-all', 'PesertaProfilUsahaController@getAll')->name('get-all'); //minimum resource
  Route::get('peserta-profil-usaha/{id}/all-profil-usaha', 'PesertaProfilUsahaController@getAllProfilUsaha')->name('all-profil-usaha'); // for pemodalan bank DKI
});

//admin.peserta-pra-profil-usaha
Route::group([
  'namespace' => 'Peserta',
  'as' => 'peserta-pra-profil-usaha.'
], function () {
  Route::get('peserta-pra-profil-usaha/list', 'PesertaPraProfilUsahaController@list')->name('list');
  Route::get('peserta-pra-profil-usaha/search', 'PesertaPraProfilUsahaController@search')->name('search');
  Route::get('peserta-pra-profil-usaha/{id}/show', 'PesertaPraProfilUsahaController@show')->name('show');
  Route::post('peserta-pra-profil-usaha/set-profil-usaha', 'PesertaPraProfilUsahaController@set_profil_usaha')->name('set-profil-usaha');
  Route::post('peserta-pra-profil-usaha/set-profil-usaha-pra', 'PesertaPraProfilUsahaController@set_profil_usaha_pra')->name('set-profil-usaha-pra');
  Route::resource('peserta-pra-profil-usaha', 'PesertaPraProfilUsahaController', [
    'only' => ['store', 'update', 'destroy'],
  ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);
});

//admin.peserta-input-profil-usaha
Route::group([
    // 'middleware' => ['can:Manage Peserta SKPD']
  ], function () {
  Route::get('peserta-input-profil-usaha/search', 'PesertaInputProfilUsahaController@search')->name('peserta-input-profil-usaha.search');
  Route::get('peserta-input-profil-usaha/all-peserta', 'PesertaInputProfilUsahaController@getAllPeserta')->name('peserta-input-profil-usaha.all-peserta');

  // dashboard mini profil usaha pra
  Route::get('peserta-input-profil-usaha/all-peserta-pra', 'PesertaInputProfilUsahaController@getAllPesertaPra')->name('peserta-input-profil-usaha.all-peserta-pra');

  Route::get('peserta-input-profil-usaha/filter-kecamatan', 'PesertaInputProfilUsahaController@filter_kecamatan')->name('peserta-input-profil-usaha.filter_kecamatan');
  Route::get('peserta-input-profil-usaha/filter-sudin', 'PesertaInputProfilUsahaController@filter_sudin')->name('peserta-input-profil-usaha.filter_sudin');
  // Route::resource('peserta-profil-usaha', 'PesertaInputProfilUsahaController', [
  //   'only' => ['store', 'update', 'destroy'],
  // ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);
});

Route::group([
  'namespace' => 'Peserta',
],
function () {
  Route::post('pengajuan-pemodalan/process', 'PesertaPemodalanController@detailPesertaPemodalan')->name('pengajuan-pemodalan.peserta-detail');
});

//admin.peserta-pendampingan
Route::group([
  'namespace' => 'Peserta',
  'as' => 'peserta-pendampingan.'
], function () {
  Route::get('peserta-pendampingan/list-akan', 'PesertaPendampinganController@getPendampinganAkan')->name('list_akan');
  Route::get('peserta-pendampingan/list-sudah/{peserta_id}', 'PesertaPendampinganController@getPendampinganSudah')->name('list_sudah');
  Route::post('peserta-pendampingan/mendaftar', 'PesertaPendampinganController@mendaftarPendampingan')->name('mendaftar');
  Route::delete('peserta-pendampingan/{model}/delete', 'PesertaPendampinganController@destroy')->name('destroy');
});

//admin.peserta-aktif-history
Route::group([
  'namespace' => 'Peserta',
  'as' => 'peserta-aktif-history.'
], function () {
  Route::post('peserta-aktif-history/proses', 'PesertaAktifHistoryController@stores')->name('stores');
  Route::get('peserta-aktif-history/{peserta_aktif_history}/show', 'PesertaAktifHistoryController@show')->name('show');
  Route::get('peserta-aktif-history/index', 'PesertaAktifHistoryController@index')->name('index');
  Route::resource('peserta-aktif-history', 'PesertaAktifHistoryController', [
    'only' => ['store', 'update', 'destroy'],
  ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);
  Route::post('peserta-aktif-history/batch_action', 'PesertaAktifHistoryController@batchAction')->name('batch_action');
  Route::post('peserta-aktif-history/{peserta_aktif_history}/active', 'PesertaAktifHistoryController@activeToggle')->name('active');
});

// admin.peserta-klasifikasi
Route::group([
  'namespace' => 'Peserta',
  'as' => 'peserta-klasifikasi.'
], function () {
  Route::get('peserta/klasifikasi', 'PesertaKlasifikasiController@all')->name('all');
  Route::get('peserta/{peserta}/klasifikasi', 'PesertaKlasifikasiController@clasification')->name('klasifikasi');
});

Route::group(
  [
  'namespace' => 'Peserta',
  'as' => 'pendampingan-request.',
  ],
  function () {
    Route::get('pendampingan-request/list', 'PendampinganRequestController@list')->name('list');
    Route::get('pendampingan-request/{peserta}/listRekomendasi', 'PendampinganRequestController@listRekomendasi')->name('listRekomendasi');
    Route::get('pendampingan-request/{model}/show', 'PendampinganRequestController@show')->name('show');
    Route::post('pendampingan-request/create', 'PendampinganRequestController@store')->name('store');
    Route::match(['put', 'patch'], 'pendampingan-request/{model}/update', 'PendampinganRequestController@update')->name('update');
    Route::delete('pendampingan-request/{model}/delete', 'PendampinganRequestController@destroy')->name('destroy');

    Route::put('pendampingan-request/{model}/selesai', 'PendampinganRequestController@statusSelesai')->name('selesai');
  }
);

Route::group(
  [
  'namespace' => 'Peserta',
  'as' => 'peserta-verifikasi.',
  ],
  function () {
    Route::match(['put', 'patch'], 'peserta-verifikasi/verify', 'PesertaVerifikasiController@verify')->name('verify');
    Route::match(['put', 'patch'], 'peserta-verifikasi/verify-profil', 'PesertaVerifikasiController@verifyProfil')->name('verify-profil');
  }
);

//admin.user-profil-usaha
Route::group([
  'namespace' => 'Peserta',
], function () {
  Route::get('profil-usaha/all-data', 'UserProfilUsahaController@allData')->name('profil-usaha.all-data');
  Route::get('profil-usaha/{profil_usaha}/view-profil', 'UserProfilUsahaController@viewProfil')->name('profil-usaha.view_profil');
  Route::patch('profil-usaha/{profil_usaha}/verify', 'UserProfilUsahaController@verifyProfil')->name('profil-usaha.verify_profil');
  Route::get('profil-usaha/{pks}/search', 'UserProfilUsahaController@search')->name('profil-usaha.search');
  Route::get('profil-usaha/{pks?}/search-all', 'UserProfilUsahaController@searchAll')->name('profil-usaha.search_all');
  Route::get('profil-usaha/{profil_usaha}/show', 'UserProfilUsahaController@show')->name('profil-usaha.show');
  Route::post('profil-usaha/rekomendasi-pelatihan', 'UserProfilUsahaController@setRekomendasiPelatihan')->name('profil-usaha.rekomendasi-pelatihan');
  Route::post('profil-usaha/{profil_usaha}', 'UserProfilUsahaController@post')->name('profil-usaha.post');



  Route::get('profil-usaha/{profil_usaha}/search-produk', 'UserProfilUsahaController@searchByProfilUsaha')->name('profil-usaha.search-by-profil-usaha');
  Route::post('profil-usaha/{profil_usaha}/simpan-katalog', 'UserProfilUsahaController@storeV2')->name('profil-usaha.store-v2');
  Route::patch('profil-usaha/{profil_usaha}/{katalog_usaha}/update-katalog', 'UserProfilUsahaController@updateV2')->name('profil-usaha.update-v2');


  Route::resource('profil-usaha', 'UserProfilUsahaController', [
    'only' => ['store', 'update', 'destroy'],
  ]);
  Route::get('profil-usaha/{id}/view-profil-peserta', 'UserProfilUsahaController@viewProfilPeserta')->name('profil-usaha.view-profil-peserta');
  Route::get('profil-usaha/rekomendasi-peserta', 'UserProfilUsahaController@getRekomendasiPelatihan')->name('profil-usaha.get-rekomendasi-pelatihan');

  //Route::get('profil-usaha/{profil_usaha}/view-profil', 'UserProfilUsahaController@getPelatihanAPBD')->name('profil-usaha.get_pelatihan_apbd');


  // Route::post('profil-usaha/batch_action', 'KatalogUsahaController@batchAction')->name('profil-usaha.batch_action');
  // Route::post('profil-usaha/{katalog_usaha}/active', 'KatalogUsahaController@activeToggle')->name('profil-usaha.active');
  // Route::get('profil-usaha/terbaru', 'KatalogUsahaController@newProduct')->name('profil-usaha.terbaru');
});

// pemodalan integrasi
Route::group(
  [
    'as' => 'peserta-qris.',
  ],
  function () {
    Route::get('peserta-qris/index', 'Peserta\UsersQrisController@index')->name('index');
    Route::get('peserta-qris/{pks}/search', 'Peserta\UsersQrisController@search')->name('search');
    Route::get('peserta-qris/{pks?}/search-all', 'Peserta\UsersQrisController@searchAll')->name('search_all');
    Route::get('peserta-qris/{pemodalan_usaha}/show', 'Peserta\UsersQrisController@show')->name('show');

    Route::resource('peserta-qris', 'Peserta\UsersQrisController', [
      'only' => ['store', 'update', 'destroy'],
    ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

    Route::post('peserta-qris/batch_action', 'Peserta\UsersQrisController@batchAction')->name('batch_action');
    Route::post('peserta-qris/process', 'Peserta\UsersQrisController@detailPesertaPemodalan')->name('process');
    Route::post('peserta-qris/get-ponsel-qris', 'Peserta\UsersQrisController@cekPonselQris')->name('get-ponsel-qris');
    // Route::get('peserta-qris/qris/search', 'UsersQrisController@searchQris')->name('peserta.qris.search');
});

Route::group([], function () {
  Route::get('peserta-qris-search', 'QRISController@searchTrxPeserta')->name('peserta.search-trx-peserta');
});

Route::group(
  [
    'as' => 'eorder-integrasi.',
  ],

  function () {
    Route::get('eorder-integrasi/show', 'EorderController@showEorder')->name('show');
    Route::get('eorder-integrasi/index', 'EorderController@index')->name('index');
    Route::post('eorder-integrasi/process', 'EorderController@processEorder')->name('process-eorder');
    Route::patch('eorder-integrasi/{eorder}/verify', 'EorderController@verifyEorder')->name('verify_eorder');
    Route::post('eorder-integrasi/{npwp}/cek', 'EorderController@cekNpwp')->name('npwp-cek');
    Route::get('eorder-integrasi/{id}/cek-pengajuan', 'EorderController@cekPengajuan')->name('pengajuan-cek');
});
