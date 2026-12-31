<?php
/*
|--------------------------------------------------------------------------
| Pendamping Routes
|--------------------------------------------------------------------------
|
| Here is where you can register Pendamping routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "web" middleware group and inside Pendamping namespace.
|
*/

//admin.pendamping
Route::group([
  // 'middleware' => ['can:Manage Pendamping SKPD']
], function () {
  Route::get('pendamping/search/{kasatpel?}', 'PendampingController@search')->name('pendamping.search');
  Route::get('pendamping/search-all', 'PendampingController@searchAll')->name('pendamping.search_all');
  Route::get('pendamping/{pendamping}/show', 'PendampingController@show')->name('pendamping.show');
  Route::get('pendamping/{skpd}/list', 'PendampingController@listBySkpd')->name('pendamping.list_by_skpd');
  Route::get('pendamping/statistik/{pendamping}', 'PendampingController@statistik')->name('pendamping.statistik');
  Route::get('pendamping/history/{pendamping}', 'PendampingController@history')->name('pendamping.history');
  Route::get('pendamping/filter', 'PendampingController@filter')->name('pendamping.filter');

  Route::resource('pendamping', 'PendampingController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('pendamping/update-domisili/{pendamping}', 'PendampingController@updateDomisili')->name('pendamping.update_domisili');
  Route::post('pendamping/update-profil/{pendamping}', 'PendampingController@updateProfil')->name('pendamping.update_profil');

  Route::post('pendamping/exist', 'PendampingController@exist')->name('pendamping.exist');
  Route::post('pendamping/batch_action', 'PendampingController@batchAction')->name('pendamping.batch_action');
  Route::post('pendamping/{pendamping}/active', 'PendampingController@activeToggle')->name('pendamping.active');

});

//admin.pendamping-peserta
Route::group([
  'middleware' => ['can:Manage Pendamping SKPD']
], function () {
  Route::get('pendamping-peserta/search-peserta', 'Peserta\PesertaController@searchAll')->name('pendamping-peserta.search_peserta');
  Route::get('pendamping-peserta/search/{pendamping}', 'PendampingPesertaController@search')->name('pendamping-peserta.search');
  Route::get('pendamping-peserta/{pendamping}/show', 'PendampingPesertaController@show')->name('pendamping-peserta.show');

  Route::post('pendamping-peserta', 'PendampingPesertaController@store')->name('pendamping-peserta.store');
  Route::match(['put','patch'], 'pendamping-peserta/{pendamping_peserta}/update', 'PendampingPesertaController@update')->name('pendamping-peserta.update');
  Route::delete('pendamping-peserta/{pendamping_peserta}/delete', 'PendampingPesertaController@destroy')->name('pendamping-peserta.destroy');

  // Route::resource('pendamping-peserta', 'PendampingPesertaController', [
  //   'only' => ['store', 'update', 'destroy'],
  // ]);

  Route::post('pendamping-peserta/{pendamping}/batch_action', 'PendampingPesertaController@batchAction')->name('pendamping-peserta.batch_action');

});

//admin.verifikasi-pemberkasan
Route::group([
  'namespace' => 'Pendamping',
  // 'middleware' => ['can:Cek Pemberkasan Pendamping']
], function () {
  Route::get('verifikasi-pemberkasan/search', 'VerifikasiPemberkasanController@search')->name('verifikasi-pemberkasan.search');
  Route::get('verifikasi-pemberkasan/{verifikasi_pemberkasan}/show', 'VerifikasiPemberkasanController@show')->name('verifikasi-pemberkasan.show');

  Route::resource('verifikasi-pemberkasan', 'VerifikasiPemberkasanController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('verifikasi-pemberkasan/batch_action', 'VerifikasiPemberkasanController@batchAction')->name('verifikasi-pemberkasan.batch_action');
  Route::post('verifikasi-pemberkasan/{verifikasi_pemberkasan}/approval', 'VerifikasiPemberkasanController@approvalToggle')->name('verifikasi-pemberkasan.approval');
});

//admin.verifikasi-tahapan
Route::group([
  'namespace' => 'Tahapan',
  'middleware' => ['can:Verifikasi Tahapan Pendamping']
], function () {
  Route::get('verifikasi-tahapan/{tahapan}/search', 'VerifikasiController@search')->name('verifikasi-tahapan.search');
  Route::get('verifikasi-tahapan/{peserta_tahapan}/show', 'VerifikasiController@show')->name('verifikasi-tahapan.show');

  Route::resource('verifikasi-tahapan', 'VerifikasiController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('verifikasi-tahapan/batch_action', 'VerifikasiController@batchAction')->name('verifikasi-tahapan.batch_action');
  Route::post('verifikasi-tahapan/{peserta_tahapan}/active', 'VerifikasiController@verifyToggle')->name('verifikasi-tahapan.verify');
});

//admin.pendamping-dokumen
Route::group([
  'namespace' => 'Pendamping',
  'as' => 'pendamping-dokumen.'
], function () {
  Route::get('pendamping-dokumen/{record}/search', 'PendampingDokumenController@search')->name('search');
  Route::get('pendamping-dokumen/{record}/search-all', 'PendampingDokumenController@searchAll')->name('search_all');
  Route::get('pendamping-dokumen/{record}/show', 'PendampingDokumenController@show')->name('show');

  Route::post('pendamping-dokumen/create', 'PendampingDokumenController@store')->name('store');
  Route::patch('pendamping-dokumen/update/{record}', 'PendampingDokumenController@update')->name('update');
  Route::delete('pendamping-dokumen/delete/{record}', 'PendampingDokumenController@destroy')->name('destroy');

  Route::post('pendamping-dokumen/batch_action', 'PendampingDokumenController@batchAction')->name('batch_action');
  Route::post('pendamping-dokumen/{peserta_dok}/active', 'PendampingDokumenController@activeToggle')->name('active');
});

//admin.pendamping-histori
Route::group([
  'namespace' => 'Pendamping',
  'as' => 'pendamping-histori.'
], function () {
  Route::get('pendamping-histori/{record}/search', 'PendampingHistoriController@search')->name('search');
  Route::get('pendamping-histori/{record}/search-all', 'PendampingHistoriController@searchAll')->name('search_all');
  Route::get('pendamping-histori/{record}/show', 'PendampingHistoriController@show')->name('show');

  Route::post('pendamping-histori/create', 'PendampingHistoriController@store')->name('store');
  Route::patch('pendamping-histori/update/{record}', 'PendampingHistoriController@update')->name('update');
  Route::delete('pendamping-histori/delete/{record}', 'PendampingHistoriController@destroy')->name('destroy');

  Route::post('pendamping-histori/batch_action', 'PendampingHistoriController@batchAction')->name('batch_action');
  Route::post('pendamping-histori/{record}/active', 'PendampingHistoriController@activeToggle')->name('active');
});

//admin.pendamping-histori
Route::group([
  'namespace' => 'Pendamping',
  'as' => 'penilaian-pendamping.'
], function () {
  Route::get('penilaian-pendamping/{record}/search', 'PenilaianPendampingController@search')->name('search');
  Route::get('penilaian-pendamping/{record}/search-all', 'PenilaianPendampingController@searchAll')->name('search_all');
  Route::get('penilaian-pendamping/{record}/show', 'PenilaianPendampingController@show')->name('show');
  Route::get('penilaian-pendamping/{record}/show-penilaian', 'PenilaianPendampingController@showPenilaian')->name('show_penilaian');

  Route::post('penilaian-pendamping/create', 'PenilaianPendampingController@store')->name('store');
  Route::post('penilaian-pendamping/store-penilaian/{record}', 'PenilaianPendampingController@storePenilaian')->name('store_penilaian');
  Route::patch('penilaian-pendamping/update/{record}', 'PenilaianPendampingController@update')->name('update');
  Route::delete('penilaian-pendamping/delete/{record}', 'PenilaianPendampingController@destroy')->name('destroy');

  Route::post('penilaian-pendamping/batch_action', 'PenilaianPendampingController@batchAction')->name('batch_action');
});

// admin.verifikasi-kolaborator
Route::group([
  'namespace' => 'Pendamping',
  'as' => 'verifikasi-kolaborator.'
], function () {
  Route::get('verifikasi-kolaborator/search', 'VerifikasiPesertaPelatihanKolaboratorController@search')->name('search');
  Route::post('verifikasi-kolaborator/validasi', 'VerifikasiPesertaPelatihanKolaboratorController@validasi')->name('validasi');
});

Route::group([], function () {
  Route::get('pendamping-qris-search', 'QRISController@searchTrxPendampingPeserta')->name('pendamping.search-trx-pendamping');
});

Route::group(
  [
  'namespace' => 'Pendamping',
  'as' => 'pendampingan-response.',
  ],
  function () {
    Route::get('pendampingan-response/list', 'PendampinganResponseController@list')->name('list');
    Route::get('pendampingan-response/list-sudah', 'PendampinganResponseController@listSudah')->name('list_sudah');
    Route::get('pendampingan-response/{model}/show', 'PendampinganResponseController@show')->name('show');
    Route::post('pendampingan-response/create', 'PendampinganResponseController@store')->name('store');
    Route::match(['put', 'patch'], 'pendampingan-response/{model}/update', 'PendampinganResponseController@update')->name('update');
    Route::delete('pendampingan-response/{model}/delete', 'PendampinganResponseController@destroy')->name('destroy');
    // Route::get('pendamping-peserta-qris/qris/search', 'UsersQrisController@searchQris')->name('pendamping.qris.search');
  }
);
