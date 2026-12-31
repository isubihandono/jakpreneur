<?php
//admin.event
Route::group(
  [
    'namespace' => 'Event',
    'as' => 'event.',
  ],
  function () {
    Route::get('event/search-skpd', 'EventController@searchSKPD')->name('searchskpd');
    Route::get('event/search-kasatpel', 'EventController@searchKasatpel')->name('searchkasatpel');
    Route::get('event/search-kasatpel-kepala-seksi', 'EventController@searchKasatpelDinas')->name('searchKasatpelDinas');
    Route::get('event/search-kasatpel-pendamping-dinas', 'EventController@searchPendampingDinas')->name('searchPendampingDinas');
    Route::get('event/search-pendamping', 'EventController@searchPendamping')->name('searchpendamping');
    Route::get('event/event-list', 'EventController@eventList')->name('event_list');
    Route::get('event/{record}/cek-kuota', 'EventController@cekKuota')->name('cek_kuota');
    Route::get('event/search', 'EventController@search')->name('search');
    Route::get('event/search-event', 'EventController@searchEvent')->name('search_event');
    Route::get('event/search-event-penyelenggara', 'EventController@searchEventPenyelenggara')->name('search_event_penyelenggara');
    Route::post('event/create', 'EventController@store')->name('store');
    Route::get('event/show/{record}', 'EventController@show')->name('show');
    Route::get('event/{record}/show-indikator', 'EventController@showIndikator')->name('show-indikator');
    Route::patch('event/update/{record}', 'EventController@update')->name('update');
    Route::post('event/batch_action', 'EventController@batchAction')->name('batch_action');
    Route::get('event/search-jenis-pemasaran', 'EventController@getJenisPemasaran')->name('jenis_pemasaran');
    Route::resource('event', 'EventController', [
      'only' => ['destroy'],
    ])->names(['destroy' => 'destroy']);
  }
);

Route::group(
  [
    'namespace' => 'Event',
    'as' => 'event-peserta.',
  ],
  function () {
    Route::get('event-peserta/list-akan', 'EventPesertaController@getEventAkan')->name('list_akan');
    Route::get('event-peserta/{peserta_id}/list-sudah', 'EventPesertaController@getEventSudah')->name('list_sudah');
    Route::get('event-peserta/list-setelah/{peserta_id}', 'EventPesertaController@getEventSetelah')->name('list_setelah');
    Route::post('event-peserta/mendaftar', 'EventPesertaController@mendaftarEvent')->name('mendaftar');
    Route::delete('event-peserta/{model}', 'EventPesertaController@destroyPendaftaran')->name('destroy_pendaftaran');
    Route::get('event-peserta/search', 'EventPesertaController@search')->name('search');
    Route::get('event-peserta/search-pesertapkt', 'EventPesertaController@searchPesertaPKT')->name('search-pesertapkt');
    Route::get('event-peserta/search-event', 'EventPesertaController@searchEvent')->name('search-event');
    Route::get('event-peserta/get-jenis-usaha', 'EventPesertaController@getJenisUsaha')->name('get-jenis-usaha');
    Route::post('event-peserta/check-exist', 'EventPesertaController@checkExist')->name('check-exist');
    Route::post('event-peserta/create', 'EventPesertaController@store')->name('store');
    Route::get('event-peserta/show/{record}', 'EventPesertaController@show')->name('show');
    Route::get('event-peserta/{record}/peserta', 'EventPesertaController@showPeserta')->name('show-peserta');
    Route::get('event-peserta/{record}/peserta2', 'EventPesertaController@showPeserta2')->name('show-peserta2');
    Route::patch('event-peserta/update/{record}', 'EventPesertaController@update')->name('update');
    Route::delete('event-peserta/{record}', 'EventPesertaController@destroy')->name('destroy');
    Route::post('event-peserta/batch_action', 'EventPesertaController@batchAction')->name('batch_action');
    Route::patch('event-peserta/{peserta}/verifikasi-peserta', 'EventPesertaController@verifikasiPeserta')->name('verifikasi-peserta');
    Route::get('event-peserta/{record}/produk-usahas', 'EventPesertaController@produkUsahas')->name('produk-usahas');
  }
);

