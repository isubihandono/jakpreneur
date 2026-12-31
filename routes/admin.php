<?php

Route::get('xyz', function () {
    echo 'Current Date: '.\Carbon\Carbon::now();
    phpinfo();
});

Route::get('datetime', function () {
    return \Carbon\Carbon::now();
})->name('datetime');

Route::get('filters', function () {
    $range = range(\Carbon\Carbon::now()->year, 2019);
    $years = collect($range)->map(function($data){
      return [
        'name' => $data,
        'value' => $data,
        'cy' => $data == \Carbon\Carbon::now()->year
      ];
    });

    return $years->sortBy('value')->values();
})->name('filters');

Route::get('filterstahun', function () {
  $range = range(\Carbon\Carbon::now()->year, 2023);
  $years = collect($range)->map(function($data){
    return [
      'name' => $data,
      'value' => $data,
      'cy' => $data == \Carbon\Carbon::now()->year
    ];
  });

  return $years->sortBy('value')->values();
})->name('filterstahun');

Route::get('clear-cache', function() {
    Artisan::call('cache:clear');
    return "Cache is cleared";
});

Route::get('index/search', 'AjaxController@search')->name('search');
Route::get('routes/search', 'AjaxController@routesSearch')->name('routes.search');
Route::get('tags/search', 'AjaxController@tagsSearch')->name('tags.search');
Route::post('images/upload', 'AjaxController@imageUpload')->name('images.upload');
Route::get('download/{media}', 'DownloadController@show')->name('download.show');
Route::get('user/{user}/show', 'UserController@show')->name('user.show');
Route::get('pedoman/{file}', 'DownloadController@pedoman')->name('download.pedoman');

Route::group(
  [
    // 'middleware' => ['can:Manage Peserta SKPD']
  ],
  function () {
    Route::get('users/active_counter', 'UserController@getActiveUserCounter')->name('users.active.counter');

    Route::get('users/roles', 'UserController@getRoles')->name('users.get_roles');
    Route::get('users/set-login-view/{login?}', 'UserController@setLoginView')->name('users.set_login_view');

    Route::get('users/search', 'UserController@search')->name('users.search');
    Route::get('users/{user}/show', 'UserController@show')->name('users.show');

    Route::resource('users', 'UserController', [
      'only' => ['store', 'update', 'destroy'],
    ]);

    Route::post('users/batch_action', 'UserController@batchAction')->name('users.batch_action');
    Route::post('users/{user}/active', 'UserController@activeToggle')->name('users.active');

    Route::get('users/{user}/impersonate', 'UserController@impersonate')->name('users.impersonate');

    //Reset Password
    Route::post('users/reset-password', 'UserController@resetPassword')->name('users.reset-password');
  }
);

Route::group(
  ['middleware' => ['can:Manage User']],
  function () {
    Route::get('roles/permissions', 'RoleController@getPermissions')->name('roles.get_permissions');

    Route::get('roles/search', 'RoleController@search')->name('roles.search');
    Route::get('roles/{role}/show', 'RoleController@show')->name('roles.show');

    Route::resource('roles', 'RoleController', [
      'only' => ['store', 'update', 'destroy'],
    ]);
  }
);

// Route::group(
//     ['middleware' => ['can:Manage Content']],
//     function () {
//         Route::get('metas/search', 'MetaController@search')->name('metas.search');
//         Route::get('metas/{meta}/show', 'MetaController@show')->name('metas.show');

//         Route::resource('metas', 'MetaController', [
//             'only' => ['store', 'update', 'destroy'],
//         ]);

//         Route::post('metas/batch_action', 'MetaController@batchAction')->name('metas.batch_action');
//     }
// );

// Route::group(
//     ['middleware' => ['can:Manage Content']],
//     function () {
//         Route::get('redirections/redirection_types', 'RedirectionController@getRedirectionTypes')->name('redirections.get_redirection_types');

//         Route::get('redirections/search', 'RedirectionController@search')->name('redirections.search');
//         Route::get('redirections/{redirection}/show', 'RedirectionController@show')->name('redirections.show');

//         Route::resource('redirections', 'RedirectionController', [
//             'only' => ['store', 'update', 'destroy'],
//         ]);

//         Route::post('redirections/batch_action', 'RedirectionController@batchAction')->name('redirections.batch_action');
//         Route::post('redirections/{redirection}/active', 'RedirectionController@activeToggle')->name('redirections.active');

