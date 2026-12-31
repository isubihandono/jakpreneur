<?php
Route::group([
 
], function () {
  Route::get('datakurasi/search', 'DataKurasiController@search')->name('datakurasi.search');
  Route::post('datakurasi/exist', 'DataKurasiController@exist')->name('datakurasi.exist');
  Route::get('datakurasi/{datakurasi}/show', 'DataKurasiController@show')->name('datakurasi.show');
  Route::post('datakurasi/batch_action', 'DataKurasiController@batchAction')->name('datakurasi.batch_action');
  Route::post('datakurasi/{datakurasi}/active', 'DataKurasiController@activeToggle')->name('datakurasi.active');

  Route::resource('datakurasi', 'DataKurasiController', [
    'only' => ['store', 'update', 'destroy']
  ]);
});

