// import download from './download'

export default (app) => {
    return [
        // {
        //   name: 'Dashboard Utama',
        //   url: '/dashboard',
        //   access: (app.user.can('Dashboard View') || app.user.can('Dashboard View SKPD') || app.user.can('Dashboard View Pendamping') || app.user.can('Dashboard View Sendiri'))
        // },
        {
          name: 'Dashboard Utama',
          url: '/dashboard2',
          access: app.user.can('Dashboard V2 View')
        },
        {
          name: 'Dashboard Indikator',
          url: '/dashboard-indikator',
          icon: 'fe fe-trending-up',
          access: true
        },
        {
            name: 'Dashboard Event',
            url: '/dashboard-event',
            icon: 'fe fe-trending-up',
            access: true
        },
        {
            name: 'Dashboard E-Order',
            url: '/dashboard-eorder',
            icon: 'fe fe-trending-up',
            access: true
        },
        {
          name: 'Dashboard Qris',
          url: '/dataqris/',
          access: true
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
            access: app.user.can('Manage Referensi')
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
            access: app.user.can('Download Laporan'),
        },
        { divider: true, access: true },
        {
            name: 'Pengaturan Pengguna',
            icon: 'fe fe-users',
            access: app.user.can('Manage User'),
            children: [{
                    name: 'Peserta',
                    url: '/peserta',
                    access: app.user.can('Manage Peserta')
                },
                {
                    name: 'Peserta Pra PKT',
                    url: '/peserta-prapkt',
                    access: app.user.can('Manage Peserta')
                },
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
                    name: 'User',
                    url: '/users',
                    access: app.user.can('Manage User')
                },
            ]
        },
        { divider: true, access: true },
        {
          name: 'Profil Usaha',
          icon: 'fe fe-trending-up',
          access: app.user.can('Manage Peserta SKPD'),
          children: [
            {
              name: 'Profil Usaha',
              url: '/peserta-input-profil-usaha',
              access: app.user.can('Manage Peserta SKPD')
            },
            {
              name: 'Profil Usaha Peserta (2018)',
              url: '/profil-usaha-peserta-2018/',
              access: app.user.can('Manage Peserta SKPD')
            },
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
            },
          ]
      },
        { divider: true, access: true },
        {
          name: 'Fasilitas',
          icon: 'fe fe-books',
          access: app.user.can('Manage Fasilitas'),
          children: [
            {
              name: 'Pengumuman',
              url: '/pengumuman',
              access: true
            },
          ]
        },
        { divider: true, access: true },
        {
          name: 'Pengaturan Rekrutmen',
          icon: 'fe fe-users',
          access: app.user.can('Manage Rekrutmen Pendamping'),
          children: [{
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
          },
          ]
        },
        { divider: true, access: true },
        {
          name: 'Pengaturan Event',
          icon: 'fe fe-layers',
          access: app.user.can('Manage Referensi'),
          children: [{
            name: 'Event',
            url: '/event',
            access: app.user.can('Manage Referensi')
          },
          // {
          //   name: 'Acara',
          //   url: '/acara',
          //   access: app.user.can('Manage Content')
          // },
        ]
        },
        { divider: true, access: true },
        {
            name: 'Pengaturan Rekrutmen',
            icon: 'fe fe-users',
            access: app.user.can('Manage Rekrutmen Pendamping'),
            children: [{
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
                    name: 'Tahapan Seleksi',
                    url: '/tahapan-seleksi',
                    // icon: 'fe fe-book',
                    access: true
                },
            ]
        },
        { divider: true, access: true },
        {
            name: 'Pengaturan Referensi',
            icon: 'fe fe-layers',
            access: app.user.can('Manage Referensi'),
            children: [
                {
                  name: 'Pelatihan',
                  url: '/pelatihan',
                  access: app.user.can('Manage Pelatihan SKPD') || app.user.can('Manage Referensi')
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
                    name: 'Jenis Usaha',
                    url: '/jenis-usaha',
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
                }
            ]
        },
        { divider: true, access: true },
        {
            name: 'Pengaturan Informasi',
            icon: 'fe fe-book',
            access: app.user.can('Manage Content'),
            children: [{
                    name: 'Contact Us',
                    url: '/contact-us',
                    // icon: 'fe fe-info',
                    access: app.user.can('Manage Content')
                },
                {
                  name: 'Inbox Contact Us',
                  url: '/hubungikami',
                  // icon: 'fe fe-info',
                  access: app.user.can('Manage Content')
              },
                {
                  name: 'Banner Popup',
                  url: '/banner-popup',
                  // icon: 'fe fe-info',
                  access: app.user.can('Manage Content')
                },
                // {
                //     name: 'Slide',
                //     url: '/slides',
                //     // icon: 'fe fe-info',
                //     access: app.user.can('Manage Content')
                // },
                {
                  name: 'Slide Hero',
                  url: '/slides-hero',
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
                  name: 'Elearning',
                  url: '/elearning',
                  // icon: 'fe fe-info',
                  access: app.user.can('Manage Content')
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
                {
                    name: 'Berita',
                    url: '/posts',
                    // icon: 'fe fe-book',
                    access: app.user.can('Manage Content')
                },
                {
                    name: 'FAQ',
                    url: '/faqs',
                    // icon: 'fe fe-info',
                    access: app.user.can('Manage Content')
                }
            ]
        },
        { divider: true, access: true },
        {
          name: 'User Manual',
          icon: 'fe fe-download',
          access: true,
          children: [{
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
        }
        // { divider: true, access: true },
        // {
        //     name: 'User Manual',
        //     icon: 'fe fe-download',
        //     access: true,
        //     children: [{
        //             name: 'Pergub PKT',
        //             url: '/pedoman/pergub_102_2018.pdf',
        //             access: true
        //         },
        //         {
        //             name: 'Buku Manual',
        //             url: '/pedoman/superadmin.pdf',
        //             access: true
        //         },
        //         {
        //             name: 'Indikator Keberhasilan',
        //             url: '/pedoman/indikatorkeberhasilan.pdf',
        //             access: true
        //         },
        //         {
        //             name: 'Rekrutmen',
        //             url: '/pedoman/rekrutmen.pdf',
        //             access: true
        //         },
        //         {
        //             name: 'Paparan Aplikasi PKT',
        //             url: '/pedoman/paparan_pkt.pdf',
        //             access: true
        //         }
        //     ]
        // }
    ]
}
