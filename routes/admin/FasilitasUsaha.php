<?php
//admin.admin-skpd
Route::group([
  //'middleware' => ['can:Fasilitas Usaha']
], function () {
  Route::get('fasilitas-usaha/search', 'StatusFasilitasController@search')->name('fasilitas-usaha.search');
  Route::post('fasilitas-usaha/exist', 'StatusFasilitasController@exist')->name('fasilitas-usaha.exist');
  Route::get('fasilitas-usaha/{fasilitas_usaha}/show', 'StatusFasilitasController@show')->name('fasilitas-usaha.show');
  Route::post('fasilitas-usaha/batch_action', 'StatusFasilitasController@batchAction')->name('fasilitas-usaha.batch_action');
  Route::post('fasilitas-usaha/{fasilitas_usaha}/active', 'StatusFasilitasController@activeToggle')->name('fasilitas-usaha.active');

  Route::resource('fasilitas-usaha', 'StatusFasilitasController', [
    'only' => ['store', 'update', 'destroy']
  ]);
});

