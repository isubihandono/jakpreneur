<?php
Route::group([
  // 'middleware' => ['can:Manage Dasboard Pesera Halal']
], function () {
  Route::get('dashboard-peserta-halal/search', 'DashboardPesertaHalalController@search')->name('dashboard-peserta-halal.search');
  Route::post('dashboard-peserta-halal/exist', 'DashboardPesertaHalalController@exist')->name('dashboard-peserta-halal.exist');
  Route::get('dashboard-peserta-halal/{dashboard_peserta_halal}/show', 'DashboardPesertaHalalController@show')->name('dashboard-peserta-halal.show');
Route::post('dashboard-peserta-halal/batch_action', 'DashboardPesertaHalalController@batchAction')->name('dashboard-peserta-halal.batch_action');
//   Route::post('dashboard-peserta-halal/{dashboard_peserta_halal}/active', 'DashboardPesertaHalalController@activeToggle')->name('dashboard-peserta-halal.active');

 
});
