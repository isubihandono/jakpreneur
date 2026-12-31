import download from './download'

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
    {
      name: 'Dashboard Monitoring WUIB',
      url: '/dashboard-monitoring-wuib/',
      access: true
    },
    {
      name: 'Tracking Status',
      url: '/tracking-status',
      icon: 'fe fe-hash',
      access: true
    }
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