//         Route::post('redirections/import', 'RedirectionController@import')->name('redirections.import');
//     }
// );

Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('posts/draft_counter', 'PostController@getDraftPostCounter')->name('posts.draft.counter');
    Route::get('posts/pending_counter', 'PostController@getPendingPostCounter')->name('posts.pending.counter');
    Route::get('posts/published_counter', 'PostController@getPublishedPostCounter')->name('posts.published.counter');
    Route::get('posts/latest', 'PostController@getLastestPosts')->name('posts.latest');

    Route::get('posts/search', 'PostController@search')->name('posts.search');
    Route::get('posts/{post}/show', 'PostController@show')->name('posts.show');

    Route::resource('posts', 'PostController', [
      'only' => ['store', 'update', 'destroy'],
    ]);

    Route::post('posts/batch_action', 'PostController@batchAction')->name('posts.batch_action');
    Route::post('posts/{post}/pinned', 'PostController@pinToggle')->name('posts.pinned');
    Route::post('posts/{post}/promoted', 'PostController@promoteToggle')->name('posts.promoted');
  }
);

Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('faqs/search', 'FaqController@search')->name('faqs.search');
    Route::get('faqs/{faq}/show', 'FaqController@show')->name('faqs.show');

    Route::resource('faqs', 'FaqController', [
      'only' => ['store', 'update', 'destroy'],
    ]);

    Route::post('faqs/batch_action', 'FaqController@batchAction')->name('faqs.batch_action');
    Route::post('faqs/{faq}/active', 'FaqController@activeToggle')->name('faqs.active');
    Route::post('faqs/{faq}/up/{prev}', 'FaqController@up')->name('faqs.up');
    Route::post('faqs/{faq}/down/{next}', 'FaqController@down')->name('faqs.down');
  }
);

Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('slides/search', 'SliderController@search')->name('slides.search');
    Route::get('slides/{slide}/show', 'SliderController@show')->name('slides.show');

    Route::resource('slides', 'SliderController', [
      'only' => ['store', 'update', 'destroy'],
    ]);

    Route::post('slides/batch_action', 'SliderController@batchAction')->name('slides.batch_action');
    Route::post('slides/{slide}/active', 'SliderController@activeToggle')->name('slides.active');
    Route::post('slides/{slide}/up/{prev}', 'SliderController@up')->name('slides.up');
    Route::post('slides/{slide}/down/{next}', 'SliderController@down')->name('slides.down');
  }
);

Route::group([
  // 'middleware' => ['can:Manage Peserta SKPD']
],
  function () {
    Route::post('dukcapil/{nik}/cek', 'DukcapilController@cek')->name('dukcapil.cek');
  }
);

Route::group([
  // 'middleware' => ['can:Manage Kasatpel SKPD']
],
  function () {
    Route::post('simpeg/{nrk}/cek', 'SimpegController@cek')->name('simpeg.cek');
  }
);

Route::group([
  // 'middleware' => ['can:Manage Pendamping SKPD']
],
  function () {
    Route::post('pjlp/{nik}/ceknik', 'PjlpController@cekNik')->name('pjlp.cek_nik');
    Route::post('pjlp/{idphl}/cekphl', 'PjlpController@cekPhl')->name('pjlp.cek_phl');
  }
);

