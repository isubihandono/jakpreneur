<?php
Route::group(
  [
    'namespace' => 'Wuib',
    'as' => 'pelatihan-wuib.'
  ],
  function () {
    Route::get('pelatihan-wuib/get-jenis-usaha', 'PelatihanWuibController@getJenisUsaha')->name('get-jenis-usaha');
    Route::get('pelatihan-wuib/get-bantuan-usaha', 'PelatihanWuibController@getBantuanUsaha')->name('get-bantuan-usaha');
    Route::get('pelatihan-wuib/get-penanggung-jawab', 'PelatihanWuibController@getPenanggungJawab')->name('get-penanggung-jawab');
    Route::post('pelatihan-wuib/create', 'PelatihanWuibController@store')->name('store');
    Route::get('pelatihan-wuib/show/{record}', 'PelatihanWuibController@show')->name('show');
    Route::patch('pelatihan-wuib/update/{wuib}', 'PelatihanWuibController@update')->name('update');
    Route::get('pelatihan-wuib/search', 'PelatihanWuibController@search')->name('search');
    Route::get('pelatihan-wuib/{kode_skpd}/search-pelatihan/', 'PelatihanWuibController@searchPelatihan')->name('search-pelatihan');
    Route::get('pelatihan-wuib/show-angkatan/{slug_path}', 'PelatihanWuibController@showAngkatan')->name('show-angkatan');
    Route::get('pelatihan-wuib/{slug_path}/list-peserta', 'PelatihanWuibController@listPeserta')->name('list-peserta');
    Route::post('pelatihan-wuib/{slug_path}/store-absensi-peserta', 'PelatihanWuibController@storeAbsensiPeserta')->name('store-absensi-peserta');
    Route::get('pelatihan-wuib/bast/{slug_path}/', 'PelatihanWuibController@downloadBast')->name('download-bast');
    Route::delete('pelatihan-wuib/delete-pelatihan', 'PelatihanWuibController@destroyPelatihan')->name('destroyPelatihan');
    //absensi
    Route::get('pelatihan-wuib/{slug_path}/show-pertemuan', 'PelatihanWuibController@showPertemuan')->name('show-pertemuan');
    Route::post('pelatihan-wuib/{slug_path}/store-absensi-kehadiran', 'PelatihanWuibController@storeAbsensiKehadiran')->name('store-absensi-kehadiran');
    Route::post('pelatihan-wuib/{slug_path}/kasatpel-validasi-peserta', 'PelatihanWuibController@kasatpelValidasiPeserta')->name('validasi-kasatpel');
    Route::post('pelatihan-wuib/{slug_path}/cek-absen-exist', 'PelatihanWuibController@cekAbsenExist')->name('cek-absen-exist');
    Route::post('pelatihan-wuib/{slug_path}/cek-pertemuan-exist', 'PelatihanWuibController@cekPertemuanExist')->name('cek-pertemuan-exist');
    Route::post('pelatihan-wuib/{slug_path}/store-nomor-bast', 'PelatihanWuibController@storeNomorBast')->name('store-nomor-bast');

  }
);

Route::group(
  [
    'namespace' => 'Wuib',
    'as' => 'pelatihan-wuib-peserta.'
  ],

  function () {
    Route::get('pelatihan-wuib-peserta/list-akan', 'PelatihanWuibPesertaController@getPelatihanAkan')->name('pelatihan-list-akan');
    Route::get('pelatihan-wuib-peserta/{peserta_id}/list-sudah', 'PelatihanWuibPesertaController@getPelatihanSudah')->name('pelatihan-list-sudah');
    Route::post('pelatihan-wuib-peserta/create', 'PelatihanWuibPesertaController@store')->name('mendaftar-pelatihan');
    Route::post('pelatihan-wuib-peserta/{slug_path}/verif-pelatihan', 'PelatihanWuibPesertaController@verifPelatihan')->name('verif-pelatihan');
    Route::post('pelatihan-wuib-peserta/{slug_path}/delete-pendaftaran', 'PelatihanWuibPesertaController@destroyPendaftaran')->name('hapus-pendaftaran');
    Route::post('pelatihan-wuib-peserta/upload-pernyataan', 'PelatihanWuibPesertaController@uploadPernyataan')->name('uploadSuratPernyataan');
  }

);

Route::group(
  [
    'namespace' => 'Wuib',
    'as' => 'pelatihan-wuib-pendamping.'
  ],
  function () {
    Route::get('pelatihan-wuib-pendamping/index', 'PelatihanWuibPendampingController@index')->name('index');
    Route::post('pelatihan-wuib-pendamping/create/{slug_path}', 'PelatihanWuibPendampingController@storeAngkatan')->name('storeAngkatan');
    Route::patch('pelatihan-wuib-pendamping/update/{slug_path}', 'PelatihanWuibPendampingController@updateAngkatan')->name('updateAngkatan');
    Route::get('pelatihan-wuib-pendamping/show-angkatan/{slug_path}', 'PelatihanWuibPendampingController@showAngkatan')->name('show-angkatan');
    Route::get('pelatihan-wuib-pendamping/peseta-show/{slug_path}', 'PelatihanWuibPendampingController@showPeserta')->name('show-peserta');
    Route::post('pelatihan-wuib-pendamping/{slug_path}/validasi-peserta', 'PelatihanWuibPendampingController@validasiPeserta')->name('validasi-peserta');
    Route::get('pelatihan-wuib-pendamping/list-peserta/{slug_path}', 'PelatihanWuibPendampingController@listPeserta')->name('list-peserta');
    Route::get('pelatihan-wuib-pendamping/waiting/list-peserta/', 'PelatihanWuibPendampingController@waitingListPeserta')->name('waiting-list-peserta');
    Route::post('pelatihan-wuib-pendamping/{id}/change-peserta', 'PelatihanWuibPendampingController@changePeserta')->name('change-peserta');
    Route::delete('pelatihan-wuib-pendamping/delete-angkatan', 'PelatihanWuibPendampingController@destroyAngkatan')->name('destroyAngkatan');
    Route::delete('pelatihan-wuib-pendamping/delete-peserta-angkatan', 'PelatihanWuibPendampingController@destroyPesertaAngkatan')->name('destroyPesertaAngkatan');
    Route::get('pelatihan-wuib-pendamping/peserta-monitoring', 'PelatihanWuibPendampingController@monitoringPeserta')->name('monitoring-peserta');
    Route::get('pelatihan-wuib-pendamping/peserta-barang-monitoring', 'PelatihanWuibPendampingController@barangMonitoringPeserta')->name('get-barang-monitoring');
    Route::post('pelatihan-wuib-pendamping/store-monitoring/{slug_path}', 'PelatihanWuibPendampingController@storeMonitoring')->name('store-monitoring');
  }

);


