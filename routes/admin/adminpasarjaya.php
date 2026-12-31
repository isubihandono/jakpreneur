<?php
//admin.admin-pasar-jaya
Route::group([
  'middleware' => ['can:Manage User']
], function () {
  Route::get('admin-pasar-jaya/search', 'AdminPasarJayaController@search')->name('admin-pasar-jaya.search');
  Route::post('admin-pasar-jaya/exist', 'AdminPasarJayaController@exist')->name('admin-pasar-jaya.exist');
  Route::get('admin-pasar-jaya/{admin_pasar_jaya}/show', 'AdminPasarJayaController@show')->name('admin-pasar-jaya.show');
  Route::post('admin-pasar-jaya/batch_action', 'AdminPasarJayaController@batchAction')->name('admin-pasar-jaya.batch_action');
  Route::post('admin-pasar-jaya/{admin_pasar_jaya}/active', 'AdminPasarJayaController@activeToggle')->name('admin-pasar-jaya.active');

  Route::resource('admin-pasar-jaya', 'AdminPasarJayaController', [
    'only' => ['store', 'update', 'destroy']
  ]);
});
