<?php

/*
|--------------------------------------------------------------------------
| Kasatpel Routes
|--------------------------------------------------------------------------
|
| Here is where you can register Kasatpel routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "web" middleware group and inside Kasatpel namespace.
|
*/

//admin.kasatpel
Route::group([
  // 'middleware' => ['can:Manage Kasatpel SKPD']
], function () {
  Route::get('kasatpel/avatar/{kasatpel}', 'KasatpelController@getAvatar')->name('kasatpel.avatar');
  Route::get('kasatpel/search', 'KasatpelController@search')->name('kasatpel.search');
  Route::get('kasatpel/search-all', 'KasatpelController@searchAll')->name('kasatpel.search_all');
  Route::get('kasatpel/{kasatpel}/show', 'KasatpelController@show')->name('kasatpel.show');
  Route::get('kasatpel/{skpd}/rand', 'KasatpelController@randomKasatpel')->name('kasatpel.random');

  Route::resource('kasatpel', 'KasatpelController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('kasatpel/exist', 'KasatpelController@exist')->name('kasatpel.exist');
  Route::post('kasatpel/batch_action', 'KasatpelController@batchAction')->name('kasatpel.batch_action');
  Route::post('kasatpel/{kasatpel}/active', 'KasatpelController@activeToggle')->name('kasatpel.active');

});

Route::group([
  // 'middleware' => ['can:Manage Kasatpel SKPD']
], function () {
  Route::get('kasatpel-plt/search', 'KasatpelPltController@search')->name('kasatpel-plt.search');
  Route::get('kasatpel-plt/search-all', 'KasatpelPltController@searchAll')->name('kasatpel-plt.search_all');
  Route::get('kasatpel-plt/{plt}/show', 'KasatpelPltController@show')->name('kasatpel-plt.show');

  Route::resource('kasatpel-plt', 'KasatpelPltController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('kasatpel/batch_action', 'KasatpelController@batchAction')->name('kasatpel.batch_action');
});

Route::group(
  [
    'as' => 'peserta-angkatan.',
    'middleware' => ['can:Manage Pelatihan SKPD']
  ],
  function () {
    Route::get('peserta-angkatan/{pelatihan_angkatan}/search-pendaftar', 'PesertaAngkatanController@searchPendaftar')->name('search_pendaftar');
    Route::get('peserta-angkatan/{pelatihan_angkatan}/search', 'PesertaAngkatanController@search')->name('search');
    Route::post('peserta-angkatan/{pelatihan_angkatan}/store', 'PesertaAngkatanController@store')->name('store');
    Route::post('peserta-angkatan/{pelatihan_angkatan}/batch_action', 'PesertaAngkatanController@batchAction')->name('batch_action');
    Route::post('peserta-angkatan/{pelatihan_angkatan}/toggle', 'PesertaAngkatanController@addToggle')->name('add');
  }
);

//admin.validasi-tahapan
Route::group([
  'namespace' => 'Tahapan',
  'middleware' => ['can:Validasi Tahapan SKPD']
], function () {
  Route::get('validasi-tahapan/{tahapan}/search', 'ValidasiController@search')->name('validasi-tahapan.search');
  Route::get('validasi-tahapan/{tahapan}/search-pencari-kerja', 'ValidasiController@searchPencariKerja')->name('validasi-tahapan.search_pencari_kerja');
  Route::get('validasi-tahapan/{peserta_tahapan}/show', 'ValidasiController@show')->name('validasi-tahapan.show');

  Route::resource('validasi-tahapan', 'ValidasiController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('validasi-tahapan/batch_action', 'ValidasiController@batchAction')->name('validasi-tahapan.batch_action');
  Route::post('validasi-tahapan/{peserta_tahapan}/validate', 'ValidasiController@validateToggle')->name('validasi-tahapan.validate');
});

//admin.pemberkasan-verified
Route::group([
  'namespace' => 'Kasatpel',
  // 'middleware' => ['can:Validasi Tahapan SKPD']
], function () {
  Route::get('pemberkasan-verified/search/{pelatihan?}', 'PemberkasanVerifiedController@search')->name('pemberkasan-verified.search');
  Route::get('pemberkasan-verified/{peserta_pelatihan}/show', 'PemberkasanVerifiedController@show')->name('pemberkasan-verified.show');
  Route::post('pemberkasan-verified/peserta-pelatihan', 'PemberkasanVerifiedController@pesertaPelatihan')->name('pemberkasan-verified.peserta_pelatihan');

  Route::resource('pemberkasan-verified', 'PemberkasanVerifiedController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('pemberkasan-verified/batch_action', 'PemberkasanVerifiedController@batchAction')->name('pemberkasan-verified.batch_action');
  Route::post('pemberkasan-verified/{peserta_pelatihan}/validate', 'PemberkasanVerifiedController@validateToggle')->name('pemberkasan-verified.validate');
  Route::get('pemberkasan-verified/count', 'PemberkasanVerifiedController@count')->name('pemberkasan-verified.count');
});

//admin.peserta-indikator
Route::group([
  'namespace' => 'Kasatpel',
  'as'=>'validasi-indikator.',
  'middleware' => ['can:Manage Indikator Kasatpel']
], function () {
  Route::post('validasi-indikator/validasi', 'IndikatorValidasiController@validasi')->name('validasi');
  Route::post('validasi-indikator/cancel', 'IndikatorValidasiController@cancel')->name('cancel');
  Route::get('validasi-indikator/list', 'IndikatorValidasiController@list')->name('list');
  Route::get('validasi-indikator/list-pra', 'IndikatorValidasiController@listPra')->name('list-pra');
  Route::get('validasi-indikator/list-detail', 'IndikatorValidasiController@listDetail')->name('list-detail');
  Route::get('validasi-indikator/list-detail-pra', 'IndikatorValidasiController@listDetailPra')->name('list-detail-pra');
});


//admin.validasi-pelatihan-kolaborator
Route::group([
  'namespace' => 'Kasatpel',
  'as'=> 'validasi-pelatihan-kolaborator.',
  'middleware' => ['can:Validasi Pelatihan Kolaborator']
], function () {
  Route::get('kolaborator-validasi/search', 'ValidasiPelatihanKolaboratorController@search')->name('search');
  Route::post('kolaborator-validasi/validasi', 'ValidasiPelatihanKolaboratorController@validasi')->name('validasi');
});
