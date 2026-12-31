<?php

//admin.rekrutmen-seleksi
Route::group([
  'namespace' => 'Rekrutmen',
  'as' => 'rekrutmen-seleksi.',
], function () {
  Route::get('rekrutmen-seleksi/search', 'RekrutmenSeleksiController@search')->name('search');
  Route::get('rekrutmen-seleksi/search-publishing', 'RekrutmenSeleksiController@searchPublishing')->name('search-publishing');
  Route::get('rekrutmen-seleksi/search-buka', 'RekrutmenSeleksiController@searchBuka')->name('search-buka');
  Route::get('rekrutmen-seleksi/all', 'RekrutmenSeleksiController@searchAll')->name('all');
  Route::get('rekrutmen-seleksi/search-saya', 'RekrutmenSeleksiController@searchRekrutmenSaya')->name('search-saya');

  Route::get('rekrutmen-seleksi/show/{record}', 'RekrutmenSeleksiController@show')->name('show');
  Route::post('rekrutmen-seleksi/create', 'RekrutmenSeleksiController@store')->name('store');
  Route::patch('rekrutmen-seleksi/update/{record}', 'RekrutmenSeleksiController@update')->name('update');
  Route::delete('rekrutmen-seleksi/delete/{record}', 'RekrutmenSeleksiController@destroy')->name('destroy');
  Route::post('rekrutmen-seleksi/publish/{record}', 'RekrutmenSeleksiController@publish')->name('publish');
  Route::post('rekrutmen-seleksi/unpublish/{record}', 'RekrutmenSeleksiController@unpublish')->name('unpublish');
  Route::post('rekrutmen-seleksi/request-publish/{record}', 'RekrutmenSeleksiController@requestPublish')->name('request-publish');
  Route::post('rekrutmen-seleksi/approve-publish/{record}', 'RekrutmenSeleksiController@approvePublish')->name('approve-publish');
  Route::post('rekrutmen-seleksi/mendaftar/{record}', 'RekrutmenSeleksiController@mendaftar')->name('mendaftar');
  // Route::post('rekrutmen-seleksi/detail/{record}', 'PltKolaboratorController@detail')->name('detail');
  Route::get('rekrutmen-seleksi/search-peserta', 'RekrutmenSeleksiController@searchPeserta')->name('search-peserta');
  Route::get('rekrutmen-seleksi/search-peserta-detail/{param}', 'RekrutmenSeleksiController@searchPesertaDetail')->name('search-peserta-detail');
});

Route::group([
  'namespace' => 'Rekrutmen',
  'as' => 'rekrutmen-tahapan.',
], function () {
  Route::get('rekrutmen-tahapan/search/{seleksi_id}', 'RekrutmenTahapanController@search')->name('search');
  Route::get('rekrutmen-tahapan/list/{record}', 'RekrutmenTahapanController@listTahapanSeleksi')->name('list');
  Route::get('rekrutmen-tahapan/show/{record}', 'RekrutmenTahapanController@show')->name('show');
  Route::get('rekrutmen-tahapan/prev/{record}/u/{urutan}', 'RekrutmenTahapanController@prevTahapan')->name('prev');
  Route::get('rekrutmen-tahapan/next/{record}/u/{urutan}', 'RekrutmenTahapanController@nextTahapan')->name('next');

  Route::post('rekrutmen-tahapan/create', 'RekrutmenTahapanController@store')->name('store');
  Route::patch('rekrutmen-tahapan/update/{record}', 'RekrutmenTahapanController@update')->name('update');
  Route::delete('rekrutmen-tahapan/delete/{record}', 'RekrutmenTahapanController@destroy')->name('destroy');
});

Route::group(
  [
    'namespace' => 'Rekrutmen',
    'as' => 'tahapan-seleksi.',
  ],
  function () {
    Route::get('tahapan-seleksi/all', 'TahapanSeleksiController@all')->name('all');
    Route::get('tahapan-seleksi/search', 'TahapanSeleksiController@search')->name('search');
    Route::get('tahapan-seleksi/{record}/show', 'TahapanSeleksiController@show')->name('show');

    Route::post('tahapan-seleksi/create', 'TahapanSeleksiController@store')->name('store');
    Route::patch('tahapan-seleksi/update/{record}', 'TahapanSeleksiController@update')->name('update');
    Route::delete('tahapan-seleksi/delete/{record}', 'TahapanSeleksiController@destroy')->name('destroy');

    Route::post('tahapan-seleksi/batch_action', 'TahapanSeleksiController@batchAction')->name('batch_action');
    Route::post('tahapan-seleksi/{record}/active', 'TahapanSeleksiController@activeToggle')->name('active');
    Route::post('tahapan-seleksi/{record}/up', 'TahapanSeleksiController@up')->name('up');
    Route::post('tahapan-seleksi/{record}/down', 'TahapanSeleksiController@down')->name('down');
  }
);

Route::group(
  [
    'namespace' => 'Rekrutmen',
    'as' => 'rekrutmen-pendaftar.',
  ],
  function () {
    Route::get('rekrutmen-pendaftar/search/{record}', 'RekrutmenPendaftarController@search')->name('search');
    Route::get('rekrutmen-pendaftar/show/{record}', 'RekrutmenPendaftarController@show')->name('show');

    Route::post('rekrutmen-pendaftar/create', 'RekrutmenPendaftarController@store')->name('store');
    Route::patch('rekrutmen-pendaftar/update/{record}', 'RekrutmenPendaftarController@update')->name('update');
    Route::delete('rekrutmen-pendaftar/delete/{record}', 'RekrutmenPendaftarController@destroy')->name('destroy');

    Route::post('rekrutmen-pendaftar/batch_action', 'RekrutmenPendaftarController@batchAction')->name('batch_action');
    Route::post('rekrutmen-pendaftar/{record}/active', 'RekrutmenPendaftarController@activeToggle')->name('active');
    Route::post('rekrutmen-pendaftar/{record}/pass', 'RekrutmenPendaftarController@pass')->name('pass');
    Route::post('rekrutmen-pendaftar/{record}/fail', 'RekrutmenPendaftarController@fail')->name('fail');
  }
);

Route::group(
  [
    'namespace' => 'Rekrutmen',
    'as' => 'reset-password-peserta.',
  ],
  function () {
    Route::get('reset-password-peserta/search', 'ResetPasswordPesertaController@search')->name('search');
    Route::get('reset-password-peserta/show/{record}', 'ResetPasswordPesertaController@show')->name('show');

    Route::post('reset-password-peserta/create', 'ResetPasswordPesertaController@store')->name('store');
    Route::patch('reset-password-peserta/update/{record}', 'ResetPasswordPesertaController@update')->name('update');
    Route::delete('reset-password-peserta/delete/{record}', 'ResetPasswordPesertaController@destroy')->name('destroy');

    Route::post('reset-password-peserta/batch_action', 'ResetPasswordPesertaController@batchAction')->name('batch_action');
    Route::post('reset-password-peserta/{record}/active', 'ResetPasswordPesertaController@activeToggle')->name('active');
    Route::post('reset-password-peserta/{record}/pass', 'ResetPasswordPesertaController@pass')->name('pass');
    Route::post('reset-password-peserta/{record}/fail', 'ResetPasswordPesertaController@fail')->name('fail');
  }
);
