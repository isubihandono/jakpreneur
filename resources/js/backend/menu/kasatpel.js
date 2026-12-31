// import download from './download'

export default (app) => {

    return [
        {
          name: 'Dashboard',
          icon: 'fe fe-trending-up',
          access: true,
          children: [
              {
              name: 'Dashboard',
              url: '/dashboard',
              access: (app.user.can('Dashboard View') || app.user.can('Dashboard View SKPD') || app.user.can('Dashboard View Pendamping') || app.user.can('Dashboard View Sendiri'))
              },
              {
              name: 'Dashboard',
              url: '/dashboard2',
              access: app.user.can('Dashboard V2 View')
              },
              {
              name: 'Dashboard Indikator',
              url: '/dashboard-indikator',
              access: app.user.can('Dashboard Indikator')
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
            //   {
            //   name: 'Dashboard Identifikasi',
            //   url: '/dashboard-identifikasi',
            //   access: app.user.can('Dashboard Identifikasi')
            //   },
            //   {
            //   name: 'Dashboard Verifikasi',
            //   url: '/dashboard-verifikasi',
            //   access: app.user.can('Dashboard Verifikasi')
            //   },
               {
              name: 'Dashboard Reaktivasi',
              url: '/dashboard-reaktivasi',
              access: true
            },
              {
                name: 'Dashboard Close Loop',
                url: '/dashboard-CloseLoop',
                access: app.user.can('Dashboard Close Loop')
              },
              {
                name: 'Dashboard E-Order',
                url: '/dashboard-eorder',
                access: app.user.can('Dashboard E-Order')
              },
              {
                name: 'Dashboard Bantuan',
                url: '/penerimabantuan',
                access: app.user.can('Dashboard Bantuan')
              },
              {
                name: 'Dashboard Kurasi',
                url: '/datakurasi/',
                access: true
              },
              {
                name: 'Dashboard Qris',
                url: '/dataqris/',
                access: true
              },
              {
                name: 'Dashboard Pelatihan WUIB',
                url: '/dashboard-monitoring-wuib/',
                access: true
              },
          ]
        },
        {
            name: 'Pengelolaan Tahapan',
            icon: 'fe fe-check',
            access: (!app.user.is_super_admin && app.profil.skpd.is_skpd==1 && app.profil.is_tugas==2),
            children: [
                {
                    name: 'Pemasaran',
                    url: '/manage-pemasaran',
                    access: (!app.user.is_super_admin && app.profil.skpd.is_skpd==1 && app.profil.is_tugas==2)
                }
            ]
        },
        {
            name: 'Tracking Status',
            url: '/tracking-status',
            icon: 'fe fe-hash',
            access: app.user.can('Tracking Peserta SKPD')
        },
        { divider: true, access: true },
        {
            name: 'Set Jadwal Pelatihan APBD',
            url: '/pelatihan',
            icon: 'fe fe-activity',
            // badge: {
            //   variant: 'danger',
            //   text: app.peserta ? app.peserta.set_jadwal : 0
            // },
            access: app.user.can('Manage Pelatihan SKPD')
        },
        {
            name: 'Set Pendamping Peserta',
            url: '/setpendamping-peserta',
            // badge: {
            //   variant: 'danger',
            //   text: app.peserta ? app.peserta.set_pendamping : 0
            // },
            icon: 'fe fe-users',
            access: app.user.can('Manage Peserta SKPD')
        },
        {
            name: 'Pendamping',
            url: '/pendamping',
            icon: 'fe fe-users',
            access: app.user.can('Manage Pendamping SKPD')
        },
        {
            name: 'Validasi Peserta Non DKI',
            url: '/registrasi-nondki',
            icon: 'fe fe-user',
            access: app.user.can('Manage Peserta SKPD')
        },
        {
            name: 'Verifikasi Peserta',
            url: '/verifikasi-peserta',
            icon: 'fe fe-user-check',
            // access: true
            access: app.user.can('Verifikasi Peserta')
        },
        {
          name: 'Kurasi',
          url: '/kurasi',
          icon: 'fe fe-pocket',
          access: true
        },
        {
        name: 'Verifikasi Katalog',
        url: '/katalog-verifikasi',
        icon: 'fe fe-box',
        access: app.user.can('Verifikasi Katalog Peserta')
        },
        {
            name: 'Identifikasi Peserta',
            url: 'identifikasi-peserta',
            icon: 'fe fe-users',
            access: app.user.can('Identifikasi Peserta')
        },
        {
            name: 'Peserta',
            url: '/peserta',
            icon: 'fe fe-user',
            access: app.user.can('Manage Peserta SKPD')
        },
        {
            name: 'Rekomendasi Peserta',
            url: '/setrekomendasi-pelatihan',
            icon: 'fe fe-user',
            access: app.user.can('Set Rekomendasi Pelatihan')
        },
        {
            name: 'Peserta Pra PKT',
            url: '/peserta-prapkt',
            icon: 'fe fe-user',
            access: app.user.can('Manage Peserta SKPD')
        },
        {
            name: 'Validasi Penggantian Kelompok Sasaran',
            url: '/validasi-ganti-sasaran',
            icon: 'fe fe-refresh-cw',
            access: true
        },
        {
            name: 'Laporan',
            url: '/laporan',
            icon: 'fe fe-book-open',
            access: app.user.can('Download Laporan')
        },
        { divider: true, access: true },
        {
            name: 'Validasi Status Tahapan',
            icon: 'fe fe-check',
            access: app.user.can('Validasi Tahapan SKPD') ||
                app.user.can('Validasi Tahapan Pendamping'),
            children: [{
                    name: 'Cek Pemberkasan',
                    url: '/verifikasi-pemberkasan',
                    // icon: 'fe fe-bookmark',
                    access: app.user.can('Cek Pemberkasan SKPD') ||
                        app.user.can('Cek Pemberkasan Pendamping')
                },
                // {
                //   name: 'Pendaftaran',
                //   url: '/validasi-pendaftaran',
                //   access: true
                // },
                {
                    name: 'Pelatihan',
                    url: '/validasi-pelatihan',
                    access: true
                },
                {
                    name: 'Pendampingan',
                    url: '/validasi-pendampingan',
                    access: true
                },
                {
                    name: 'Perizinan',
                    url: '/validasi-perizinan',
                    access: true
                },
                {
                    name: 'Pemasaran',
                    url: '/validasi-pemasaran',
                    access: true
                },
                {
                  name: 'Pelaporan Keuangan',
                  url: '/validasi-pelaporan',
                  access: true
                },
                {
                  name: 'Pemodalan',
                  url: '/validasi-pemodalan',
                  access: true
                },
                {
                    name: 'Pelatihan Wuib',
                    url: '/validasi-pelatihan-wuib',
                    access: true
                },
                {
                    name: 'Validasi Perizinan Sertifikasi',
                    url: '/validasi-sertifikasi',
                    access: true
                },
                {
                    name: 'Penandatanganan BAST',
                    url: '/Kasi',
                    access: true
                  },
            ]
        },
        { divider: true, access: true },
        {
        name: 'Validasi Pelatihan Kolaborasi',
        icon: 'fe fe-check',
        access: app.user.can('Validasi Pelatihan Kolaborator'),
        children: [{
            name: 'Pelatihan Kolaborasi',
            url: '/kolaborator-validasi',
            access: true
        },]
      },
        { divider: true, access: true },
        {
          name: 'Fasilitas',
          icon: 'fe fe-books',
        access: app.user.can('Validasi Pelatihan Kolaborator'),

          children: [
            {
              name: 'Sertifikasi',
              url: '/sertifikasi',
              access: true
            },
          ]
        },
        { divider: true, access: true },
        {
            name: 'Pengaturan Rekrutmen',
            icon: 'fe fe-users',
            access: app.user.can('Manage Rekrutmen Pendamping SKPD'),
            children: [{
                name: 'Pengumuman Seleksi',
                url: '/rekrutmen-seleksi',
                access: true
            }]
        },
        { divider: true, access: true },
        {
            name: 'Pengaturan Indikator',
            icon: 'fe fe-trending-up',
            access: app.user.can('Manage Indikator Kasatpel'),
            children: [{
                name: 'Indikator Keberhasilan',
                url: '/indikator-validasi/',
                access: true
            },
            {
            name: 'Indikator (2018)',
            url: '/indikator-validasi-2018/',
            access: true
            },
        ]
        },
        { divider: true, access: true },
        {
            name: 'Pengaturan Event',
            icon: 'fe fe-calendar',
            access: app.user.can('Manage Event Kasatpel'),
            children: [{
                name: 'Validasi Event',
                url: '/event-validasi/',
                access: true
            }, ]
        },
        { divider: true, access: true },
        {
            name: 'Pedoman',
            icon: 'fe fe-download',
            access: true,
            children: [{
                    name: 'Pergub PKT',
                    url: '/pedoman/pergub_THN_2020.pdf',
                    access: true
                },
                {
                    name: 'Buku Manual',
                    url: '/pedoman/kasatpel.pdf',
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
