// import download from './download'

export default app => {
  return [
    { divider: true, access: true },
    {
      name: 'Dashboard',
      icon: 'fe fe-trending-up',
      access: true,
      children: [
        {
          name: 'Dashboard',
          url: '/dashboard',
          access: true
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
          name: 'Dashboard Bantuan',
          url: '/penerimabantuan/',
          access: true
        },
        {
          name: 'Data Kurasi',
          url: '/datakurasi/',
          access: true
        },
        {
          name: 'Dashboard Qris',
          url: '/dataqris/',
          access: true
        },
        {
          name: 'Dashboard Monitoring WUIB',
          url: '/dashboard-monitoring-wuib/',
          access: true
        },
      ]
    },
    {
      name: 'Tracking Status',
      url: '/tracking-status',
      icon: 'fe fe-hash',
      access:
        app.user.can('Tracking Peserta SKPD') ||
        app.user.can('Tracking Peserta Pendamping')
    },
    {
      name: 'Verifikasi Profil Usaha',
      url: '/profil-usaha-verifikasi',
      icon: 'fe fe-box',
      // access: app.user.can('Verifikasi Profil Usaha Peserta')
      access: true
    },
    {
      name: 'Verifikasi Katalog',
      url: '/katalog-verifikasi',
      icon: 'fe fe-box',
      access: app.user.can('Verifikasi Katalog Peserta')
    },
    {
      name: 'Verifikasi Eorder',
      url: '/eorder-verifikasi',
      icon: 'fe fe-box',
      access: app.user.can('Verifikasi Eorder Peserta')
    },
    {
      name: 'Kurasi',
      url: '/kurasi',
      icon: 'fe fe-pocket',
      access: true
    },
    {
      name: 'Peserta',
      url: '/lihat-peserta',
      icon: 'fe fe-user',
      access:
        app.user.can('Lihat Peserta SKPD') ||
        app.user.can('Lihat Peserta Pendamping')
    },
    {
      name: 'Verifikasi Peserta',
      url: '/verifikasi-peserta',
      icon: 'fe fe-user-check',
      access: app.user.can('Verifikasi Peserta')
    },
    {
      name: 'Identifikasi Peserta',
      url: '/identifikasi-peserta',
      icon: 'fe fe-users',
      access: app.user.can('Identifikasi Peserta')
    },
    {
      name: 'List Transaksi QRIS',
      url: '/lihat-transaksi-peserta',
      icon: 'fe fe-pocket',
      access: app.user.can('Verifikasi Peserta')
    },
    { divider: true, access: true },
    {
      name: 'Pengelolaan Tahapan',
      icon: 'fe fe-check',
      access: true,
      children: [
        {
          name: 'Pelatihan',
          url: '/manage-pelatihan',
          access: true
        },
        {
          name: 'Pendampingan',
          url: '/manage-pendampingan',
          access: true
        },
        // {
        //     name: 'Perizinan',
        //     url: '/manage-perizinan',
        //     access: true
        // },
        {
          name: 'Pemasaran',
          url: '/manage-pemasaran',
          access: true
        },
        {
          name: 'Pelaporan Keuangan',
          url: '/manage-laporan-keuangan',
          access: true
        },
        {
          name: 'Pemodalan',
          url: '/manage-pemodalan',
          access: true
        },
        {
          name: 'Pelatihan Wuib',
          url: '/manage-pelatihan-wuib',
          access: true
        },
        {
          name: 'Perizinan Sertifikasi',
          url: '/perizinan-sertifikasi-peserta',
          access: true
        },
        {
          name: 'Monitoring',
          url: '/monitoring-peserta',
          access: true
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Pengaturan KPI',
      icon: 'fe fe-edit',
      access: app.user.can('Manage Kpi Realisasi'),
      children: [
        {
          name: 'KPI Realisasi',
          url: '/realisasi-kpi',
          access: true
        }
      ]
    },
    { divider: true, access: true },
    // {
    //     name: 'Verifikasi Tahapan',
    //     icon: 'fe fe-check',
    //     access: app.user.can('Verifikasi Tahapan Pendamping'),
    //     children: [
    //         {
    //             name: 'Cek Pemberkasan',
    //             url: '/verifikasi-pemberkasan',
    //             // icon: 'fe fe-bookmark',
    //             access: app.user.can('Cek Pemberkasan SKPD') ||
    //                 app.user.can('Cek Pemberkasan Pendamping')
    //         },
    //         // {
    //         //   name: 'Pendaftaran',
    //         //   url: '/verifikasi-pendaftaran',
    //         //   access: true
    //         // },
    //         {
    //             name: 'Pelatihan',
    //             url: '/verifikasi-pelatihan',
    //             access: true
    //         },
    //         {
    //             name: 'Pendampingan',
    //             url: '/verifikasi-pendampingan',
    //             access: true
    //         },
    //         {
    //             name: 'Perizinan',
    //             url: '/verifikasi-perizinan',
    //             access: true
    //         },
    //         {
    //             name: 'Pemasaran',
    //             url: '/verifikasi-pemasaran',
    //             access: true
    //         },
    //         {
    //             name: 'Pelaporan Keuangan',
    //             url: '/verifikasi-pelaporan',
    //             access: true
    //         },
    //         {
    //             name: 'Pemodalan',
    //             url: '/verifikasi-pemodalan',
    //             access: true
    //         }
    //     ]
    // },
    // { divider: true, access: true },
    // {
    //   name: 'Verifikasi Pelatihan',
    //   icon: 'fe fe-check',
    //   access: app.user.can('Verifikasi Pelatihan Kolaborator'),
    //   children: [{
    //     name: 'Pelatihan Kolaborasi',
    //     url: '/verifikasi-kolaborator',
    //     access: true
    //   },
    //   ]
    // },
    // { divider: true, access: true },
    // {
    //   name: 'Pengaturan Katalog',
    //   url: '/katalog',
    //   icon: 'fe fe-upload',
    //   access:
    //     app.user.can('Manage Katalog SKPD') ||
    //     app.user.can('Manage Katalog Pendamping')
    // },
    // { divider: true, access: true },
    {
      name: 'Rekrutmen Pendamping',
      icon: 'fe fe-user-check',
      access:
        app.user.can('Manage Rekrutmen Pendamping Sendiri') &&
        app.user.ikut_rekrutmen,
      children: [
        {
          name: 'Pengumuman Seleksi',
          url: '/rekrutmen-seleksi/list-buka',
          access: true
        },
        {
          name: 'Seleksi Saya Ikuti',
          url: '/rekrutmen-seleksi/list-saya',
          access: true
        },
        {
          name: 'Dokumen Saya',
          url: '/pendamping-dokumen',
          access: app.user.can('Upload Dokumen Sendiri')
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Pengaturan Indikator',
      icon: 'fe fe-trending-up',
      access: app.user.can('Manage Indikator Peserta'),
      children: [
        {
          name: 'Indikator Keberhasilan',
          url: '/peserta-indikator-list/',
          access: true
        },
        {
          name: 'Indikator (2018)',
          url: '/peserta-indikator-2018/',
          access: true
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Profil Usaha',
      icon: 'fe fe-trending-up',
      access: true,
      // access: app.user.can('Manage Katalog Usaha'),
      children: [
        {
          name: 'Profil Usaha Peserta',
          url: '/profil-usaha-peserta/',
          access: true
        },
        {
          name: 'Profil Usaha Peserta (2018)',
          url: '/profil-usaha-peserta-2018/',
          access: true
        }
      ]
    },
    // { divider: true, access: true },
    // {
    //     name: 'Pengaturan Event',
    //     icon: 'fe fe-calendar',
    //     access: app.user.can('Manage Event Pendamping'),
    //     children: [{
    //         name: 'Event',
    //         url: '/event-peserta/',
    //         access: true
    //     }, ]
    // },
    { divider: true, access: true },
    {
      name: 'Pedoman',
      icon: 'fe fe-download',
      access: true,
      children: [
        {
          name: 'Pergub PKT',
          url: '/pedoman/pergub_102_2018.pdf',
          access: true
        },
        {
          name: 'Buku Manual',
          url: '/pedoman/pendamping.pdf',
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
          name: 'Event',
          url: '/pedoman/buku_manual_modul_event.pdf',
          access: true
        },
        {
          name: 'Paparan Aplikasi PKT',
          url: '/pedoman/paparan_pkt.pdf',
          access: true
        }
      ]
    }
  ]
}
