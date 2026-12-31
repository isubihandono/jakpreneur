<?php

//admin.realisasi-card
Route::group([
  // 'namespace' => 'Dashboard',
  // 'as' => 'dashboard.',
  // 'middleware' => ['can:Input Aktifitas Tahapan Sendiri']
], function () {
  //chart dashboard
  Route::get('series/peserta/by-tahun/{tahun}', 'DashboardController@byTahun')->name('dashboard.peserta_by_tahun');
  Route::get('series/peserta/by-tahapan', 'DashboardController@byTahapan')->name('dashboard.peserta_by_tahapan');
  Route::get('series/peserta/by-tahapan-tahun/{tahun}', 'DashboardController@byTahapanTahun')->name('dashboard.peserta_by_tahapan_tahun');
  Route::get('series/peserta/by-tahapan-tahun-v2/{tahun}/v2', 'DashboardController@byTahapanV2')->name('dashboard.peserta_by_tahapan_v2');
  Route::get('series/peserta/by-tahapan-tahun-v3/{tahun}/v3', 'DashboardController@byTahapanV3')->name('dashboard.peserta_by_tahapan_v3');
  Route::get('series/peserta/by-tahapan-realisasi/{tahun}', 'DashboardController@byRealisasi')->name('dashboard.peserta_by_realisasi');
  Route::get('series/peserta/by-tahapan-realisasi-v2/{tahun}', 'DashboardController@byRealisasiV2')->name('dashboard.peserta_by_realisasi_v2');
  Route::get('series/peserta/by-kelompok-sasaran', 'DashboardController@byKelompokSasaran')->name('dashboard.peserta_by_kelompok_sasaran');
  Route::get('series/peserta/by-kelompok-sasaran-tahun/{tahun}', 'DashboardController@byKelompokSasaranTahun')->name('dashboard.peserta_by_kelompok_sasaran_tahun');
  Route::get('series/peserta/by-skpd/{limit?}', 'DashboardController@bySkpd')->name('dashboard.peserta_by_skpd');
  Route::get('series/peserta/by-skpd-tahun/{limit?}/{tahun}', 'DashboardController@bySkpdTahun')->name('dashboard.peserta_by_skpd_tahun');
  Route::get('series/peserta/by-ukpd/{skpd}', 'DashboardController@byUkpd')->name('dashboard.peserta_by_ukpd');
  Route::get('series/peserta/by-gender', 'DashboardController@byGender')->name('dashboard.peserta_by_gender');
  Route::get('series/peserta/by-gender-tahun/{tahun}', 'DashboardController@byGenderTahun')->name('dashboard.peserta_by_gender_tahun');
  Route::get('pivot/peserta/by-skpd', 'DashboardController@pivotSkpd')->name('dashboard.peserta_pivot_skpd');
  Route::get('pivot/peserta/by-skpd-tahun/{tahun}', 'DashboardController@pivotSkpdTahun')->name('dashboard.peserta_pivot_skpd_tahun');
  Route::get('pivot/peserta/by-ukpd/{skpd}', 'DashboardController@pivotUkpd')->name('dashboard.peserta_pivot_ukpd');
  Route::get('pivot/peserta/by-ukpd-tahun/{skpd}/{tahun}', 'DashboardController@pivotUkpdTahun')->name('dashboard.peserta_pivot_ukpd_tahun');
  Route::get('pivot/peserta/by-wilayah/{jenis?}', 'DashboardController@pivotWilayah')->name('dashboard.peserta_pivot_wilayah');
  Route::get('pivot/peserta/by-wilayah-tahun/{jenis?}/{tahun}', 'DashboardController@pivotWilayahTahun')->name('dashboard.peserta_pivot_wilayah_tahun');
  Route::get('data/kelompok-sasaran', 'DashboardController@kelompokSasaran')->name('dashboard.data_kelompok_sasaran');
  Route::get('data/tahapan/{kelompok_sasaran}', 'DashboardController@tahapanKelompokSasaran')->name('dashboard.tahapan_kelompok_sasaran');
  Route::get('data/target-peserta/{tahun}', 'DashboardController@targetPesertaBySkpdTahun')->name('dashboard.target_peserta_by_skpd_tahun');
  Route::get('series/peserta/by-tahun/{tahun}', 'DashboardController@byTahun')->name('dashboard.peserta_by_tahun');
  // Route::get('series/indikator-keberhasilan/{tahun}/{jenis}', 'DashboardController@byIndikatorKeberhasilan')->name('dashboard.indikator_keberhasilan');

  Route::get('series/indikator-keberhasilan-omset', 'DashboardController@byIndikatorKeberhasilanOmset')->name('dashboard.indikator_keberhasilan_omset');
  Route::get('series/indikator-keberhasilan-aset', 'DashboardController@byIndikatorKeberhasilanAset')->name('dashboard.indikator_keberhasilan_aset');
  Route::get('series/indikator-keberhasilan-tenaga_kerja', 'DashboardController@byIndikatorKeberhasilanTenagaKerja')->name('dashboard.indikator_keberhasilan_tenaga_kerja');
  Route::get('series/', 'DashboardController@byIndikatorKeberhasilanPersentase')->name('dashboard.indikator_keberhasilan_persentase');

  Route::get('pivot/indikator-keberhasilan-skpd', 'DashboardController@pivotIndikatorKeberhasilanSkpd')->name('dashboard.pivot_indikator_keberhasilan_skpd');
  Route::get('pivot/indikator-keberhasilan-ukpd/{skpd}/{tahun}', 'DashboardController@pivotIndikatorKeberhasilanUkpd')->name('dashboard.pivot_indikator_keberhasilan_ukpd');
  Route::get('series/indikator-keberhasilan/{tahun}', 'DashboardController@byIndikatorKeberhasilanAll')->name('dashboard.indikator_keberhasilan_all');
  Route::get('pivot/indikator-keberhasilan/omset-per-bulan', 'DashboardIndikatorController@tableIndikatorOmsetPerBulan')->name('dashboard.pivot.indikator-peserta-omset-perbulan');
  Route::get('pivot/indikator-keberhasilan/nilai-omset-per-bulan', 'DashboardIndikatorController@tableIndikatorNilaiOmsetPerBulan')->name('dashboard.pivot.indikator-nilai-omset-perbulan');
  Route::get('pivot/indikator-keberhasilan/aset-per-bulan', 'DashboardIndikatorController@tableIndikatorAsetPerBulan')->name('dashboard.pivot.indikator-aset-perbulan');
  Route::get('pivot/indikator-keberhasilan/nilai-aset-per-bulan', 'DashboardIndikatorController@tableIndikatorNilaiAsetPerBulan')->name('dashboard.pivot.indikator-nilai-aset-perbulan');
  Route::get('pivot/indikator-keberhasilan/tk-per-bulan', 'DashboardIndikatorController@tableIndikatorTKPerBulan')->name('dashboard.pivot.indikator-tk-perbulan');
  Route::get('pivot/indikator-keberhasilan/nilai-tk-per-bulan', 'DashboardIndikatorController@tableIndikatorNilaiTKPerBulan')->name('dashboard.pivot.indikator-nilai-tk-perbulan');
  Route::get('indikator/export', 'DashboardIndikatorController@exportIndikator')->name('dashboard.export.indikator');
  Route::get('indikator/export-cust', 'DashboardIndikatorController@exportIndikatorCustom')->name('dashboard.export.cust');

  // Dashboard E-Order
  Route::get('pivot/indikator-keberhasilan/omset-eorder-per-bulan', 'DashboardIndikatorController@tableIndikatorOmsetEorderPerBulan')->name('dashboard.pivot.indikator-peserta-omset-eorder-perbulan');
  Route::get('pivot/indikator-keberhasilan/nilai-omset-eorder-per-bulan', 'DashboardIndikatorController@tableIndikatorNilaiOmsetEorderPerBulan')->name('dashboard.pivot.indikator-nilai-omset-eorder-perbulan');
  Route::get('series/indikator-keberhasilan-omset-eorder', 'DashboardController@byIndikatorKeberhasilanOmsetEorder')->name('dashboard.indikator_keberhasilan_omset_eorder');
  Route::get('indikator/export-eorder', 'DashboardIndikatorController@exportIndikatorEorder')->name('dashboard.export.indikator.eorder');

  Route::get('series/rekrutmen-tahapan/{tahun}', 'DashboardController@rekrutmenTahapan')->name('dashboard.rekrutmen_tahapan');
  Route::get('series/rekrutmen-skpd/{tahun}', 'DashboardController@rekrutmenSkpd')->name('dashboard.rekrutmen_skpd');
  Route::get('pivot/rekrutmen/by-skpd-tahun/{tahun}', 'DashboardController@pivotRekrutmenSkpd')->name('dashboard.rekrutmen_pivot_skpd');
  Route::get('pivot/rekrutmen/by-ukpd-tahun/{skpd}/{tahun}', 'DashboardController@pivotRekrutmenUkpd')->name('dashboard.rekrutmen_pivot_ukpd');
  Route::get('export-skpd-pembina/e-order', 'DashboardController@exportDataSkpdPembinaEorder')->name('dashboard.exportDataSkpdPembinaEorder');
  // Download Omset & Transaksi E-Order
  Route::get('export-skpd-pembina-bymonth/e-order/{tahun}', 'DashboardIndikatorController@exportIndikatorNilaiOmsetEorderPerBulan')->name('dashboard.exportOmsetby-skpd-tahun');
  Route::get('export-skpd-pembina-bytrans/e-order/{tahun}', 'DashboardIndikatorController@exportIndikatorTransaksiEorderPerBulan')->name('dashboard.exportTransaksiby-skpd-tahun');

  // pivot realisasi
  Route::get('pivot/peserta/by-skpd-realisasi/{tahun}', 'DashboardController@pivotSkpdRealisasi')->name('dashboard.peserta_pivot_skpd_realisasi');
  Route::get('pivot/peserta/by-ukpd-realisasi/{skpd}/{tahun}', 'DashboardController@pivotUkpdRealisasi')->name('dashboard.peserta_pivot_ukpd_realisasi');
  Route::get('pivot/peserta/by-wilayah-realisasi/{jenis?}/{tahun}', 'DashboardController@pivotWilayahRealisasi')->name('dashboard.peserta_pivot_wilayah_realisasi');

  // profil usaha
  Route::get('series/peserta/by-profil-usaha/{filter}', 'DashboardController@byProfilUsaha')->name('dashboard.by_profUsaha');
  Route::get('series/peserta/by-wilayah/{filter}', 'DashboardController@profil_usaha_wilayah')->name('dashboard.profil_usaha_wilayah');
  Route::get('series/peserta/by-profil-jenis-usaha/{filter}', 'DashboardController@profil_jenis_usaha')->name('dashboard.profil_jenis_usaha');
  Route::get('series/peserta/kategori-pemasaran-usaha/{filter}', 'DashboardController@goDigital')->name('dashboard.go_digital');

  Route::get('series/peserta/kategori-pemasaran-usaha-eorder/{filter}', 'DashboardController@goDigitalEorder')->name('dashboard.go_digital_eorder');

  Route::get('series/peserta/export-perorangan/{filter}', 'DashboardController@export_perorangan')->name('dashboard.export_perorangan');

  Route::get('series/peserta/export-perplatform/{filter}', 'DashboardController@export_perplatform')->name('dashboard.export_perplatform');
  Route::get('export/peserta/by-jenis-usaha/{filter}', 'DashboardController@exportPesertaByJenisUsaha')->name('dashboard.by-jenis-usaha');

  Route::get('series/peserta/input-profil-usaha/{filter}', 'DashboardController@pesertaInputProfilUsaha')->name('dashboard.input_profil_usaha');
  Route::get('series/peserta/belum-punya-usaha/{filter}', 'DashboardController@pesertaBelumPunyaUsaha')->name('dashboard.belum_punya_usaha');
  Route::get('series/peserta/belum-input-usaha/{filter}', 'DashboardController@pesertaBelumInputProfilUsaha')->name('dashboard.belum_input_usaha');
  // Route::get('series/peserta/list-peserta-profil-usaha/list', 'DashboardController@daftarPesertaProfilUsaha')->name('dashboard.list_peserta_profil_usaha');



  // Export Eorder START
  Route::get('series/peserta/export-eorder', 'DashboardController@export_eorder')->name('dashboard.export_eorder');
  // Export Eorder END

  // pivot profil usaha
  Route::get('pivot/peserta/by-pivot-profil-usaha/{filter}', 'DashboardController@pivotProfilUsaha')->name('dashboard.peserta_pivot_profil_usaha');
  // Route::get('pivot/peserta/by-profil-usaha/{tahun}', 'DashboardController@pivotSkpdTahun')->name('dashboard.peserta_pivot_skpd_tahun');

  // statistik @dashboard peserta
  Route::get('peserta/statistik-omset', 'DashboardController@statistikOmset')->name('dashboard.statistik_omset');
  Route::get('peserta/statistik-qris', 'DashboardController@statistikQris')->name('dashboard.statistik_qris');
  Route::get('peserta/statistik-eorder', 'DashboardController@statistikOmsetEorder')->name('dashboard.statistik_omset_eorder');
  Route::get('peserta/statistik-aset', 'DashboardController@statistikAset')->name('dashboard.statistik_aset');
  Route::get('peserta/statistik-tenaga-kerja', 'DashboardController@statistikTenagaKerja')->name('dashboard.statistik_tenaga_kerja');


  // =======================Dashboard V2=============================
  Route::get('series/peserta/statistik', 'DashboardJakpreneurController@statistikPeserta')->name('dashboard.peserta_statistik');
  Route::get('series/peserta/klasifikasi', 'DashboardJakpreneurController@klasifikasiPeserta')->name('dashboard.peserta_klasifikasi');
  Route::get('series/peserta/realisasi', 'DashboardJakpreneurController@realisasiPeserta')->name('dashboard.peserta_realisasi');
  Route::get('series/peserta/pendidikan', 'DashboardJakpreneurController@pendidikanPeserta')->name('dashboard.peserta_by_pendidikan');
  Route::get('series/peserta/gender', 'DashboardJakpreneurController@genderPeserta')->name('dashboard.peserta_by_genderv2');
  Route::get('series/peserta/gender-export', 'DashboardJakpreneurController@exportGenderPeserta')->name('dashboard.export-peserta_by_genderv2');
  Route::get('series/peserta/skpd', 'DashboardJakpreneurController@seriesSkpdPeserta')->name('dashboard.peserta_skpd');
  Route::get('series/peserta/ukpd', 'DashboardJakpreneurController@seriesUkpdPeserta')->name('dashboard.peserta_ukpd');
  Route::get('series/peserta/{jenis}/address', 'DashboardJakpreneurController@seriesAddressPeserta')->name('dashboard.peserta_address');
  Route::get('series/peserta/klasifikasi-umur', 'DashboardJakpreneurController@klasifikasiUmur')->name('dashboard.klasifikasi_umur');

  // detail dashboard
  Route::get('details/peserta/realisasi', 'DashboardJakpreneurController@detailRealisasi')->name('dashboard.details_realisasi');
  Route::get('details/peserta/pendamping', 'DashboardJakpreneurController@havePendamping')->name('dashboard.have_pendamping');
  Route::get('details/peserta/realisasi-tiap-bulan', 'DashboardJakpreneurController@detailRealisasiTiapBulan')->name('dashboard.realisasi_tiap_bulan');
  Route::get('details/peserta/apbd', 'DashboardJakpreneurController@pesertaAPBD')->name('dashboard.pelatihan_apbd');
  Route::get('details/peserta/kolaborasi', 'DashboardJakpreneurController@pesertaKolaborasi')->name('dashboard.pelatihan_kolaborasi');
  Route::get('details/peserta/wuib', 'DashboardJakpreneurController@pesertaWuib')->name('dashboard.pelatihan_wuib');
  Route::get('details/peserta/pelatihan', 'DashboardJakpreneurController@pelatihanDilaksanakan')->name('dashboard.pelatihan_dilaksanakan');
  Route::get('details/peserta/pelatihan-apbd-tiap-bulan', 'DashboardJakpreneurController@pelatihanTiapBulanAPBD')->name('dashboard.pelatihan_apbd_tiap_bulan');
  Route::get('details/peserta/peserta-pelatihan-apbd-tiap-bulan', 'DashboardJakpreneurController@pesertaPelatihanTiapBulanAPBD')->name('dashboard.peserta_pelatihan_apbd_tiap_bulan');
  Route::get('details/peserta/pelatihan-kolaborasi-tiap-bulan', 'DashboardJakpreneurController@pelatihanTiapBulanKolaborasi')->name('dashboard.pelatihan_kolaborasi_tiap_bulan');
  Route::get('details/peserta/peserta-pelatihan-kolaborasi-tiap-bulan', 'DashboardJakpreneurController@pesertaPelatihanTiapBulanKolaborasi')->name('dashboard.peserta_pelatihan_kolaborasi_tiap_bulan');
  Route::get('details/peserta/pelatihan-wuib-tiap-bulan', 'DashboardJakpreneurController@pelatihanTiapBulanWUIB')->name('dashboard.pelatihan_wuib_tiap_bulan');
  Route::get('details/peserta/peserta-pelatihan-wuib-tiap-bulan', 'DashboardJakpreneurController@pesertaPelatihanTiapBulanWUIB')->name('dashboard.peserta_pelatihan_wuib_tiap_bulan');
  Route::get('details/peserta/pendampingan', 'DashboardJakpreneurController@pendampinganDetails')->name('dashboard.pendampingan_details');
  Route::get('details/peserta/pendampingan-tiap-bulan', 'DashboardJakpreneurController@pendampinganTiapBulan')->name('dashboard.pendampingan_tiap_bulan');
  Route::get('details/peserta/perijinan', 'DashboardJakpreneurController@perijinanDetails')->name('dashboard.perijinan_details');
  Route::get('details/peserta/perijinan-tiap-bulan', 'DashboardJakpreneurController@perijinanTiapBulan')->name('dashboard.perijinan_tiap_bulan');
  Route::get('details/peserta/jenis-perijinan', 'DashboardJakpreneurController@jenisPerijinan')->name('dashboard.jenis_perijinan');
  Route::get('details/peserta/pemasaran', 'DashboardJakpreneurController@pemasaranDetails')->name('dashboard.pemasaran_details');
  Route::get('details/peserta/event-pemasaran', 'DashboardJakpreneurController@eventPemasaran')->name('dashboard.event_pemasaran');
  Route::get('details/peserta/pemasaran-tiap-bulan', 'DashboardJakpreneurController@pemasaranTiapBulan')->name('dashboard.pemasaran_tiap_bulan');
  Route::get('details/peserta/get-jenis-perijinan', 'DashboardJakpreneurController@getJenisPerijinan')->name('dashboard.get_jenis_perijinan');
  Route::get('details/peserta/pemasaran-has-no-details', 'DashboardJakpreneurController@pemasaranHasNoDetails')->name('dashboard.pemasaran_has_no_details');
  Route::get('details/peserta/pemasaran-tiap-bulan-has-no-details', 'DashboardJakpreneurController@pemasaranTiapBulanHasNoDetails')->name('dashboard.pemasaran_tiap_bulan_has_no_details');
  Route::get('details/peserta/perijinan-has-no-details', 'DashboardJakpreneurController@pesertaPerizinanHasNoDetails')->name('dashboard.peserta_perizinan_has_no_details');
  Route::get('details/peserta/perijinan-tiap-bulan-has-no-details', 'DashboardJakpreneurController@pesertaPerizinanTiapBulanHasNoDetails')->name('dashboard.peserta_perizinan_tiap_bulan_has_no_details');
  Route::get('details/peserta/pendampingan-has-no-details', 'DashboardJakpreneurController@pesertaPendampinganHasNoDetails')->name('dashboard.peserta_pendampingan_has_no_details');
  Route::get('details/peserta/pendampingan-tiap-bulan-has-no-details', 'DashboardJakpreneurController@pesertaPendampinganTiapBulanHasNoDetails')->name('dashboard.peserta_pendampingan_tiap_bulan_has_no_details');
  Route::get('details/peserta/pelatihan-has-no-detail', 'DashboardJakpreneurController@pelatihanHasNoDetails')->name('dashboard.pelatihan_has_no_details');
  Route::get('details/peserta/pelatihan-tiap-bulan-has-no-details', 'DashboardJakpreneurController@pelatihanTiapBulanHasNoDetails')->name('dashboard.pelatihan_tiap_bulan_has_no_details');

  // Pemasaran EOrder Tiap Tahun
  Route::get('details/peserta/pemasaran-eorder-tiap-tahun', 'DashboardJakpreneurController@pemasaranEorderTiapTahun')->name('dashboard.pemasaran_eorder_tiap_tahun');

  Route::get('details/peserta/pelaporan-keuangan', 'DashboardJakpreneurController@pelaporanKeuanganDetails')->name('dashboard.pelaporan_keuangan_details');
  Route::get('details/peserta/pelaporan-keuangan-tiap-bulan', 'DashboardJakpreneurController@pelaporanKeuanganTiapBulan')->name('dashboard.pelaporan_keuangan_tiap_bulan');
  Route::get('details/peserta/pemodalan', 'DashboardJakpreneurController@pemodalanDetails')->name('dashboard.pemodalan_details');
  Route::get('details/peserta/pemodalan-tiap-bulan', 'DashboardJakpreneurController@pemodalanTiapBulan')->name('dashboard.pemodalan_tiap_bulan');
  Route::get('details/peserta/statistik-omset', 'DashboardController@statisticEorder')->name('dashboard.statistic_eorder');
  Route::get('details/peserta/peserta-tidak-ada-detail', 'DashboardJakpreneurController@pesertaTidakAdaDetail')->name('dashboard.peserta_tidak_ada_detail');
  Route::get('details/peserta/peserta-has-no-detail', 'DashboardJakpreneurController@pesertaHasNotDetails')->name('dashboard.pesertaHasNotDetails');
  Route::get('details/peserta/pelaporan-keuangan-has-no-details', 'DashboardJakpreneurController@pelaporanKeuanganHasNoDetails')->name('dashboard.pemodalan_has_no_details');
  Route::get('details/peserta/pelaporan-keuangan-tiap-bulan-has-no-details', 'DashboardJakpreneurController@PelaporanKeuanganTiapBulanHasNoDetails')->name('dashboard.pelaporan_keuangan_tiap_bulan_has_no_details');



  // EXPORT TIAP FASILITAS
  Route::get('export/peserta/statistik', 'DashboardJakpreneurController@exportPesertaStatistik')->name('dashboard.export_peserta_statistik');
  Route::get('export/peserta-prapkt/statistik', 'DashboardJakpreneurController@exportPesertaPraPktStatistik')->name('dashboard.export_peserta_prapkt_statistik');
  Route::get('export/peserta-selisih/statistik', 'DashboardJakpreneurController@exportPesertaSelisihStatistik')->name('dashboard.export_peserta_selisih');
  Route::get('export/peserta/klasifikasi', 'DashboardJakpreneurController@exportPesertaKlasifikasi')->name('dashboard.export_peserta_klasifikasi');
  // pendaftaran
  Route::get('export/peserta/{params}/pendaftaran', 'DashboardJakpreneurController@exportPesertaPendaftaran')->name('dashboard.export_peserta_pendaftaran');
  Route::get('export/peserta/{params}/belum-set', 'DashboardJakpreneurController@exportPesertaBelumSet')->name('dashboard.export_peserta_belum_set');

  // Export Capaian Realisasi START
  Route::get('export/peserta/{params}/pendaftaranCapreal', 'DashboardJakpreneurController@exportCaprealPesertaPendaftaran')->name('dashboard.export_capreal_peserta_pendaftaran');
  Route::get('export/peserta/{params}/pelatihan', 'DashboardJakpreneurController@exportCaprealPesertaPelatihan')->name('dashboard.export_capreal_peserta_pelatihan');
  Route::get('export/peserta/pendampingan/{params}', 'DashboardJakpreneurController@exportCaprealPesertaPendampingan')->name('dashboard.export_capreal_peserta_pendampingan');
  Route::get('export/peserta/{params}/perijinan-export', 'DashboardJakpreneurController@exportCaprealPesertaPerijinan')->name('dashboard.export_capreal_peserta_perijinan_export');
  Route::get('export/peserta/{params}/peserta-pemasaran', 'DashboardJakpreneurController@exportCaprealPesertaPemasaran')->name('dashboard.export_capreal_peserta_pemasaran');
  Route::get('export/peserta/{params}/pelaporankeuangan', 'DashboardJakpreneurController@exportCaprealPesertaPelaporanKeuangan')->name('dashboard.export_capreal_peserta_pelaporan_keuangan');
  Route::get('export/peserta/{params}/caprealpemodalan', 'DashboardJakpreneurController@exportCaprealPesertaPemodalan')->name('dashboard.export_capreal_peserta_pemodalan');
  Route::get('export/peserta/peserta-pelaporan-keuangan-has-no-details', 'DashboardJakpreneurController@exportPelaporanKeuanganHasNoDetail')->name('dashboard.export_peserta_pelaporan_has_no_detail');
  Route::get('export/peserta/peserta-perizinan-has-no-details', 'DashboardJakpreneurController@ExportPesertaPerizinanHasNoDetails')->name('dashboard.export_peserta_perizinan_has_no_detail');
  Route::get('export/peserta/peserta-pendampingan-has-no-details', 'DashboardJakpreneurController@ExportPesertaPendampinganHasNoDetails')->name('dashboard.export_peserta_pendampingan_has_no_detail');
  Route::get('export/peserta/peserta-pelatihan-has-no-details', 'DashboardJakpreneurController@exportPesertaPelatihanHasNoDetail')->name('dashboard.export_peserta_pelatihan_has_no_detail');
  // Export Capaian Realisasi END
  // pelatihan
  Route::get('export/peserta/{params}/pelatihan-apbd', 'DashboardJakpreneurController@exportPesertaPelatihanAPBD')->name('dashboard.export_peserta_pelatihan_apbd');
  Route::get('export/peserta/{params}/pelatihan-kolaborasi', 'DashboardJakpreneurController@exportPesertaPelatihanKolaborasi')->name('dashboard.export_peserta_pelatihan_kolaborasi');
  Route::get('export/peserta/{params}/pelatihan-wuib', 'DashboardJakpreneurController@exportPesertaPelatihanWuib')->name('dashboard.export_peserta_pelatihan_wuib');
  Route::get('export/peserta/{params}/pelatihan-dilaksanakan', 'DashboardJakpreneurController@exportPesertaPelatihanDilaksanakan')->name('dashboard.export_peserta_pelatihan_dilaksanakan');
  // pendampingan
  Route::get('export/peserta/{params}/pendampingan', 'DashboardJakpreneurController@exportPesertaPendampingan')->name('dashboard.export_peserta_pendampingan');
  // perijinan
  Route::get('export/peserta/{params}/perijinan', 'DashboardJakpreneurController@exportPesertaPerijinan')->name('dashboard.export_peserta_perijinan');
  // By Jenis Perizinan
  Route::get('export/peserta/{params}/byJenisPerizinan', 'DashboardJakpreneurController@exportByJenisPerizinan')->name('dashboard.export_by_jenis_perizinan');

  // pemasaran
  Route::get('export/peserta/{params}/pemasaran', 'DashboardJakpreneurController@exportPesertaPemasaran')->name('dashboard.export_peserta_pemasaran');
  Route::get('export/peserta/{params}/event-dilaksanakan', 'DashboardJakpreneurController@exportEventDilaksanakan')->name('dashboard.export_event_dilaksanakan');
  // pelaporan-keuangan
  Route::get('export/peserta/{params}/pelaporan-keuangan', 'DashboardJakpreneurController@exportPesertaPelaporanKeuangan')->name('dashboard.export_peserta_pelaporan_keuangan');
  // pemodalan
  Route::get('export/peserta/{params}/pemodalan', 'DashboardJakpreneurController@exportPesertaPemodalan')->name('dashboard.export_peserta_pemodalan');
  Route::get('export/peserta/peserta-tidak-punya-detail', 'DashboardJakpreneurController@exportPesertaTidakPunyaDetail')->name('dashboard.export_peserta_tidak_punya_detail');
  Route::get('export/peserta/pemasaran-tidak-punya-detail', 'DashboardJakpreneurController@exportPemasaranHasNoDetails')->name('dashboard.export_peserta_pemasaran_has_no_details');


  // =======================Dashboard Identifikasi=============================
  Route::get('identifikasi/peserta/sudah-identifikasi', 'DashboardIdentifikasiController@statistikSudahIdentifikasi')->name('dashboard-identifikasi.sudah');
  Route::get('identifikasi/peserta/belum-identifikasi', 'DashboardIdentifikasiController@statistikBelumIdentifikasi')->name('dashboard-identifikasi.belum');
  Route::get('identifikasi/peserta/by-pendidikan', 'DashboardIdentifikasiController@pendidikanIdentifikasi')->name('dashboard-identifikasi.identifikasi_by_pendidikan');
  Route::get('identifikasi/peserta/by-tahun-bergabung', 'DashboardIdentifikasiController@tahunBergabungIdentifikasi')->name('dashboard-identifikasi.identifikasi_by_tahun');
  Route::get('identifikasi/peserta/by-jenis-usaha', 'DashboardIdentifikasiController@jenisUsaha')->name('dashboard-identifikasi.identifikasi_jenis_usaha');
  Route::get('identifikasi/peserta/by-have-usaha', 'DashboardIdentifikasiController@haveUsaha')->name('dashboard-identifikasi.identifikasi_have_usaha');
  Route::get('identifikasi/peserta/omset', 'DashboardIdentifikasiController@omset')->name('dashboard-identifikasi.identifikasi_omset');
  Route::get('identifikasi/peserta/aset', 'DashboardIdentifikasiController@aset')->name('dashboard-identifikasi.identifikasi_aset');
  Route::get('identifikasi/peserta/tenaga-kerja', 'DashboardIdentifikasiController@tenaga_kerja')->name('dashboard-identifikasi.identifikasi_tenaga_kerja');
  Route::get('identifikasi/peserta/pivot-skpd', 'DashboardIdentifikasiController@pivotSkpd')->name('dashboard-identifikasi.identifikasi_pivot_skpd');
  Route::get('identifikasi/peserta/pivot-ukpd', 'DashboardIdentifikasiController@pivotUkpd')->name('dashboard-identifikasi.identifikasi_pivot_ukpd');
  Route::get('identifikasi/peserta/{jenis}/address', 'DashboardIdentifikasiController@addressPeserta')->name('dashboard-identifikasi.identifikasi_peserta_address');
  Route::get('identifikasi/peserta/pangsa-pasar/jenis-kelamin', 'DashboardIdentifikasiController@psJenisKelamin')->name('dashboard-identifikasi.identifikasi_psjk');
  Route::get('identifikasi/peserta/pangsa-pasar/usia', 'DashboardIdentifikasiController@psUsia')->name('dashboard-identifikasi.identifikasi_psusia');
  Route::get('identifikasi/peserta/pangsa-pasar/ekomoni', 'DashboardIdentifikasiController@psEkomoni')->name('dashboard-identifikasi.identifikasi_psekomoni');
  Route::get('identifikasi/peserta/pangsa-pasar/pelaporan-keuangan', 'DashboardIdentifikasiController@psPelaporanKeuangan')->name('dashboard-identifikasi.identifikasi_pspelaporan_keuangan');
  Route::get('identifikasi/peserta/pangsa-pasar/e-order', 'DashboardIdentifikasiController@psEorder')->name('dashboard-identifikasi.identifikasi_pseorder');
  Route::get('identifikasi/peserta/pangsa-pasar/kios-bumnd', 'DashboardIdentifikasiController@psKiosBumd')->name('dashboard-identifikasi.identifikasi_pskios_bumd');
  Route::get('identifikasi/peserta/pangsa-pasar/sarana-prasarana', 'DashboardIdentifikasiController@psSaranaPrasarana')->name('dashboard-identifikasi.identifikasi_ps_sarana');
  Route::get('identifikasi/peserta/pangsa-pasar/pemodalan', 'DashboardIdentifikasiController@psPemodalan')->name('dashboard-identifikasi.identifikasi_ps_pemodalan');
  Route::get('identifikasi/peserta/pangsa-pasar/peralatan-usaha', 'DashboardIdentifikasiController@psPeralatanUsaha')->name('dashboard-identifikasi.identifikasi_peralatan_usaha');
  // ========================================== EXPORT ====================================================
  Route::get('identifikasi/peserta/export/export-pendidikan', 'DashboardIdentifikasiController@exportPendidikan')->name('dashboard-identifikasi.export-pendidikan');
  Route::get('identifikasi/peserta/export/export-tahun-bergabung', 'DashboardIdentifikasiController@exportTahunBergabung')->name('dashboard-identifikasi.export-tahun-bergabung');
  Route::get('identifikasi/peserta/export/export-jenis-usaha', 'DashboardIdentifikasiController@exportJenisUsaha')->name('dashboard-identifikasi.export-jenis-usaha');
  Route::get('identifikasi/peserta/export/export-status-usaha', 'DashboardIdentifikasiController@exportStatusUsaha')->name('dashboard-identifikasi.export-status-usaha');
  Route::get('identifikasi/peserta/pangsa-pasar/export/jk', 'DashboardIdentifikasiController@exportPsJk')->name('dashboard-identifikasi.export-ps-jk');
  Route::get('identifikasi/peserta/pangsa-pasar/export/usia', 'DashboardIdentifikasiController@exportPsusia')->name('dashboard-identifikasi.export-ps-usia');


  //Dashboard Verifikasi
  Route::get('series/peserta-verifikasi/statistik', 'DashboardVerifikasiController@statistikPeserta')->name('dashboard.statistik_verifikasi');
  Route::get('series/peserta-verifikasi/statistik/total-peserta', 'DashboardVerifikasiController@statistikTotalPeserta')->name('dashboard.statistik_total_peserta');
  Route::get('series/peserta-verifikasi/verifikasi', 'DashboardVerifikasiController@seriesPesertaVerifikasi')->name('dashboard.peserta_verifikasi');
  Route::get('series/peserta-verifikasi/ponsel', 'DashboardVerifikasiController@duplicatePhone')->name('dashboard.duplicate_phone');
  Route::get('series/peserta-verifikasi/email', 'DashboardVerifikasiController@duplicateEmail')->name('dashboard.duplicate_email');
  Route::get('series/peserta-verifikasi/export', 'DashboardVerifikasiController@exportPesertaVerify')->name('dashboard.export_peserta_verify');
  Route::get('series/peserta-verifikasi/export/profil-usaha', 'DashboardVerifikasiController@exportPesertaProfilUsaha')->name('dashboard.export_peserta_profil_usaha');
  Route::get('peserta-verifikasi/{params}/detail', 'DashboardVerifikasiController@detailDuplicate')->name('dashboard.detail_duplicate');

  // Dashboard Katalog
  Route::get('dashboard-katalog/statistik', 'DashboardJakpreneurController@statistikKatalog')->name('dashboard.statistik_katalog');

  // Dashboard CloseLoop

  Route::get('pivot/closeloop/transaksi-per-bulan', 'DashboardCloseLoopController@tableCloseLoopTrxPerBulan')->name('dashboard.pivot.closeloop-transaksi-perbulan');
  Route::get('pivot/closeloop/nilai-transaksi-per-bulan', 'DashboardCloseLoopController@tableCloseLoopTrxNilaiPerbulan')->name('dashboard.pivot.closeloop-nilai-trx-perbulan');
  Route::get('series/closeloop/closeloop-transaksi', 'DashboardController@byCloseLoopTrx')->name('dashboard.closeloop_transaksi');
  Route::get('trx-skpd-dashboard/nilai-trx_skpd/{monthYear}', 'DashboardCloseLoopController@nilaiTrxSkpd')->name('dashboard.nilaiTrxSkpd');
  Route::get('trx-skpd-dashboard/total-trx_skpd/{monthYear}', 'DashboardCloseLoopController@trxSkpd')->name('dashboard.trxSkpd');
  Route::get('trx-skpd-dashboard/top-trx_gerai/{monthYear}', 'DashboardCloseLoopController@getGeraiTrxTop')->name('dashboard.getGeraiTrxTop');
  Route::get('trx-skpd-dashboard/top-trx_prdct/{monthYear}', 'DashboardCloseLoopController@trxTopProduct')->name('dashboard.trxTopProduct');
  Route::get('closeloop/export', 'DashboardCloseLoopController@exportCloseloop')->name('dashboard.export.closeloop');
  Route::get('export/closeloop/top-sales-product', 'DashboardCloseLoopController@exportDataByTopProduk')->name('dashboard.top-sales-product');
  Route::get('closeloop/statistic-closeloop', 'DashboardCloseLoopController@statisticCloseloop')->name('dashboard.statistic_closeloop');

  // Dashboard Rekomendasi Peserta
  Route::get('dashboard-rekomendasi-peserta/statistik', 'DashboardJakpreneurController@statistikRekomendasiPeserta')->name('dashboard.statistik-rekomendasi-peserta');

  // Dashboard Reaktivasi
  Route::get('dashboard-reaktivasi/statistik', 'DashboardJakpreneurController@statistikReaktivasi')->name('dashboard.statistik-reaktivasi');
  Route::get('dashboard-reaktivasi/list-data', 'DashboardJakpreneurController@listReaktivasi')->name('dashboard.list-reaktivasi');
  Route::get('dashboard-reaktivasi/export-data', 'DashboardJakpreneurController@exportListReaktivasi')->name('dashboard.export-reaktivasi');

  // Dashboard Pemodalan BANK DKI
  Route::get('series/peserta-pemodalan/statistik/total-peminjam', 'DashboardPemodalanController@statistikTotalPeminjam')->name('dashboard.statistik_total_peminjam');
  Route::get('series/peserta-pemodalan/statistik/total-pengajuan', 'DashboardPemodalanController@statistikTotalPengajuan')->name('dashboard.statistik_total_pengajuan');
  Route::get('series/peserta-pemodalan/statistik/nominal-pengajuan', 'DashboardPemodalanController@seriesNominalPengajuan')->name('dashboard.nominal_pengajuan');
  Route::get('series/peserta-pemodalan/statistik/jangka-waktu', 'DashboardPemodalanController@seriesJangkaWaktu')->name('dashboard.jangka_waktu');
  Route::get('series/peserta-pemodalan/statistik/status-pengajuan', 'DashboardPemodalanController@status_pengajuan')->name('dashboard.status_pengajuan');
  Route::get('series/peserta-pemodalan/statistik/skpd', 'DashboardPemodalanController@seriesSkpd')->name('dashboard.pemodalan_skpd');

  // Dashboard Qris
  Route::get('series/peserta-qris/statistik/total-qris', 'DashboardQrisController@statistikTotalQris')->name('dashboard.statistik_total_qris');
  Route::get('series/peserta-qris/statistik/export-total-qris', 'DashboardQrisController@exportTotalQris')->name('dashboard.export_total_qris');
  Route::get('series/peserta-qris/statistik/total-peserta-qris', 'DashboardQrisController@statistikTotalPesertaQris')->name('dashboard.statistik_total_peserta_qris');
  Route::get('series/peserta-qris/statistik/total-transaksi-qris', 'DashboardQrisController@statistikTotalTransaksiQris')->name('dashboard.statistik_total_transaksi_qris');
  Route::get('series/peserta-qris/statistik/total-peserta-qris/list', 'DashboardQrisController@listStatistikTotalPesertaQris')->name('dashboard.list_statistik_total_peserta_qris');
  Route::get('series/peserta-qris/statistik/export-total-peserta-qris', 'DashboardQrisController@exportTotalPesertaQris')->name('dashboard.export_total_peserta_qris');
  // new
  Route::get('series/peserta-qris/statistik/total-peserta-qris-pra', 'DashboardQrisController@statistikTotalPesertaQrisPra')->name('dashboard.statistik_total_peserta_qris_pra');
  Route::get('series/peserta-qris/statistik/total-peserta-qris-belum-aktivasi', 'DashboardQrisController@statistikTotalTransaksiQrisBelumAktivasi')->name('dashboard.statistik_total_peserta_qris_belum_aktivasi');

  //listActiveUserQris
  Route::get('series/peserta-qris/statistik/total-active-user-qris/list', 'DashboardQrisController@listActiveUserQris')->name('dashboard.list_active_user_qris');
  Route::get('series/peserta-qris/statistik/total-belum-qris', 'DashboardQrisController@statistikTotalBelumQris')->name('dashboard.statistik_total_belum_qris');
  Route::get('series/peserta-qris/statistik/export-total-belum-qris', 'DashboardQrisController@exportTotalBelumQris')->name('dashboard.export_total_belum_qris');
  Route::get('series/peserta-qris/statistik/qris-sudin', 'DashboardQrisController@qrisSudin')->name('dashboard.qris_sudin');
  Route::get('series/peserta-qris/statistik/qris-sudin-grafik', 'DashboardQrisController@qrisSudinGrafik')->name('dashboard.sudin_grafik');
  Route::get('series/peserta-qris/statistik/transaksi-qris-sudin', 'DashboardQrisController@transaksiQrisSudin')->name('dashboard.transaksi_sudin');
  Route::get('series/peserta-qris/statistik/transaksi-qris-sudin-chart', 'DashboardQrisController@transaksiSudinChart')->name('dashboard.peserta_transaksi_chart');
  Route::get('series/peserta-qris/statistik/transaksi-qris-event/v2', 'DashboardQrisController@transaksiEventQris')->name('dashboard.peserta_qris_event_v2');
  Route::get('series/peserta-qris/statistik/transaksi-qris-event-chart', 'DashboardQrisController@transaksiEventChart')->name('dashboard.peserta_transaksi_event_chart');
  Route::get('series/peserta-qris/statistik/jumlah-qris-sudin', 'DashboardQrisController@jumlahQrisSudin')->name('dashboard.jumlah-qris-sudin');
  Route::get('series/peserta-qris/statistik/jumlah-qris-sudin/export', 'DashboardQrisController@exportJumlahQrisSudin')->name('dashboard.export-jumlah-qris-sudin');
  Route::get('series/peserta-qris/statistik/transaksi-qris-event', 'DashboardQrisController@transaksiQrisEvent')->name('dashboard.transaksi-qris-event');
  Route::get('series/peserta-qris/statistik/transaksi-qris-event/export', 'DashboardQrisController@exportJumlahTrxQrisSkpd')->name('dashboard.export-transaksi-qris-event');

  Route::get('series/peserta-qris/statistik/indikator', 'DashboardQrisController@statistikQrisIndikator')->name('dashboard.statistik_indikator');
  Route::get('series/peserta-qris/statistik/indikator-peserta', 'DashboardQrisController@statistikQrisIndikatorPeserta')->name('dashboard.statistik_indikator_peserta');
  Route::get('series/peserta-qris/statistik/top5-transaksi', 'DashboardQrisController@top5Transaksi')->name('dashboard.statistik_top5_transaksi');
  Route::get('series/peserta-qris/statistik/export-top5-transaksi/{tahun}', 'DashboardQrisController@top5TransaksiExport')->name('dashboard.export_top5_transaksi');
  Route::get('series/peserta-qris/statistik/top5-merchant', 'DashboardQrisController@top5Merchant')->name('dashboard.statistik_top5_merchant');
  Route::get('series/peserta-qris/statistik/export-top5-merchant/{tahun}', 'DashboardQrisController@top5MerchantExport')->name('dashboard.export_top5_merchant');
  Route::get('series/peserta-qris/statistik/top5-event', 'DashboardQrisController@top5Event')->name('dashboard.statistik_top5_event');
  Route::get('series/peserta-qris/statistik/export-top5-event', 'DashboardQrisController@top5EventExport')->name('dashboard.export_top5_event');
  Route::get('series/peserta-qris/statistik/transaction-years', 'DashboardQrisController@qrisTrxYears')->name('dashboard.transaction_years');
  Route::get('series/peserta-qris/statistik/event-qris', 'DashboardQrisController@eventQris')->name('dashboard.statistik_event_qris');
  Route::get('series/peserta-qris/statistik/event-qris/details', 'DashboardQrisController@detailEventQris')->name('dashboard.details_event_qris');

  // dashboard qris chart view peserta
  Route::get('series/peserta-qris/statistik/omset', 'DashboardQrisChartController@omsetChart')->name('dashboard.omset-chart');
  Route::get('series/peserta-qris/statistik/qris', 'DashboardQrisChartController@qrisChart')->name('dashboard.qris-chart');
  Route::get('series/peserta-qris/statistik/aset', 'DashboardQrisChartController@asetChart')->name('dashboard.aset-chart');
  Route::get('series/peserta-qris/statistik/tenaga-kerja', 'DashboardQrisChartController@tenagaKerjaChart')->name('dashboard.tenaga-kerja-chart');

  // Dashboard Pelatihan Wuib
  Route::get('series/peserta-qris/statistik/total-wuib', 'DashboardMonitoringWuibController@statistikTotalWuib')->name('dashboard.statistik_total_wuib');
  Route::get('series/peserta-qris/statistik/total-peserta-wuib', 'DashboardMonitoringWuibController@statistikTotalPesertaWuib')->name('dashboard.statistik_total_peserta_wuib');
  Route::get('series/peserta-qris/statistik/transaksi-wuib-event', 'DashboardMonitoringWuibController@transaksiEventWuib')->name('dashboard.peserta_wuib_event');
  Route::get('series/peserta-qris/statistik/wuib-sudin', 'DashboardMonitoringWuibController@wuibSudin')->name('dashboard.wuib_sudin');

  // Dashboard Monitoring Wuib
  Route::get('dashboard-monitoring-wuib/statistik-monitoring-wuib2', 'DashboardWuibMonitoringController@statistikMonitoringWuib2')->name('dashboard.statistik-monitoring-wuib2');
  Route::get('dashboard-monitoring-wuib/statistik-monitoring-wuib', 'DashboardWuibMonitoringController@statistikMonitoringWuib')->name('dashboard.statistik-monitoring-wuib');
  Route::get('dashboard-monitoring-wuib/list-monitoring-wuib', 'DashboardWuibMonitoringController@listMonitoringWuib')->name('dashboard.list-monitoring-wuib');
  Route::get('dashboard-monitoring-wuib/export-monitoring-wuib', 'DashboardWuibMonitoringController@exportListMonitoringWuib')->name('dashboard.export-monitoring-wuib');
  Route::get('series/peserta-wuib/statistik/monitor-sudin', 'DashboardWuibMonitoringController@MonitorTotalSudin')->name('dashboard.monitor_sudin');

  Route::get('dashboard-monitoring-wuib/filter-sudin', 'DashboardWuibMonitoringController@filterSudin')->name('dashboard.filter-sudin');
  // Dashboard Klasterisasi
  Route::get('dashboard-klasterisasi/statistik-klasterisasi2', 'DashboardKlasterisasiController@statistikklasterisasi2')->name('dashboard.statistik-klasterisasi2');
  Route::get('dashboard-klasterisasi/statistik-klasterisasi', 'DashboardKlasterisasiController@statistikklasterisasi')->name('dashboard.statistik-klasterisasi');
  Route::get('dashboard-klasterisasi/list-klasterisasi', 'DashboardKlasterisasiController@listKlasterisasi')->name('dashboard.list-klasterisasi');
  Route::get('dashboard-klasterisasi/export-klasterisasi', 'DashboardKlasterisasiController@exportListklasterisasi')->name('dashboard.export-klasterisasi');
  Route::get('series/peserta-klasterisasi/statistik/monitor-klasterisasi', 'DashboardKlasterisasiController@Monitorklasterisasi')->name('dashboard.monitor_klasterisasi');


});

