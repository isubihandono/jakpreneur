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
    'namespace' => 'Fasilitas',
    'middleware' => [
      'can:Manage Content'
    ]
  ],
  function () {
    Route::get('fasilitas-perizinan/search-fasilitas-perizinan', 'FasilitasController@searchFasilitasPerizinan')->name('fasilitas-perizinan.searchFasilitasPerizinan');
    Route::get('fasilitas-perizninan/{perizinan}/show', 'FasilitasController@showPerizinan')->name('fasilitas-perizinan.showPerizinan');
    Route::post('fasilitas-perizinan/store-perizinan', 'FasilitasController@storePerizinan')->name('fasilitas-perizinan.storePerizinan');
    Route::patch('fasilitas-perizinan/update-perizinan/{perizinan}', 'FasilitasController@updatePerizinan')->name('fasilitas-perizinan.updatePerizinan');
    Route::delete('fasilitas-perizinan/destroy-perizinan/{perizinan}', 'FasilitasController@destroyPerizinan')->name('fasilitas-perizinan.destroyPerizinan');
    Route::post('fasilitas-perizinan/batch-action-perizinan', 'FasilitasController@batchActionPerizinan')->name('fasilitas-perizinan.batchActionPerizinan');
    Route::post('fasilitas-perizinan/{perizinan}/active-fasilitas-perizinan', 'FasilitasController@activeTogglePerizinan')->name('fasilitas-perizinan.activeTogglePerizinan');

    /**
     * This Route for Fasilitas Laporan Keuangan
     */


    Route::get('fasilitas-laporan-keuangan/index-fasilitas-laporan-keuangan', 'FasilitasLaporanKeuanganController@index')->name('fasilitas-laporan-keuangan.index');
    Route::get('fasilitas-laporan-keuangan/{keuangan}/show', 'FasilitasLaporanKeuanganController@show')->name('fasilitas-laporan-keuangan.show');
    Route::post('fasilitas-laporan-keuangan/store-fasilitas-laporan-keuangan', 'FasilitasLaporanKeuanganController@store')->name('fasilitas-laporan-keuangan.store');
    Route::patch('fasilitas-laporan-keuangan/update-fasilitas-laporan-keuangan/{keuangan}', 'FasilitasLaporanKeuanganController@update')->name('fasilitas-laporan-keuangan.update');
    Route::delete('fasilitas-laporan-keuangan/destroy-laporan-keuangan/{keuangan}', 'FasilitasLaporanKeuanganController@destroyLaporanKeuangan')->name('fasilitas-laporan-keuangan.destroy');
    Route::post('fasilitas-laporan-keuangan/batch-action-perizinan', 'FasilitasLaporanKeuanganController@batchActionLaporanKeuangan')->name('fasilitas-laporan-keuangan.batchActionLaporanKeuangan');
    Route::post('fasilitas-laporan-keuangan/{keuangan}/active-laporan-keuangan', 'FasilitasLaporanKeuanganController@activeToggleLaporanKeuangan')->name('fasilitas-laporan-keuangan.activeToggleLaporanKeuangan');

    // Route::resource('fasilitas-perizinan', 'FasilitasController', [
    //   'only' => ['store', 'update', 'destroy'],
    // ]);
  }
);
