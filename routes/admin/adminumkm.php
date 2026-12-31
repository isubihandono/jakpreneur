<?php
//admin.admin-skpd
Route::group([
  'middleware' => ['can:Manage User']
], function () {
  Route::get('admin-umkm/search', 'AdminUmkmController@search')->name('admin-umkm.search');
  Route::get('admin-umkm/{admin_umkm}/show', 'AdminUmkmController@show')->name('admin-umkm.show');

  Route::resource('admin-umkm', 'AdminUmkmController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('admin-umkm/exist', 'AdminUmkmController@exist')->name('admin-umkm.exist');
  Route::post('admin-umkm/batch_action', 'AdminUmkmController@batchAction')->name('admin-umkm.batch_action');
  Route::post('admin-umkm/{admin_umkm}/active', 'AdminUmkmController@activeToggle')->name('admin-umkm.active');
});
