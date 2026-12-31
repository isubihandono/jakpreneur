<?php
Route::group(
  [
    'namespace' => 'Sertifikasi',
    'as' => 'facility.'
  ],
  function () {
    Route::get('fasilitas/search', 'FacilityController@search')->name('search');
    Route::get('fasilitas/search-angkatan', 'FacilityController@searchAngkatan')->name('searchAngkatan');
    Route::get('fasilitas/search-jenis-fasilitas', 'FacilityController@jenisFasilitas')->name('jenis_fasilitas');
    Route::get('fasilitas/get-year', 'FacilityController@getYear')->name('getYear');
    Route::post('fasilitas/store', 'FacilityController@store')->name('store');
    Route::patch('fasilitas/update/{record}', 'FacilityController@update')->name('update');
    Route::patch('fasilitas/update/{record}/ref-pertanyaan', 'FacilityController@updateRefPertanyaan')->name('updateRefPertanyaan');
    Route::get('fasilitas/show/{record}', 'FacilityController@show')->name('show');
    Route::delete('fasilitas/delete-pengumuman/', 'FacilityController@destroyPengumuman')->name('destroyPengumuman');

    Route::post('fasilitas/store/ref-pertanyaan', 'FacilityController@storeRefPertanyaan')->name('storeRefPertanyaan');
    Route::get('fasilitas/search/pertanyaan', 'FacilityController@searchPertanyaan')->name('searchPertanyaan');
    Route::get('fasilitas/show/ref-pertanyaan/{record}', 'FacilityController@showPertanyaan')->name('showPertanyaan');
    Route::get('fasilitas/detail/ref-pertanyaan/{record}', 'FacilityController@detailPertanyaan')->name('detailPertanyaan');
    Route::delete('fasilitas/ref-pertanyaan/delete-pertanyaan', 'FacilityController@destroyPertanyaan')->name('destroyPertanyaan');


    Route::get('fasilitas/{fasilitas_id}/show-angkatan', 'FacilityController@showAngkatan')->name('show-angkatan');
    Route::get('fasilitas/{id}/create', 'FacilityController@getDetailPengumuman')->name('getHalal');
    Route::get('fasilitas/{id}/pengumuman', 'FacilityController@getPengumuman')->name('getPengumuman');
    Route::get('fasilitas/sertifikasi', 'FacilityController@searchSertifikasi')->name('searchSertifikasi');
    Route::get('fasilitas/daftar-sertifikasi', 'FacilityController@SertifikasiPeserta')->name('SertifikasiPeserta');
    Route::post('fasilitas/storeSertifikasi', 'FacilityController@storeSertifikasi')->name('storeSertifikasi');
    Route::get('fasilitas/{id}/get-pertanyaan-pengajuan', 'FacilityController@getPertanyaanPengajuan')->name('getPertanyaanPengajuan');
    Route::get('fasilitas/{id}/get-pertanyaan-peserta', 'FacilityController@getPertanyaanPeserta')->name('getPertanyaanPeserta');
    Route::get('fasilitas/{id}/edit', '@getDetailPengumumanEdit')->name('getHalalEdit');
    Route::delete('fasilitas', 'FacilityController@destroySertifikasi')->name('destroySertifikasi');
    Route::get('fasilitas/get-fasilitas', 'FacilityController@getFasilitas')->name('getFasilitas');
    Route::get('fasilitas/sertifikasi-peserta', 'FacilityController@searchSertifikasiPeserta')->name('searchSertifikasiPeserta');
    Route::get('fasilitas/{id}/verifikasi', 'FacilityController@getVerifikasiPeserta')->name('getVerifikasiPeserta');
    Route::get('fasilitas/{id}/get-jawaban-peserta', 'FacilityController@getJawabanPeserta')->name('getJawabanPeserta');
    Route::get('fasilitas/hasil-verifikasi-peserta', 'FacilityController@hasilVerifikasi')->name('hasilVerifikasiPeserta');
    Route::get('fasilitas/list-hasil-verifikasi-peserta', 'FacilityController@listPesertaSertifikasi')->name('listPesertaSertifikasi');
    Route::get('fasilitas/list-hasil-absensi-peserta', 'FacilityController@listAbsensiSertifikasi')->name('listAbsensiSertifikasi');
    Route::get('fasilitas/{id}/get-absensi-peserta', 'FacilityController@getAbsensiPeserta')->name('getAbsensiPeserta');
    Route::get('fasilitas/{id}/get-dataAbsensi-peserta', 'FacilityController@getDataAbsensiPeserta')->name('getDataAbsensiPeserta');
    Route::get('fasilitas/{id}/get-profil-usaha', 'FacilityController@getDataProfilUsaha')->name('getProfilUsaha');
    Route::get('fasilitas/{id}/cek-profil-usaha', 'FacilityController@cekProfilUsaha')->name('cekProfilUsaha');
    Route::get('fasilitas/{id}/get-produk-usaha', 'FacilityController@getDataProdukUsaha')->name('getProdukUsaha');
    Route::get('fasilitas/{id}/get-kuota-angkatan', 'FacilityController@getKuotaAngkatan')->name('getKuotaAngkatan');
    Route::get('fasilitas/search-peserta-angkatan', 'FacilityController@searchPesertaSertifikasi')->name('searchPesertaSertifikasi');
    Route::post('fasilitas/store-peserta-angkatan', 'FacilityController@storePesertaAngkatan')->name('storePesertaAngkatan');
    Route::get('fasilitas/{id}/cek-kuota-hki', 'FacilityController@cekKuotaHki')->name('cekKuotaHki');
    Route::get('fasilitas/search-peserta-desain-makanan', 'FacilityController@searchPesertaDesainMakanan')->name('searchPesertaDesainMakanan');
    Route::post('fasilitas/store-peserta-desain-makan', 'FacilityController@storePesertaDesainMakanan')->name('storePesertaDesainMakanan');
    Route::get('fasilitas/show-peserta-desain-makan', 'FacilityController@showPesertaDesainMakanan')->name('show-peserta-desain-makanan');
    Route::delete('fasilitas/delete-peserta-angkatan', 'FacilityController@destroyPesertaAngkatan')->name('destroy-peserta-angkatan');
    Route::get('fasilitas/show-waiting-list', 'FacilityController@showWaitingList')->name('show-wait-list');
    Route::delete('fasilitas/delete-peserta-wait-list', 'FacilityController@destroyPesertaWaitList')->name('destroy-peserta-waiting-list');
    Route::get('fasilitas/search-validate-sertifikasi', 'FacilityController@searchValidateSertifikasi')->name('searchValidateSertifikasi');
    Route::post('fasilitas/store-validasi-peserta', 'FacilityController@storeValidasiPeserta')->name('storeValidasiPeserta');
    Route::post('fasilitas/peserta-mundur', 'FacilityController@pesertaMundur')->name('peserta-mundur');
    Route::get('fasilitas/get-omset-peserta', 'FacilityController@getOmsetPeserta')->name('get-omset-peserta');
    Route::get('fasilitas/get-omset-peserta-sertifikat', 'FacilityController@getOmsetPesertaSertifikat')->name('get-omset-peserta-sertifikat');
    Route::get('fasilitas/get-desainer-ikm', 'FacilityController@getProfileDesainer')->name('get-desainer');
    Route::post('fasilitas/upload-berkas-ulang', 'FacilityController@uploadBerkasUlang')->name('upload-berkas-ulang');

    Route::get('fasilitas/{id}/get-data-sttd', 'FacilityController@getDataSttd')->name('getDataSTTD');
    Route::get('fasilitas/{id}/get-data-lph', 'FacilityController@getDataLph')->name('getDataLPH');
    Route::get('fasilitas/{id}/get-data-sfk', 'FacilityController@getDataSfk')->name('getDataSfk');
    Route::get('fasilitas/{id}/get-data-pkh', 'FacilityController@getDataPkh')->name('getDataPkh');
    Route::get('fasilitas/{id}/get-data-sh', 'FacilityController@getDataSh')->name('getDataSh');


    Route::get('fasilitas/{id}/get-data-cppob', 'FacilityController@getDataCppob')->name('getDataCppob');
    Route::get('fasilitas/{id}/get-data-ujilab', 'FacilityController@getDataUjiLab')->name('getDataUjiLab');
    Route::get('fasilitas/{id}/get-data-PNPB', 'FacilityController@getDataPNPB')->name('getDataPNPB');
    Route::get('fasilitas/{id}/get-data-NIE', 'FacilityController@getDataNie')->name('getDataNie');

    Route::get('fasilitas/{id}/get-permohonan-Haki', 'FacilityController@getPermohonanHaki')->name('getPermohonanHaki');
    Route::get('fasilitas/{id}/get-pembayaran-Haki', 'FacilityController@getPembayaranHaki')->name('getPembayaranHaki');
    Route::get('fasilitas/{id}/get-sertifikat-Haki', 'FacilityController@getSertifikatHaki')->name('getSertifikatHaki');

    Route::post('fasilitas/verifikasi-sertifikasi', 'FacilityController@verifikasiSertifikasi')->name('verifikasiSertifikasi');
    Route::post('fasilitas/reject-sertifikasi', 'FacilityController@rejectSertifikasi')->name('rejectSertifikasi');
    Route::get('fasilitas/{id}/get-produk-usaha-sertifikasi', 'FacilityController@getProdukUsahaSertifikasi')->name('getProdukUsahaSertifikasi');

    Route::post('fasilitas/store-STTD', 'FacilityController@storeSttd')->name('storeSttd');
    Route::post('fasilitas/store-LPH', 'FacilityController@storeLph')->name('storeLph');
    Route::post('fasilitas/store-SFK', 'FacilityController@storeSfk')->name('storeSfk');
    Route::post('fasilitas/store-PKH', 'FacilityController@storePkh')->name('storePkh');
    Route::post('fasilitas/store-SH', 'FacilityController@storeSh')->name('storeSh');
    Route::get('fasilitas/{id}/get-step', 'FacilityController@getStep')->name('getStep');

    Route::post('fasilitas/store-CPPOB', 'FacilityController@storeCppob')->name('storeCppob');
    Route::post('fasilitas/store-uji-lab', 'FacilityController@storeUjiLab')->name('storeUjiLab');
    Route::post('fasilitas/store-PNPB', 'FacilityController@storePNPB')->name('storePNPB');
    Route::post('fasilitas/store-NIE', 'FacilityController@storeNie')->name('storeNie');
    Route::post('fasilitas/store-sertifikatMd', 'FacilityController@storeSertifikatMd')->name('storeSertifikatMd');

    Route::post('fasilitas/store-permohonan-haki', 'FacilityController@storePermohonanHaki')->name('storePermohonanHaki');
    Route::post('fasilitas/store-pembayaran-haki', 'FacilityController@storePembayaranHaki')->name('storePembayaranHaki');
    Route::post('fasilitas/store-sertifikat-haki', 'FacilityController@storeSertifikatHaki')->name('storeSertifikatHaki');

    Route::post('absensi/{id}/store-absensi', 'FacilityController@absensi')->name('active');
    Route::post('absensi/{id}/store-absensi2', 'FacilityController@absensi2')->name('active2');
    Route::post('fasilitas/store-angkatan', 'FacilityController@storeAngkatan')->name('storeAngkatan');

    //IKM KLINIK
    Route::get('fasilitas/show-data-desain-makan', 'FacilityController@allData')->name('all-data');
    Route::post('fasilitas/verifikasi-ikm', 'FacilityController@verifikasiIkm')->name('verifikasi-ikm');
    Route::post('fasilitas/hasil-konsultasi-ikm', 'FacilityController@hasilKonsultasiIkm')->name('hasil-konsultasi-ikm');
    Route::post('fasilitas/store-billing-ikm', 'FacilityController@storeBillingIkm')->name('store-billing-ikm');
    Route::post('fasilitas/upload-sertifikat-hki', 'FacilityController@storeSertifikatHki')->name('upload-sertifikat-hki');
    Route::post('fasilitas/url-ikm', 'FacilityController@StoreUrlIkm')->name('url-ikm');
    Route::post('fasilitas/verifikasi-berkas-ikm', 'FacilityController@verifikasiBerkasIkm')->name('verifikasi-berkas-ikm');
  }
);

