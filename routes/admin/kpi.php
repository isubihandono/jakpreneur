<?php

/*
|--------------------------------------------------------------------------
| Routes Referensi
|--------------------------------------------------------------------------
|
| Here is where you can register Peserta routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "web" middleware group and inside Peserta namespace.
|
 */



Route::group(
  [
    'namespace' => 'Kpi',
    'as' => 'kpi-validasi.',
    'middleware' => ['can:Manage Kpi']
  ],
    function () {
      Route::get('kpi-validasi/{kode_skpd}/index', 'KPIPenilaianController@index')->name('index');
    }
);

Route::group(
  [
    'namespace' => 'Kpi',
    'as' => 'kpi-pertanyaan.',
    'middleware' => ['can:Manage Kpi Indikator']
  ],

  function() {
    Route::get('kpipertanyaan/index', 'KPIPertanyaanController@index')->name('index');
    Route::get('kpipertanyaan/{indikator}/show', 'KPIPertanyaanController@show')->name('show');
    Route::get('kpipertanyaan/{indikator}/showPertanyaan', 'KPIPertanyaanController@showPertanyaan')->name('showPertanyaan');
    Route::get('kpipertanyaan/{indikator}/editPertanyaan', 'KPIPertanyaanController@editPertanyaan')->name('editPertanyaan');
    Route::patch('kpipertanyaan/{indikator}/updatePertanyaan', 'KPIPertanyaanController@updatePertanyaan')->name('updatePertanyaan');
    Route::patch('kpipertanyaan/{indikator}/update', 'KPIPertanyaanController@update')->name('update');
    Route::get('kpipertanyaan/naik/{kpipertanyaan}', 'KPIPertanyaanController@up')->name('up');
    Route::get('kpipertanyaan/turun/{kpipertanyaan}', 'KPIPertanyaanController@down')->name('down');
    Route::get('kpipertanyaan/start/{kpipertanyaan}', 'KPIPertanyaanController@start')->name('start');
    Route::get('kpipertanyaan/end/{kpipertanyaan}', 'KPIPertanyaanController@end')->name('end');
    Route::delete('kpipertanyaan/destroyPertanyaan/{indikator}', 'KPIPertanyaanController@destroyPertanyaan')->name('destroyPertanyaan');
    Route::resource('kpipertanyaan', 'KPIPertanyaanController', [
    'only' => ['store', 'destroy'],
    ])->names(['store' => 'store', 'destroy' => 'destroy']);

    Route::post('kpipertanyaan/batch_action', 'KPIPertanyaanController@batchAction')->name('batch_action');
    Route::post('kpipertanyaan/{kpipertanyaan}/active', 'KPIPertanyaanController@activeToggle')->name('active');
    Route::post('kpipertanyaan/storePertanyaan', 'KPIPertanyaanController@storePertanyaan')->name('storepertanyaan');
  }
);

  Route::group(
    [
      'namespace' => 'Kpi',
      'as' => 'kpi-penilaian.',
      'middleware' => ['can:Manage Kpi']
    ],
    function() {

      // Route::get('kpipenilaian/{pendamping}/index', 'KPIPenilaianController@index')->name('index');
      Route::get('kpipenilaian/search', 'KPIPenilaianController@search')->name('search');
      Route::get('kpipenilaian/{penilaian}/showPenilaian', 'KPIPenilaianController@showPenilaian')->name('showPenilaian');
      Route::get('kpipenilaian/{penilaian}/show-Penilaian-Detail', 'KPIPenilaianController@showPenilaianDetail')->name('detailNilaiPendamping');
      Route::get('kpipenilaian/{penilaian}/editPenilaianPendamping', 'KPIPenilaianController@editPenilaianPendamping')->name('editPenilaianPendamping');
      Route::patch('kpipenilaian/{penilaian}/updatePenilaianPendamping', 'KPIPenilaianController@updatePenilaianPendamping')->name('updatePenilaianPendamping');
      Route::resource('kpipenilaian', 'KPIPenilaianController', [
      'only' => ['store', 'destroy'],
      ])->names(['store' => 'store', 'destroy' => 'destroy']);

     }
    );

Route::group(
  [
    'namespace' => 'Kpi',
    'as' => 'kpi-target.',
    'middleware' => ['can:Manage Kpi Target']
  ],
  function () {
    Route::get('kpi-target/index', 'KPIPenilaianController@index')->name('index');
    Route::get('kpi-target/search', 'KPIPenilaianController@searchPendamping')->name('searchPendamping');
    Route::get('kpi-terget/{pendamping}/pertanyaan', 'KPIPenilaianController@pertanyaan')->name('pertanyaan');
    Route::post('kpi-target/target', 'KPIPenilaianController@storeTarget')->name('storeTarget');
  }
);


Route::group(
  [
    'namespace' => 'Kpi',
    'as' => 'realisasi-kpi.',
    'middleware' => ['can:Manage Kpi Realisasi']
  ],
  function() {
    Route::get('realisasi-kpi/get-realisasi', 'KPIPenilaianController@getRealisasi')->name('getRealisasiPendamping');
    Route::get('realisasi-kpi/{kpirealisasi}/realisasi_detail', 'KPIPenilaianController@realisasiDetail')->name('realisasiDetail');
    Route::get('realisasi-kpi/{kpi_id}/get-data-pendamping', 'KPIPenilaianController@getPendamping')->name('getPendamping');
    Route::patch('realisasi-kpi/{kpirealisasi}/addRealisasi', 'KPIPenilaianController@addRealisasi')->name('addRealisasi');
    Route::get('kpipenilaian/{penilaian}/calculate-tw', 'KPIPenilaianController@getCalculateTw')->name('getCalculateTw');
    Route::patch('realisasi-kpi/{kpirealisasi}/addValidasi', 'KPIPenilaianController@addValidasi')->name('addValidasi');
  }
);

?>
