<?php
//admin.admin-ptsp
Route::group([
  'middleware' => ['can:Manage User']
], function () {
  Route::get('admin-ptsp/search', 'AdminPtspController@search')->name('admin-ptsp.search');
  Route::post('admin-ptsp/exist', 'AdminPtspController@exist')->name('admin-ptsp.exist');
  Route::get('admin-ptsp/{admin_ptsp}/show', 'AdminPtspController@show')->name('admin-ptsp.show');
  Route::post('admin-ptsp/batch_action', 'AdminPtspController@batchAction')->name('admin-ptsp.batch_action');
  Route::post('admin-ptsp/{admin_ptsp}/active', 'AdminPtspController@activeToggle')->name('admin-ptsp.active');

  Route::resource('admin-ptsp', 'AdminPtspController', [
    'only' => ['store', 'update', 'destroy']
  ]);


  Route::get('peserta-izin-ptsp/peserta_ptsp', 'AdminPtspController@peserta_ptsp')->name('admin-ptsp.peserta_ptsp');
  Route::get('peserta-izin-ptsp/filter_skpd', 'AdminPtspController@filter_skpd')->name('admin-ptsp.filterSkpd');
});
