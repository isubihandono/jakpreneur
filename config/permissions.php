<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Application Permissions
    |--------------------------------------------------------------------------
 */

  'Manage Content' => [
    'display_name' => 'Pengaturan Informasi',
    'description' => 'Update berita, FAQ. Slider, info pada portal PKT',
    'category' => 'MANAGE',
  ],

  'Manage User' => [
    'display_name' => 'Pengaturan Pengguna',
    'description' => 'CRUD data pengguna PKT',
    'category' => 'MANAGE',
    'children' => ['Manage Kasatpel',	'Manage Pendamping', 'Manage Peserta', 'Manage Pimpinan', 'Manage Admin Umkm'],
  ],

  'Dashboard Bantuan' => [
    'display_name' => 'Dashboard Bantuan',
    'description' => 'Lihat Dashboard Bantuan',
    'category' => 'MANAGE',
    ],


    'Data Kurasi' => [
      'display_name' => 'Data Kurasi',
      'description' => 'Lihat Data Kurasi',
      'category' => 'MANAGE',
      ],

  'Manage Aktifitas Tahapan' => [
    'display_name' => 'Pengaturan Aktifitas',
    'description' => 'Set template master aktifitas di tiap tahapan',
    'category' => 'MANAGE',
  ],

  'Manage Referensi' => [
    'display_name' => 'Pengaturan Referensi',
    'description' => 'CRUD tabel referensi',
    'category' => 'MANAGE',
    'children' => ['Manage Referensi SKPD'],
  ],

  'Manage Referensi SKPD' => [
    'display_name' => 'Pengaturan Referensi di SKPD',
    'description' => 'Set data referensi terkait SKPD tersebut',
    'category' => 'MANAGE',
  ],

  'Manage Pelatihan' => [
    'display_name' => 'Pengaturan Semua Pelatihan',
    'description' => 'Set jenis, nama dan angkatan pelatihan',
    'category' => 'MANAGE',
    'children' => ['Manage Pelatihan SKPD'],
  ],

  'Manage Pelatihan SKPD' => [
    'display_name' => 'Pengaturan Pelatihan di SKPD',
    'description' => 'Set jenis, nama dan angkatan pelatihan',
    'category' => 'MANAGE',
  ],

  'Manage Pelatihan Mundur' => [
    'display_name' => 'Pengaturan Pelatihan Mundur',
    'description' => 'Set & List pelatihan mundur',
    'category' => 'MANAGE',
  ],

  'Manage Tahapan Mundur' => [
    'display_name' => 'Pengaturan Tahapan Mundur',
    'description' => 'Set & List Tahapan mundur',
    'category' => 'MANAGE',
  ],

  'Manage Target' => [
    'display_name' => 'Pengaturan Target di SKPD',
    'description' => 'Set SKPD target',
    'category' => 'MANAGE',
  ],

  'Manage Pendamping' => [
    'display_name' => 'Pengaturan Semua Pendamping',
    'description' => 'CRUD data pendamping di semua SKPD',
    'category' => 'MANAGE',
    'children' => ['Manage Pendamping SKPD'],
  ],

  'Manage Pendamping SKPD' => [
    'display_name' => 'Pengaturan Pendamping di SKPD',
    'description' => 'CRUD data pendamping di SKPD itu saja',
    'category' => 'MANAGE',
  ],

  'Manage Mutasi Pendamping' => [
    'display_name' => 'Pengaturan Mutasi Pendamping',
    'description' => 'Manage Mutasi Pendamping',
    'category' => 'MANAGE',
  ],

  'Manage Kasatpel' => [
    'display_name' => 'Pengaturan Semua Kasatpel',
    'description' => 'CRUD data kasatpel di semua SKPD',
    'category' => 'MANAGE',
    'children' => ['Manage Kasatpel SKPD'],
  ],

  'Manage Kasatpel SKPD' => [
    'display_name' => 'Pengaturan Kasatpel di SKPD',
    'description' => 'CRUD data kasatpel di SKPD itu saja',
    'category' => 'MANAGE',
  ],

  'Manage Mutasi Kasatpel' => [
    'display_name' => 'Pengaturan Mutasi Kasatpel',
    'description' => 'Manage Mutasi Kasatpel',
    'category' => 'MANAGE',
  ],

  'Manage Peserta' => [
    'display_name' => 'Pengaturan Semua Peserta',
    'description' => 'Tambah peserta secara langsung tanpa melaui validasi',
    'category' => 'MANAGE',
    'children' => ['Manage Peserta SKPD', 'Manage Peserta Pendamping'],
  ],

  'Manage Peserta SKPD' => [
    'display_name' => 'Pengaturan Peserta di SKPD',
    'description' => 'Tambah peserta secara langsung tanpa melaui validasi',
    'category' => 'MANAGE',
    'children' => ['Manage Peserta Pendamping'],
  ],

  'Manage Peserta Pendamping' => [
    'display_name' => 'Pengaturan Peserta yang didampingi',
    'description' => 'Tambah peserta secara langsung tanpa melaui validasi',
    'category' => 'MANAGE',
  ],

  'Manage Propil Usaha' => [
    'display_name' => 'Pengaturan Profil Usaha',
    'description' => 'Pengaturan profil usaha peserta',
    'category' => 'MANAGE',
  ],

  'Dashboard View' => [
    'display_name' => 'Dashboard View Semua',
    'description' => 'Lihat Dashboard semua data',
    'category' => 'EKSEKUTIF',
    'children' => ['Dashboard View SKPD', 'Dashboard View Pendamping', 'Dashboard View Sendiri', 'Dashboard Profil Usaha'],
  ],

  'Dashboard View SKPD' => [
    'display_name' => 'Dashboard View di SKPD',
    'description' => 'Lihat Dashboard SKPD',
    'category' => 'EKSEKUTIF',
    'children' => ['Dashboard View Pendamping', 'Dashboard View Sendiri'],
  ],

  'Dashboard View Pendamping' => [
    'display_name' => 'Dashboard View di Pendamping',
    'description' => 'Lihat Dashboard Pendamping',
    'category' => 'EKSEKUTIF',
    'children' => ['Dashboard View Sendiri'],
  ],

  'Dashboard View Sendiri' => [
    'display_name' => 'Dashboard View Peserta Sendiri',
    'description' => 'Lihat Dashboard Peserta Sendiri',
    'category' => 'EKSEKUTIF',
  ],

  'Dashboard Profil Usaha' => [
    'display_name' => 'Dashboard Profil Usaha',
    'description' => 'Lihat Dashboard Profil Usaha',
    'category' => 'EKSEKUTIF',
  ],

  'Dashboard Profil Kurasi' => [
    'display_name' => 'Dashboard Profil Kurasi',
    'description' => 'Lihat Dashboard Profil Kurasi',
    'category' => 'EKSEKUTIF',
  ],

  'Dashboard V2 View' => [
    'display_name' => 'Dashboard Versi 2.0 View',
    'description' => 'Lihat Dashboard Versi 2',
    'category' => 'EKSEKUTIF',
  ],

  'Dashboard Identifikasi' => [
    'display_name' => 'Dashboard Identifikasi',
    'description' => 'Lihat Dashboard Identifikasi',
    'category' => 'EKSEKUTIF',
  ],
  'Dashboard Indikator' => [
    'display_name' => 'Dashboard Indikator',
    'description' => 'Lihat Dashboard Indikator',
    'category' => 'EKSEKUTIF',
  ],
  'Dashboard Event' => [
    'display_name' => 'Dashboard Event',
    'description' => 'Lihat Dashboard Event',
    'category' => 'EKSEKUTIF',
  ],
  'Dashboard E-Order' => [
    'display_name' => 'Dashboard E-Order',
    'description' => 'Lihat Dashboard E-Order',
    'category' => 'EKSEKUTIF',
  ],

  'Dashboard Close Loop' => [
    'display_name' => 'Dashboard Close Loop',
    'description' => 'Lihat Dashboard Close Loop',
    'category' => 'EKSEKUTIF',
  ],

  'Dashboard Verifikasi' => [
    'display_name' => 'Dashboard Verifikasi',
    'description' => 'Lihat Dashboard Verifikasi',
    'category' => 'EKSEKUTIF',
  ],

  'Download Report' => [
    'display_name' => 'Download Report',
    'description' => 'Download Report',
    'category' => 'EKSEKUTIF',
    'children' => ['Download Report SKPD'],
  ],

  'Download Report SKPD' => [
    'display_name' => 'Download Report SKPD',
    'description' => 'Download Report SKPD',
    'category' => 'EKSEKUTIF',
  ],

  'Download Laporan' => [
    'display_name' => 'Download Laporan',
    'description' => 'Download Laporan',
    'category' => 'EKSEKUTIF',
  ],

  'Ganti Pendamping' => [
    'display_name' => 'Ganti Semua Pendamping',
    'description' => 'Set pergantian pendamping sementara/permanen',
    'category' => 'PESERTA',
    'children' => ['Ganti Pendamping SKPD'],
  ],

  'Ganti Pendamping SKPD' => [
    'display_name' => 'Ganti Pendamping di SKPD',
    'description' => 'Set pergantian pendamping sementara/permanen',
    'category' => 'PESERTA',
  ],

  'Tracking Peserta' => [
    'display_name' => 'Tracking Semua Peserta',
    'description' => 'Cek data dan status tahapan peserta',
    'category' => 'PESERTA',
    'children' => ['Tracking Peserta SKPD', 'Tracking Peserta Pendamping', 'Tracking Peserta Sendiri'],
  ],

  'Tracking Peserta SKPD' => [
    'display_name' => 'Tracking Peserta di SKPD',
    'description' => 'Cek data dan status tahapan peserta yang daftar di skpd nya',
    'category' => 'PESERTA',
    'children' => ['Manage Peserta Pendamping', 'Tracking Peserta Sendiri'],
  ],

  'Tracking Peserta Pendamping' => [
    'display_name' => 'Tracking Peserta di Pendamping',
    'description' => 'Cek data dan status tahapan peserta yang didampinginya',
    'category' => 'PESERTA',
    'children' => ['Tracking Peserta Sendiri'],
  ],

  'Tracking Peserta Sendiri' => [
    'display_name' => 'Tracking Peserta Sendiri',
    'description' => 'Cek data dan status tahapan sendiri',
    'category' => 'PESERTA',
  ],

  'Lihat Peserta' => [
    'display_name' => 'Lihat Semua Peserta',
    'description' => 'Lihat progress dan detil peserta',
    'category' => 'PESERTA',
    'children' => ['Lihat Peserta SKPD', 'Lihat Peserta Pendamping'],
  ],

  'Lihat Peserta SKPD' => [
    'display_name' => 'Lihat Peserta di SKPD',
    'description' => 'Lihat progress dan detil peserta di SKPD',
    'category' => 'PESERTA',
    'children' => ['Lihat Peserta Pendamping'],
  ],

  'Lihat Peserta Pendamping' => [
    'display_name' => 'Lihat Peserta di Pendamping',
    'description' => 'Lihat progress dan detil peserta yang didampingi',
    'category' => 'PESERTA',
  ],

  'Edit Profil' => [
    'display_name' => 'Edit Semua Profil',
    'description' => 'Edit biodata peserta',
    'category' => 'PESERTA',
    'children' => ['Edit Profil SKPD', 'Edit Profil Pendamping', 'Edit Profil Sendiri'],
  ],

  'Edit Profil SKPD' => [
    'display_name' => 'Edit Profil di SKPD',
    'description' => 'Edit biodata peserta oleh SKPD',
    'category' => 'PESERTA',
    'children' => ['Edit Profil Pendamping','Edit Profil Sendiri'],
  ],

  'Edit Profil Pendamping' => [
    'display_name' => 'Edit Profil di Pendamping',
    'description' => 'Edit biodata peserta oleh Pendamping',
    'category' => 'PESERTA',
    'children' => ['Edit Profil Sendiri'],
  ],

  'Edit Profil Sendiri' => [
    'display_name' => 'Edit Profil Sendiri',
    'description' => 'Edit biodata peserta sendiri',
    'category' => 'PESERTA',
  ],

  'Verifikasi Tahapan' => [
    'display_name' => 'Verifikasi di Semua Tahapan',
    'description' => 'Verifikasi aktifitas peserta di tiap tahapan agar bisa divalidasi oleh Kasatpel',
    'category' => 'TAHAPAN',
    'children' => ['Verifikasi Tahapan SKPD', 'Verifikasi Tahapan Pendamping'],
  ],

  'Verifikasi Tahapan SKPD' => [
    'display_name' => 'Verifikasi Tahapan di SKPD',
    'description' => 'Verifikasi aktifitas peserta di tiap tahapan oleh Admin SKPD agar bisa divalidasi oleh Kasatpel',
    'category' => 'TAHAPAN',
    'children' => ['Verifikasi Tahapan Pendamping'],
  ],

  'Verifikasi Tahapan Pendamping' => [
    'display_name' => 'Verifikasi Tahapan di Pendamping',
    'description' => 'Verifikasi aktifitas peserta di tiap tahapan oleh Pendamping agar bisa divalidasi oleh Kasatpel',
    'category' => 'TAHAPAN',
  ],

  'Validasi Tahapan' => [
    'display_name' => 'Validasi di Semua Tahapan',
    'description' => 'Validasi target peserta supaya bisa naik tahapan',
    'category' => 'TAHAPAN',
    'children' => ['Validasi Tahapan SKPD', 'Validasi Tahapan Pendamping'],
  ],

  'Validasi Tahapan SKPD' => [
    'display_name' => 'Validasi Tahapan di SKPD',
    'description' => 'Validasi target peserta oleh Admin SKPD supaya bisa naik tahapan',
    'category' => 'TAHAPAN',
    'children' => ['Validasi Tahapan Pendamping'],
  ],

  'Validasi Tahapan Pendamping' => [
    'display_name' => 'Validasi Tahapan di Pendamping',
    'description' => 'Validasi target peserta oleh Pendamping supaya bisa naik tahapan',
    'category' => 'TAHAPAN',
  ],

  'Input Aktifitas Tahapan' => [
    'display_name' => 'Input Aktifitas Tahapan Semua Peserta',
    'description' => 'Input rencana dan realsasi aktifitas tiap tahapan pada semua peserta',
    'category' => 'TAHAPAN',
    'children' => ['Input Aktifitas Tahapan SKPD', 'Input Aktifitas Tahapan Pendamping', 'Input Aktifitas Tahapan Sendiri'],
  ],

  'Input Aktifitas Tahapan SKPD' => [
    'display_name' => 'Input Aktifitas Tahapan Peserta di SKPD',
    'description' => 'Input rencana dan realsasi aktifitas tiap tahapan peserta di SKPD',
    'category' => 'TAHAPAN',
    'children' => ['Input Aktifitas Tahapan Pendamping','Input Aktifitas Tahapan Sendiri'],
  ],

  'Input Aktifitas Tahapan Pendamping' => [
    'display_name' => 'Input Aktifitas Tahapan Peserta di Pendamping',
    'description' => 'Input rencana dan realsasi aktifitas tiap tahapan peserta di Pendamping',
    'category' => 'TAHAPAN',
    'children' => ['Verifikasi Tahapan Sendiri'],
  ],

  'Input Aktifitas Tahapan Sendiri' => [
    'display_name' => 'Input Aktifitas Tahapan Sendiri',
    'description' => 'Input rencana dan realsasi aktifitas tiap tahapan sendiri',
    'category' => 'TAHAPAN',
  ],

  'Cek Pemberkasan' => [
    'display_name' => 'Cek Pemberkasan Semua Peserta',
    'description' => 'Pengecekan pemberkasan khusus pelatihan non wirausaha',
    'category' => 'TAHAPAN',
    'children' => ['Cek Pemberkasan SKPD', 'Cek Pemberkasan Pendamping'],
  ],

  'Cek Pemberkasan SKPD' => [
    'display_name' => 'Cek Pemberkasan di SKPD',
    'description' => 'Pengecekan pemberkasan khusus pelatihan non wirausaha',
    'category' => 'TAHAPAN',
    'children' => ['Cek Pemberkasan Pendamping'],
  ],

  'Cek Pemberkasan Pendamping' => [
    'display_name' => 'Cek Pemberkasan di Pendamping',
    'description' => 'Pengecekan pemberkasan khusus pelatihan non wirausaha',
    'category' => 'TAHAPAN',
  ],

  'Upload Dokumen' => [
    'display_name' => 'Upload Dokumen Semua Peserta',
    'description' => 'Upload kelengkapan dokumen untuk pemberkasan',
    'category' => 'TAHAPAN',
    'children' => ['Upload Dokumen SKPD', 'Upload Dokumen Pendamping', 'Upload Dokumen Sendiri'],
  ],

  'Upload Dokumen SKPD' => [
    'display_name' => 'Upload Dokumen di SKPD',
    'description' => 'Upload kelengkapan dokumen untuk pemberkasan peserta di SKPD',
    'category' => 'TAHAPAN',
    'children' => ['Upload Dokumen Pendamping', 'Upload Dokumen Sendiri'],
  ],

  'Upload Dokumen Pendamping' => [
    'display_name' => 'Upload Dokumen di Pendamping',
    'description' => 'Upload kelengkapan dokumen untuk pemberkasan peserta yang didampingi',
    'category' => 'TAHAPAN',
    'children' => ['Upload Dokumen Sendiri'],
  ],

  'Upload Dokumen Sendiri' => [
    'display_name' => 'Upload Dokumen Sendiri',
    'description' => 'Upload kelengkapan dokumen untuk pemberkasan peserta sendiri',
    'category' => 'TAHAPAN',
  ],

  'Register Pelatihan' => [
    'display_name' => 'Register Pelatihan Semua Peserta',
    'description' => 'Mendaftar pelatihan sesuai kelompok sasaran',
    'category' => 'TAHAPAN',
    'children' => ['Register Pelatihan SKPD', 'Register Pelatihan Pendamping', 'Register Pelatihan Sendiri'],
  ],

  'Register Pelatihan SKPD' => [
    'display_name' => 'Register Pelatihan Peserta di SKPD',
    'description' => 'Mendaftar pelatihan sesuai kelompok sasaran di SKPD',
    'category' => 'TAHAPAN',
    'children' => ['Register Pelatihan Pendamping', 'Register Pelatihan Sendiri'],
  ],

  'Register Pelatihan Pendamping' => [
    'display_name' => 'Register Pelatihan Peserta di Pendamping',
    'description' => 'Mendaftar pelatihan sesuai kelompok sasaran peserta yang didampingi',
    'category' => 'TAHAPAN',
    'children' => ['Register Pelatihan Sendiri'],
  ],

  'Register Pelatihan Sendiri' => [
    'display_name' => 'Register Pelatihan Sendiri',
    'description' => 'Mendaftar pelatihan sesuai kelompok sasaran peserta sendiri',
    'category' => 'TAHAPAN',
  ],

  'Ganti Pelatihan' => [
    'display_name' => 'Ganti Pelatihan Semua Peserta',
    'description' => 'Mengganti pelatihan yang didaftar sebelum ditetapkan menjadi peserta',
    'category' => 'TAHAPAN',
    'children' => ['Ganti Pelatihan SKPD', 'Ganti Pelatihan Pendamping', 'Ganti Pelatihan Sendiri'],
  ],

  'Ganti Pelatihan SKPD' => [
    'display_name' => 'Ganti Pelatihan Peserta di SKPD',
    'description' => 'Mengganti pelatihan yang didaftar sebelum ditetapkan menjadi peserta di SKPD tersebut',
    'category' => 'TAHAPAN',
    'children' => ['Ganti Pelatihan Pendamping', 'Ganti Pelatihan Sendiri'],
  ],

  'Ganti Pelatihan Pendamping' => [
    'display_name' => 'Ganti Pelatihan Peserta di Pendamping',
    'description' => 'Mengganti pelatihan yang didaftar sebelum ditetapkan menjadi peserta di Pendamping tersebut',
    'category' => 'TAHAPAN',
    'children' => ['Ganti Pelatihan Sendiri'],
  ],

  'Ganti Pelatihan Sendiri' => [
    'display_name' => 'Ganti Pelatihan Peserta Sendiri',
    'description' => 'Mengganti pelatihan yang didaftar sebelum ditetapkan menjadi peserta',
    'category' => 'TAHAPAN',
  ],

  'Toggle Registrasi Pelatihan' => [
    'display_name' => 'Toggle Registrasi Semua Pelatihan',
    'description' => 'Buka tutup pendaftaran pelatihan',
    'category' => 'TAHAPAN',
    'children' => ['Toggle Registrasi Pelatihan SKPD'],
  ],

  'Toggle Registrasi Pelatihan SKPD' => [
    'display_name' => 'Toggle Registrasi Pelatihan di SKPD',
    'description' => 'Buka tutup pendaftaran pelatihan',
    'category' => 'TAHAPAN',
  ],

  'Edit Profil' => [
    'display_name' => 'Edit Profil Semua Peserta',
    'description' => 'Edit biodata peserta',
    'category' => 'TAHAPAN',
    'children' => ['Edit Profil SKPD', 'Edit Profil Pendamping', 'Edit Profil Sendiri'],
  ],

  'Edit Profil SKPD' => [
    'display_name' => 'Edit Profil Peserta di SKPD',
    'description' => 'Edit biodata peserta di SKPD tersebut',
    'category' => 'TAHAPAN',
    'children' => ['Edit Profil Pendamping', 'Edit Profil Sendiri'],
  ],

  'Edit Profil Pendamping' => [
    'display_name' => 'Edit Profil Peserta di Pendamping',
    'description' => 'Edit biodata peserta di Pendamping tersebut',
    'category' => 'TAHAPAN',
    'children' => ['Edit Profil Sendiri'],
  ],

  'Edit Profil Sendiri' => [
    'display_name' => 'Edit Profil Peserta Sendiri',
    'description' => 'Edit biodata peserta tersebut',
    'category' => 'TAHAPAN',
  ],

  'Manage Katalog' => [
    'display_name' => 'Pengaturan Katalog Semua Peserta',
    'description' => 'CRUD data katalog semua peserta',
    'category' => 'AKTIVITAS',
    'children' => ['Manage Katalog SKPD',	'Manage Katalog Pendamping', 'Manage Katalog Sendiri'],
  ],

  'Manage Katalog SKPD' => [
    'display_name' => 'Pengaturan Katalog Peserta di SKPD',
    'description' => 'CRUD data katalog semua peserta di SKPD tersebut',
    'category' => 'AKTIVITAS',
    'children' => ['Manage Katalog Pendamping', 'Manage Katalog Sendiri'],
  ],

  'Manage Katalog Pendamping' => [
    'display_name' => 'Pengaturan Katalog Peserta di Pendamping',
    'description' => 'CRUD data katalog semua peserta di Pendamping tersebut',
    'category' => 'AKTIVITAS',
    'children' => ['Manage Katalog Sendiri'],
  ],

  'Manage Katalog Sendiri' => [
    'display_name' => 'Pengaturan Katalog Sendiri',
    'description' => 'CRUD data katalog peserta sendiri',
    'category' => 'AKTIVITAS',
  ],

  'Verifikasi Katalog Peserta' => [
    'display_name' => 'Verifikasi Katalog Peserta',
    'description' => 'Verifikasi Katalog Peserta',
    'category' => 'AKTIVITAS',
  ],

  'Lihat Verifikasi Katalog Peserta' => [
    'display_name' => 'Lihat Verifikasi Katalog Peserta',
    'description' => 'Lihat Verifikasi Katalog Peserta',
    'category' => 'AKTIVITAS',
  ],

  'Cek Perizinan PTSP' => [
    'display_name' => 'Cek Perizinan PTSP',
    'description' => 'Cek status ijin di PTSP',
    'category' => 'AKTIVITAS',
    'children' => ['Cek Perizinan PTSP SKPD', 'Cek Perizinan PTSP Pendamping', 'Cek Perizinan PTSP Sendiri'],
  ],

  'Cek Perizinan PTSP SKPD' => [
    'display_name' => 'Cek Perizinan PTSP di SKPD',
    'description' => 'Cek status ijin di PTSP oleh admin SKPD',
    'category' => 'AKTIVITAS',
    'children' => ['Cek Perizinan PTSP Pendamping','Cek Perizinan PTSP Sendiri'],
  ],

  'Cek Perizinan PTSP Pendamping' => [
    'display_name' => 'Cek Perizinan PTSP di Pendamping',
    'description' => 'Cek status ijin di PTSP oleh Pendamping',
    'category' => 'AKTIVITAS',
    'children' => ['Cek Perizinan PTSP Sendiri'],
  ],

  'Cek Perizinan PTSP Sendiri' => [
    'display_name' => 'Cek Perizinan PTSP Sendiri',
    'description' => 'Cek status ijin di PTSP oleh Sendiri',
    'category' => 'AKTIVITAS',
  ],

  'Manage Pemodalan' => [
    'display_name' => 'Manage Pemodalan Semua Peserta',
    'description' => 'Manage perkembangan modal peserta',
    'category' => 'AKTIVITAS',
    'children' => ['Manage Pemodalan SKPD', 'Manage Pemodalan Pendamping', 'Manage Pemodalan Sendiri'],
  ],

  'Manage Pemodalan SKPD' => [
    'display_name' => 'Manage Pemodalan Peserta di SKPD',
    'description' => 'Manage perkembangan modal peserta di SKPD tersebut',
    'category' => 'AKTIVITAS',
    'children' => ['Manage Pemodalan Pendamping', 'Manage Pemodalan Sendiri'],
  ],

  'Manage Pemodalan Pendamping' => [
    'display_name' => 'Manage Pemodalan Peserta di Pendamping',
    'description' => 'Manage perkembangan modal peserta di Pendamping tersebut',
    'category' => 'AKTIVITAS',
    'children' => ['Manage Pemodalan Sendiri'],
  ],

  'Manage Pemasaran' => [
    'display_name' => 'Pengaturan Pemasaran Semua Peserta',
    'description' => 'CRUD data pemasaran semua peserta',
    'category' => 'AKTIVITAS',
    'children' => ['Manage Pemasaran SKPD',	'Manage Pemasaran Pendamping', 'Manage Pemasaran Sendiri'],
  ],

  'Manage Pemasaran SKPD' => [
    'display_name' => 'Pengaturan Pemasaran Peserta di SKPD',
    'description' => 'CRUD data pemasaran semua peserta di SKPD tersebut',
    'category' => 'AKTIVITAS',
    'children' => ['Manage Pemasaran Pendamping', 'Manage Pemasaran Sendiri'],
  ],

  'Manage Pemasaran Pendamping' => [
    'display_name' => 'Pengaturan Pemasaran Peserta di Pendamping',
    'description' => 'CRUD data pemasaran semua peserta di Pendamping tersebut',
    'category' => 'AKTIVITAS',
    'children' => ['Manage Pemasaran Sendiri'],
  ],

  'Manage Pemasaran Sendiri' => [
    'display_name' => 'Pengaturan Pemasaran Sendiri',
    'description' => 'CRUD data pemasaran peserta sendiri',
    'category' => 'AKTIVITAS',
  ],

  'Manage Laporan Keuangan' => [
    'display_name' => 'Pengaturan Laporan Keuangan Semua Peserta',
    'description' => 'CRUD data laporan keuangan semua peserta',
    'category' => 'AKTIVITAS',
    'children' => ['Manage Laporan Keuangan SKPD',	'Manage Laporan Keuangan Pendamping', 'Manage Laporan Keuangan Sendiri'],
  ],

  'Manage Laporan Keuangan SKPD' => [
    'display_name' => 'Pengaturan Laporan Keuangan Peserta di SKPD',
    'description' => 'CRUD data laporan keuangan semua peserta di SKPD tersebut',
    'category' => 'AKTIVITAS',
    'children' => ['Manage Laporan Keuangan Pendamping', 'Manage Laporan Keuangan Sendiri'],
  ],

  'Manage Laporan Keuangan Pendamping' => [
    'display_name' => 'Pengaturan Laporan Keuangan Peserta di Pendamping',
    'description' => 'CRUD data laporan keuangan semua peserta di Pendamping tersebut',
    'category' => 'AKTIVITAS',
    'children' => ['Manage Laporan Keuangan Sendiri'],
  ],

  'Manage Laporan Keuangan Sendiri' => [
    'display_name' => 'Pengaturan Laporan Keuangan Sendiri',
    'description' => 'CRUD data laporan keuangan peserta sendiri',
    'category' => 'AKTIVITAS',
  ],

  'Pengajuan Pindah Skpd' => [
    'display_name' => 'Pengaturan Pengajuan Pindah SKPD Peserta',
    'description' => 'Pengaturan Pengajuan Pindah SKPD Peserta',
    'category' => 'AKTIVITAS',
  ],

  'Manage Rekrutmen Pendamping' => [
    'display_name' => 'Pengaturan Rekrutmen Pendamping Semua SKPD',
    'description' => 'Publish pengumuman rekrutmen pendamping semua SKPD',
    'category' => 'MANAGE',
    'children' => ['Manage Rekrutmen Pendamping SKPD'],
  ],

  'Manage Rekrutmen Pendamping SKPD' => [
    'display_name' => 'Pengaturan Rekrutmen Pendamping di SKPD',
    'description' => 'CRUD data rekrutmen pendamping di SKPD tersebut',
    'category' => 'MANAGE',
  ],
  'Manage Rekrutmen Pendamping Sendiri' => [
    'display_name' => 'Pengaturan Rekrutmen Pendamping Milik Pribadi',
    'description' => 'Melihat dan input data terkait rekrutmen pendamping yang diikutinya',
    'category' => 'MANAGE',
  ],

  'Manage Indikator Peserta' => [
    'display_name' => 'Pengaturan Indikator Peserta',
    'description' => 'Melihat dan input data indikator peserta',
    'category' => 'MANAGE',
  ],
  'Manage Peserta PraPkt' => [
    'display_name' => 'Pengaturan Indikator Peserta Pra Pkt',
    'description' => 'Dapat Mengisi Indikator Peserta Pra Pkt',
    'category' => 'MANAGE',
  ],
  'Manage Indikator Kasatpel' => [
    'display_name' => 'Pengaturan Indikator Peserta di Kasatpel & AdminSKPD',
    'description' => 'Validasi data indikator peserta',
    'category' => 'MANAGE',
  ],

  'Manage Event SKPD' => [
    'display_name' => 'Pengaturan Event SKPD',
    'description' => 'Melihat dan input data event di admin skpd',
    'category' => 'MANAGE',
  ],
  'Manage Event Pendamping' => [
    'display_name' => 'Pengaturan Event Pendamping',
    'description' => 'Melihat dan input data event di pendamping',
    'category' => 'MANAGE',
  ],
  'Manage Event Kasatpel' => [
    'display_name' => 'Pengaturan Event Kasatpel',
    'description' => 'Melihat dan input data event di kasatpel',
    'category' => 'MANAGE',
  ],

  'Manage Closeloop' => [
    'display_name' => 'Pengaturan Closeloop',
    'description' => 'Melihat dan input data Closeloop',
    'category' => 'MANAGE',
  ],

  'Manage Admin Umkm' => [
    'display_name' => 'Pengaturan User Admin Umkm',
    'description' => 'Reset password user per Umkm',
    'category' => 'MANAGE',
    'children' => ['Manage Admin UMKM'],
  ],

  'Cek Perizinan' => [
    'display_name' => 'Cek Perizinan',
    'description' => 'Dapat melakukan Cek perizinan',
    'category' => 'MANAGE',
  ],

  'Tambah Peserta PKT' => [
    'display_name' => 'Tambah Peserta PKT',
    'description' => 'Dapat Tambah Peserta PKT',
    'category' => 'MANAGE',
  ],

  'Verifikasi Pelatihan Kolaborator' => [
    'display_name' => 'Verifikasi Pelatihan Kolaborator',
    'description' => 'Memverifikasi Pelatihan Kolaborator',
    'category' => 'MANAGE',
  ],

  'Manage Profil Usaha' => [
    'display_name' => 'Manage Profil Usaha',
    'description' => 'Input profil usaha',
    'category' => 'MANAGE',
  ],

  'Validasi Pelatihan Kolaborator' => [
    'display_name' => 'Validasi Pelatihan Kolaborator',
    'description' => 'Memvalidasi Pelatihan Kolaborator Yang Ada Di Daftar Pendamping',
    'category' => 'MANAGE',
  ],

  'Identifikasi Peserta' => [
    'display_name' => 'Identifikasi Peserta',
    'description' => 'Mengidentifikasi Peserta Yang Ada Di Daftar Pendamping',
    'category' => 'MANAGE',
  ],

  'Verifikasi Peserta' => [
    'display_name' => 'Verifikasi Peserta',
    'description' => 'Melakukan Verifikasi Peserta',
    'category' => 'AKTIVITAS',
  ],

  // BARU
  'Manage Pelatihan Sendiri' => [
    'display_name' => 'Manage Pelatihan Sendiri',
    'description' => 'Peserta Bisa Melakukan Manage Pelatihan Sendiri APBD/Kolaborasi',
    'category' => 'PESERTA',
  ],
  'Manage Pendampingan Sendiri' => [
    'display_name' => 'Manage Pendampingan Sendiri',
    'description' => 'Peserta Bisa Melakukan Manage Pendampingan Sendiri',
    'category' => 'PESERTA',
  ],
  'Manage Perizinan Sendiri' => [
    'display_name' => 'Manage Perizinan Sendiri',
    'description' => 'Peserta Bisa Melakukan Manage Perizinan Sendiri',
    'category' => 'PESERTA',
  ],
  'Manage Pemasaran Sendiri' => [
    'display_name' => 'Manage Pemasaran Sendiri',
    'description' => 'Peserta Bisa Melakukan Manage Pemasaran Sendiri',
    'category' => 'PESERTA',
  ],
  'Manage Pelaporan Keuangan Sendiri' => [
    'display_name' => 'Manage Pelaporan Keuangan Sendiri',
    'description' => 'Peserta Bisa Melakukan Manage Pelaporan Keuangan Sendiri',
    'category' => 'PESERTA',
  ],
  'Manage Pemodalan Sendiri' => [
    'display_name' => 'Manage Pemodalan Sendiri',
    'description' => 'Peserta Bisa Melakukan Manage Pemodalan Sendiri',
    'category' => 'PESERTA',
  ],
  'Manage Pengajuan Pemodalan' => [
    'display_name' => 'Manage Pengajuan Pemodalan',
    'description' => 'Peserta Bisa Melakukan Manage Pengajuan Pemodalan',
    'category' => 'PESERTA',
  ],
  'Ganti Kelompok Sasaran' => [
    'display_name' => 'Peserta Ganti Kelompok Sasaran',
    'description' => 'Ganti Kelompok Sasaran',
    'category' => 'PESERTA',
  ],
  'Validasi Ganti Kelompok Sasaran' => [
    'display_name' => 'Validasi Peserta Ganti Kelompok Sasaran',
    'description' => 'Memvalidasi peserta ganti Kelompok Sasaran',
    'category' => 'MANAGE',
  ],
  'Ganti SKPD Peserta' => [
    'display_name' => 'Ganti SKPD Peserta',
    'description' => 'Mengganti SKPD peserta',
    'category' => 'MANAGE',
  ],
  'Manage Pendampingan' => [
    'display_name' => 'Pengaturan Pendampingan',
    'description' => 'Pengaturan CRUD Jadwal Pendampingan',
    'category' => 'MANAGE',
  ],
  'Manage Peserta Belum Punya Izin' => [
    'display_name' => 'Manage Peserta Belum Punya Izin',
    'description' => 'Pengaturan Peserta Belum Punya Izin',
    'category' => 'MANAGE',
  ],
  'Manage Peserta Non DKI' => [
    'display_name' => 'Manage Peserta Non DKI',
    'description' => 'Pengaturan Peserta Non DKI',
    'category' => 'MANAGE',
  ],

  'View Log App' => [
    'display_name' => 'View Log App',
    'description' => 'View Log App',
    'category' => 'EKSEKUTIF',
  ],

  'Manage Elearning' => [
    'display_name' => 'manage elearning',
    'description' => 'crud semua manage elearning',
    'category' => 'CMS',
  ],

  'Manage Video Pemasaran' => [
    'display_name' => 'manage video pemasaran',
    'description' => 'crud semua manage Video Pemasaran',
    'category' => 'CMS',
  ],

  'Manage Kpi' => [
    'display_name' => 'Manage Kpi',
    'description' => 'CRUD semua manage Kpi',
    'category' => 'MANAGE',
  ],

  'Manage Kasi' => [
    'display_name' => 'Manage Kasi',
    'description' => 'CRUD Kasi',
    'category' => 'MANAGE',
  ],

  'Manage Kpi Indikator' => [
    'display_name' => 'Manage Kpi Indikator',
    'description' => 'CRUD semua Kpi Indikator',
    'category' => 'MANAGE'
  ],

  'Manage Kpi Target' => [
    'display_name' => 'Manage Kpi Target',
    'description' => 'Manage Kpi Target',
    'category' => 'MANAGE'
  ],

  'Manage Kpi Realisasi' => [
    'display_name' => 'Manage Kpi Realisasi',
    'description' => 'Manage Kpi Realisasi',
    'category' => 'MANAGE'
  ],

  'Set Rekomendasi Pelatihan' => [
    'display_name' => 'Set Rekomendasi Pelatihan',
    'description' => 'Melakukan Set Rekomendasi Peserta',
    'category' => 'AKTIVITAS',
  ],

  // 'Manage Fasilitas Perizinan' => [
  //   'display_name' => 'Manage Fasilitas Perizinan',
  //   'description' => 'Melakakukan Manage Fasilitas Perizinan',
  //   'category' => 'MANAGE',
  // ],

  // 'Manage Fasilitas Laporan Keuangan' => [
  //   'display_name' => 'Manage Laporan Keuangan',
  //   'description' => 'Melakakukan Manage Fasilitas Laporan Keuangan',
  //   'category' => 'MANAGE',
  // ],


  'Dashboard Reaktivasi' => [
    'display_name' => 'Dashboard Reaktivasi',
    'description' => 'Lihat Dashboard Reaktivasi',
    'category' => 'EKSEKUTIF',
  ],
  'Dashboard Kurasi' => [
    'display_name' => 'Dashboard Kurasi',
    'description' => 'Lihat Dashboard Kurasi',
    'category' => 'EKSEKUTIF',
  ],

  // KURASI
  'Manage Kurasi SKPD' => [
    'display_name' => 'Pengaturan Kurasi SKPD',
    'description' => 'Melihat dan input data event di admin skpd',
    'category' => 'KURASI',
  ],
  'Manage Kurasi Pendamping' => [
    'display_name' => 'Pengaturan Kurasi Pendamping',
    'description' => 'Melihat dan input data Kurasi di pendamping',
    'category' => 'KURASI',
  ],
  'Manage Kurasi Kasatpel' => [
    'display_name' => 'Pengaturan Kurasi Kasatpel',
    'description' => 'Melihat dan input data Kurasi di kasatpel',
    'category' => 'KURASI',
  ],
  'Validasi Peserta Kurasi' => [
    'display_name' => 'Pengaturan Validasi Peserta Kurasi',
    'description' => 'Memvalidasi Peserta Kurasi',
    'category' => 'KURASI',
  ],
  'Teruskan Peserta Kurasi' => [
    'display_name' => 'Pengaturan Teruskan Peserta Kurasi',
    'description' => 'Meneruskan Peserta Kurasi',
    'category' => 'KURASI',
  ],
  'Kurasi Peserta' => [
    'display_name' => 'Pengaturan Kurasi Peserta',
    'description' => 'Melakukan Kurasi Peserta',
    'category' => 'KURASI',
  ],

  'Manage WUIB' => [
    'display_name' => 'Manage WUIB',
    'description' => 'Melakakukan Manage WUIB',
    'category' => 'FASILITAS',
  ],
  'Manage Kasi' => [
    'display_name' => 'Manage Kasi',
    'description' => 'Melakakukan Manage Kasi',
    'category' => 'FASILITAS',
  ],
  'Manage Fasilitas' => [
    'display_name' => 'Manage Fasilitas',
    'description' => 'Melakakukan Manage Fasilitas',
    'category' => 'FASILITAS',
  ],

  'Manage Monitoring Bantuan Usaha' => [
    'display_name' => 'Monitoring Bantuan Usaha',
    'description' => 'Melakakukan Manage Monitoring Bantuan Usaha',
    'category' => 'FASILITAS',
  ],
  //kurasi terbuka
  'Manage Kurasi Sendiri' => [
    'display_name' => 'Pengaturan Kurasi Peserta Sendiri',
    'description' => 'Melakukan Kurasi Peserta Sendiri Untuk Kurasi Terbuka',
    'category' => 'KURASI',
  ],

