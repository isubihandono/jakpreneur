<?php
//admin.admin-skpd
Route::group([
  'middleware' => ['can:Dashboard Bantuan']
], function () {
  Route::get('penerimabantuan/search', 'PenerimaBantuanController@search')->name('penerimabantuan.search');
  Route::post('penerimabantuan/exist', 'PenerimaBantuanController@exist')->name('penerimabantuan.exist');
  Route::get('penerimabantuan/{penerimabantuan}/show', 'PenerimaBantuanController@show')->name('penerimabantuan.show');
  Route::post('penerimabantuan/batch_action', 'PenerimaBantuanController@batchAction')->name('penerimabantuan.batch_action');
  Route::post('penerimabantuan/{penerimabantuan}/active', 'PenerimaBantuanController@activeToggle')->name('penerimabantuan.active');
  //Route::get('kurator/search', 'KuratorController@search')->name('kurator.search');
  Route::resource('penerimabantuan', 'PenerimaBantuanController', [
    'only' => ['store', 'update', 'destroy']
  ]);
});