//admin.admin-skpd
Route::group([
  'middleware' => ['can:Manage User']
], function () {
  Route::get('admin-skpd/search', 'AdminSkpdController@search')->name('admin-skpd.search');
  Route::get('admin-skpd/{admin_skpd}/show', 'AdminSkpdController@show')->name('admin-skpd.show');

  Route::resource('admin-skpd', 'AdminSkpdController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('admin-skpd/exist', 'AdminSkpdController@exist')->name('admin-skpd.exist');
  Route::post('admin-skpd/batch_action', 'AdminSkpdController@batchAction')->name('admin-skpd.batch_action');
  Route::post('admin-skpd/{admin_skpd}/active', 'AdminSkpdController@activeToggle')->name('admin-skpd.active');

});

//admin.kepala-skpd
Route::group([
  'middleware' => ['can:Manage User']
], function () {
  Route::get('kepala-skpd/search', 'KepalaSkpdController@search')->name('kepala-skpd.search');
  Route::get('kepala-skpd/{admin_skpd}/show', 'KepalaSkpdController@show')->name('kepala-skpd.show');

  Route::resource('kepala-skpd', 'KepalaSkpdController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('kepala-skpd/exist', 'KepalaSkpdController@exist')->name('kepala-skpd.exist');
  Route::post('kepala-skpd/batch_action', 'KepalaSkpdController@batchAction')->name('kepala-skpd.batch_action');
  Route::post('kepala-skpd/{admin_skpd}/active', 'KepalaSkpdController@activeToggle')->name('kepala-skpd.active');

});

//admin.pimpinan
Route::group([
  'middleware' => ['can:Manage User']
], function () {
  Route::get('pimpinan/search', 'PimpinanController@search')->name('pimpinan.search');
  Route::get('pimpinan/{pimpinan}/show', 'PimpinanController@show')->name('pimpinan.show');

  Route::resource('pimpinan', 'PimpinanController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('pimpinan/exist', 'PimpinanController@exist')->name('pimpinan.exist');
  Route::post('pimpinan/batch_action', 'PimpinanController@batchAction')->name('pimpinan.batch_action');
  Route::post('pimpinan/{pimpinan}/active', 'PimpinanController@activeToggle')->name('pimpinan.active');

});

Route::group([
  'middleware' => ['can:Manage Peserta SKPD'] || ['can:Manage Peserta PraPkt'] || ['can:Manage Propil Usaha']
], function () {
  Route::get('peserta-prapkt/search', 'PesertaPraPktController@search')->name('peserta-prapkt.search');
  Route::get('peserta-prapkt/{peserta}/show', 'PesertaPraPktController@show')->name('peserta-prapkt.show');

  Route::resource('peserta-prapkt', 'PesertaPraPktController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('peserta-prapkt/exist', 'PesertaPraPktController@exist')->name('peserta-prapkt.exist');
  Route::post('peserta-prapkt/batch_action', 'PesertaPraPktController@batchAction')->name('peserta-prapkt.batch_action');

  Route::get('peserta-profil-usaha-prapkt/profil-usaha-prapkt', 'PesertaPraPktController@searchProfilUsahaPra')->name('peserta-profil-usaha-prapkt.search-profil-usaha');

});

Route::group([
  'middleware' => ['can:Manage Kasatpel SKPD']
], function () {
  Route::get('ganti-kasatpel/pendamping/{nrk}', 'GantiKasatpelController@getPendampingKasatpel')->name('ganti-kasatpel.list_pendamping');
  Route::patch('ganti-kasatpel/mutasi', 'GantiKasatpelController@mutasi')->name('ganti-kasatpel.mutasi');
});

Route::group([
  'middleware' => ['can:Manage Pendamping SKPD']
], function () {
  Route::get('ganti-pendamping/peserta/{idphl}', 'GantiPendampingController@getPesertaPendamping')->name('ganti-pendamping.list_peserta');
  Route::patch('ganti-pendamping/mutasi', 'GantiPendampingController@mutasi')->name('ganti-pendamping.mutasi');
});

Route::group([
  // 'namespace' => 'Laporan',
  'as' => 'laporan.',
  // 'middleware' => ['can:Input Aktifitas Tahapan Sendiri']
], function () {
  //laporan
  Route::get('search-skpd', 'LaporanController@searchSKPD')->name('searchskpd');
  Route::get('peserta/by-wilayah', 'LaporanController@byWilayah')->name('wilayah');
  Route::get('peserta/by-filter', 'LaporanController@byFilter')->name('filter');
  Route::get('peserta/by-pelatihan', 'LaporanController@byPelatihan')->name('pelatihan');
  Route::get('peserta/by-pendamping', 'LaporanController@byPendamping')->name('pendamping');
  Route::get('peserta/by-kasatpel', 'LaporanController@byKasatpel')->name('kasatpel');

  // ba => berita acara
  Route::get('report/ba-pendaftaran', 'LaporanController@reportPendaftaran')->name('form_1');
  Route::get('report/rincian-terdaftar', 'LaporanController@reportRincianTerdaftar')->name('form_2');
  Route::get('report/ba-pelatihan', 'LaporanController@reportPelatihan')->name('form_3');
  Route::get('report/rincian-pelatihan', 'LaporanController@reportRincianPelatihan')->name('form_4');
  Route::get('report/ba-pendampingan', 'LaporanController@reportPendampingan')->name('form_5');
  Route::get('report/rincian-pendampingan', 'LaporanController@reportRincianPendampingan')->name('form_6');
  Route::get('report/ba-perizinan', 'LaporanController@reportPerizinan')->name('form_7');
  Route::get('report/rincian-perizinan', 'LaporanController@reportRincianPerizinan')->name('form_8');
  Route::get('report/ba-pemasaran', 'LaporanController@reportPemasaran')->name('form_9');
  Route::get('report/rincian-pemasaran', 'LaporanController@reportRincianPemasaran')->name('form_10');
  Route::get('report/ba-pelaporan-keuangan', 'LaporanController@reportPelaporanKeuangan')->name('form_11');
  Route::get('report/rincian-pelaporan-keuangan', 'LaporanController@reportRincianPelaporanKeuangan')->name('form_12');
  Route::get('report/ba-pemodalan', 'LaporanController@reportPemodalan')->name('form_13');
  Route::get('report/rincian-pemodalan', 'LaporanController@reportRincianPemodalan')->name('form_14');
  Route::get('report/ba-pindah-skpd', 'LaporanController@reportPindahSkpd')->name('form_15');
  Route::get('report/rincian-pindah-skpd', 'LaporanController@reportRincianPindahSkpd')->name('form_16');
});


Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('contact/search', 'ContactController@search')->name('contact.search');
    Route::get('contact/{contact}/show', 'ContactController@show')->name('contact.show');

    Route::resource('contact', 'ContactController', [
      'only' => ['store', 'update', 'destroy'],
    ]);

    Route::post('contact/exist', 'ContactController@exist')->name('contact.exist');
    Route::post('contact/batch_action', 'ContactController@batchAction')->name('contact.batch_action');
    Route::post('contact/{contact}/active', 'ContactController@activeToggle')->name('contact.active');
    Route::post('contact/{contact}/up/{prev}', 'ContactController@up')->name('contact.up');
    Route::post('contact/{contact}/down/{next}', 'ContactController@down')->name('contact.down');
  }
);

Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('hubungikami/search', 'HubungiKamiController@search')->name('hubungikami.search');
    Route::get('hubungikami/{HubungiKami}/show', 'HubungiKamiController@show')->name('hubungikami.show');
    Route::get('hubungikami/{HubungiKami}/proses', 'HubungiKamiController@proses')->name('hubungikami.proses');
    Route::get('hubungikami/{HubungiKami}/finish', 'HubungiKamiController@finish')->name('hubungikami.finish');
    Route::post('hubungikami/{HubungiKami}/updateData', 'HubungiKamiController@updateData')->name('hubungikami.updateData');
  }
);

