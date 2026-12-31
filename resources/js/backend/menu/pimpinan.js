import download from './download'

export default (app) => {
  return [
    {
      name: 'Dashboard',
      icon: 'fe fe-trending-up',
      access: app.user.can('Dashboard View') || app.user.can('Dashboard View SKPD'),
      children: [
        // {
        //   name: 'Dashboard Utama',
        //   url: '/dashboard',
        //   access: !app.user.can('Dashboard V2 View')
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
          access: true
        },
        {
          name: 'Dashboard Profil Kurasi',
          url: '/dashboard-profil-kurasi',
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
          name: 'Dashboard Identifikasi',
          url: '/dashboard-identifikasi',
          access: true
        },
        {
          name: 'Dashboard Verifikasi',
          url: '/dashboard-verifikasi',
          access: true
        },
        {
          name: 'Dashboard Close Loop',
          url: '/dashboard-CloseLoop',
          access: true
        },
                {
          name: 'Dashboard Reaktivasi',
          url: '/dashboard-reaktivasi',
          access: true
        },
        {
          name: 'Dashboard Monitoring WUIB',
          url: '/dashboard-monitoring-wuib/',
          access: true
        },
        {
          name: 'Dashboard Qris',
          url: '/dataqris/',
          access: true
        },
      ]
    },
    {
      name: 'Ubah Kategori Pemasaran',
      url: '/katalog-verifikasi',
      icon: 'fe fe-box',
      access: app.user.can('Verifikasi Katalog Peserta')
    },
    {
      name: 'Tracking Status',
      url: '/tracking-status',
      icon: 'fe fe-hash',
      access: app.user.can('Tracking Peserta') || app.user.can('Tracking Peserta SKPD')
    },
    { divider: true, access: true },
    {
      name: 'Profil Usaha',
      icon: 'fe fe-trending-up',
      access: app.user.can('Manage Profil Usaha'),
        children: [
          {
            name: 'Profil Usaha',
            url: '/peserta-input-profil-usaha',
            access: app.user.can('Manage Profil Usaha')
          },
          {
            name: 'Profil Usaha Peserta (2018)',
            url: '/profil-usaha-peserta-2018/',
            access: app.user.can('Manage Profil Usaha')
          },
        ]
    },
    {
      name: 'Kurasi Produk',
      url: '/kurasi',
      icon: 'fe fe-pocket',
      access: true
    },

    // ,
    // {
    //   name: 'Lihat Peserta',
    //   url: '/peserta-detail',
    //   icon: 'fe fe-user',
    //   access: app.user.can('Lihat Peserta') || app.user.can('Lihat Peserta SKPD')
    // },
    // {
    //   name: 'Download Laporan',
    //   url: '/laporan',
    //   icon: 'fe fe-book',
    //   access: app.user.can('Download Report') || app.user.can('Download Report SKPD')
    // },
    // { divider: true, access: true },
    // ...download
  ]
}
