<?php
//admin.admin-skpd
Route::group([
], function () {
  Route::get('pusdiklat/search', 'PusdiklatController@search')->name('pusdiklat.search');
  Route::post('pusdiklat/exist', 'PusdiklatController@exist')->name('pusdiklat.exist');
  Route::get('pusdiklat/{pusdiklat}/show', 'PusdiklatController@show')->name('pusdiklat.show');
  Route::post('pusdiklat/batch_action', 'PusdiklatController@batchAction')->name('pusdiklat.batch_action');
  Route::post('pusdiklat/{pusdiklat}/active', 'PusdiklatController@activeToggle')->name('pusdiklat.active');

  Route::resource('pusdiklat', 'PusdiklatController', [
    'only' => ['store', 'update', 'destroy']
  ]);
});

// Route::group([
//   // 'middleware' => ['can:Manage Pusdiklat']
// ], function () {
//   Route::get('peserta-pusdiklat/search', 'PusdiklatPesertaController@search')->name('peserta-pusdiklat.search');
//   Route::post('peserta-pusdiklat/exist', 'PusdiklatPesertaController@exist')->name('peserta-pusdiklat.exist');
//   Route::get('peserta-pusdiklat/{peserta_pusdiklat}/show', 'PusdiklatPesertaController@show')->name('peserta-pusdiklat.show');
// Route::post('peserta-pusdiklat/batch_action', 'PusdiklatPesertaController@batchAction')->name('peserta-pusdiklat.batch_action');
// //   Route::post('dashboard-peserta-halal/{dashboard_peserta_halal}/active', 'DashboardPesertaHalalController@activeToggle')->name('dashboard-peserta-halal.active');
// //MODAL
// Route::get('peserta-pusdiklat/{id}/get-pelatihan-apbd', 'PusdiklatPesertaController@getDataApbd')->name('peserta-pusdiklat.getDataApbd');
// Route::get('peserta-pusdiklat/{id}/get-pelatihan-kolaborator', 'PusdiklatPesertaController@getDataKolaborator')->name('peserta-pusdiklat.getDataKolaborator');

 
// });

Route::group([
  // 'middleware' => ['can:Manage Pusdiklat']
], function () {
  Route::get('peserta-pusdiklat/statistik', 'PusdiklatPesertaController@statistikReaktivasi')->name('pusdiklat.statistik-reaktivasi');
  Route::get('peserta-pusdiklat/list-data', 'PusdiklatPesertaController@listReaktivasi')->name('pusdiklat.list-reaktivasi');
  Route::get('peserta-pusdiklat/export-data', 'PusdiklatPesertaController@exportListReaktivasi')->name('pusdiklat.export-reaktivasi');

});


