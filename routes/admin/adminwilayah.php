<?php
//admin.admin-skpd
Route::group([
  'middleware' => ['can:Manage User']
], function () {
  Route::get('admin-wilayah/search', 'AdminWilayahController@search')->name('admin-wilayah.search');
  Route::get('admin-wilayah/{admin_wilayah}/show', 'AdminWilayahController@show')->name('admin-wilayah.show');

  Route::resource('admin-wilayah', 'AdminWilayahController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('admin-wilayah/exist', 'AdminWilayahController@exist')->name('admin-wilayah.exist');
  Route::post('admin-wilayah/batch_action', 'AdminWilayahController@batchAction')->name('admin-wilayah.batch_action');
  Route::post('admin-wilayah/{admin_wilayah}/active', 'AdminWilayahController@activeToggle')->name('admin-wilayah.active');
});
