<?php
//admin.admin-skpd
Route::group([
  
], function () {
  Route::get('kurator/search', 'KuratorController@search')->name('kurator.search');
  Route::post('kurator/exist', 'KuratorController@exist')->name('kurator.exist');
  Route::get('kurator/{kurator}/show', 'KuratorController@show')->name('kurator.show');
  Route::post('kurator/batch_action', 'KuratorController@batchAction')->name('kurator.batch_action');
  Route::post('kurator/{kurator}/active', 'KuratorController@activeToggle')->name('kurator.active');

  Route::resource('kurator', 'KuratorController', [
    'only' => ['store', 'update', 'destroy']
  ]);
});

