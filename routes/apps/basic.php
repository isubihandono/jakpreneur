<?php

//api for disnaker
Route::group([
  'prefix' => 'disnaker',
], function () {
  //Pelatihan kelompok sasaran pencari kerja only
  Route::get('pelatihan/pencarikerja', 'Backend\Referensi\PelatihanController@pencariKerja')->name('disnaker.pelatihan.pencarikerja');
  Route::get('pelatihan/angkatan/{pelatihan_id}', 'Backend\Referensi\PelatihanController@pelatihanAngkatan')->name('disnaker.pelatihan.angkatan');

  // Register
  Route::post('register', 'Backend\Peserta\RegistrasiController@register')->name('disnaker.registrasi.register_post');

  // Cek NIK
  Route::post('nik-check', 'Backend\Peserta\RegistrasiController@checkNikNotExist')->name('disnaker.registrasi.check_nik');
  Route::post('nik-dki-check', 'Backend\Peserta\RegistrasiController@checkNikDki')->name('disnaker.registrasi.check-nik-dki');

  // Pendaftaran Pelatihan
  Route::post('peserta-pendaftaran/create', 'Backend\Peserta\PesertaPendaftaranController@storePencariKerja')->name('disnaker.pendaftaran-pelatihan.store');

  // Dashboard
  Route::get('series/peserta/by-tahapan/{tahun}', 'Frontend\DashboardController@byTahapanTahun')->name('disnaker.dashboard.peserta_by_tahapan_tahun');
  Route::get('series/peserta/by-kelompok-sasaran/{tahun}', 'Frontend\DashboardController@byKelompokSasaranTahun')->name('disnaker.dashboard.peserta_by_kelompok_sasaran_tahun');
  Route::get('series/peserta/by-gender/{tahun}', 'Frontend\DashboardController@byGenderTahun')->name('disnaker.dashboard.peserta_by_gender_tahun');
  Route::get('series/peserta/by-skpd/{limit?}/{tahun}', 'Frontend\DashboardController@bySkpdTahun')->name('disnaker.dashboard.peserta_by_skpd_tahun');
  Route::get('pivot/peserta/by-skpd/{tahun}', 'Frontend\DashboardController@pivotSkpdTahun')->name('disnaker.dashboard.peserta_pivot_skpd_tahun');
  Route::get('pivot/peserta/by-wilayah/{jenis?}/{tahun}', 'Frontend\DashboardController@pivotWilayahTahun')->name('disnaker.dashboard.peserta_pivot_wilayah_tahun');
});

Route::group([
  'prefix' => 'kolaborator',
],
function () {
  Route::post('pelatihan-kolaborator/ksbb', 'Backend\PltKolaboratorController@storeKsbb')->name('kolaborator.store_ksbb');
});

Route::group([
  'prefix' => 'pengajuan-pemodalan',
],
function () {
  Route::post('peserta-detail', 'Frontend\PesertaController@detailPesertaPemodalan')->name('api.pengajuan-pemodalan.peserta-detail');
  // Route::get('{slug}/peserta-detail', 'Frontend\PesertaController@detailPesertaPemodalan')->name('api.pengajuan-pemodalan.peserta-detail');
});

Route::group([
  'prefix' => 'check-mapping',
],
function () {
  Route::get('skpd', 'Backend\BackendController@mappingCheck')->name('api.check-mapping.skpd');
});

Route::group([
  'prefix' => 'ksbb',
],
function () {
  Route::get('by-wilayah', 'Api\KsbbController@byWilayah')->name('api.ksbb.by-wilayah');

});

Route::group([
  'prefix' => 'qris',
],
function () {
  Route::post('transaction/callback', 'Backend\QRISController@qrisTRansactionCallback')->name('api.qris.trx-callback');
});



