<?php

return [
    /*
    |--------------------------------------------------------------------------
    | PKT settings
    |--------------------------------------------------------------------------
    */

    'role_masyarakat'         => 'masyarakat',
    'role_kasatpel'         => 'kasatpel',
    'role_pendamping'         => 'pendamping',
    'role_admin_skpd'         => 'admin', //admin skpd
    'role_superadmin'         => 'superadmin',
    'role_pimpinan'         => 'pimpinan',
    'role_kepala'         => 'kepala',  //kepala skpd
    'role_adminumkm'         => 'adminumkm',  //
    'role_adminwilayah'         => 'adminwilayah',  //
    'role_admin_bank_dki'         => 'adminbankdki',  //
	  'role_kurator'         => 'kurator',  //kurator
    'role_pusdiklat'         => 'pusdiklat',  //pusdiklat
    'role_admin_ptsp'         => 'adminptsp',  //
    'role_admin_pasar_jaya'         => 'adminpasarjaya',  //
    'role_admin_bpk'         => 'adminbpk',  //
    'role_staff_admin'         => 'staffadmin',  //
    'role_admin_ikm'         => 'adminikm',  //
    'roles' => [
      'masyarakat',
      'kasatpel',
      'pendamping',
      'admin',
      'superadmin',
      'pimpinan',
      'kepala',
      'adminumkm',
      'adminwilayah',
      'adminbankdki',
      'kurator',
      'pusdiklat',
      'adminptsp',
      'adminpasarjaya',
      'adminbpk',
      'staffadmin',
      'adminikm'
    ],
    'kelompok_sasaran'=>[1,2,3],
    'sasaran_pencari_kerja'=>1,
    'sasaran_wirausaha'=>2,
    'sasaran_wirausaha_naik_kelas'=>3,
    'verifikator_pencari_kerja' => 'kasatpel',
    'verifikator_wirausaha' => 'pendamping',
    'ceklis_dokumen'=>[1,2],
    'dok_pencari_kerja'=>1,
    'dok_wirausaha'=>2,
    'dok_wirausaha_naik_kelas'=>2,
    'skpd_disnaker' => '10701', //10701000
    'skpd_wilayah' => [
      ['kode'=>'0','nama'=>'Provinsi DKI Jakarta'],
      ['kode'=>'1','nama'=>'Kotamadya Jakarta Pusat'],
      ['kode'=>'2','nama'=>'Kotamadya Jakarta Utara'],
      ['kode'=>'3','nama'=>'Kotamadya Jakarta Barat'],
      ['kode'=>'4','nama'=>'Kotamadya Jakarta Selatan'],
      ['kode'=>'5','nama'=>'Kotamadya Jakarta Timur'],
      ['kode'=>'6','nama'=>'Kabupaten Adm. Kep. Seribu'],
    ],
    'skpd_bidang' => [
      ['kode'=>'1','singkat'=>'Bidpem','nama'=>'Bidang Pemerintahan'],
      ['kode'=>'2','singkat'=>'Bidek','nama'=>'Bidang Perekonomian'],
      ['kode'=>'3','singkat'=>'Kesra','nama'=>'Bidang Kesejahteraan Rakyat'],
      ['kode'=>'4','singkat'=>'PSKLH','nama'=>'Bidang Prasana Sarana Kota dan Lingkungan Hidup'],
      ['kode'=>'5','singkat'=>'Bidpen','nama'=>'Bidang Pendidikan dan Kesehatan Masyarakat'],
    ],
    'skpd_komisi' => [
      ['kode'=>'A','nama'=>'Komisi Bidang Pemerintahan'],
      ['kode'=>'B','nama'=>'Komisi Bidang Perekonomian '],
      ['kode'=>'C','nama'=>'Komisi Bidang Keuangan'],
      ['kode'=>'D','nama'=>'Komisi Bidang Pembangunan'],
      ['kode'=>'E','nama'=>'Komisi Bidang Kesejahteraan'],
    ],
    'jenis_profil_kelompok' => [
      ['value'=>'ProfilMulaiUsaha','text'=>'Memulai Wirausaha Baru'],
      ['value'=>'ProfilMencariKerja','text'=>'Mencari Pekerjaan'],
      ['value'=>'ProfilMeningkatkanUsaha','text'=>'Meningkatkan Wirausaha']
    ],
    'tahapan' => [1=>'Pendaftaran',2=>'Pelatihan',3=>'Pendampingan',4=>'Perizinan',5=>'Pemasaran',6=>'Pelaporan Keuangan',7=>'Pemodalan'],
    'tahapan_pendaftaran' => 1,
    'tahapan_pelatihan' => 2,
    'tahapan_pendampingan' => 3,
    'tahapan_perizinan' => 4,
    'tahapan_pemasaran' => 5,
    'tahapan_pelaporan' => 6,
    'tahapan_pemodalan' => 7,
    'urutan_slug' => [
      'pendaftaran' => encrypt_hashid(1),
      'pelatihan' => encrypt_hashid(2),
      'pendampingan' => encrypt_hashid(3),
      'perizinan' => encrypt_hashid(4),
      'pemasaran' => encrypt_hashid(5),
      'pelaporan' => encrypt_hashid(6),
      'pemodalan' => encrypt_hashid(7),
    ],
    'kode_skpd_disnaker' => [
      '10701000',
      '10701101',
      '10701201',
      '10701301',
      '10701401',
      '10701501',
      '10701706',
      '10701707',
      '10701708',
      '10701709',
    ],
];