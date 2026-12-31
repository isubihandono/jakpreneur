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
          name: 'Dashboard Profil Usaha',
          url: '/dashboard-profil-usaha',
          access: app.user.can('Dashboard Profil Usaha')
        },
        {
          name: 'Dashboard Identifikasi',
          url: '/dashboard-identifikasi',
          access: true
        },
        {
          name: 'Dashboard Indikator',
          url: '/dashboard-indikator',
          access: true
        },
        {
          name: 'Dashboard Event',
          url: '/dashboard-event',
          access: true
        },
        {
            name: 'Dashboard E-Order',
            url: '/dashboard-eorder',
            access: true
        },
        {
          name: 'Dashboard Verifikasi',
          url: '/dashboard-verifikasi',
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
          name: 'Dashboard Qris',
          url: '/dataqris/',
          access: true
        },
        // { divider: true, access: true },
        // {
        //     name: 'Tracking Status',
        //     url: '/tracking-status',
        //     icon: 'fe fe-hash',
        //     access: true
        // },
        // {
        //     name: 'Cek Perizinan',
        //     url: '/cek-perizinan',
        //     icon: 'fe fe-copy',
        //     access: app.user.can('Manage Referensi')
        // },
        // {
        //   name: 'Profil Usaha',
        //   url: '/peserta-input-profil-usaha',
        //   icon: 'fe fe-activity',
        //   access: app.user.can('Manage Peserta SKPD')
        // },
        // {
        //     name: 'Laporan',
        //     url: '/laporan',
        //     icon: 'fe fe-file-text',
        //     access: app.user.can('Download Laporan'),
        // },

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
