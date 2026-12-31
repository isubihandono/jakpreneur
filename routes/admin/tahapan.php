<?php

//admin.realisasi-card
Route::group([
  'namespace' => 'Tahapan',
  'as' => 'realisasi-card.',
  // 'middleware' => ['can:Input Aktifitas Tahapan Sendiri']
], function () {
  Route::get('realisasi-card/{peserta}/t/{tahapan}/l', 'RealisasiController@tahapan')->name('tahapan');
  Route::get('realisasi-card/{peserta_tahapan}/aktifitas', 'RealisasiController@aktifitas')->name('aktifitas');

  // Route::resource('realisasi-card', 'RealisasiController', [
  //   'only' => ['store', 'update', 'destroy'],
  // ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

  Route::post('realisasi-card/{peserta_tahapan}/naik-tahapan', 'RealisasiController@naikTahapan')->name('naik_tahapan');
  Route::post('realisasi-card/{pks}/ikut-tahapan/{tahapan}', 'RealisasiController@ikutTahapan')->name('ikut_tahapan');
  // Route::post('realisasi-card/batch_action', 'RealisasiController@batchAction')->name('batch_action');
  // Route::post('realisasi-card/{realisasi_card}/active', 'RealisasiController@activeToggle')->name('active');

});