Route::group([
  'middleware' => ['can:Manage Peserta SKPD']
], function () {
  Route::get('peserta-pencari-kerja/search', 'PesertaPencariKerjaController@search')->name('peserta-pencari-kerja.search');
  Route::get('peserta-pencari-kerja/{peserta}/show', 'PesertaPencariKerjaController@show')->name('peserta-pencari-kerja.show');

  Route::resource('peserta-pencari-kerja', 'PesertaPencariKerjaController', [
    'only' => ['store', 'update', 'destroy'],
  ]);

  Route::post('peserta-pencari-kerja/exist', 'PesertaPencariKerjaController@exist')->name('peserta-pencari-kerja.exist');
  Route::post('peserta-pencari-kerja/batch_action', 'PesertaPencariKerjaController@batchAction')->name('peserta-pencari-kerja.batch_action');
});

//admin.pelatihan-ksbb
Route::group([
  'as' => 'pelatihan-ksbb.'
], function () {
  Route::get('pelatihan-ksbb/details/{record}', 'PltKolaboratorController@detail')->name('details');
});

// QRIS
Route::group([], function () {
  Route::post('qris/upload', 'QRISController@upload')->name('qris.upload');
  Route::get('qris/search', 'QRISController@search')->name('qris.search');
  Route::post('qris/sync', 'QRISController@sync')->name('qris.sync');
});

Route::group([
  'middleware' => ['can:View Log App']
], function () {
  //Log Files
  Route::get('log-files/', 'LogFilesController@index')->name('log-files.index');
  Route::get('log-files/{filename}', 'LogFilesController@show')->name('log-files.show');
  Route::get('log-files/{filename}/download', 'LogFilesController@download')->name('log-files.download');
  Route::get('test-log', 'LogFilesController@testLog')->name('log-files.writetest');
  Route::get('test-whatsapp/{target}', 'LogFilesController@tesWhatsapp')->name('log-files.test-whatsapp');
});

Route::group([
  'middleware' => ['can:Manage User']
], function () {
  //Instagram
  Route::get('setup-instagram/init/', 'InstagramController@index')->name('setup-instagram.init');
  Route::post('setup-instagram/generate', 'InstagramController@generate')->name('setup-instagram.generate');
  Route::get('setup-instagram/done', 'InstagramController@done')->name('setup-instagram.done');
  Route::get('setup-instagram/current', 'InstagramController@currentToken')->name('setup-instagram.current');
});

Route::group([
  'middleware' => ['can:Manage User']
], function () {
  //Instagram
  Route::get('pelatihan-digital/index', 'PelatihanDigitalController@index')->name('pelatihan-digital.index');
  Route::post('pelatihan-digital/store', 'PelatihanDigitalController@store')->name('pelatihan-digital.store');
  Route::get('pelatihan-digital/show', 'PelatihanDigitalController@show')->name('pelatihan-digital.show');
  //peserta
  Route::get('pelatihan-digital/list-akan', 'PelatihanDigitalController@getPelatihanAkan')->name('pelatihan-digital.list-akan');
});

//include any other admin route
include_route_files(__DIR__ . '/admin/');

Route::get('/{vue_capture?}', 'BackendController@index')
  ->where('vue_capture', '[\/\w\.-]*')
    // ->where('vue_capture', '^(?!(api|app|imagecache)).*$')
  ->name('home');