Route::group(
  [
    'namespace' => 'Sertifikasi',
    'as' => 'barang.'
  ],
  function () {
    Route::get('barang/index', 'BantuanUsahaController@index')->name('index');
    Route::get('barang/get-jenis-barang', 'BantuanUsahaController@getJenisBarang')->name('getJenisBarang');
    Route::get('barang/get-year', 'BantuanUsahaController@getYear')->name('getYear');
    Route::get('barang/get-nama-penyelenggara', 'BantuanUsahaController@getNamaPenyelenggara')->name('getNamaPenyelenggara');
    Route::get('barang/get-nama-pelatihan', 'BantuanUsahaController@getNamaPelatihan')->name('getNamaPelatihan');
    Route::post('barang/store', 'BantuanUsahaController@store')->name('store');
    Route::get('barang/show/{slug_path}', 'BantuanUsahaController@show')->name('show');
    Route::patch('barang/update/{slug_path}', 'BantuanUsahaController@update')->name('update');
    Route::delete('barang/delete', 'BantuanUsahaController@destroy')->name('destroy');
  }
);

Route::group(
  [
    'namespace' => 'Sertifikasi',
    'as' => 'peserta-bantuan-usaha.'
  ],
  function () {
    Route::get('peserta-bantuan-usaha/search', 'BantuanUsahaController@search')->name('search');
    Route::get('peserta-bantuan-usaha/{slug_path}/show', 'BantuanUsahaController@showBantuanUsaha')->name('showBantuanUsaha');
    Route::get('peserta-bantuan-usaha/{slug_path}/get-peserta', 'BantuanUsahaController@getPesertaPelatihan')->name('getPesertaPelatihan');
    Route::patch('peserta-bantuan-usaha/add-peserta/{slug_path}', 'BantuanUsahaController@addPeserta')->name('add-peserta');
    Route::get('peserta-bantuan-usaha/{slug_path}/detail-peserta', 'BantuanUsahaController@detailPesertaBantuanUsaha')->name('detail-peserta-bantuan-usaha');
  }
);
Route::group(
  [
    'namespace' => 'Sertifikasi',
    'as' => 'monitoring-bantuan-usaha.'
  ],
  function () {
    Route::get('monitoring-bantuan-usaha/{kode_bantuan}/{kode_barang}/peserta', 'MonitoringBantuanUsahaController@peserta')->name('get-peserta');
    Route::get('monitoring-bantuan-usaha/get-pertanyaan', 'MonitoringBantuanUsahaController@getPertanyaan')->name('get-pertanyaan');
    Route::post('monitoring-bantuan-usaha/{slug_path}/proses-monitoring', 'MonitoringBantuanUsahaController@prosesMonitoring')->name('proses-monitoring');
    Route::get('monitoring-bantuan-usaha/search', 'MonitoringBantuanUsahaController@searchMonitoring')->name('search-monitoring');
    Route::get('monitoring-bantuan-usaha/get-pertanyaan-barang', 'MonitoringBantuanUsahaController@getPertanyaanBarang')->name('get-pertanyaan-barang');
    Route::post('monitoring-bantuan-usaha/cek-pengajuan-monitoring', 'MonitoringBantuanUsahaController@checkPengajuanMonitoring')->name('cek-pengajuan-monitoring');
  }
);