'Manage Pelatihan Wuib Peserta' => [
    'display_name' => 'Manage Pelatihan Wuib Peserta',
    'description' => 'Peserta Bisa Melakukan Manage Pelatihan Wuib ',
    'category' => 'PESERTA',
  ],

'Verifikasi Tahapan Pelatihan Wuib' => [
    'display_name' => 'Verifikasi Tahapan Pelatihan Wuib',
    'description' => 'Verifikasi aktifitas peserta di tiap tahapan oleh Pendamping agar bisa divalidasi oleh Kasatpel',
    'category' => 'TAHAPAN',
  ],

  'Manage Pusdiklat' => [
    'display_name' => 'Manage Pusdiklat',
    'description' => 'Verifikasi aktifitas peserta di tiap tahapan oleh Pendamping agar bisa divalidasi oleh Kasatpel',
    'category' => 'PUSDIKLAT',
  ],
  'Manage Eorder Sendiri' => [
    'display_name' => 'Manage Eorder Sendiri',
    'description' => 'Peserta Bisa Melakukan Manage Eorder Sendiri',
    'category' => 'PESERTA',
  ],
  'Manage Pengajuan Eorder' => [
    'display_name' => 'Manage Pengajuan Eorder',
    'description' => 'Peserta Bisa Melakukan Manage Pengajuan Eorder',
    'category' => 'PESERTA',
  ],
  'Verifikasi Eorder Peserta' => [
    'display_name' => 'Verifikasi Eorder Peserta',
    'description' => 'Verifikasi Eorder Peserta',
    'category' => 'AKTIVITAS',
  ]

];
