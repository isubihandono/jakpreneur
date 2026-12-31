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
Route::group([
  'namespace' => 'Referensi',
], function () {

  Route::group(
    [
      'as' => 'pendampingan.',
    ],
    function () {
      Route::get('pendampingan/index', 'PendampinganController@index')->name('index');
      Route::get('pendampingan/{model}/index-peserta', 'PendampinganController@indexPeserta')->name('index_peserta');
      Route::get('pendampingan/{model}/show', 'PendampinganController@show')->name('show');
      Route::get('pendampingan/{model}/show-peserta', 'PendampinganController@showPeserta')->name('show_peserta');
      Route::post('pendampingan/add-peserta', 'PendampinganController@addPeserta')->name('add_peserta');
      Route::post('pendampingan/add-peserta-multi', 'PendampinganController@addPesertaMulti')->name('add_peserta_multi');
      Route::post('pendampingan/{model}/absensi-peserta', 'PendampinganController@absensiPeserta')->name('absensi_peserta');
      Route::post('pendampingan', 'PendampinganController@store')->name('store');
      Route::match(['put', 'patch'], 'pendampingan/{model}/update', 'PendampinganController@update')->name('update');
      Route::delete('pendampingan/{model}/delete', 'PendampinganController@destroy')->name('destroy');
      Route::delete('pendampingan/{model}/delete-peserta', 'PendampinganController@destroyPeserta')->name('destroy_peserta');
      Route::post('pendampingan/{model}/active', 'PendampinganController@activeToggle')->name('active');
    }
  );

  //admin.jenis_usaha
  Route::group([
    'as' => 'jenis_usaha.',
    'middleware' => ['can:Manage Referensi']
  ], function () {
    Route::get('jenis-usaha/search', 'JenisUsahaController@search')->name('search');
    Route::get('jenis-usaha/{jenis_usaha}/show', 'JenisUsahaController@show')->name('show');

    Route::resource('jenis-usaha', 'JenisUsahaController', [
      'only' => ['store', 'update', 'destroy'],
    ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

    Route::post('jenis-usaha/batch_action', 'JenisUsahaController@batchAction')->name('batch_action');
    Route::post('jenis-usaha/{jenis_usaha}/active', 'JenisUsahaController@activeToggle')->name('active');
  });

  Route::group(
    [
      'as' => 'tahapan.',
    ],
    function () {
      Route::get('tahapan/all', 'TahapanController@all')->name('all');
      Route::get('tahapan/search', 'TahapanController@search')->name('search');
      Route::get('tahapan/{urutan}/tahap', 'TahapanController@tahap')->name('tahap');
      Route::get('tahapan/{tahapan}/show', 'TahapanController@show')->name('show');
      Route::get('tahapan/search_tahapan_mundur', 'TahapanController@searchTahapanMundur')->name('search_tahapan_mundur');

      Route::resource('tahapan', 'TahapanController', [
        'only' => ['store', 'update', 'destroy'],
      ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('tahapan/batch_action', 'TahapanController@batchAction')->name('batch_action');
      Route::post('tahapan/{tahapan}/active', 'TahapanController@activeToggle')->name('active');
      Route::post('tahapan/{tahapan}/up/{prev}', 'TahapanController@up')->name('up');
      Route::post('tahapan/{tahapan}/down/{next}', 'TahapanController@down')->name('down');
    }
  );

  Route::group(
    [
      'as' => 'tahapan-mundur.',
    ],
    function () {
      Route::get('tahapan-mundur/all', 'TahapanMundurController@all')->name('all');
      Route::get('tahapan-mundur/search', 'TahapanMundurController@search')->name('search');
      Route::get('tahapan-mundur/search-peserta-all', 'TahapanMundurController@searchPesertaAll')->name('search-peserta-all');
      Route::get('tahapan-mundur/peserta-all', 'TahapanMundurController@pesertaAll')->name('peserta-all');
      Route::get('tahapan-mundur/{urutan}/tahap', 'TahapanMundurController@tahap')->name('tahap');
      Route::get('tahapan-mundur/{tahapanmundur}/show', 'TahapanMundurController@show')->name('show');

      Route::resource('tahapan-mundur', 'TahapanMundurController', [
        'only' => ['store', 'update', 'destroy'],
      ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('tahapan-mundur/store-by-peserta', 'TahapanMundurController@storebyPeserta')->name('store-by-peserta');
      Route::post('tahapan-mundur/batch_action', 'TahapanMundurController@batchAction')->name('batch_action');
      Route::post('tahapan-mundur/{tahapanmundur}/active', 'TahapanMundurController@activeToggle')->name('active');
      Route::post('tahapan-mundur/{tahapanmundur}/up/{prev}', 'TahapanMundurController@up')->name('up');
      Route::post('tahapan-mundur/{tahapanmundur}/down/{next}', 'TahapanMundurController@down')->name('down');
    }
  );


  Route::group(
    [
      'as' => 'target.',
    ],
    function () {
      Route::get('target/all', 'TargetController@all')->name('all');
      Route::get('target/search', 'TargetController@search')->name('search');
      Route::get('target/search_history', 'TargetController@searchHistory')->name('search_history');
      Route::get('target/{urutan}/tahap', 'TargetController@tahap')->name('tahap');
      Route::get('target/{target}/show', 'TargetController@show')->name('show');
      Route::get('target/search_target_mundur', 'TargetController@search_target_mundur')->name('search_target_mundur');

      Route::resource('target', 'TargetController', [
        'only' => ['store', 'update', 'destroy'],
      ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('target/batch_action', 'TargetController@batchAction')->name('batch_action');
      Route::post('target/{target}/active', 'TargetController@activeToggle')->name('active');
      Route::post('target/{target}/up/{prev}', 'TargetController@up')->name('up');
      Route::post('target/{target}/down/{next}', 'TargetController@down')->name('down');
    }
  );

  Route::group(
    [
      'as' => 'aktifitas-tahapan.',
    ],
    function () {
      Route::get('aktifitas-tahapan/next-urutan', 'AktifitasTahapanController@nextUrutan')->name('next_urutan');
      Route::get('aktifitas-tahapan/all', 'AktifitasTahapanController@all')->name('all');
      Route::get('aktifitas-tahapan/search', 'AktifitasTahapanController@search')->name('search');
      Route::get('aktifitas-tahapan/{aktifitas_tahapan}/show', 'AktifitasTahapanController@show')->name('show');
      Route::post('aktifitas-tahapan', 'AktifitasTahapanController@post')->name('post');
      Route::match(['put', 'patch'], 'aktifitas-tahapan/{aktifitas_tahapan}/update', 'AktifitasTahapanController@update')->name('update');
      Route::delete('aktifitas-tahapan/{aktifitas_tahapan}/delete', 'AktifitasTahapanController@destroy')->name('destroy');

      // Route::resource('aktifitas-tahapan', 'AktifitasTahapanController', [
      //   'only' => ['store', 'update', 'destroy'],
      // ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('aktifitas-tahapan/batch_action', 'AktifitasTahapanController@batchAction')->name('batch_action');
      Route::post('aktifitas-tahapan/{aktifitas_tahapan}/active', 'AktifitasTahapanController@activeToggle')->name('active');
      Route::post('aktifitas-tahapan/{aktifitas_tahapan}/up/{prev}', 'AktifitasTahapanController@up')->name('up');
      Route::post('aktifitas-tahapan/{aktifitas_tahapan}/down/{next}', 'AktifitasTahapanController@down')->name('down');
    }
  );

  Route::group([
    'as' => 'kelompok-sasaran.',
    // 'middleware' => ['can:Manage Referensi SKPD']
  ], function () {
    Route::get('kelompok-sasaran/all', 'KelompokSasaranController@all')->name('all');
    Route::get('kelompok-sasaran/search', 'KelompokSasaranController@search')->name('search');
    Route::get('kelompok-sasaran/{kelompok_sasaran}/show', 'KelompokSasaranController@show')->name('show');

    Route::resource('kelompok-sasaran', 'KelompokSasaranController', [
      'only' => ['store', 'update', 'destroy'],
    ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

    Route::post('kelompok-sasaran/batch_action', 'KelompokSasaranController@batchAction')->name('batch_action');
    Route::post('kelompok-sasaran/{kelompok_sasaran}/active', 'KelompokSasaranController@activeToggle')->name('active');
    Route::post('kelompok-sasaran/by-tahapan', 'KelompokSasaranController@byTahapan')->name('by_tahapan');
  });

  Route::group(
    [
      'as' => 'jenis-pelatihan.',
    ],
    function () {
      Route::get('jenis-pelatihan/search-all', 'JenisPelatihanController@searchAll')->name('search_all');
      Route::get('jenis-pelatihan/all', 'JenisPelatihanController@all')->name('all');
      Route::get('jenis-pelatihan/search', 'JenisPelatihanController@search')->name('search');
      Route::get('jenis-pelatihan/{jenis_pelatihan}/show', 'JenisPelatihanController@show')->name('show');

      Route::resource('jenis-pelatihan', 'JenisPelatihanController', [
        'only' => ['store', 'update', 'destroy'],
      ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('jenis-pelatihan/batch_action', 'JenisPelatihanController@batchAction')->name('batch_action');
      Route::post('jenis-pelatihan/{jenis_pelatihan}/active', 'JenisPelatihanController@activeToggle')->name('active');
    }
  );

  Route::group(
    [
      'as' => 'skpd.',
      // 'middleware' => ['can:Manage Referensi SKPD']
    ],
    function () {
      Route::get('skpd/search-all', 'SkpdController@skpdSearch')->name('search_all');
      Route::get('skpd/search', 'SkpdController@search')->name('search');
      Route::get('skpd/{skpd}/show', 'SkpdController@show')->name('show');

      Route::resource('skpd', 'SkpdController', [
        'only' => ['store', 'update', 'destroy'],
      ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('skpd/batch_action', 'SkpdController@batchAction')->name('batch_action');
      Route::post('skpd/{skpd}/active', 'SkpdController@activeToggle')->name('active');
      Route::get('skpd/{skpd}/checkskpd', 'SkpdController@checkSKPD')->name('check_skpd');
    }
  );

  Route::group(
    [
      'as' => 'pelatihan.',
    ],
    function () {
      Route::get('pelatihan/all', 'PelatihanController@all')->name('all');
      Route::get('pelatihan/search-all', 'PelatihanController@searchAll')->name('search_all');
      Route::get('pelatihan/search', 'PelatihanController@search')->name('search');
      Route::get('pelatihan/{pelatihan}/show', 'PelatihanController@show')->name('show');
      Route::get('pelatihan/printAllPeserta/{pelatihanId}', 'PelatihanController@printAllPeserta')->name('printAllPeserta');
      Route::get('pelatihan/get-penyelenggara', 'PelatihanController@getPenyelenggara')->name('getPenyelenggara');
      Route::get('pelatihan/search_pelatihan_mundur', 'PelatihanController@search_pelatihan_mundur')->name('search_pelatihan_mundur');
      Route::get('pelatihan/filter', 'PelatihanController@filter')->name('filter');

      Route::resource('pelatihan', 'PelatihanController', [
        'only' => ['store', 'update', 'destroy'],
      ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('pelatihan/batch_action', 'PelatihanController@batchAction')->name('batch_action');
      Route::post('pelatihan/{pelatihan}/active', 'PelatihanController@activeToggle')->name('active');
    }
  );

  Route::group(
    [
      'as' => 'pelatihan-mundur.',
    ],
    function () {
      Route::get('pelatihan-mundur/all', 'PelatihanMundurController@all')->name('all');
      Route::get('pelatihan-mundur/search-all', 'PelatihanMundurController@searchAll')->name('search_all');
      Route::get('pelatihan-mundur/search', 'PelatihanMundurController@search')->name('search');
      Route::get('pelatihan-mundur/search-tanggal', 'PelatihanMundurController@searchTanggal')->name('search_tanggal');
      Route::get('pelatihan-mundur/{pelatihan}/show', 'PelatihanMundurController@show')->name('show');
      Route::get('pelatihan-mundur/search_pelatihan_mundur', 'PelatihanMundurController@search_pelatihan_mundur')->name('search_pelatihan_mundur');
      Route::get('pelatihan-mundur/peserta-all', 'PelatihanMundurController@pesertaAll')->name('peserta_all');
      Route::get('pelatihan-mundur/{pelatihan}/peserta-pelatihan', 'PelatihanMundurController@pesertaPelatihan')->name('peserta_pelatihan');

      Route::resource('pelatihan-mundur', 'PelatihanMundurController', [
        'only' => ['store', 'update', 'destroy'],
      ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('pelatihan-mundur/batch_action', 'PelatihanMundurController@batchAction')->name('batch_action');
      Route::post('pelatihan-mundur/{pelatihan}/active', 'PelatihanMundurController@activeToggle')->name('active');
    }
  );

  Route::group(
    [
      'as' => 'pelatihan-dokumen.',
    ],
    function () {
      Route::get('pelatihan-dokumen/search-all', 'PelatihanDokumenController@searchAll')->name('search_all');
      Route::get('pelatihan-dokumen/all', 'PelatihanDokumenController@all')->name('all');
      Route::get('pelatihan-dokumen/search', 'PelatihanDokumenController@search')->name('search');
      Route::get('pelatihan-dokumen/{pelatihan_dokumen}/show', 'PelatihanDokumenController@show')->name('show');
      Route::post('pelatihan-dokumen', 'PelatihanDokumenController@store')->name('store');
      Route::match(['put', 'patch'], 'pelatihan-dokumen/{pelatihan_dokumen}/update', 'PelatihanDokumenController@update')->name('update');
      Route::delete('pelatihan-dokumen/{pelatihan_dokumen}/delete', 'PelatihanDokumenController@destroy')->name('destroy');

      // Route::resource('pelatihan-dokumen', 'PelatihanDokumenController', [
      //   'only' => ['store', 'update', 'destroy'],
      // ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('pelatihan-dokumen/batch_action', 'PelatihanDokumenController@batchAction')->name('batch_action');
      Route::post('pelatihan-dokumen/{pelatihan_dokumen}/active', 'PelatihanDokumenController@activeToggle')->name('active');
    }
  );

  Route::group(
    [
      'as' => 'pelatihan-angkatan.',
      // 'middleware' => ['can:Manage Referensi']
    ],
    function () {
      Route::get('pelatihan-angkatan/search-all', 'PelatihanAngkatanController@searchAll')->name('search_all');
      Route::get('pelatihan-angkatan/all', 'PelatihanAngkatanController@all')->name('all');
      Route::get('pelatihan-angkatan/list', 'PelatihanAngkatanController@list')->name('list');
      Route::get('pelatihan-angkatan/{pelatihan}/search', 'PelatihanAngkatanController@search')->name('search');
      Route::get('pelatihan-angkatan/{pelatihan}/printAll', 'PelatihanAngkatanController@printAll')->name('printAll');
      Route::get('pelatihan-angkatan/{pelatihan_angkatan}/show', 'PelatihanAngkatanController@show')->name('show');
      Route::get('pelatihan-angkatan/{pelatihan}/jadwal', 'PelatihanAngkatanController@jadwalOpen')->name('jadwal_open');

      Route::resource('pelatihan-angkatan', 'PelatihanAngkatanController', [
        'only' => ['store', 'update', 'destroy'],
      ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('pelatihan-angkatan/batch_action', 'PelatihanAngkatanController@batchAction')->name('batch_action');
      Route::post('pelatihan-angkatan/{pelatihan_angkatan}/active', 'PelatihanAngkatanController@activeToggle')->name('active');

      Route::post('pelatihan-angkatan/add-peserta', 'PelatihanAngkatanController@addPeserta')->name('add_peserta');
      Route::post('pelatihan-angkatan/add-peserta-multi', 'PelatihanAngkatanController@addPesertaMulti')->name('add_peserta_multi');
      Route::post('pelatihan-angkatan/{model}/absensi-peserta', 'PelatihanAngkatanController@absensiPeserta')->name('absensi_peserta');
      Route::delete('pelatihan-angkatan/{model}/delete-peserta', 'PelatihanAngkatanController@deletePeserta')->name('delete_peserta');
      Route::get('pelatihan-angkatan/{model}/list_peserta', 'PelatihanAngkatanController@listPeserta')->name('list_peserta');
    }
  );

  Route::group(
    [
      'as' => 'pelatihan-kolaborasi.',
      // 'middleware' => ['can:Manage Referensi']
    ],
    function () {
      Route::get('pelatihan-kolaborasi/list', 'PelatihanKolaborasiController@list')->name('list');

      Route::post('pelatihan-kolaborasi/add-peserta', 'PelatihanKolaborasiController@addPeserta')->name('add_peserta');
      Route::post('pelatihan-kolaborasi/add-peserta-multi', 'PelatihanKolaborasiController@addPesertaMulti')->name('add_peserta_multi');
      Route::post('pelatihan-kolaborasi/{model}/absensi-peserta', 'PelatihanKolaborasiController@absensiPeserta')->name('absensi_peserta');
      Route::delete('pelatihan-kolaborasi/{model}/delete-peserta', 'PelatihanKolaborasiController@deletePeserta')->name('delete_peserta');
      Route::get('pelatihan-kolaborasi/{model}/list_peserta', 'PelatihanKolaborasiController@listPeserta')->name('list_peserta');
    }
  );

  Route::group(
    [
      'as' => 'jenis-tanggal-pelatihan.',
    ],
    function () {
      Route::get('jenis-tanggal-pelatihan/search-all', 'JenisTanggalPelatihanController@searchAll')->name('search_all');
      Route::get('jenis-tanggal-pelatihan/all', 'JenisTanggalPelatihanController@all')->name('all');
      Route::get('jenis-tanggal-pelatihan/search', 'JenisTanggalPelatihanController@search')->name('search');
      Route::get('jenis-tanggal-pelatihan/{pelatihan_angkatan}/show', 'JenisTanggalPelatihanController@show')->name('show');
      Route::get('jenis-tanggal-pelatihan/{pelatihan}/jadwal', 'JenisTanggalPelatihanController@jadwalOpen')->name('jadwal_open');

      Route::resource('jenis-tanggal-pelatihan', 'JenisTanggalPelatihanController', [
        'only' => ['store', 'update', 'destroy'],
      ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('jenis-tanggal-pelatihan/batch_action', 'JenisTanggalPelatihanController@batchAction')->name('batch_action');
      Route::post('jenis-tanggal-pelatihan/{pelatihan_angkatan}/active', 'JenisTanggalPelatihanController@activeToggle')->name('active');
    }
  );

  Route::group(
    [
      'as' => 'kegiatan-sikd.',
      'middleware' => ['can:Manage Referensi SKPD']
    ],
    function () {
      Route::get('kegiatan-sikd/search-all', 'KegiatanSikdController@searchAll')->name('search_all');
      Route::get('kegiatan-sikd/all', 'KegiatanSikdController@all')->name('all');
      Route::get('kegiatan-sikd/search', 'KegiatanSikdController@search')->name('search');
      Route::get('kegiatan-sikd/{kegiatan_sikd}/show', 'KegiatanSikdController@show')->name('show');

      Route::resource('kegiatan-sikd', 'KegiatanSikdController', [
        'only' => ['store', 'update', 'destroy'],
      ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('kegiatan-sikd/batch_action', 'KegiatanSikdController@batchAction')->name('batch_action');
    }
  );

  Route::group(
    [
      'as' => 'jenis-dok.',
    ],
    function () {
      Route::get('jenis-dok/search-all', 'JenisDokumenController@searchAll')->name('search_all');
      Route::get('jenis-dok/all', 'JenisDokumenController@all')->name('all');
      Route::get('jenis-dok/search', 'JenisDokumenController@search')->name('search');
      Route::get('jenis-dok/{jenis_dok}/show', 'JenisDokumenController@show')->name('show');
      Route::post('jenis-dok/{jenis_dok}/active', 'JenisDokumenController@activeToggle')->name('active');

      Route::resource('jenis-dok', 'JenisDokumenController', [
        'only' => ['store', 'update', 'destroy'],
      ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('jenis-dok/batch_action', 'JenisDokumenController@batchAction')->name('batch_action');
    }
  );

  Route::group(
    [
      'as' => 'jenis-izin.',
    ],
    function () {
      Route::get('jenis-izin/search-all', 'JenisPerizinanController@searchAll')->name('search_all');
      Route::get('jenis-izin/all', 'JenisPerizinanController@all')->name('all');
      Route::get('jenis-izin/search', 'JenisPerizinanController@search')->name('search');
      Route::get('jenis-izin/{jenis_izin}/show', 'JenisPerizinanController@show')->name('show');

      Route::resource('jenis-izin', 'JenisPerizinanController', [
        'only' => ['store', 'update', 'destroy'],
      ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('jenis-izin/batch_action', 'JenisPerizinanController@batchAction')->name('batch_action');
    }
  );

  Route::group(
    [
      'as' => 'penyelenggara.',
    ],
    function () {
      Route::get('penyelenggara/search', 'PenyelenggaraController@search')->name('search');
      Route::get('penyelenggara/{penyelenggara}/show', 'PenyelenggaraController@show')->name('show');
      Route::get('penyelenggara/search-tipe', 'PenyelenggaraController@searchTipe')->name('search-tipe');

      Route::resource('penyelenggara', 'PenyelenggaraController', [
        'only' => ['store', 'update', 'destroy'],
      ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

      Route::post('penyelenggara/batch_action', 'PenyelenggaraController@batchAction')->name('batch_action');
      Route::post('penyelenggara/{penyelenggara}/active', 'PenyelenggaraController@activeToggle')->name('active');
    }
  );
});

Route::group(
  [
    'namespace' => 'Referensi',
    'as' => 'penilaian-pertanyaan.',
  ],
  function () {
    Route::get('pertanyaan/search-all', 'PenilaianPertanyaanController@searchAll')->name('search_all');
    Route::get('pertanyaan/all', 'PenilaianPertanyaanController@all')->name('all');
    Route::get('pertanyaan/search', 'PenilaianPertanyaanController@search')->name('search');
    Route::get('pertanyaan/{pertanyaan}/show', 'PenilaianPertanyaanController@show')->name('show');
    Route::get('pertanyaan/naik/{pertanyaan}', 'PenilaianPertanyaanController@up')->name('up');
    Route::get('pertanyaan/turun/{pertanyaan}', 'PenilaianPertanyaanController@down')->name('down');
    Route::get('pertanyaan/start/{pertanyaan}', 'PenilaianPertanyaanController@start')->name('start');
    Route::get('pertanyaan/end/{pertanyaan}', 'PenilaianPertanyaanController@end')->name('end');
    Route::resource('pertanyaan', 'PenilaianPertanyaanController', [
      'only' => ['store', 'update', 'destroy'],
    ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

    Route::post('pertanyaan/batch_action', 'PenilaianPertanyaanController@batchAction')->name('batch_action');
    Route::post('pertanyaan/{pertanyaan}/active', 'PenilaianPertanyaanController@activeToggle')->name('active');
  }
);

Route::group([
  'namespace' => 'Referensi',
  'as' => 'provinsi.'
], function () {
  Route::get('provinsi/all', 'ProvinsiController@all')->name('all');
  Route::get('provinsi/search', 'ProvinsiController@search')->name('search');
  Route::get('provinsi/search-all', 'ProvinsiController@searchAll')->name('search_all');
  Route::get('provinsi/{repo}/show', 'ProvinsiController@show')->name('show');
  Route::post('provinsi/create', 'ProvinsiController@store')->name('store');
  Route::patch('provinsi/{repo}/update', 'ProvinsiController@update')->name('update');
  Route::delete('provinsi/{repo}/delete', 'ProvinsiController@destroy')->name('destroy');
  Route::post('provinsi/batch_action', 'ProvinsiController@batchAction')->name('batch_action');
});

Route::group([
  'namespace' => 'Referensi',
  'as' => 'kabupaten.'
], function () {
  Route::get('kabupaten/all/{prov?}', 'KabupatenController@all')->name('all');
  Route::get('kabupaten/search/{prov?}', 'KabupatenController@search')->name('search');
  Route::get('kabupaten/search-all/{prov?}', 'KabupatenController@searchAll')->name('search_all');
  Route::get('kabupaten/{repo}/show', 'KabupatenController@show')->name('show');
  Route::post('kabupaten/create', 'KabupatenController@store')->name('store');
  Route::patch('kabupaten/{repo}/update', 'KabupatenController@update')->name('update');
  Route::delete('kabupaten/{repo}/delete', 'KabupatenController@destroy')->name('destroy');
  Route::post('kabupaten/batch_action', 'KabupatenController@batchAction')->name('batch_action');
});

Route::group([
  'namespace' => 'Referensi',
  'as' => 'kecamatan.'
], function () {
  Route::get('kecamatan/all/{kab?}', 'KecamatanController@all')->name('all');
  Route::get('kecamatan/search/{kab?}', 'KecamatanController@search')->name('search');
  Route::get('kecamatan/search-all/{kab?}', 'KecamatanController@searchAll')->name('search_all');
  Route::get('kecamatan/search-filter/{kab?}', 'KecamatanController@searchFilter')->name('search_filter');
  Route::get('kecamatan/{repo}/show', 'KecamatanController@show')->name('show');
  Route::post('kecamatan/create', 'KecamatanController@store')->name('store');
  Route::patch('kecamatan/{repo}/update', 'KecamatanController@update')->name('update');
  Route::delete('kecamatan/{repo}/delete', 'KecamatanController@destroy')->name('destroy');
  Route::post('kecamatan/batch_action', 'KecamatanController@batchAction')->name('batch_action');
});

Route::group([
  'namespace' => 'Referensi',
  'as' => 'kelurahan.'
], function () {
  Route::get('kelurahan/all/{kec?}', 'KelurahanController@all')->name('all');
  Route::get('kelurahan/search/{kec?}', 'KelurahanController@search')->name('search');
  Route::get('kelurahan/search-all/{kec?}', 'KelurahanController@searchAll')->name('search_all');
  Route::get('kelurahan/{repo}/show', 'KelurahanController@show')->name('show');
  Route::post('kelurahan/create', 'KelurahanController@store')->name('store');
  Route::patch('kelurahan/{repo}/update', 'KelurahanController@update')->name('update');
  Route::delete('kelurahan/{repo}/delete', 'KelurahanController@destroy')->name('destroy');
  Route::post('kelurahan/batch_action', 'KelurahanController@batchAction')->name('batch_action');
});

Route::group([
  'as' => 'pelatihan.'
], function () {
  Route::get('peserta-pelatihan/search-pelatihan-kolaborator/{skpd_id?}', 'PltKolaboratorController@searchExceptKsbb')->name('search_pelatihan_kolaborator');
});

Route::group([
  'namespace' => 'Referensi',
  'as' => 'general.'
], function () {
  // Route::get('general/all/{id?}', 'GeneralRefController@all')->name('all');
  Route::get('general/search/{jenis?}', 'GeneralRefController@search')->name('search');
  Route::get('general/search-multi/{jenis}', 'GeneralRefController@searchMulti')->name('search_multi');
  Route::get('general/search_kategoriNonAktif', 'GeneralRefController@search_kategoriNonAktif')->name('searchKategoriNonAktif');
  Route::get('general/kategori-usaha-bppjb', 'GeneralRefController@getKategoriUsaha')->name('get-kategori-usaha');
  Route::get('general/bahan-produk-bppjb', 'GeneralRefController@getBahanProduk')->name('get-bahan-produk');
  Route::get('general/satuan-produk-bppjb', 'GeneralRefController@getSatuanProduk')->name('get-satuan-produk');
  // Route::get('general/search-all/{id?}', 'GeneralRefController@searchAll')->name('search_all');
  // Route::get('general/{repo}/show', 'GeneralRefController@show')->name('show');
  // Route::post('general/create', 'GeneralRefController@store')->name('store');
  // Route::patch('general/{repo}/update', 'GeneralRefController@update')->name('update');
  // Route::delete('general/{repo}/delete', 'GeneralRefController@destroy')->name('destroy');
  // Route::post('general/batch_action', 'GeneralRefController@batchAction')->name('batch_action');
});

Route::group([
  'namespace' => 'Referensi',
  'as' => 'event-pemasaran.'
], function () {
  Route::get('event-pemasaran/list', 'EventPemasaranController@list')->name('list');
  Route::get('event-pemasaran/{model}/list-peserta', 'EventPemasaranController@listPeserta')->name('list_peserta');
  Route::post('event-pemasaran/add-peserta', 'EventPemasaranController@addPeserta')->name('add_peserta');
  // Route::post('event-pemasaran/{model}/indikator', 'EventPemasaranController@indikatorEvent')->name('indikator_event');
  Route::post('event-pemasaran/{model}/indikator-peserta', 'EventPemasaranController@indikatorPeserta')->name('indikator_peserta');
  Route::delete('event-pemasaran/{model}/delete-peserta', 'EventPemasaranController@deletePeserta')->name('delete_peserta');
});

Route::group([
  'namespace' => 'Referensi',
  'as' => 'selector-peserta.'
], function () {
  Route::get('selector-peserta/list', 'SelectorPesertaController@list')->name('list');
});

Route::group(
  [
    'namespace' => 'Referensi',
    'as' => 'pendampingan-jenis.',
  ],
  function () {
    Route::get('pendampingan-jenis/search', 'PendampinganJenisController@search')->name('search');
    Route::get('pendampingan-jenis/{model}/show', 'PendampinganJenisController@show')->name('show');
    Route::post('pendampingan-jenis', 'PendampinganJenisController@store')->name('store');
    Route::match(['put', 'patch'], 'pendampingan-jenis/{model}/update', 'PendampinganJenisController@update')->name('update');
    Route::delete('pendampingan-jenis/{model}/delete', 'PendampinganJenisController@destroy')->name('destroy');
  }
);

Route::group([
  'namespace' => 'Referensi',
], function () {
  //admin.jenis_usaha
  Route::group([
    'as' => 'kbli_jenis_usaha.',
    'middleware' => ['can:Manage Referensi']
  ], function () {
    Route::get('kbli-jenis-usaha/search', 'JenisUsahaSkpdPengampuController@search')->name('search');
    Route::get('kbli-jenis-usaha/{jenis_usaha}/show', 'JenisUsahaSkpdPengampuController@show')->name('show');

    Route::resource('kbli-jenis-usaha', 'JenisUsahaSkpdPengampuController', [
      'only' => ['store', 'update', 'destroy'],
    ])->names(['store' => 'store', 'update' => 'update', 'destroy' => 'destroy']);

    Route::post('kbli-jenis-usaha/batch_action', 'JenisUsahaSkpdPengampuController@batchAction')->name('batch_action');
    Route::post('kbli-jenis-usaha/{jenis_usaha}/active', 'JenisUsahaSkpdPengampuController@activeToggle')->name('active');
  });

  Route::group([
    'middleware' => ['can:Manage Referensi']
  ], function () {
    Route::get('refkbli/search', 'RefKbliController@searchAll')->name('refkbli.search');
    Route::get('refkbli/{id}/show', 'RefKbliController@show')->name('refkbli.show');
    Route::get('refkbli/{id}/edit', 'RefKbliController@edit')->name('refkbli.edit');
    Route::post('refkbli/store', 'RefKbliController@store')->name('refkbli.store');
    Route::delete('refkbli/destroy', 'RefKbliController@destroy')->name('refkbli.destroy');
    Route::patch('refkbli/update', 'RefKbliController@update')->name('refkbli.update');
    Route::post('refkbli/batch_action', 'RefKbliController@batchAction')->name('refkbli.batch_action');
  });

  Route::group([
    'middleware' => ['can:Manage Referensi']
  ], function () {
    Route::get('kblijenisusaha/search', [App\Http\Controllers\KbliJenisUsahas\KbliJenisUsahaController::class, 'searchAll'])->name('kblijenisusaha.search');
    Route::get('kblijenisusaha/{id}/show', [App\Http\Controllers\KbliJenisUsahas\KbliJenisUsahaController::class, 'show'])->name('kblijenisusaha.show');
    Route::get('kblijenisusaha/{id}/edit', [App\Http\Controllers\KbliJenisUsahas\KbliJenisUsahaController::class, 'edit'])->name('kblijenisusaha.edit');
    Route::post('kblijenisusaha/store', [App\Http\Controllers\KbliJenisUsahas\KbliJenisUsahaController::class, 'store'])->name('kblijenisusaha.store');
    Route::delete('kblijenisusaha/destroy', [App\Http\Controllers\KbliJenisUsahas\KbliJenisUsahaController::class, 'destroy'])->name('kblijenisusaha.destroy');
    Route::patch('kblijenisusaha/update', [App\Http\Controllers\KbliJenisUsahas\KbliJenisUsahaController::class, 'store'])->name('kblijenisusaha.update');
    // Route::post('kblijenisusahas/batch_action', 'RefKbliController@batchAction')->name('kblijenisusahas.batch_action');
  });
});

Route::group(
  [
    'namespace' => 'Referensi',
  ],
  function () {
    Route::get('inkubasi-usaha/search', 'InkubasiUsahaController@search')->name('inkubasi-usaha.search');
    Route::get('inkubasi-usaha/all', 'InkubasiUsahaController@all')->name('inkubasi-usaha.all');
    Route::get('inkubasi-usaha/{inkubasi}/show', 'InkubasiUsahaController@show')->name('inkubasi-usaha.show');

    Route::resource('inkubasi-usaha', 'InkubasiUsahaController', [
      'only' => ['store', 'update', 'destroy'],
      'parameters' => [
        'inkubasi-usaha' => 'inkubasi'
      ]
    ]);

    Route::post('inkubasi-usaha/{inkubasi}/active', 'InkubasiUsahaController@activeToggle')->name('inkubasi-usaha.active');
  }
);

Route::group(
  [
    'namespace' => 'Referensi',
  ],
  function () {
    Route::get('kriteria-kurasi/search', 'KriteriaKurasiController@search')->name('kriteria-kurasi.search');
    Route::get('kriteria-kurasi/all', 'KriteriaKurasiController@all')->name('kriteria-kurasi.all');
    Route::get('kriteria-kurasi/{kriteria}/show', 'KriteriaKurasiController@show')->name('kriteria-kurasi.show');

    // Detail
    Route::get('kriteria-kurasi-detail/{kriteria}/search', 'KriteriaKurasiController@searchDetail')->name('kriteria-kurasi.search-detail');
    Route::post('kriteria-kurasi-detail/{kriteria}/store', 'KriteriaKurasiController@storeDetail')->name('kriteria-kurasi.store-detail');
    Route::patch('kriteria-kurasi-detail/{kriteria}/update', 'KriteriaKurasiController@updateDetail')->name('kriteria-kurasi.update-detail');
    Route::delete('kriteria-kurasi-detail/{kriteria}/drop', 'KriteriaKurasiController@dropDetail')->name('kriteria-kurasi.drop-detail');

    Route::resource('kriteria-kurasi', 'KriteriaKurasiController', [
      'only' => ['store', 'update', 'destroy'],
      'parameters' => [
        'kriteria-kurasi' => 'kriteria'
      ]
    ]);
  }
);
