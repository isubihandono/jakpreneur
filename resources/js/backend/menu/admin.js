// import download from './download'

export default app => {
  return [
    {
      name: 'Dashboard',
      icon: 'fe fe-trending-up',
      access: true,
      children: [
        // {
        //   name: 'Dashboard Utama',
        //   url: '/dashboard',
        //   access:
        //     app.user.can('Dashboard View') ||
        //     app.user.can('Dashboard View SKPD') ||
        //     app.user.can('Dashboard View Pendamping') ||
        //     app.user.can('Dashboard View Sendiri')
        // },
        {
          name: 'Dashboard Utama',
          url: '/dashboard2',
          access: app.user.can('Dashboard V2 View')
        },
        {
          name: 'Dashboard Indikator',
          url: '/dashboard-indikator',
          access: true
        },
        {
          name: 'Dashboard Profil Usaha',
          url: '/dashboard-profil-usaha',
          access: app.user.can('Dashboard Profil Usaha')
        },
        {
          name: 'Dashboard Profil Kurasi',
          url: '/dashboard-profil-kurasi',
          access: true
        },
        // {
        //   name: 'Dashboard Event',
        //   url: '/dashboard-event',
        //   access: true
        // },
        {
          name: 'Dashboard E-Order',
          url: '/dashboard-eorder',
          access: true
        },
        // {
        //   name: 'Dashboard Identifikasi',
        //   url: '/dashboard-identifikasi',
        //   access: true
        // },
        // {
        //   name: 'Dashboard Verifikasi',
        //   url: '/dashboard-verifikasi',
        //   access: true
        // },
        {
          name: 'Dashboard Close Loop',
          url: '/dashboard-CloseLoop',
          access: true
        },
        {
          name: 'Dashboard Kurasi',
          url: '/dashboard-kurasi',
          access: app.user.can('Dashboard Kurasi')
        },
        {
          name: 'Dashboard Reaktivasi',
          url: '/dashboard-reaktivasi',
          access: true
        },
        {
          name: 'Dashboard Bantuan',
          url: '/penerimabantuan/',
          access: true
        },
        {
          name: 'Dashboard Kurasi',
          url: '/datakurasi/',
          access: true
        },
        {
          name: 'Dashboard Fasilitasi Usaha',
          url: '/fasilitas-usaha/',
          access: true
        },
        {
          name: 'Dashboard Bank DKI',
          url: '/pemodalan-dki/',
          access: true
        },
        {
          name: 'Dashboard Qris',
          url: '/dataqris/',
          access: true
        },
        // {
        //   name: 'Dashboard Pelatihan WUIB',
        //   url: '/datamonitoring/',
        //   access: true
        // },
        {
          name: 'Dashboard Monitoring WUIB',
          url: '/dashboard-monitoring-wuib/',
          access: true
        },
        {
          name: 'Dashboard Klasterisasi',
          url: '/dashboard-klasterisasi/',
          access: true
        }
      ]
    },

    { divider: true, access: true },
    {
      name: 'Pengaturan KPI',
      icon: 'fe fe-edit',
      access: app.user.can('Manage Kpi'),
      children: [
        {
          name: 'KPI Validasi Realisasi',
          url: '/kpi-validasi',
          access: app.user.can('Manage Kpi')
        },

        {
          name: 'KPI Pertanyaan',
          url: '/kpi-pertanyaan',
          access: app.user.can('Manage Kpi Indikator')
        },

        {
          name: 'KPI Target',
          url: '/kpi-target',
          access: app.user.can('Manage Kpi Target')
        }
      ]
    },

    { divider: true, access: true },
    {
      name: 'Tracking Status',
      url: '/tracking-status',
      icon: 'fe fe-hash',
      access: true
    },
    {
      name: 'Cek Perizinan',
      url: '/cek-perizinan',
      icon: 'fe fe-copy',
      access: true
    },
    {
      name: 'Pemodalan',
      url: '/manage-pemodalan',
      icon: 'fe fe-activity',
      access: true
    },
    {
      name: 'Verifikasi Katalog',
      url: '/katalog-verifikasi',
      icon: 'fe fe-box',
      access: app.user.can('Lihat Verifikasi Katalog Peserta')
    },
    {
      name: 'Katalog',
      url: '/katalog',
      icon: 'fe fe-package',
      access: app.user.can('Manage Katalog')
    },
    // {
    //   name: 'Profil Usaha',
    //   url: '/peserta-input-profil-usaha',
    //   icon: 'fe fe-activity',
    //   access: app.user.can('Manage Peserta SKPD')
    // },
    {
      name: 'Laporan',
      url: '/laporan',
      icon: 'fe fe-file-text',
      access: app.user.can('Download Laporan')
    },
    { divider: true, access: true },
    {
      name: 'Pengaturan Pengguna',
      icon: 'fe fe-users',
      access: app.user.can('Manage User'),
      children: [
        // {
        //   name: 'Registrasi Peserta',
        //   url: '/registrasi',
        //   access: app.user.can('Manage Peserta')
        // },
        {
          name: 'Peserta',
          url: '/peserta',
          access: app.user.can('Manage Peserta')
        },
        {
          name: 'Peserta Pra PKT',
          url: '/peserta-prapkt',
          access: app.user.can('Manage Peserta')
        },
        // {
        //   name: 'Peserta Pencari Kerja',
        //   url: '/peserta-pencari-kerja',
        //   access: app.user.can('Manage Peserta')
        // },
        {
          name: 'Kasatpel',
          url: '/kasatpel',
          access: app.user.can('Manage Kasatpel')
        },
        {
          name: 'Pendamping',
          url: '/pendamping',
          access: app.user.can('Manage Pendamping')
        },
        {
          name: 'Pimpinan',
          url: '/pimpinan',
          access: app.user.can('Manage User')
        },
        {
          name: 'Kepala SKPD/UKPD',
          url: '/kepala-skpd',
          access: app.user.can('Manage User')
        },
        {
          name: 'Admin SKPD/UKPD',
          url: '/admin-skpd',
          access: app.user.can('Manage User')
        },
        {
          name: 'Admin UMKM',
          url: '/admin-umkm',
          access: app.user.can('Manage User')
        },
        {
          name: 'Admin Wilayah',
          url: '/admin-wilayah',
          access: app.user.can('Manage User')
        },
        {
          name: 'Admin Bank DKI',
          url: '/admin-bank-dki',
          access: app.user.can('Manage User')
        },
        {
          name: 'Pusdiklat',
          url: '/pusdiklat',
          access: app.user.can('Manage User')
        },
        {
          name: 'Kurator',
          url: '/kurator',
          access: app.user.can('Manage User')
        },
        {
          name: 'Admin PTSP',
          url: '/admin-ptsp',
          access: app.user.can('Manage User')
        },
        {
          name: 'Admin Pasar Jaya',
          url: '/admin-pasar-jaya',
          access: app.user.can('Manage User')
        },
        {
          name: 'Admin BPK',
          url: '/admin-bpk',
          access: app.user.can('Manage User')
        },
        {
          name: 'Riwayat Ganti SKPD Peserta',
          url: '/ganti-skpd',
          access: true
        },
        {
          name: 'User',
          url: '/users',
          access: app.user.can('Manage User')
        },
        {
          name: 'Role',
          url: '/roles',
          access: app.user.can('Manage User')
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Profil Usaha',
      icon: 'fe fe-trending-up',
      access:
        app.user.can('Manage Peserta SKPD') ||
        app.user.can('Manage Propil Usaha'),
      children: [
        {
          name: 'Profil Usaha',
          url: '/peserta-input-profil-usaha',
          access: true
        },
        {
          name: 'Profil Usaha Peserta (2018)',
          url: '/profil-usaha-peserta-2018/',
          access: true
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Pelatihan Kolaborasi',
      icon: 'fe fe-layers',
      access: app.user.can('Manage Referensi SKPD'),
      children: [
        {
          name: 'Pelatihan Kolaborasi',
          url: '/pelatihan-kolaborator',
          access: app.user.can('Manage Referensi SKPD')
        }
      ]
    },
    // { divider: true, access: true },
    // {
    //   name: 'Pengaturan Aktifitas Tahapan',
    //   url: '/tahapan-aktifitas',
    //   icon: 'fe fe-activity',
    //   access: app.user.can('Manage Aktifitas Tahapan')
    // },
    { divider: true, access: true },
    {
      name: 'Pengaturan Rekrutmen',
      icon: 'fe fe-users',
      access: app.user.can('Manage Rekrutmen Pendamping'),
      children: [
        {
          name: 'Permintaan Tampilkan',
          url: '/pengumuman-seleksi/publish-request',
          // icon: 'fe fe-info',
          access: true
        },
        {
          name: 'Daftar Pengumuman Seleksi',
          url: '/pengumuman-seleksi/list-published',
          // icon: 'fe fe-info',
          access: true
        },
        {
          name: 'Peserta Seleksi',
          url: '/pengumuman-seleksi/peserta',
          // icon: 'fe fe-info',
          access: true
        },
        {
          name: 'Tahapan Seleksi',
          url: '/tahapan-seleksi',
          // icon: 'fe fe-book',
          access: true
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Pengaturan Event',
      icon: 'fe fe-layers',
      access: app.user.can('Manage Referensi'),
      children: [
        {
          name: 'Event',
          url: '/event',
          access: app.user.can('Manage Referensi')
        }

        // {
        //   name: 'Acara',
        //   url: '/acara',
        //   access: app.user.can('Manage Content')
        // }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Fasilitas',
      icon: 'fe fe-layers',
      access: app.user.can('Manage Fasilitas'),
      children: [
        {
          name: 'Sertifikasi',
          url: '/sertifikasi',
          access: app.user.can('Manage Fasilitas')
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Pengaturan E-Learning',
      icon: 'fe fe-video',
      access: app.user.can('Manage Elearning'),
      children: [
        {
          name: 'Elearning',
          url: '/elearning',
          access: app.user.can('Manage Elearning')
        }
      ]
    },

    { divider: true, access: true },
    {
      name: 'Pengaturan Video Pemasaran',
      icon: 'fe fe-video',
      access: app.user.can('Manage Video Pemasaran'),
      children: [
        {
          name: 'Kasi',
          url: '/kasi',
          access: app.user.can('Manage Video Pemasaran')
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Pengaturan Referensi',
      icon: 'fe fe-layers',
      access: app.user.can('Manage Referensi'),
      children: [
        // {
        //   name: 'Pelatihan Kolaborasi',
        //   url: '/pelatihan-kolaborator',
        //   access: app.user.can('Manage Referensi')
        // },
        {
          name: 'Pelatihan',
          url: '/pelatihan',
          access: app.user.can('Manage Pelatihan SKPD')
        },
        {
          name: 'Pertanyaan Penilaian',
          url: '/penilaian-pertanyaan',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'Tahapan',
          url: '/tahapan',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'Kelompok Sasaran',
          url: '/kelompok-sasaran',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'Aktifitas Tahapan',
          url: '/aktifitas-tahapan',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'SKPD',
          url: '/skpd',
          access: app.user.can('Manage Referensi')
        },
        // {
        //   name: 'UKPD',
        //   url: '/ukpd',
        //   access: app.user.can('Manage Referensi')
        // },
        // {
        //   name: 'Jenis Pelatihan',
        //   url: '/jenis-pelatihan',
        //   access: app.user.can('Manage Referensi')
        // },
        // {
        //   name: 'Nama Pelatihan',
        //   url: '/pelatihan',
        //   access: app.user.can('Manage Referensi')
        // },
        // {
        //   name: 'Jadwal Pelatihan',
        //   url: '/pelatihan-angkatan',
        //   access: app.user.can('Manage Referensi')
        // },
        {
          name: 'Dokumen Pelatihan',
          url: '/pelatihan-dokumen',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'KBLI',
          url: '/ref-kbli',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'Jenis Usaha',
          url: '/jenis-usaha',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'Galeri Jenis Usaha',
          url: '/galeri-jenisusaha',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'KBLI Jenis Usaha',
          url: '/kbli-jenisusaha-list',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'SKPD Pengampu',
          url: '/skpd-pengampu-list',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'Wilayah Pendamping',
          url: '/wilayah-pendamping-list',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'Jenis Dokumen',
          url: '/jenis-dok',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'Penyelenggara',
          url: '/penyelenggara',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'Kategori Non Aktif',
          url: '/kategori-non-aktif',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'Kategori Pemasaran',
          url: '/kategori-pemasaran',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'Investor Pemodalan',
          url: '/investor-pemodalan',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'Inkubasi Usaha',
          url: '/inkubasi-usaha',
          access: app.user.can('Manage Referensi')
        },
        {
          name: 'Kriteria Kurasi',
          url: '/kriteria-kurasi',
          access: app.user.can('Manage Referensi')
        }
      ]
    },

    { divider: true, access: true },
    {
      name: 'Pengaturan Informasi',
      icon: 'fe fe-book',
      access: app.user.can('Manage Content'),
      children: [
        {
          name: 'Contact Us',
          url: '/contact-us',
          // icon: 'fe fe-info',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Fasilitas Perizinan',
          url: '/fasilitas-perizinan',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Fasilitas Laporan Keuangan',
          url: '/fasilitas-laporan-keuangan',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Inbox Contact Us',
          url: '/hubungikami',
          // icon: 'fe fe-info',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Informasi Web',
          url: '/informasi-web',
          // icon: 'fe fe-info',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Banner Popup',
          url: '/banner-popup',
          // icon: 'fe fe-info',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Slide Hero',
          url: '/slides-hero',
          // icon: 'fe fe-info',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Slide Pelatihan',
          url: '/slides-pelatihan',
          // icon: 'fe fe-info',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Slide Keuangan',
          url: '/slides-keuangan',
          // icon: 'fe fe-info',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Slide Peserta',
          url: '/slides-peserta',
          // icon: 'fe fe-info',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Slide Kisah',
          url: '/slides-kisah',
          // icon: 'fe fe-info',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Video Pemasaran',
          url: '/video-pemasaran',
          // icon: 'fe fe-info',
          access: true
        },
        {
          name: 'Kolaborator',
          url: '/kolaborator',
          // icon: 'fe fe-info',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Kategori',
          url: '/kategori-pilihan',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Banner Pemasaran',
          url: '/banner-pemasaran',
          access: app.user.can('Manage Content')
        },
        // {
        //   name: 'Slide',
        //   url: '/slides',
        //   // icon: 'fe fe-info',
        //   access: app.user.can('Manage Content')
        // },
        {
          name: 'Berita',
          url: '/berita',
          // icon: 'fe fe-book',
          access: app.user.can('Manage Content')
        },
        {
          name: 'Testimonial',
          url: '/testimonial',
          // icon: 'fe fe-book',
          access: app.user.can('Manage Content')
        },
        {
          name: 'FAQ',
          url: '/faqs',
          // icon: 'fe fe-info',
          access: app.user.can('Manage Content')
        }
        // {
        //     name: 'Acara Yang Akan Terlaksana',
        //     url: 'acara-akan-terlaksana',
        //     access: app.user.can('Manage Content')
        // },
        // {
        //     name: 'JakPreneur Lokasi Strategis',
        //     url: 'acara-lokasi-strategis',
        //     access: app.user.can('Manage Content')
        // }
      ]
    },
    // { divider: true, access: true },
    // {
    //   name: 'Pengaturan Passport API',
    //   icon: 'fe fe-cogs',
    //   access: app.user.can('Manage Referensi'),
    //   children: [
    //     {
    //       name: 'API Client',
    //       url: '/passport-admin/clients',
    //       // icon: 'fe fe-info',
    //       access: true
    //     },
    //     {
    //       name: 'Authorized Client',
    //       url: '/passport-admin/authorized',
    //       // icon: 'fe fe-info',
    //       access: true
    //     },
    //     {
    //       name: 'Personal Access Token',
    //       url: '/passport-admin/pat',
    //       // icon: 'fe fe-book',
    //       access: true
    //     },
    //   ]
    // },
    { divider: true, access: true },
    {
      name: 'User Manual',
      icon: 'fe fe-download',
      access: true,
      children: [
        {
          name: 'Peraturan',
          url: '/pedoman/pergub_THN_2020.pdf',
          access: true
        },
        {
          name: 'Buku Manual',
          url: '/pedoman/superadmin.pdf',
          access: true
        },
        {
          name: 'Indikator Keberhasilan',
          url: '/pedoman/indikatorkeberhasilan.pdf',
          access: true
        },
        {
          name: 'Rekrutmen',
          url: '/pedoman/rekrutmen/rekrutmen.pdf',
          access: true
        },
        {
          name: 'Paparan Aplikasi',
          url: '/pedoman/paparan_pkt.pdf',
          access: true
        }
      ]
    },
    {
      name: 'QRIS',
      icon: 'fe fe-list',
      access: true,
      children: [
        {
          name: 'List Transaksi',
          url: '/qris',
          access: true
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Maintenance',
      icon: 'fe fe-trending-up',
      access: true,
      children: [
        {
          name: 'Pelatihan Digital',
          url: '/pelatihan-digital',
          access: app.user.can('Manage User')
        },
        // {
        //   name: 'Main Pendamping',
        //   url: '/main-pendamping/create',
        //   access: app.user.can('Manage User')
        // },
        {
          name: 'Pilih Wilayah Pendamping',
          url: '/main-wilayah-pendamping/create',
          access: app.user.can('Manage User')
        },
        // {
        //   name: 'Main Ganti Skpd',
        //   url: '/main-ganti-skpd/create',
        //   access: app.user.can('Manage User')
        // },
        {
          name: 'Main Otp Click',
          url: '/main-otp-click',
          access: app.user.can('Manage User')
        }
      ]
    }
  ]
}
