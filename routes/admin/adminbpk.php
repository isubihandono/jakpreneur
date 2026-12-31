<?php
//admin.admin-bpk
Route::group([
  // 'middleware' => ['can:Manage User']
], function () {
  Route::get('admin-bpk/search', 'AdminBpkController@search')->name('admin-bpk.search');
  Route::post('admin-bpk/exist', 'AdminBpkController@exist')->name('admin-bpk.exist');
  Route::get('admin-bpk/{admin_bpk}/show', 'AdminBpkController@show')->name('admin-bpk.show');
  Route::post('admin-bpk/batch_action', 'AdminBpkController@batchAction')->name('admin-bpk.batch_action');
  Route::post('admin-bpk/{admin_bpk}/active', 'AdminBpkController@activeToggle')->name('admin-bpk.active');

  Route::resource('admin-bpk', 'AdminBpkController', [
    'only' => ['store', 'update', 'destroy']
  ]);
});