Route::group(
  [
    'namespace' => 'Event',
    'as' => 'event-indikator.',
  ],
  function () {
    Route::get('event-indikator/search', 'EventPesertaIndikatorController@search')->name('search');
    Route::get('event-indikator/search-peserta', 'EventPesertaIndikatorController@searchPeserta')->name('search-peserta');
    Route::post('event-indikator/create', 'EventPesertaIndikatorController@store')->name('store');
    Route::get('event-indikator/show/{record}', 'EventPesertaIndikatorController@show')->name('show');
    Route::patch('event-indikator/update/{record}', 'EventPesertaIndikatorController@update')->name('update');
    Route::post('event-peserta/validasi', 'EventPesertaIndikatorController@validasi')->name('validasi');
    Route::post('event-indikator/validasi-event', 'EventController@validasiEvent')->name('validasi-event');
    Route::patch('event-indikator/indikator/{record}', 'EventController@indikator')->name('indikator');
    Route::delete('event-indikator/{record}', 'EventPesertaIndikatorController@destroy')->name('destroy');
    Route::post('event-indikator/batch_action', 'EventPesertaIndikatorController@batchAction')->name('batch_action');
    Route::post('event-indikator/input', 'EventPesertaIndikatorController@inputPesertaIndikator')->name('input');
    Route::put('event-indikator/{event_peserta_indikators}/update-input-indikator', 'EventPesertaIndikatorController@updateInputIndikator')->name('update_input_indikator');
    Route::get('event-indikator/{id}/get-omset-peserta', 'EventPesertaIndikatorController@getOmsetPeserta')->name('get-omset-peserta');
    Route::post('event-indikator/{id}/update-indikator-peserta', 'EventPesertaIndikatorController@editIndikatorPeserta')->name('update-indikator-peserta');
  }
);

Route::group(
  [
    'namespace' => 'Event',
    'as' => 'event-stakeholder.',
  ],
  function () {
    Route::get('event-stakeholder/search', 'EventStakeholderController@search')->name('search');
    Route::get('event-stakeholder/search-skpd', 'EventStakeholderController@searchSKPD')->name('search-skpd');
    Route::get('event-stakeholder/{record}/search-stakeholder', 'EventStakeholderController@searchStakeholder')->name('search-stakeholder');
    Route::post('event-stakeholder/create', 'EventStakeholderController@store')->name('store');
    Route::get('event-stakeholder/show/{record}', 'EventStakeholderController@show')->name('show');
    Route::patch('event-stakeholder/update/{record}', 'EventStakeholderController@update')->name('update');
    Route::post('event-stakeholder/batch_action', 'EventStakeholderController@batchAction')->name('batch_action');
    Route::delete('event-stakeholder/{record}', 'EventStakeholderController@destroy')->name('destroy');
    Route::post('event-stakeholder/confirm', 'EventStakeholderController@confirm')->name('confirm');
    Route::get('event/{record}/cek-kuota-peserta', 'EventStakeholderController@cekKuotaPeserta')->name('cek_kuota_peserta');
    Route::get('event-stakeholder/search-all-skpd', 'EventStakeholderController@searchAllSkpd')->name('search-all-skpd');
    Route::get('event-stakeholder/search-dinas-skpd', 'EventStakeholderController@searchDinasSkpd')->name('search-dinas-skpd');

  }
);


Route::group(
  [
    'namespace' => 'Event',
    'as' => 'event-dashboard.',
  ],
  function () {
    Route::get('event-dashboard/all_event/{monthYear}', 'EventDashboardController@allEvent')->name('all_event');
    Route::get('event-dashboard/indikator_event/{monthYear}', 'EventDashboardController@indikatorEvent')->name('indikator_event');
    Route::get('event-dashboard/top_event/{monthYear}', 'EventDashboardController@topEvent')->name('top_event');
    Route::get('event-dashboard/top_umkm/{monthYear}', 'EventDashboardController@topUmkm')->name('top_umkm');

    Route::get('event-dashboard/jenis_usaha/{monthYear}', 'EventDashboardController@jenisUsaha')->name('jenis_usaha');
    Route::get('event-dashboard/skpd_pembina/{monthYear}', 'EventDashboardController@skpdPembina')->name('skpd_pembina');

    // SKPD Pembina Eorder
    Route::get('event-dashboard/skpd_pembina_eorder/{monthYear}', 'EventDashboardController@skpdPembinaEorder')->name('skpd_pembina_eorder');
    Route::get('event-dashboard/top_eorder/{monthYear}', 'EventDashboardController@topEorder')->name('top_eorder');
    Route::get('event-dashboard/top_umkm_eorder/{monthYear}', 'EventDashboardController@topUmkmEorder')->name('top_umkm_eorder');
    Route::get('event-dashboard/peserta_event_eorder/{monthYear}', 'EventDashboardController@pesertaEventEorder')->name('peserta_event_eorder');

    Route::get('event-dashboard/peserta_event/{monthYear}', 'EventDashboardController@pesertaEvent')->name('peserta_event');
    Route::get('event-dashboard/search-event', 'EventDashboardController@searchEvent')->name('search_event');
  }
);
