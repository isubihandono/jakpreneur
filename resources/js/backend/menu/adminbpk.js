import download from './download'

export default app => {
  return [
    {
      name: 'Dashboard',
      icon: 'fe fe-trending-up',
      access:
        app.user.can('Dashboard View') || app.user.can('Dashboard View SKPD'),
      children: [
        {
          name: 'Dashboard Utama',
          url: '/dashboard2',
          access: app.user.can('Dashboard V2 View')
        },
        {
          name: 'Dashboard Profil Usaha',
          url: '/dashboard-profil-usaha',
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
          name: 'Dashboard Reaktivasi',
          url: '/dashboard-reaktivasi',
          access: true
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Pengaturan Pengguna',
      icon: 'fe fe-users',
      access: app.user.can('Manage User'),
      children: [
        {
          name: 'Peserta',
          url: '/peserta',
          access: app.user.can('Lihat Peserta')
        },
        {
          name: 'Peserta Pra PKT',
          url: '/peserta-prapkt',
          access: app.user.can('Lihat Peserta')
        }
      ]
    }
  ]
}
